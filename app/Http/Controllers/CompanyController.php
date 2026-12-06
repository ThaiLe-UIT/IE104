<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $companies = Company::approved()->with('category')
            ->withCount(['jobPosts as visible_jobs_count' => fn ($q) => $q->visible()])
            ->when(trim((string) $request->input('q')), fn ($q, $keyword) => $q->where('name', 'like', "%{$keyword}%"))
            ->orderByDesc('visible_jobs_count')
            ->paginate(12)->withQueryString();

        return view('companies.index', compact('companies'));
    }

    public function show(Company $company): View
    {
        abort_unless($company->isApproved() || auth()->user()?->company?->id === $company->id, 404);

        return view('companies.show', [
            'company' => $company->load('category'),
            'jobs' => $company->jobPosts()->visible()->with('company', 'location')->latest()->get(),
        ]);
    }
}
