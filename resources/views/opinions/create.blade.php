@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-xl font-bold mb-4">Tulis Opini Baru</h1>

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded border border-red-400">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form dengan border lebih gelap --}}
    <div class="border border-gray-600 shadow-lg rounded-lg p-6 bg-white">
        <form action="{{ route('opinions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="title" class="block font-semibold mb-2">Judul</label>
                <input type="text" name="title" id="title" class="w-full border border-gray-400 rounded px-3 py-2"
                       required value="{{ old('title') }}">
            </div>

            <div class="mb-4">
                <label for="cover_image" class="block font-semibold mb-2">
                    <i class="fas fa-image me-2 text-success"></i>Cover Opini
                </label>
                <div class="file-input-wrapper">
                    <input type="file" name="cover_image" id="cover_image" 
                           accept="image/jpeg,image/jpg,image/png,image/webp"
                           class="w-full border border-gray-400 rounded px-3 py-2">
                    <div class="file-input-display mt-2" id="cover-display">
                        <div id="image-preview" class="hidden">
                            <img id="preview-img" src="" alt="Preview" class="max-w-full h-48 object-cover rounded border">
                            <p class="text-sm text-gray-600 mt-1">Preview gambar cover</p>
                        </div>
                    </div>
                </div>
                <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG, WEBP (Max: 2MB)</p>
            </div>
            
            <div class="mb-4">
                <label for="content" class="block font-semibold mb-2">Isi Opini</label>
                <textarea name="content" id="content" rows="5"
                          class="w-full border border-gray-400 rounded px-3 py-2" required>{{ old('content') }}</textarea>
            </div>

            {{-- Link Website --}}
            <div class="mb-4">
                <label for="link" class="block font-semibold mb-1 text-gray-700">Link Website (Opsional)</label>
                <input type="url" name="link" id="link"
                       class="w-full border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-600"
                       placeholder="https://contoh.com" value="{{ old('link') }}">
            </div>

            <div class="mb-4">
                <label for="type" class="block font-semibold mb-2">Tipe Penulis</label>
                <select name="type" id="type" class="w-full border border-gray-400 rounded px-3 py-2" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="mahasiswa" {{ old('type') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="dosen" {{ old('type') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                </select>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700 transition">
                    Simpan Opini
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Preview gambar saat dipilih
document.getElementById('cover_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('hidden');
    }
});
</script>
@endsection