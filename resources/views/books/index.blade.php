@extends('layouts.app')

@section('content')
<style>
    .book-card {
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    }
    
    .book-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px 0 rgba(31, 38, 135, 0.3);
    }
    
    .book-cover {
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }
    
    .book-cover::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(74, 144, 226, 0.1), rgba(80, 200, 120, 0.1));
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }
    
    .book-card:hover .book-cover::before {
        opacity: 1;
    }
    
    .header-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .add-book-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 4px 15px 0 rgba(31, 38, 135, 0.4);
        transition: all 0.3s ease;
    }
    
    .add-book-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px 0 rgba(31, 38, 135, 0.6);
    }
    
    .pdf-btn {
        background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .pdf-btn:hover {
        transform: scale(1.05);
        color: white;
    }
    
    .admin-controls {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .book-card:hover .admin-controls {
        opacity: 1;
    }
    
    .book-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        padding: 2rem 0;
    }
    
    @media (max-width: 768px) {
        .book-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }
    }
    
    .fade-in {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }
    
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .stagger-animation:nth-child(1) { animation-delay: 0.1s; }
    .stagger-animation:nth-child(2) { animation-delay: 0.2s; }
    .stagger-animation:nth-child(3) { animation-delay: 0.3s; }
    .stagger-animation:nth-child(4) { animation-delay: 0.4s; }
    .stagger-animation:nth-child(5) { animation-delay: 0.5s; }
    .stagger-animation:nth-child(6) { animation-delay: 0.6s; }
    
    .page-background {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        position: relative;
    }
    
    .page-background::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 25% 25%, rgba(74, 144, 226, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 75% 75%, rgba(80, 200, 120, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }
    
    /* Loading spinner for delete button */
    .btn-loading {
        position: relative;
        pointer-events: none;
    }
    
    .btn-loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<div class="page-background">
    <div class="container py-5">
        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold header-gradient mb-4">
                📚 Perpustakaan Digital
            </h1>
            <p class="lead text-muted">Jelajahi koleksi buku digital kami</p>
            
            {{-- Tombol Tambah Buku (Hanya Admin) --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <div class="mt-4">
                        <a href="{{ route('books.create') }}" class="btn btn-lg add-book-btn text-white px-4 py-2 rounded-pill">
                            <i class="fas fa-plus me-2"></i>Tambah Buku Baru
                        </a>
                    </div>
                @endif
            @endauth
        </div>

        {{-- Daftar Buku --}}
        <div class="book-grid">
            @forelse ($books as $index => $book)
                <div class="fade-in stagger-animation">
                    <div class="card book-card h-100 rounded-4 border-0">
                        <div class="card-body p-4">
                            <!-- Book Cover -->
                            <div class="book-cover mb-4 text-center">
                                @if ($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                        alt="Sampul {{ $book->title }}" 
                                        class="img-fluid rounded-3 shadow-sm" 
                                        style="height: 280px; width: auto; object-fit: cover;">
                                @else
                                    <div class="bg-gradient d-flex align-items-center justify-content-center rounded-3 shadow-sm" 
                                         style="height: 280px; background: linear-gradient(135deg, #e3e3e3 0%, #f0f0f0 100%);">
                                        <div class="text-center">
                                            <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                            <p class="text-muted mb-0">Tidak ada sampul</p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Book Info -->
                            <div class="book-info">
                                <h5 class="card-title fw-bold mb-3 text-dark">{{ $book->title }}</h5>
                                
                                <div class="book-meta mb-3">
                                    <p class="mb-1 text-muted">
                                        <i class="fas fa-user me-2 text-primary"></i>
                                        <strong>Penulis:</strong> {{ $book->author }}
                                    </p>
                                    <p class="mb-1 text-muted">
                                        <i class="fas fa-building me-2 text-success"></i>
                                        <strong>Penerbit:</strong> {{ $book->publisher ?? 'Tidak diketahui' }}
                                    </p>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-calendar me-2 text-warning"></i>
                                        <strong>Tahun:</strong> {{ $book->year ?? 'Tidak diketahui' }}
                                    </p>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-calendar me-2 text-warning"></i>
                                        <strong>ISBN:</strong> {{ $book->ISBN ?? 'Tidak diketahui' }}
                                    </p>
                                </div>

                                <p class="card-text text-muted mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                                    {{ Str::limit($book->description, 120, '...') }}
                                </p>

                                <!-- Action Buttons -->
                                <div class="d-flex flex-column gap-2">
                                    @if ($book->file_pdf)
                                        <a href="{{ asset('storage/' . $book->file_pdf) }}" 
                                           target="_blank" 
                                           class="btn pdf-btn rounded-pill">
                                            <i class="fas fa-file-pdf me-2"></i>Baca PDF
                                        </a>
                                    @endif

                                    {{-- Tombol Admin --}}
                                    @auth
                                        @if(auth()->user()->role === 'admin')
                                            <div class="admin-controls mt-2">
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('books.edit', $book) }}" 
                                                       class="btn btn-outline-warning btn-sm rounded-pill flex-fill">
                                                        <i class="fas fa-edit me-1"></i>Edit
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm rounded-pill flex-fill delete-book-btn"
                                                            data-book-id="{{ $book->id }}" 
                                                            data-book-title="{{ $book->title }}">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-book-open fa-4x text-muted"></i>
                        </div>
                        <h4 class="text-muted mb-3">Belum Ada Buku</h4>
                        <p class="text-muted">Koleksi buku masih kosong. Silakan tambahkan buku pertama Anda.</p>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('books.create') }}" class="btn add-book-btn text-white rounded-pill px-4 py-2 mt-3">
                                    <i class="fas fa-plus me-2"></i>Tambah Buku Pertama
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($books->hasPages())
            <div class="d-flex justify-content-center mt-5">
                <nav aria-label="Book pagination">
                    {{ $books->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        @endif
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteBookForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- SweetAlert2 for better confirmation dialog -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for fade-in animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all fade-in elements
    document.querySelectorAll('.fade-in').forEach(el => {
        el.style.animationPlayState = 'paused';
        observer.observe(el);
    });

    // Delete book functionality
    document.querySelectorAll('.delete-book-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const bookId = this.getAttribute('data-book-id');
            const bookTitle = this.getAttribute('data-book-title');
            
            Swal.fire({
                title: 'Hapus Buku?',
                text: `Yakin ingin menghapus buku "${bookTitle}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    this.classList.add('btn-loading');
                    this.innerHTML = '';
                    this.disabled = true;
                    
                    // Set form action and submit
                    const form = document.getElementById('deleteBookForm');
                    form.action = `/books/${bookId}`;
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection