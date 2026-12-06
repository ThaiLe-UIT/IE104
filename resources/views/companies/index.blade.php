@extends('layouts.app')
@section('title', 'Công ty')

@section('content')
    <h1 class="fm-page-title"><i class="fa-solid fa-building"></i> Công ty đang tuyển dụng</h1>

    <form class="fm-panel" action="{{ route('companies.index') }}" method="get">
        <div class="row g-2">
            <div class="col-md-10">
                <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="Tên công ty..." aria-label="Tên công ty">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-success" type="submit">Tìm kiếm</button>
            </div>
        </div>
    </form>

    <section class="cpn-container fm-panel">
        <div class="grid">
            @forelse ($companies as $company)
                @include('partials.company-card')
            @empty
                <p>Không tìm thấy công ty phù hợp.</p>
            @endforelse
        </div>
    </section>

    @include('partials.pagination', ['paginator' => $companies])
@endsection
