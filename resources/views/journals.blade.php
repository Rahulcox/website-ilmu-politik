@extends('layouts.app')
@section('title', 'Jurnal')

@section('content')
    <div class="flex justify-center">
        <div class="w-full max-w-[900px] px-4">
            <h2 class="text-2xl font-bold mb-6 text-center">Daftar Jurnal</h2>

            <div class="space-y-8">
                {{-- Jurnal 1 --}}
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="w-[240px] h-[384px] mx-auto overflow-hidden rounded border bg-gray-100">
                        <img src="{{ asset('images/jurnal-politik-profetik.png') }}"
                             alt="Cover Jurnal Politik Profetik"
                             style="width: 240px; height: 384px; object-fit: cover; object-position: center;">
                    </div>
                    <h4 class="text-lg font-bold mt-4">
                        <a href="https://journal.uin-alauddin.ac.id/index.php/jpp" target="_blank"
                           class="inline-block text-blue-600 hover:underline">
                            Jurnal Politik Profetik
                        </a>
                    </h4>
                    <p class="text-gray-600 text-sm mt-1">
                        Jurnal yang dikelola oleh Laboratorium Ilmu Politik UIN Alauddin Makassar Program Studi Ilmu Politik UIN Alauddin Makassar. JPP adalah jurnal yang diperuntukkan bagi Peneliti Profesional di bidang Ilmu Politik
                    </p>
                </div>

                {{-- Jurnal 2 --}}
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="w-[240px] h-[384px] mx-auto overflow-hidden rounded border bg-gray-100">
                        <img src="{{ asset('images/vox-populi.jpeg') }}"
                             alt="Cover Vox Populi"
                             style="width: 240px; height: 384px; object-fit: cover; object-position: center;">
                    </div>
                    <h4 class="text-lg font-bold mt-4">
                        <a href="https://journal.uin-alauddin.ac.id/index.php/voxpopuli/index" target="_blank"
                           class="inline-block text-blue-600 hover:underline">
                            VOX POPULI
                        </a>
                    </h4>
                    <p class="text-gray-600 text-sm mt-1">
                        Jurnal ini juga dikelola oleh Laboratorium Ilmu Politik Prodi Ilmu Politik UIN Alauddin Makassar. Jurnal ini memuat hasil penelitian dari mahasiswa ataupun peneliti di bidang Ilmu Politik
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
