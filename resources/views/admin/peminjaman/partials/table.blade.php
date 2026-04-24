<style>
/* ================= DARK TABLE CONSISTENT ================= */

:root {
    --bg: #0b0f19;
    --card: #111111;
    --soft: #0f172a;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* CONTAINER */
.table-responsive {
    background: var(--card);
    border-radius: 14px;
    overflow: hidden;
}

/* TABLE */
table.table {
    background: var(--card) !important;
    color: var(--text-main) !important;
    margin: 0;
}

/* HEADER */
table thead {
    background: var(--soft) !important;
}

table thead th {
    background: var(--soft) !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    font-size: 13px;
}

/* BODY */
table tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border);
}

/* HOVER (NO BLUE) */
table tbody tr:hover {
    background: rgba(255,255,255,0.04) !important;
}

/* CELL */
table td {
    background: var(--card) !important;
    border-color: var(--border) !important;
    color: var(--text-main) !important;
}

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}

/* BADGE BASE */
.badge {
    padding: 6px 10px;
    font-size: 12px;
    border-radius: 999px;
}

/* ================= STATUS BADGE CUSTOM ================= */
.badge-warning {
    background: rgba(253, 230, 138, 0.15) !important;
    color: #fde68a !important;
}

.badge-success {
    background: rgba(134, 239, 172, 0.15) !important;
    color: #86efac !important;
}

.badge-danger {
    background: rgba(252, 165, 165, 0.15) !important;
    color: #fca5a5 !important;
}

.badge-secondary {
    background: rgba(156, 163, 175, 0.15) !important;
    color: #9ca3af !important;
}

.badge-info {
    background: rgba(125, 211, 252, 0.15) !important;
    color: #7dd3fc !important;
}

.badge-dark {
    background: rgba(75, 85, 99, 0.25) !important;
    color: #d1d5db !important;
}

/* BUTTON AKSI */
.btn-light {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.btn-light:hover {
    background: #374151 !important;
}

/* PAGINATION */
.border-top {
    border-color: var(--border) !important;
}

.form-select {
    background: var(--soft) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* REMOVE BOOTSTRAP STRIPE */
.table-striped > tbody > tr:nth-of-type(odd) {
    background: var(--card) !important;
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Kode</th>
                <th>Siswa</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th width="140">Status</th>
                <th width="100" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($peminjamans as $index => $p)

            @php
            $colors = [
                'menunggu' => 'warning',
                'disetujui' => 'success',
                'ditolak' => 'danger',
                'dibatalkan' => 'secondary',
                'dikembalikan' => 'info',
                'kadaluarsa' => 'dark'
            ];
            @endphp

            <tr>
                <td class="text-muted">
                    {{ ($peminjamans->currentPage() - 1) * $peminjamans->perPage() + $index + 1 }}
                </td>

                <td class="fw-semibold">{{ $p->kode_peminjaman }}</td>

                <td>
                    {{ $p->user->profilSiswa->dataSiswa->nama ?? $p->user->nama ?? '-' }}
                </td>

                <td class="text-muted">
                    {{ $p->tgl_pinjam->format('d M Y') }}
                </td>

                <td class="text-muted">
                    {{ $p->tgl_kembali->format('d M Y') }}
                </td>

                <td>
                    <span class="badge badge-{{ $colors[$p->status] ?? 'secondary' }}">
                        {{ ucfirst($p->status) }}
                    </span>
                </td>

                <td class="text-center">
                    <a href="{{ route('admin.peminjaman.show',$p->id) }}" class="btn btn-sm btn-light">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    Tidak ada data peminjaman buku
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
            <option value="{{ $size }}" @selected($peminjamans->perPage() == $size)>
                {{ $size }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $peminjamans->links('vendor.pagination.custom') }}
    </div>

</div>