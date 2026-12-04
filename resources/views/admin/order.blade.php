@section('title', 'Kelola Pesanan')
<x-admin.layout>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Pesanan</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
        <div id="liveToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive"
            aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-semibold" id="toastMessage">Berhasil.</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    @php
        $allStatuses = ['all', 'pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];

        $tabMeta = [
            'all'        => ['label' => 'Semua',       'icon' => 'bi-list-ul',          'color' => 'secondary'],
            'pending'    => ['label' => 'Pending',      'icon' => 'bi-hourglass-split',  'color' => 'warning'],
            'paid'       => ['label' => 'Paid',         'icon' => 'bi-credit-card-2-front','color'=> 'info'],
            'processing' => ['label' => 'Processing',   'icon' => 'bi-gear-wide-connected','color'=> 'primary'],
            'shipped'    => ['label' => 'Shipped',      'icon' => 'bi-truck',            'color' => 'secondary'],
            'delivered'  => ['label' => 'Delivered',    'icon' => 'bi-check2-circle',    'color' => 'success'],
            'cancelled'  => ['label' => 'Cancelled',    'icon' => 'bi-x-circle',         'color' => 'danger'],
        ];

        $counts = [
            'all'        => $statusCounts->sum(),
            'pending'    => $statusCounts['pending']    ?? 0,
            'paid'       => $statusCounts['paid']       ?? 0,
            'processing' => $statusCounts['processing'] ?? 0,
            'shipped'    => $statusCounts['shipped']    ?? 0,
            'delivered'  => $statusCounts['delivered']  ?? 0,
            'cancelled'  => $statusCounts['cancelled']  ?? 0,
        ];

        $activeTab = request('status', 'all');
    @endphp

    <div class="card shadow-sm mb-4">
        <div class="card-body pb-0 pt-3 px-3">
            <ul class="nav nav-tabs border-0" id="statusTabs" role="tablist">
                @foreach ($allStatuses as $s)
                    @php $meta = $tabMeta[$s]; @endphp
                    <li class="nav-item" role="presentation">
                        <a class="nav-link d-flex align-items-center gap-1 px-3 py-2 {{ $activeTab === $s ? 'active fw-semibold' : '' }}"
                           href="{{ url('/admin/transaction') . ($s !== 'all' ? '?status=' . $s : '') }}"
                           role="tab">
                            <i class="bi {{ $meta['icon'] }} text-{{ $meta['color'] }}"></i>
                            {{ $meta['label'] }}
                            <span class="badge rounded-pill ms-1
                                @if($s === 'all') bg-secondary
                                @elseif($s === 'pending') bg-warning text-dark
                                @elseif($s === 'paid') bg-info text-dark
                                @elseif($s === 'processing') bg-primary
                                @elseif($s === 'shipped') bg-secondary
                                @elseif($s === 'delivered') bg-success
                                @else bg-danger
                                @endif">
                                {{ $counts[$s] }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

        <div class="card-body p-0">
            <table id="orderTable" class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kurir</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trx)
                        @php
                            $badgeMap = [
                                'pending'    => 'warning',
                                'paid'       => 'info',
                                'processing' => 'primary',
                                'shipped'    => 'secondary',
                                'delivered'  => 'success',
                                'cancelled'  => 'danger',
                            ];
                            $badge = $badgeMap[$trx['status']] ?? 'secondary';
                        @endphp
                        <tr>
                            <td><code>{{ $trx['kode_transaksi'] }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $trx['username'] ?? '—' }}</div>
                                <small class="text-muted">{{ $trx['email'] ?? '' }}</small>
                            </td>
                            <td>
                                <div>{{ $trx['kurir'] }}</div>
                                <small class="text-muted">{{ $trx['layanan_kurir'] }}</small>
                            </td>
                            <td>Rp{{ number_format($trx['total_harga'], 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $badge }} status-badge" id="status-badge-{{ $trx['id'] }}">
                                    {{ ucfirst($trx['status']) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($trx['created_at'])->format('d M Y') }}</td>
                            <td class="text-center">
                                {{-- DETAIL --}}
                                <button type="button" class="btn btn-sm btn-info text-white"
                                    data-bs-toggle="modal" data-bs-target="#modalDetail"
                                    data-id="{{ $trx['id'] }}"
                                    data-kode="{{ $trx['kode_transaksi'] }}"
                                    data-nama="{{ $trx['username'] ?? '' }}"
                                    data-email="{{ $trx['email'] ?? '' }}"
                                    data-telepon="{{ $trx['nomor_telepon'] ?? '' }}"
                                    data-alamat="{{ $trx['alamat_pengiriman'] }}"
                                    data-kelurahan="{{ $trx['kelurahan_pengiriman'] }}"
                                    data-kecamatan="{{ $trx['kecamatan_pengiriman'] }}"
                                    data-kabupaten="{{ $trx['kabupaten_pengiriman'] }}"
                                    data-provinsi="{{ $trx['provinsi_pengiriman'] }}"
                                    data-kodepos="{{ $trx['kode_pos_pengiriman'] }}"
                                    data-kurir="{{ $trx['kurir'] }}"
                                    data-layanan="{{ $trx['layanan_kurir'] }}"
                                    data-ongkir="{{ number_format($trx['biaya_ongkir'], 0, ',', '.') }}"
                                    data-subtotal="{{ number_format($trx['jumlah_harga'], 0, ',', '.') }}"
                                    data-total="{{ number_format($trx['total_harga'], 0, ',', '.') }}"
                                    data-status="{{ $trx['status'] }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($trx['created_at'])->format('d M Y H:i') }}"
                                    data-items="{{ json_encode($trx['items'] ?? []) }}">
                                    <i class="bi bi-eye"></i> Detail
                                </button>

                                {{-- STATUS --}}
                                <button type="button" class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal" data-bs-target="#modalStatus"
                                    data-id="{{ $trx['id'] }}"
                                    data-kode="{{ $trx['kode_transaksi'] }}"
                                    data-status="{{ $trx['status'] }}">
                                    <i class="bi bi-pencil-square"></i> Status
                                </button>

                                {{-- HAPUS --}}
                                <button type="button" class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#modalHapus"
                                    data-id="{{ $trx['id'] }}"
                                    data-kode="{{ $trx['kode_transaksi'] }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada pesanan
                                @if($activeTab !== 'all') dengan status <strong>{{ ucfirst($activeTab) }}</strong> @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($transactions->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }}
                    dari {{ $transactions->total() }} pesanan
                </small>
                {{ $transactions->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="modalDetailLabel">
                        <i class="bi bi-receipt me-1"></i>
                        Detail Pesanan — <code id="detail_kode" class="text-white"></code>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <h6 class="fw-bold text-muted mb-2"><i class="bi bi-person me-1"></i>Info Pelanggan</h6>
                                <p class="mb-1"><strong>Nama:</strong> <span id="detail_nama"></span></p>
                                <p class="mb-1"><strong>Email:</strong> <span id="detail_email"></span></p>
                                <p class="mb-0"><strong>Telepon:</strong> <span id="detail_telepon"></span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <h6 class="fw-bold text-muted mb-2"><i class="bi bi-geo-alt me-1"></i>Alamat Pengiriman</h6>
                                <p class="mb-1" id="detail_alamat"></p>
                                <p class="mb-1">
                                    <span id="detail_kelurahan"></span>, <span id="detail_kecamatan"></span>
                                </p>
                                <p class="mb-1">
                                    <span id="detail_kabupaten"></span>, <span id="detail_provinsi"></span>
                                </p>
                                <p class="mb-0"><strong>Kode Pos:</strong> <span id="detail_kodepos"></span></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-light rounded">
                                <h6 class="fw-bold text-muted mb-2"><i class="bi bi-truck me-1"></i>Info Pengiriman</h6>
                                <p class="mb-1">
                                    <strong>Kurir:</strong>
                                    <span id="detail_kurir"></span> — <span id="detail_layanan"></span>
                                </p>
                                <p class="mb-0"><strong>Tanggal Order:</strong> <span id="detail_tanggal"></span></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <h6 class="fw-bold text-muted mb-2"><i class="bi bi-bag me-1"></i>Item Pesanan</h6>
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Ukuran</th>
                                        <th>Varian</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="detail_items"></tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="5" class="text-end">Subtotal Produk</td>
                                        <td class="text-end fw-semibold">Rp<span id="detail_subtotal"></span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-end">Ongkos Kirim</td>
                                        <td class="text-end fw-semibold">Rp<span id="detail_ongkir"></span></td>
                                    </tr>
                                    <tr class="fw-bold table-warning">
                                        <td colspan="5" class="text-end">Total</td>
                                        <td class="text-end">Rp<span id="detail_total"></span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalStatus" tabindex="-1" aria-labelledby="modalStatusLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="modalStatusLabel">
                        <i class="bi bi-pencil-square me-1"></i> Update Status Pesanan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">
                        Pesanan: <code id="status_kode" class="fw-bold fs-6"></code>
                    </p>
                    <label class="form-label fw-semibold">Status Baru</label>
                    <select id="status_select" class="form-select">
                        <option value="pending">⏳ Pending</option>
                        <option value="paid">💳 Paid</option>
                        <option value="processing">⚙️ Processing</option>
                        <option value="shipped">🚚 Shipped</option>
                        <option value="delivered">✅ Delivered</option>
                        <option value="cancelled">❌ Cancelled</option>
                    </select>
                    <div id="statusHelperText" class="form-text mt-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnUpdateStatus" class="btn btn-warning fw-semibold">
                        <span id="btnStatusSpinner" class="spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                        Update Status
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalHapusLabel">
                        <i class="bi bi-exclamation-triangle me-1"></i> Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus pesanan <strong id="hapus_kode"></strong>?</p>
                    <p class="text-muted small mb-0">⚠️ Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnHapus" class="btn btn-danger fw-semibold">
                        <span id="btnHapusSpinner" class="spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
       const csrfToken = '{{ csrf_token() }}';
        const fmtRp     = n => new Intl.NumberFormat('id-ID').format(n ?? 0);

        const badgeMap = {
            pending:    'warning',
            paid:       'info',
            processing: 'primary',
            shipped:    'secondary',
            delivered:  'success',
            cancelled:  'danger',
        };

        const statusHelper = {
            pending:    'Pesanan baru masuk, belum dibayar.',
            paid:       'Pembayaran sudah diterima.',
            processing: 'Sedang dikemas / diproses.',
            shipped:    'Sudah diserahkan ke kurir.',
            delivered:  'Paket telah diterima pelanggan.',
            cancelled:  'Pesanan dibatalkan.',
        };

        function showToast(message, isSuccess = true) {
            const toastEl = document.getElementById('liveToast');
            toastEl.classList.remove('bg-success', 'bg-danger');
            toastEl.classList.add(isSuccess ? 'bg-success' : 'bg-danger');
            document.getElementById('toastMessage').textContent = message;
            bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3000 }).show();
        }

        function setLoading(btnId, spinnerId, loading) {
            document.getElementById(btnId).disabled = loading;
            document.getElementById(spinnerId).classList.toggle('d-none', !loading);
        }

        // ── State ──────────────────────────────────────────────────────────────
        let activeStatusId = null;
        let activeHapusId  = null;

        // ── Modal Detail ───────────────────────────────────────────────────────
        document.getElementById('modalDetail').addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;

            document.getElementById('detail_kode').textContent     = btn.dataset.kode;
            document.getElementById('detail_nama').textContent     = btn.dataset.nama;
            document.getElementById('detail_email').textContent    = btn.dataset.email;
            document.getElementById('detail_telepon').textContent  = btn.dataset.telepon || '—';
            document.getElementById('detail_alamat').textContent   = btn.dataset.alamat;
            document.getElementById('detail_kelurahan').textContent= btn.dataset.kelurahan;
            document.getElementById('detail_kecamatan').textContent= btn.dataset.kecamatan;
            document.getElementById('detail_kabupaten').textContent= btn.dataset.kabupaten;
            document.getElementById('detail_provinsi').textContent = btn.dataset.provinsi;
            document.getElementById('detail_kodepos').textContent  = btn.dataset.kodepos;
            document.getElementById('detail_kurir').textContent    = btn.dataset.kurir;
            document.getElementById('detail_layanan').textContent  = btn.dataset.layanan;
            document.getElementById('detail_ongkir').textContent   = btn.dataset.ongkir;
            document.getElementById('detail_subtotal').textContent = btn.dataset.subtotal;
            document.getElementById('detail_total').textContent    = btn.dataset.total;
            document.getElementById('detail_tanggal').textContent  = btn.dataset.tanggal;

            const items = JSON.parse(btn.dataset.items || '[]');
            document.getElementById('detail_items').innerHTML = items.length
                ? items.map(i => `
                    <tr>
                        <td>${i.nama_barang ?? '-'}</td>
                        <td>${i.ukuran ?? '-'}</td>
                        <td>${i.varian ?? '-'}</td>
                        <td class="text-center">${i.qty}</td>
                        <td class="text-end">Rp${fmtRp(i.harga_satuan)}</td>
                        <td class="text-end">Rp${fmtRp(i.harga_total)}</td>
                    </tr>`).join('')
                : `<tr><td colspan="6" class="text-center text-muted">Tidak ada item</td></tr>`;
        });

        // ── Modal Status ───────────────────────────────────────────────────────
        document.querySelectorAll('button[data-bs-target="#modalStatus"]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeStatusId = this.dataset.id;
                document.getElementById('status_kode').textContent        = this.dataset.kode;
                document.getElementById('status_select').value            = this.dataset.status;
                document.getElementById('statusHelperText').textContent   = statusHelper[this.dataset.status] ?? '';
            });
        });

        document.getElementById('status_select').addEventListener('change', function () {
            document.getElementById('statusHelperText').textContent = statusHelper[this.value] ?? '';
        });

        // ✅ Fetch ke API — bukan form submit biasa
        document.getElementById('btnUpdateStatus').addEventListener('click', function () {
            const status = document.getElementById('status_select').value;
            setLoading('btnUpdateStatus', 'btnStatusSpinner', true);

            fetch(`/transactions/${activeStatusId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept'      : 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ status }),
            })
            .then(res => res.json())
            .then(data => {
                setLoading('btnUpdateStatus', 'btnStatusSpinner', false);

                if (data.success || data.status === 'success') {
                    // Update badge di baris tabel tanpa reload
                    const badgeEl = document.getElementById(`status-badge-${activeStatusId}`);
                    if (badgeEl) {
                        const colorClass = badgeMap[status] ?? 'secondary';
                        badgeEl.className = `badge bg-${colorClass} status-badge`;
                        badgeEl.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                    }

                    bootstrap.Modal.getInstance(document.getElementById('modalStatus')).hide();
                    showToast('Status berhasil diupdate!', true);
                } else {
                    showToast('Gagal update status: ' + (data.message ?? 'Terjadi kesalahan.'), false);
                }
            })
            .catch(() => {
                setLoading('btnUpdateStatus', 'btnStatusSpinner', false);
                showToast('Terjadi kesalahan jaringan.', false);
            });
        });

        // ── Modal Hapus ────────────────────────────────────────────────────────
        document.querySelectorAll('button[data-bs-target="#modalHapus"]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeHapusId = this.dataset.id;
                document.getElementById('hapus_kode').textContent = this.dataset.kode;
            });
        });

        // ✅ Fetch ke API — bukan form submit biasa
        document.getElementById('btnHapus').addEventListener('click', function () {
            setLoading('btnHapus', 'btnHapusSpinner', true);

            fetch(`/transactions/${activeHapusId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept'      : 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            })
            .then(res => res.json())
            .then(data => {
                setLoading('btnHapus', 'btnHapusSpinner', false);

                if (data.success || data.status === 'success') {
                    bootstrap.Modal.getInstance(document.getElementById('modalHapus')).hide();
                    showToast('Pesanan berhasil dihapus!', true);

                    // Hapus baris dari tabel tanpa reload
                    setTimeout(() => {
                        const rows = document.querySelectorAll('#orderTable tbody tr');
                        rows.forEach(row => {
                            const btn = row.querySelector(`[data-id="${activeHapusId}"]`);
                            if (btn) row.remove();
                        });
                    }, 300);
                } else {
                    showToast('Gagal menghapus: ' + (data.message ?? 'Terjadi kesalahan.'), false);
                }
            })
            .catch(() => {
                setLoading('btnHapus', 'btnHapusSpinner', false);
                showToast('Terjadi kesalahan jaringan.', false);
            });
        });
    </script>

</x-admin.layout>