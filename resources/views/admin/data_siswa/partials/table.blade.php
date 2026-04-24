<style>
/* ================= PURE BLACK TABLE ================= */

:root {
    --card: #111111;
    --card-2: #0d0d0d;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* CONTAINER */
.table-responsive {
    background: var(--card) !important;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--border);
}

/* TABLE */
table.table,
.table-modern {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-collapse: collapse;
}

/* HEADER (PURE BLACK) */
.table-modern thead,
table thead {
    background: #0d0d0d !important;
}

.table-modern thead th,
table thead th {
    background: #0d0d0d !important;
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

/* ROW */
.table-modern tbody tr,
table tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border) !important;
    transition: 0.2s;
}

/* HOVER (NO BLUE, JUST LIGHT BLACK) */
.table-modern tbody tr:hover,
table tbody tr:hover {
    background: #1a1a1a !important;
}

/* CELL */
.table-modern td,
table td {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-color: var(--border) !important;
}

/* MUTED */
.text-muted {
    color: var(--text-muted) !important;
}

/* BADGE (AKSI / STATUS TETAP ADA WARNA) */
.badge {
    font-size: 12px;
    padding: 6px 10px;
    border-radius: 8px;
}

/* STATUS COLORS (INI YANG KAMU MAU TETAP ADA) */
.bg-success {
    background: rgba(52, 211, 153, 0.15) !important;
    color: #34d399 !important;
}

.bg-secondary {
    background: rgba(156, 163, 175, 0.15) !important;
    color: #9ca3af !important;
}

/* PAGINATION */
.border-top {
    border-color: var(--border) !important;
}

/* SELECT (PURE BLACK) */
.form-select {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* STRIPED FIX */
.table-striped > tbody > tr:nth-of-type(odd) {
    background: var(--card) !important;
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Tahun Ajaran</th>
                <th width="120">Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $siswa)
            <tr>
                <td class="text-muted">
                    {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                </td>

                <td>{{ $siswa->nisn }}</td>

                <td class="fw-semibold">{{ $siswa->nama }}</td>

                <td>{{ $siswa->kelas }}</td>
                <td>{{ $siswa->jurusan }}</td>
                <td>{{ $siswa->tahun_angkatan }}</td>

                <td class="text-muted">{{ $siswa->tahun_ajaran }}</td>

                <td>
                    <span class="badge
                        {{ $siswa->status == 'aktif'
                            ? 'bg-success'
                            : 'bg-secondary' }}">
                        {{ ucfirst($siswa->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top">

    <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">Data per halaman</span>
        <select id="per_page" name="per_page" class="form-select form-select-sm w-auto">
            @foreach([5,10,25,50,100] as $size)
            <option value="{{ $size }}" @selected($perPage==$size)>
                {{ $size }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $data->links('vendor.pagination.custom') }}
    </div>

</div>