@extends('layouts.app')
@section('title', $title)

@section('content')
    <section class="fm-panel fm-error">
        <h1>{{ $code }}</h1>
        <h2>{{ $title }}</h2>
        <p class="fm-meta">{{ $message }}</p>
        <div class="d-flex gap-2 justify-content-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-success"><i class="fa-solid fa-house"></i> Về trang chủ</a>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-success">Tìm việc làm</a>
        </div>
    </section>
@endsection
