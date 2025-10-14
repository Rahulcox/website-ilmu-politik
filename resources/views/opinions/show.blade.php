@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Tombol Kembali --}}
    <div class="mb-4">
        <a href="{{ route('opinions.index') }}" class="text-decoration-none text-primary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Opini
        </a>
    </div>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Konten Opini --}}
    <div class="card shadow-sm mb-5">
        <div class="card-body text-center">

            {{-- Judul --}}
            <h1 class="card-title display-5 fw-bold mb-4">{{ $opinion->title }}</h1>

            {{-- Gambar --}}
            @if($opinion->cover_image)
                <img src="{{ $opinion->cover_image_url }}" alt="{{ $opinion->title }}"
                     class="img-fluid rounded mb-4" style="max-width: 500px; height: auto;">
            @endif

            {{-- Isi Opini --}}
            <div class="text-start mt-4 fs-5">
                {!! nl2br(e($opinion->content)) !!}
            </div>

            {{-- Info Penulis, Tanggal, dan View --}}
            <div class="d-flex justify-content-between align-items-center mt-5 border-top pt-3 flex-wrap">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-user-circle fa-lg me-2 text-muted"></i>
                    <div>
                        <div class="fw-semibold">
                            {{ optional($opinion->user)->name ?? 'Admin Lab' }}
                        </div>
                        <small class="badge bg-{{ $opinion->type === 'dosen' ? 'primary' : 'success' }}">
                            {{ ucfirst($opinion->type) }}
                        </small>
                    </div>
                </div>
                <div class="text-muted small text-end">
                    <div><i class="fas fa-calendar-alt me-1"></i>{{ $opinion->created_at->format('d M Y') }}</div>
                    <div><i class="fas fa-eye me-1"></i>{{ $opinion->views ?? 0 }} views</div>
                </div>
            </div>

            {{-- Link Referensi - FIXED VERSION --}}
            @if($opinion->link)
                <div class="alert alert-secondary mt-4 text-start" id="reference-section">
                    <strong>Referensi:</strong><br>
                    <div class="d-flex align-items-center gap-3 mt-2 flex-wrap">
                        <div class="flex-grow-1">
                            <i class="fas fa-external-link-alt me-2 text-muted"></i>
                            <span class="text-break">{{ $opinion->link }}</span>
                        </div>
                        <button type="button" 
                                class="btn btn-sm btn-outline-primary reference-btn"
                                data-url="{{ $opinion->link }}"
                                title="Buka link di tab baru">
                            <i class="fas fa-external-link-alt me-1"></i>Buka Link
                        </button>
                    </div>
                </div>
            @endif

            {{-- Tombol Aksi --}}
            @auth
                <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">
                    @if(Auth::id() === $opinion->user_id)
                        <a href="{{ route('opinions.edit', $opinion) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit Opini
                        </a>
                    @endif

                    @if(Auth::user()->role === 'admin')
                        <form action="{{ route('opinions.destroy', $opinion) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus opini ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>Hapus Opini
                            </button>
                        </form>
                    @endif
                </div>
            @endauth
        </div>
    </div>

    {{-- Opini Lainnya --}}
    <h3 class="mb-4">Opini Lainnya</h3>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @php
            $relatedOpinions = \App\Models\Opinion::with('user')
                ->where('id', '!=', $opinion->id)
                ->latest()
                ->limit(3)
                ->get();
        @endphp

        @foreach($relatedOpinions as $related)
            <div class="col">
                <div class="card h-100 border shadow-sm">
                    @if($related->cover_image)
                        <img src="{{ $related->cover_image_url }}" class="card-img-top"
                             alt="{{ $related->title }}" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                            <i class="fas fa-image fa-2x text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('opinions.show', $related) }}" class="text-decoration-none text-dark">
                                {{ $related->title }}
                            </a>
                        </h5>
                        <p class="card-text small text-muted mb-1">
                            {{ optional($related->user)->name ?? 'Admin Lab' }}
                        </p>
                        <span class="badge bg-{{ $related->type === 'dosen' ? 'primary' : 'success' }}">
                            {{ ucfirst($related->type) }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Simple Reference Link Script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple and direct approach for reference buttons
    const referenceBtns = document.querySelectorAll('.reference-btn');
    
    referenceBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const url = this.getAttribute('data-url');
            const originalText = this.innerHTML;
            
            if (url) {
                try {
                    // Ensure URL has protocol
                    let validUrl = url;
                    if (!url.match(/^https?:\/\//)) {
                        validUrl = 'https://' + url;
                    }
                    
                    // Open link
                    const success = window.open(validUrl, '_blank', 'noopener,noreferrer');
                    
                    if (success) {
                        // Visual feedback
                        this.innerHTML = '<i class="fas fa-check me-1"></i>Link Dibuka';
                        this.classList.add('btn-success');
                        this.classList.remove('btn-outline-primary');
                        
                        // Reset after 2 seconds
                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.classList.remove('btn-success');
                            this.classList.add('btn-outline-primary');
                        }, 2000);
                    } else {
                        // Popup blocked
                        this.innerHTML = '<i class="fas fa-exclamation me-1"></i>Popup Diblokir';
                        this.classList.add('btn-warning');
                        this.classList.remove('btn-outline-primary');
                        
                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.classList.remove('btn-warning');
                            this.classList.add('btn-outline-primary');
                        }, 3000);
                    }
                } catch (error) {
                    console.error('URL Error:', error);
                    this.innerHTML = '<i class="fas fa-times me-1"></i>Error';
                    this.classList.add('btn-danger');
                    this.classList.remove('btn-outline-primary');
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.classList.remove('btn-danger');
                        this.classList.add('btn-outline-primary');
                    }, 3000);
                }
            }
        });
    });
});
</script>
@endsection