@section('title', 'Dashboard')
<x-admin.layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <span class="text-muted small">{{ now()->format('l, d F Y') }}</span>
    </div>

    <!-- ── Stats Cards ─────────────────────────────────────────────── -->
    <div class="row mb-4">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pengguna</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalUsers) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Produk Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalProducts) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Pesanan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalTransactions) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-bag fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Pendapatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                            </div>
                            <div class="text-xs text-muted">Paid, Processing, Shipped, Delivered</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ── Charts Row ──────────────────────────────────────────────── -->
    <div class="row mb-4">

        {{-- Revenue Line Chart --}}
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Pendapatan 7 Hari Terakhir</h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        {{-- Orders by Status Doughnut --}}
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status Pesanan</h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center">
                    <canvas id="statusChart" style="max-width:220px;max-height:220px;"></canvas>
                    <div class="mt-3 w-100">
                        @php
                            $statusColors = [
                                'pending'    => '#f6c23e',
                                'paid'       => '#36b9cc',
                                'processing' => '#4e73df',
                                'shipped'    => '#858796',
                                'delivered'  => '#1cc88a',
                                'cancelled'  => '#e74a3b',
                            ];
                        @endphp
                        @foreach ($ordersByStatus as $status => $count)
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>
                                    <span class="d-inline-block rounded-circle me-1"
                                          style="width:10px;height:10px;background:{{ $statusColors[$status] ?? '#ccc' }}"></span>
                                    {{ ucfirst($status) }}
                                </span>
                                <span class="fw-bold">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ── Bottom Row: Recent Orders + Low Stock ───────────────────── -->
    <div class="row">

        {{-- Recent Transactions --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Pesanan Terbaru</h6>
                    <a href="{{ route('transaction.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentTransactions as $trx)
                                    @php
                                        $badgeMap = [
                                            'pending'    => 'warning',
                                            'paid'       => 'info',
                                            'processing' => 'primary',
                                            'shipped'    => 'secondary',
                                            'delivered'  => 'success',
                                            'cancelled'  => 'danger',
                                        ];
                                        $badge = $badgeMap[$trx->status] ?? 'secondary';
                                    @endphp
                                    <tr>
                                        <td><code class="small">{{ $trx->kode_transaksi }}</code></td>
                                        <td>{{ $trx->user->nama_lengkap ?? $trx->user->username }}</td>
                                        <td>Rp{{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                        <td><span class="badge bg-{{ $badge }}">{{ ucfirst($trx->status) }}</span></td>
                                        <td class="text-muted small">{{ $trx->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">Belum ada pesanan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low Stock Products --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-danger">⚠ Stok Menipis</h6>
                    <a href="{{ route('product.index') }}" class="btn btn-sm btn-outline-danger">Kelola</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($lowStockProducts as $product)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                                <div>
                                    <div class="small fw-bold">{{ $product->nama_barang }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $product->ukuran }} — {{ $product->varian }}</div>
                                </div>
                                <span class="badge {{ $product->stok == 0 ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill">
                                    {{ $product->stok }} pcs
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-3">Semua stok aman ✅</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Chart.js ──────────────────────────────────────────────────── --}}
    <script>
        // Revenue Line Chart
        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: @json($revenueLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($revenueData),
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78,115,223,0.08)',
                    borderWidth: 2,
                    pointBackgroundColor: '#4e73df',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: val => 'Rp' + val.toLocaleString('id-ID')
                        }
                    }
                }
            }
        });

        // Status Doughnut Chart
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: @json($ordersByStatus->keys()->map(fn($s) => ucfirst($s))),
                datasets: [{
                    data: @json($ordersByStatus->values()),
                    backgroundColor: ['#f6c23e','#36b9cc','#4e73df','#858796','#1cc88a','#e74a3b'],
                    borderWidth: 2,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                cutout: '70%',
            }
        });
    </script>

</x-admin.layout>