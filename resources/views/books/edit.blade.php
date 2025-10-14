@extends('layouts.app')

@section('content')
<style>
    .form-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        border-radius: 20px;
    }
    
    .header-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .submit-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 4px 15px 0 rgba(31, 38, 135, 0.4);
        transition: all 0.3s ease;
    }
    
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px 0 rgba(31, 38, 135, 0.6);
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .page-background {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        position: relative;
    }
    
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        cursor: pointer;
        width: 100%;
    }
    
    .file-input-wrapper input[type=file] {
        position: absolute;
        left: -9999px;
    }
    
    .file-input-display {
    border: 2px dashed #667eea;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
    background: rgba(102, 126, 234, 0.05);
    min-height: 120px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
    
    .file-input-display:hover {
        border-color: #764ba2;
        background: rgba(102, 126, 234, 0.1);
    }
    
    .file-selected {
        border-color: #28a745;
        background: rgba(40, 167, 69, 0.1);
    }
    
    .current-file {
    border: 2px solid #28a745;
    background: rgba(40, 167, 69, 0.1);
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
    min-height: 120px;
    display: flex;
    align-items: center;
}
    
    .current-file img {
        max-width: 100px;
        max-height: 100px;
        object-fit: cover;
        border-radius: 8px;
    }
</style>

<div class="page-background">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bold header-gradient mb-3">
                        ✏️ Edit Buku
                    </h1>
                    <p class="lead text-muted">Perbarui informasi buku di perpustakaan digital</p>
                </div>

                <!-- Form -->
                <div class="form-container p-4 p-md-5">
                    {{-- Error Validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <h6 class="alert-heading mb-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>Terdapat kesalahan:
                            </h6>
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Informasi Dasar -->
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label for="title" class="form-label fw-semibold">
                                    <i class="fas fa-book me-2 text-primary"></i>Judul Buku <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="title" id="title" 
                                       class="form-control form-control-lg" 
                                       value="{{ old('title', $book->title) }}" 
                                       placeholder="Masukkan judul buku..." required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="author" class="form-label fw-semibold">
                                    <i class="fas fa-user-edit me-2 text-success"></i>Penulis <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="author" id="author" 
                                       class="form-control" 
                                       value="{{ old('author', $book->author) }}" 
                                       placeholder="Nama penulis..." required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="publisher" class="form-label fw-semibold">
                                    <i class="fas fa-building me-2 text-warning"></i>Penerbit
                                </label>
                                <input type="text" name="publisher" id="publisher" 
                                       class="form-control" 
                                       value="{{ old('publisher', $book->publisher) }}" 
                                       placeholder="Nama penerbit...">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="year" class="form-label fw-semibold">
                                    <i class="fas fa-calendar me-2 text-info"></i>Tahun Terbit
                                </label>
                                <input type="number" name="year" id="year" 
                                       class="form-control" 
                                       value="{{ old('year', $book->year) }}" 
                                       placeholder="2024" 
                                       min="1900" max="{{ date('Y') + 1 }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="ISBN" class="form-label fw-semibold">
                                    <i class="fas fa-barcode me-2 text-secondary"></i>ISBN
                                </label>
                                <input type="text" name="ISBN" id="ISBN" 
                                       class="form-control" 
                                       value="{{ old('ISBN', $book->ISBN) }}" 
                                       placeholder="978-xxx-xxx-xxx-x">
                            </div>

                            <div class="col-12 mb-4">
                                <label for="description" class="form-label fw-semibold">
                                    <i class="fas fa-align-left me-2 text-primary"></i>Deskripsi Buku
                                </label>
                                <textarea name="description" id="description" rows="5" 
                                          class="form-control" 
                                          placeholder="Tuliskan deskripsi atau sinopsis buku...">{{ old('description', $book->description) }}</textarea>
                                <div class="form-text">Maksimal 1000 karakter</div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- File Upload Section -->
                        <h5 class="mb-4">
                            <i class="fas fa-cloud-upload-alt me-2 text-primary"></i>Update File
                        </h5>

                        <div class="row">
                            <!-- Cover Image Upload -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-image me-2 text-success"></i>Cover Buku
                                </label>
                                
                                @if($book->cover_image)
                                    <div class="current-file">
                                        <div class="row align-items-center w-100">
                                            <div class="col-4">
                                                <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                                    alt="Current Cover" 
                                                    class="img-fluid rounded"
                                                    style="max-height: 80px; object-fit: cover;">
                                            </div>
                                            <div class="col-8">
                                                <p class="mb-1 fw-semibold text-success">
                                                    <i class="fas fa-check-circle me-1"></i>Cover saat ini
                                                </p>
                                                <small class="text-muted text-truncate d-block" title="{{ basename($book->cover_image) }}">
                                                    {{ basename($book->cover_image) }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="file-input-wrapper">
                                    <input type="file" name="cover_image" id="cover_image" 
                                           accept="image/jpeg,image/jpg,image/png,image/webp">
                                    <div class="file-input-display" id="cover-display">
                                        <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                        <p class="mb-1 text-muted">Klik untuk ganti cover</p>
                                        <small class="text-muted">JPG, PNG, WEBP (Max: 2MB)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- PDF File Upload -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-file-pdf me-2 text-danger"></i>File PDF Buku
                                </label>
                                
                                @if($book->file_pdf)
                                    <div class="current-file">
                                        <div class="row align-items-center w-100">
                                            <div class="col-3 text-center">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <div class="col-9">
                                                <p class="mb-1 fw-semibold text-success">
                                                    <i class="fas fa-check-circle me-1"></i>PDF saat ini
                                                </p>
                                                <small class="text-muted text-truncate d-block" title="{{ basename($book->file_pdf) }}">
                                                    {{ basename($book->file_pdf) }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="file-input-wrapper">
                                    <input type="file" name="file_pdf" id="file_pdf" accept="application/pdf">
                                    <div class="file-input-display" id="pdf-display">
                                        <i class="fas fa-file-pdf fa-2x text-danger mb-2"></i>
                                        <p class="mb-1 text-muted">Klik untuk ganti PDF</p>
                                        <small class="text-muted">Format PDF (Max: 10MB)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="{{ route('books.index') }}" class="btn btn-light btn-lg px-4">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            
                            <button type="submit" class="submit-btn btn btn-lg text-white px-5">
                                <i class="fas fa-save me-2"></i>Update Buku
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // File input handling for cover image
    const coverInput = document.getElementById('cover_image');
    const coverDisplay = document.getElementById('cover-display');
    
    coverInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            coverDisplay.classList.add('file-selected');
            coverDisplay.innerHTML = `
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <p class="mb-1 text-success fw-semibold">Cover baru terpilih</p>
                <small class="text-muted text-truncate d-block" title="${file.name}">${file.name}</small>
            `;
        }
    });
    
    // File input handling for PDF
    const pdfInput = document.getElementById('file_pdf');
    const pdfDisplay = document.getElementById('pdf-display');
    
    pdfInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            pdfDisplay.classList.add('file-selected');
            pdfDisplay.innerHTML = `
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <p class="mb-1 text-success fw-semibold">PDF baru terpilih</p>
                <small class="text-muted text-truncate d-block" title="${file.name}">${file.name}</small>
            `;
        }
    });
    
    // Make file input areas clickable
    coverDisplay.addEventListener('click', () => coverInput.click());
    pdfDisplay.addEventListener('click', () => pdfInput.click());
});
</script>
@endsection