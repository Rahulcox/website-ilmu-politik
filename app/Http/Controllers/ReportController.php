<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->get();
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'nullable|digits:4',
            'file_pdf' => 'nullable|mimes:pdf',
        ]);

        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('uploads/reports', 'public');
        }

        Report::create($data);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil ditambahkan.');
    }
}
