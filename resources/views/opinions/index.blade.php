@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 py-4 sm:py-6 lg:py-8">
    <div class="max-w-full mx-auto px-2 sm:px-4 lg:px-6">
        {{-- Header --}}
        <div class="text-center mb-6 lg:mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                <i class="fas fa-comments text-blue-600 text-2xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-3">Daftar Opini</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Baca dan bagikan pemikiran dari dosen dan mahasiswa
            </p>
            @auth
                <div class="mt-8">
                    <a href="{{ route('opinions.create') }}" 
                       class="inline-flex items-center bg-blue-600 text-black px-8 py-4 rounded-xl hover:bg-blue-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl font-semibold text-lg">
                        <i class="fas fa-plus mr-3"></i>
                        Tulis Opini Baru
                    </a>
                </div>
            @endauth
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-8 max-w-2xl mx-auto">
                <div class="p-4 bg-green-50 text-green-800 rounded-xl border border-green-200 shadow-sm">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-green-600"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

       {{-- Daftar Opini --}}
@forelse ($opinions as $opinion)
    <div class="d-flex border-bottom py-3">
        <!-- Gambar yang bisa diklik -->
        <div class="flex-shrink-0 me-3">
            <a href="{{ route('opinions.show', $opinion) }}" class="d-block">
                <img src="{{ $opinion->cover_image_url }}" 
                     alt="{{ $opinion->title }}" 
                     class="img-fluid rounded hover:opacity-90 transition-opacity duration-200" 
                     style="width: 200px; height: 270px; object-fit: cover; cursor: pointer;">
            </a>
        </div>
        <!-- Konten -->
        <div class="flex-grow-1">
            <small class="text-danger fw-semibold text-uppercase d-block mb-1">Opini</small>
            <h5 class="mb-1">
                <a href="{{ route('opinions.show', $opinion) }}" class="text-dark text-decoration-none hover:text-blue-600 transition-colors duration-200">
                    {{ $opinion->title }}
                </a>
            </h5>
            <p class="text-muted small mb-1">
                {{ Str::limit(strip_tags($opinion->content), 120) }}
            </p>
            <small class="text-secondary">
                Oleh: {{ $opinion->user->name ?? 'Admin Lab' }} • {{ $opinion->created_at->diffForHumans() }}
            </small>

            <small class="text-muted d-block">
                 <i class="fas fa-eye me-1"></i>{{ $opinion->views ?? 0 }} kali dilihat
            </small>
        </div>
    </div>
@empty
    <div class="text-center py-10 bg-white rounded-xl shadow-md border border-gray-100">
        <p class="text-gray-600 text-lg">Belum ada opini.</p>
    </div>
@endforelse

        {{-- Pagination --}}
        @if($opinions->hasPages())
            <div class="mt-16 flex justify-center">
                <div class="bg-white rounded-xl shadow-lg p-4 border border-gray-100">
                    {{ $opinions->links() }}
                </div>
            </div>
        @endif

        {{-- Statistik --}}
        <div class="mt-8 lg:mt-12 bg-white rounded-2xl shadow-lg p-4 sm:p-6 lg:p-8 border border-gray-100 mx-2 sm:mx-4 lg:mx-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="space-y-2">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full">
                        <i class="fas fa-comments text-blue-600"></i>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">{{ $opinions->total() ?? 0 }}</p>
                    <p class="text-gray-600 font-medium">Total Opini</p>
                </div>
                <div class="space-y-2">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-emerald-100 rounded-full">
                        <i class="fas fa-user-graduate text-emerald-600"></i>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">{{ $opinions->where('type', 'mahasiswa')->count() ?? 0 }}</p>
                    <p class="text-gray-600 font-medium">Opini Mahasiswa</p>
                </div>
                <div class="space-y-2">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-purple-100 rounded-full">
                        <i class="fas fa-user-tie text-purple-600"></i>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">{{ $opinions->where('type', 'dosen')->count() ?? 0 }}</p>
                    <p class="text-gray-600 font-medium">Opini Dosen</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
