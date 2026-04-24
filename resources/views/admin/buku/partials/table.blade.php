<style>
/* ================= PURE DARK (NO BLUE AT ALL) ================= */

:root {
    --bg: #0b0f19;
    --card: #111111;
    --header: #161616;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* WRAPPER */
.table-responsive {
    background: var(--card) !important;
    border-radius: 14px;
    overflow: hidden;
}

/* TABLE */
.table-modern {
    background: var(--card) !important;
    color: var(--text-main) !important;
    margin: 0;
}

/* HEADER */
.table-modern thead {
    background: var(--header) !important;
}

.table-modern thead th {
    background: var(--header) !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    font-size: 13px;
    font-weight: 600;
}

/* BODY */
.table-modern tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border);
    transition: 0.2s;
}

/* HOVER (NO BLUE, PURE DARK) */
.table-modern tbody tr:hover {
    background: rgba(255,255,255,0.04) !important;
}

/* CELL */
.table-modern td {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-color: var(--border) !important;
}

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}

/* BADGE STOK (NO WHITE, NO BLUE) */
.badge.bg-light {
    background: #1f2937 !important;
    color: #e5e7eb !important;
    border: 1px solid var(--border);
}

/* BUTTON AKSI (NEUTRAL DARK) */
.btn-light {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: #e5e7eb !important;
}

.btn-light:hover {
    background: #2a2a2a !important;
    color: #ffffff !important;
}

/* PAGINATION */
.border-top {
    border-color: var(--border) !important;
}

.form-select {
    background: #161616 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* ================= NOTIF HIJAU CLASSIC ================= */

/* SUCCESS (clean & elegant) */
.alert-success {
    background: #0f1f17 !important;
    color: #d1fae5 !important;
    border: 1px solid #1f7a4d !important;
}

/* ERROR tetap netral merah */
.alert-danger {
    background: #1a0f0f !important;
    color: #fecaca !important;
    border: 1px solid #7f1d1d !important;
}

/* FORCE REMOVE BOOTSTRAP COLORS */
.table,
table,
thead,
tbody,
tr,
td,
th {
    background-color: transparent !important;
}
</style>

@if(session('error'))
<div class="alert alert-danger mb-3">
    {{ session('error') }}
</div>
@endif

@if(session('success'))
<div class="alert alert-success mb-3">
    {{ session('success') }}
</div>
@endif

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="60">No</th>
                <th width="80">Gambar</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th width="80">Stok</th>
                <th width="140">Denda / Hari</th>
                <th width="140" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bukus as $index => $buku)
            <tr>
                <td class="text-muted">
                    {{ ($bukus->currentPage() - 1) * $bukus->perPage() + $index + 1 }}
                </td>

                <td>
                    <img src="{{ asset('storage/'.$buku->gambar) }}" class="rounded" width="50" height="50"
                        style="object-fit: cover;">
                </td>

                <td class="fw-semibold">
                    <div>{{ $buku->judul }}</div>
                    <small class="text-muted">{{ $buku->kode_buku }}</small>
                </td>

                <td class="text-muted">
                    {{ $buku->penulis }}
                    <div class="small text-muted">{{ $buku->penerbit }} ({{ $buku->tahun_terbit }})</div>
                </td>

                <td class="text-muted">
                    {{ $buku->kategoris->nama_kategori ?? '-' }}
                </td>

                <td>
                    <span class="badge bg-light">
                        {{ $buku->stok }}
                    </span>
                </td>

                <td class="fw-medium">
                    Rp {{ number_format($buku->denda_per_hari, 0, ',', '.') }}
                </td>

                <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">

                        <a href="{{ route('buku.show',$buku->id) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('buku.edit',$buku->id) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('buku.destroy',$buku->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-light border">
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    Data buku belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top">

    <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">Data per halaman</span>
        <select id="per_page" class="form-select form-select-sm w-auto">
            @foreach([5,10,25,50,100] as $size)
            <option value="{{ $size }}" @selected($perPage==$size)>
                {{ $size }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $bukus->links('vendor.pagination.custom') }}
    </div>

</div>