@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Laporan Penelitian</h2>

    @if($reports->count())
        <div class="row">
            @foreach($reports as $report)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $report->title }}</h5>
                            <p class="card-text">{{ Str::limit($report->description, 120) }}</p>
                            @if($report->file_path)
                                <a href="{{ asset('storage/' . $report->file_path) }}" target="_blank" class="btn btn-sm btn-primary">
                                    Lihat Laporan
                                </a>
                            @else
                                <span class="text-muted">File belum tersedia</span>
                            @endif
                        </div>
                        <div class="card-footer text-muted small">
                            Diupload pada: {{ $report->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>Tidak ada laporan penelitian yang tersedia.</p>
    @endif
</div>
@endsection
