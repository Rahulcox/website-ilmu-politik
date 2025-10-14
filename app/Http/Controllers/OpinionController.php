<?php

namespace App\Http\Controllers;

use App\Models\Opinion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OpinionController extends Controller
{
    // Tampilkan daftar opini
    public function index()
    {
        $opinions = Opinion::with('user')->latest()->paginate(6);
        return view('opinions.index', compact('opinions'));
    }

    // Tampilkan detail opini & tambahkan views
    public function show(Opinion $opinion)
{
    $opinion->increment('views');
    return view('opinions.show', compact('opinion'));
}


    // Form untuk membuat opini baru
    public function create()
    {
        return view('opinions.create');
    }

    // Simpan opini baru ke database
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'link'         => 'nullable|url|max:255',
            'content'      => 'required',
            'type'         => 'required|in:dosen,mahasiswa',
            'cover_image'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data['user_id'] = Auth::id();

        // Simpan gambar jika ada
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('opinions/covers', 'public');
        }

        // Set default views = 0
        $data['views'] = 0;

        Opinion::create($data);

        return redirect()->route('opinions.index')->with('success', 'Opini berhasil ditambahkan.');
    }

    // Form edit opini
    public function edit(Opinion $opinion)
    {
        if (Auth::id() !== $opinion->user_id) {
            abort(403);
        }

        return view('opinions.edit', compact('opinion'));
    }

    // Update opini
    public function update(Request $request, Opinion $opinion)
    {
        if (Auth::id() !== $opinion->user_id) {
            abort(403);
        }

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required',
            'type'         => 'required|in:dosen,mahasiswa',
            'link'         => 'nullable|url|max:255',
            'cover_image'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        // Ganti gambar jika ada file baru
        if ($request->hasFile('cover_image')) {
            if ($opinion->cover_image) {
                Storage::disk('public')->delete($opinion->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')->store('opinions/covers', 'public');
        }

        $opinion->update($data);

        return redirect()->route('opinions.show', $opinion)->with('success', 'Opini berhasil diperbarui.');
    }

    // Hapus opini
    public function destroy(Opinion $opinion)
    {
        if (Auth::user()->role === 'admin') {
            if ($opinion->cover_image) {
                Storage::disk('public')->delete($opinion->cover_image);
            }

            $opinion->delete();

            return redirect()->route('opinions.index')->with('success', 'Opini berhasil dihapus.');
        }

        abort(403);
    }
}
