@extends('layouts.dashboard')
@section('title', 'CV - '.$cv->user->name)

@section('panel')
    <div class="d-flex justify-content-end gap-2 mb-3 no-print">
        <a href="{{ route('candidate.cv.edit') }}" class="btn btn-outline-success"><i class="fa-solid fa-pen"></i> Chỉnh sửa</a>
        <button type="button" class="btn btn-success fm-print"><i class="fa-solid fa-print"></i> In / Lưu PDF</button>
    </div>

    @include('partials.cv')
@endsection
