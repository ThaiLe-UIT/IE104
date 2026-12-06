@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-3">
            @includeIf('partials.sidebar-'.auth()->user()->role->value)
        </div>
        <div class="col-lg-9">
            @yield('panel')
        </div>
    </div>
@endsection
