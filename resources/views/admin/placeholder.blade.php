@extends('layouts.admin')

@section('title', $title)
@section('page_title', $title)
@section('page_subtitle', $subtitle)

@section('content')
    <div class="yonik-card p-4 p-md-5 text-center">
        <span class="badge badge-semantik-cokelat px-3 py-2 rounded-pill mb-3">{{ $kodeFitur }}</span>
        <h2 class="h4 fw-bold mb-2">{{ $title }}</h2>
        <p class="text-muted mx-auto mb-4" style="max-width: 520px;">
            {{ $subtitle }} Halaman modul ini siap dikembangkan pada tahap berikutnya.
        </p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-yonik-dark px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
