@extends('layouts.app')
@section('content')
<div style="max-width:700px;margin:0 auto;display:flex;flex-direction:column;gap:20px;">

    <a href="{{ route('admin.kriteria.index') }}"
        style="display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:#7c3aed;text-decoration:none;width:fit-content;transition:color .15s;"
        onmouseover="this.style.color='#5b21b6'" onmouseout="this.style.color='#7c3aed'">
        <i data-lucide="arrow-left" style="width:15px;height:15px;"></i> Kembali ke Kriteria
    </a>

    {{-- Pesan sukses --}}
    @if(session('success'))
    <div class="alert-success" style="display:flex;align-items:center;gap:8px;">
        <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- Pesan error --}}
    @if($errors->any())
    <div class="alert-error" style="display:flex;align-items:flex-start;gap:8px;">
        <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:1px;"></i>
        <div>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Form Upload --}}
    <div class="card" style="padding:28px 32px;">
        <div style="margin-bottom:22px;padding-bottom:16px;border-bottom:1px solid #f3f0ff;">
            <h3 style="font-size:17px;font-weight:800;color:#2e1065;margin:0 0 4px;">
                Import Kriteria &amp; Rubrik dari Excel
            </h3>
            <p style="font-size:12px;color:#94a3b8;margin:0;">
                Unggah file Excel untuk mengisi kriteria, sub-kriteria, dan rubrik penilaian secara massal ke semester aktif.
            </p>
        </div>

        <form action="{{ route('admin.kriteria.import_post') }}" enctype="multipart/form-data" method="POST"
              style="display:flex;flex-direction:column;gap:16px;">
            @csrf
            <div>
                <label class="form-label">File Excel <span style="color:#ef4444;">*</span></label>
                <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls,.csv">
                <p style="font-size:11px;color:#94a3b8;margin:4px 0 0;">Format: .xlsx, .xls, atau .csv. Maks 5 MB.</p>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;margin-top:4px;display:flex;align-items:center;justify-content:center;gap:6px;">
                <i data-lucide="upload" style="width:15px;height:15px;"></i> Import Sekarang
            </button>
        </form>
    </div>

    {{-- Panduan Format --}}
    <div class="card" style="padding:24px 32px;">
        <div style="margin-bottom:14px;display:flex;align-items:center;gap:8px;">
            <i data-lucide="file-spreadsheet" style="width:17px;height:17px;color:#7c3aed;"></i>
            <h4 style="font-size:14px;font-weight:700;color:#2e1065;margin:0;">Panduan Format File Excel</h4>
        </div>
        <a href="/template_import_kriteria.xlsx" class="btn-primary" style="width:100%;margin-top:4px;display:flex;align-items:center;justify-content:center;gap:6px;">
            <i data-lucide="download" style="width:15px;height:15px;"></i> Download Template
        </a>
       
    </div>
</div>
@endsection
