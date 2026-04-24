<style>
/* ================= PURE BLACK TABLE FIX ================= */

:root {
    --card: #111111;
    --bg-dark: #0f0f0f;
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

/* TABLE GLOBAL */
table.table,
.table-modern {
    background: var(--card) !important;
    color: var(--text-main) !important;
}

/* HEADER (PURE HITAM, NO BIRU) */
.table-modern thead,
.table-modern thead th,
table thead,
table thead th {
    background: #111111 !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    font-size: 13px;
    font-weight: 600;
}

/* BODY */
.table-modern tbody,
table tbody {
    background: var(--card) !important;
}

.table-modern tbody tr,
table tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border) !important;
    transition: 0.2s;
}

/* HOVER (HALUS, BUKAN BIRU) */
.table-modern tbody tr:hover,
table tbody tr:hover {
    background: rgba(255,255,255,0.03) !important;
}

/* CELL */
.table-modern td,
table td {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-color: var(--border) !important;
}

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}

/* BADGE (JUMLAH BUKU → MASIH ADA WARNA) */
.badge {
    font-size: 12px;
    padding: 6px 10px;
}

/* BUTTON AKSI (TETAP TERLIHAT) */
.btn-light {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    transition: 0.2s;
}

.btn-light:hover {
    background: #222 !important;
    color: #fff !important;
}

/* DELETE ICON */
.text-danger {
    color: #f87171 !important;
}

/* PAGINATION */
.border-top {
    border-color: var(--border) !important;
}

/* SELECT */
.form-select {
    background: #0f0f0f !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* PAGINATION BUTTON */
.pagination .page-link {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.pagination .page-link:hover {
    background: #222 !important;
    color: #fff !important;
}

.pagination .active .page-link {
    background: #222 !important;
    border-color: var(--border) !important;
}

/* ANTI BOOTSTRAP STRIPE */
.table-striped > tbody > tr:nth-of-type(odd) {
    background: var(--card) !important;
}

/* ================= NOTIF HIJAU CLASSIC ================= */

.alert-success {
    background: #0f1f17 !important;
    color: #d1fae5 !important;
    border: 1px solid #1f7a4d !important;
}

.alert-danger {
    background: #1a0f0f !important;
    color: #fecaca !important;
    border: 1px solid #7f1d1d !important;
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th width="120" class="text-center">Jumlah Buku</th>
                <th width="140" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategoris as $index => $kategori)
            <tr>
                <td class="text-muted">
                    {{ ($kategoris->currentPage() - 1) * $kategoris->perPage() + $index + 1 }}
                </td>

                <td class="fw-semibold">
                    {{ $kategori->nama_kategori }}
                </td>

                <td class="text-muted">
                    {{ $kategori->keterangan ?? '-' }}
                </td>

                <td class="text-center">
                    <span class="badge bg-primary bg-opacity-10 text-primary">
                        {{ $kategori->bukus_count }}
                    </span>
                </td>

                <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">

                        <a href="{{ route('kategori.show',$kategori->id) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <button class="btn btn-sm btn-light border btn-delete"
                            data-url="{{ route('kategori.destroy', $kategori->id) }}">
                            <i class="bi bi-trash text-danger"></i>
                        </button>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    Data kategori buku belum tersedia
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
        {{ $kategoris->links('vendor.pagination.custom') }}
    </div>

</div>