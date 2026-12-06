<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Cv;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CvController extends Controller
{
    public function edit(Request $request): View
    {
        return view('candidate.cv-edit', [
            'cv' => $request->user()->cv ?? new Cv(['educations' => [[]], 'experiences' => [[]]]),
            'categories' => Category::orderBy('name')->get(),
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'objective' => ['nullable', 'string', 'max:2000'],
            'skills' => ['array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'educations' => ['array', 'max:10'],
            'educations.*.school' => ['nullable', 'string', 'max:255'],
            'educations.*.major' => ['nullable', 'string', 'max:255'],
            'educations.*.start' => ['nullable', 'string', 'max:20'],
            'educations.*.end' => ['nullable', 'string', 'max:20'],
            'experiences' => ['array', 'max:20'],
            'experiences.*.company' => ['nullable', 'string', 'max:255'],
            'experiences.*.position' => ['nullable', 'string', 'max:255'],
            'experiences.*.start' => ['nullable', 'string', 'max:20'],
            'experiences.*.end' => ['nullable', 'string', 'max:20'],
            'experiences.*.description' => ['nullable', 'string', 'max:1000'],
        ]);

        $cv = $request->user()->cv()->updateOrCreate([], [
            'title' => $data['title'],
            'category_id' => $data['category_id'] ?? null,
            'objective' => $data['objective'] ?? null,
            'educations' => $this->filledRows($data['educations'] ?? [], 'school'),
            'experiences' => $this->filledRows($data['experiences'] ?? [], 'company'),
        ]);
        $cv->skills()->sync($data['skills'] ?? []);

        return redirect()->route('candidate.cv.show')->with('success', 'Đã lưu CV.');
    }

    public function show(Request $request): View|RedirectResponse
    {
        $cv = $request->user()->cv;

        if (! $cv) {
            return redirect()->route('candidate.cv.edit')->with('error', 'Bạn chưa có CV, hãy tạo CV trước.');
        }

        return view('candidate.cv-show', ['cv' => $cv->load('skills', 'user')]);
    }

    /** Bỏ các khối trống (người dùng bấm "Thêm" rồi không nhập). */
    private function filledRows(array $rows, string $requiredKey): array
    {
        return array_values(array_filter($rows, fn ($row) => filled($row[$requiredKey] ?? null)));
    }
}
