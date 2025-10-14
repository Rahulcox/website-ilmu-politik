@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width: 800px;">
    {{-- Tombol kembali --}}
    <div class="mb-4">
        <a href="{{ route('opinions.show', $opinion) }}" class="text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Opini
        </a>
    </div>

    <h2 class="mb-4 fw-bold">Edit Opini</h2>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('opinions.update', $opinion) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul</label>
                    <input type="text" name="title" id="title" class="form-control"
                           value="{{ old('title', $opinion->title) }}" required>
                </div>

                {{-- Gambar Saat Ini --}}
                @if($opinion->cover_image)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Saat Ini:</label><br>
                        <img src="{{ $opinion->cover_image_url }}" id="current-image"
                             class="img-thumbnail mb-2" style="max-height: 200px;">
                    </div>
                @endif

                {{-- Upload Gambar Baru --}}
                <div class="mb-3">
                    <label for="cover_image" class="form-label fw-semibold">Ganti Cover Opini (Opsional)</label>
                    <input type="file" name="cover_image" id="cover_image" class="form-control"
                           accept="image/jpeg,image/jpg,image/png,image/webp">
                    <div class="form-text">Format JPG, PNG, WEBP. Max 2MB.</div>
                    <div id="image-preview" class="mt-2 d-none">
                        <img id="preview-img" class="img-thumbnail" style="max-height: 200px;">
                        <p class="small text-muted mt-1">Preview gambar baru</p>
                    </div>
                </div>

                {{-- Konten --}}
                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Isi Opini</label>
                    <textarea name="content" id="content" class="form-control" rows="5" required>{{ old('content', $opinion->content) }}</textarea>
                </div>

                {{-- Link --}}
                <div class="mb-3">
                    <label for="link" class="form-label fw-semibold">Link Website (Opsional)</label>
                    <input type="url" name="link" id="link" class="form-control"
                           placeholder="https://contoh.com" value="{{ old('link', $opinion->link) }}">
                </div>

                {{-- Tipe --}}
                <div class="mb-4">
                    <label for="type" class="form-label fw-semibold">Tipe Penulis</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="mahasiswa" {{ old('type', $opinion->type) == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="dosen" {{ old('type', $opinion->type) == 'dosen' ? 'selected' : '' }}>Dosen</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('opinions.show', $opinion) }}" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Update Opini
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Preview Gambar --}}
<script>
document.getElementById('cover_image').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const previewContainer = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const currentImage = document.getElementById('current-image');

    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewContainer.classList.remove('d-none');
            if (currentImage) currentImage.style.opacity = '0.5';
        }
        reader.readAsDataURL(file);
    } else {
        previewContainer.classList.add('d-none');
        if (currentImage) currentImage.style.opacity = '1';
    }
});
</script>
@endsection
