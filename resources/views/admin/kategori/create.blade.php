@extends('layouts.app')

@section('title', 'Tambah Kategori Buku')

@section('content')

<style>
.card {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.08);
    color: #e5e7eb;
}

.form-control {
    background: #0f0f0f !important;
    border: 1px solid rgba(255,255,255,0.08);
    color: #e5e7eb;
}

/* 🔥 BUTTON PRIMARY (SIMPAN) */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
    color: #fff;
    font-weight: 500;
    transition: all 0.25s ease;
}

/* HOVER */
.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(59,130,246,0.25);
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
}

/* 🔥 BUTTON SECONDARY (BATAL) */
.btn-secondary {
    background: #1a1a1a !important;
    border: 1px solid rgba(255,255,255,0.08) !important;
    color: #e5e7eb !important;
    transition: all 0.2s ease;
}

/* HOVER */
.btn-secondary:hover {
    background: #222 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Tambah Kategori Buku</h3>
    <p class="mb-0">Tambahkan kategori buku baru ke dalam sistem</p>
</div>

@if ($errors->any())
<div class="alert alert-danger mb-3">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-body">

        <form id="formKategori" method="POST" action="{{ route('kategori.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori"
                    class="form-control @error('nama_kategori') is-invalid @enderror"
                    value="{{ old('nama_kategori') }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>

            <div class="d-flex gap-2">
                <button id="btnSubmit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
$('#formKategori').submit(function() {
    $('#btnSubmit').prop('disabled', true).html('Menyimpan...');
});
</script>
@endpush
@endsection