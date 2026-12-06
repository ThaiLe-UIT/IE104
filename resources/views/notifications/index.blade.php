@extends('layouts.dashboard')
@section('title', 'Thông báo')

@section('panel')
    <section class="fm-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="fm-page-title mb-0">Thông báo</h1>
            @if (auth()->user()->unreadNotifications()->exists())
                <form action="{{ route('notifications.read-all') }}" method="post">
                    @csrf
                    <button class="btn btn-sm btn-outline-success"><i class="fa-solid fa-check-double"></i> Đánh dấu tất cả đã đọc</button>
                </form>
            @endif
        </div>
        <div class="list-group">
            @forelse ($notifications as $notification)
                @include('partials.notification-item', ['class' => 'list-group-item list-group-item-action'])
            @empty
                <p class="text-center fm-meta py-4">Chưa có thông báo nào.</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $notifications])
    </section>
@endsection
