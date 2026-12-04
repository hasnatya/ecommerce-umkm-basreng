<x-user.layout title="Detail Pesanan">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/order-detail.css') }}">
    @endpush

{{-- Load Midtrans Snap.js --}}
@if(config('services.midtrans.is_production'))
    <script src="https://app.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@else
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endif

<div id="detail-header">
    <h2>Order Details</h2>
    <p class="breadcrumb">
        <a href="/orders">My Orders</a> &rsaquo; <span id="header-kode">...</span>
    </p>
</div>

<div class="detail-wrap">

    <div class="success-banner" id="success-banner" style="display:none">
        <i class="fas fa-check-circle"></i>
        <span id="success-msg">Order created successfully! Please proceed with the payment.</span>
    </div>

    <a href="/orders" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>

    <!-- Status Card -->
    <div class="card">
        <div class="card-head">
            <div class="icon"><i class="fas fa-receipt"></i></div>
            <h3 id="trx-kode"><span class="skeleton" style="width:180px;height:14px"></span></h3>
            <div class="badge-wrap" id="trx-badge"></div>
        </div>
        <div class="card-body">
            <div class="status-timeline" id="status-timeline"></div>
            <div style="margin-top:16px;display:flex;gap:20px;flex-wrap:wrap">
                <div class="info-item">
                    <label>Order Date</label>
                    <p id="trx-date"><span class="skeleton" style="width:140px;height:12px"></span></p>
                </div>
                <div class="info-item">
                    <label>Last Updated</label>
                    <p id="trx-updated"><span class="skeleton" style="width:140px;height:12px"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Buyer Info -->
    <div class="card">
        <div class="card-head">
            <div class="icon"><i class="fas fa-user"></i></div>
            <h3>Buyer Information</h3>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <label>Username</label>
                    <p id="trx-username"><span class="skeleton" style="width:100px;height:13px"></span></p>
                </div>
                <div class="info-item">
                    <label>Email</label>
                    <p id="trx-email"><span class="skeleton" style="width:140px;height:13px"></span></p>
                </div>
                <div class="info-item">
                    <label>Phone Number</label>
                    <p id="trx-phone"><span class="skeleton" style="width:110px;height:13px"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipping Address -->
    <div class="card">
        <div class="card-head">
            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
            <h3>Shipping Address</h3>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item" style="grid-column:1/-1">
                    <label>Address</label>
                    <p id="trx-alamat"><span class="skeleton" style="width:80%;height:13px"></span></p>
                </div>
                <div class="info-item">
                    <label>Subdistrict</label>
                    <p id="trx-kelurahan">-</p>
                </div>
                <div class="info-item">
                    <label>District</label>
                    <p id="trx-kecamatan">-</p>
                </div>
                <div class="info-item">
                    <label>Regency/City</label>
                    <p id="trx-kabupaten">-</p>
                </div>
                <div class="info-item">
                    <label>Province</label>
                    <p id="trx-provinsi">-</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipping Method -->
    <div class="card">
        <div class="card-head">
            <div class="icon"><i class="fas fa-truck"></i></div>
            <h3>Shipping Method</h3>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <label>Courier</label>
                    <p id="trx-kurir">-</p>
                </div>
                <div class="info-item">
                    <label>Service</label>
                    <p id="trx-layanan">-</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="card">
        <div class="card-head">
            <div class="icon"><i class="fas fa-shopping-bag"></i></div>
            <h3>Ordered Products</h3>
        </div>
        <div class="card-body">
            <div class="items-list" id="items-list">
                <div class="order-item">
                    <div class="skeleton" style="width:60px;height:60px;border-radius:10px;flex-shrink:0"></div>
                    <div style="flex:1">
                        <div class="skeleton" style="width:60%;height:13px;margin-bottom:6px"></div>
                        <div class="skeleton" style="width:35%;height:11px"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Summary + Pay Button -->
    <div class="card">
        <div class="card-head">
            <div class="icon"><i class="fas fa-wallet"></i></div>
            <h3>Payment Details</h3>
        </div>
        <div class="card-body">
            <div class="summary-rows">
                <div class="sum-row">
                    <span>Product Subtotal</span>
                    <span id="sum-subtotal">-</span>
                </div>
                <div class="sum-row">
                    <span>Shipping Cost</span>
                    <span id="sum-ongkir">-</span>
                </div>
            </div>
            <hr class="sum-divider">
            <div class="sum-total">
                <span>Total Payment</span>
                <span class="grand-total" id="sum-total">-</span>
            </div>

            {{-- Tombol bayar hanya muncul saat status pending --}}
            <div id="pay-section" style="display:none">
                <button id="btn-pay">
                    <i class="fas fa-lock"></i> Pay Now
                </button>
                <p class="pay-note">Secure payment processed by Midtrans</p>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
(function() {
    const TOKEN = localStorage.getItem('auth_token');
    if (!TOKEN) { window.location.href = '/login'; return; }
    axios.defaults.headers.common['Authorization'] = `Bearer ${TOKEN}`;

    const fmt     = n => 'Rp' + new Intl.NumberFormat('id-ID').format(n ?? 0);
    const fmtDate = s => s ? new Date(s).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    }) : '-';

    const statusLabel = {
        pending:    'Waiting for Payment',
        paid:       'Paid',
        processing: 'Processing',
        shipped:    'Shipped',
        delivered:  'Delivered',
        cancelled:  'Cancelled',
    };

    const timelineSteps = [
        { key: 'pending',    label: 'Waiting', icon: 'fa-clock' },
        { key: 'paid',       label: 'Paid',  icon: 'fa-credit-card' },
        { key: 'processing', label: 'Processing', icon: 'fa-cog' },
        { key: 'shipped',    label: 'Shipped',  icon: 'fa-truck' },
        { key: 'delivered',  label: 'Delivered',  icon: 'fa-check' },
    ];

    const pathParts = window.location.pathname.split('/');
    const trxId     = pathParts[pathParts.length - 1];

    // ── Success banner ───────────────────────────────
    const urlParams = new URLSearchParams(window.location.search);
    const successParam = urlParams.get('success');
    if (successParam === '1') {
        const banner = document.getElementById('success-banner');
        banner.style.display = 'flex';
        document.getElementById('success-msg').textContent =
            'Order created successfully! Please proceed with the payment.';
    }
    if (successParam === 'paid') {
        const banner = document.getElementById('success-banner');
        banner.style.display = 'flex';
        document.getElementById('success-msg').textContent =
            'Payment successful! Your order is being processed.';
    }

    // ── Load detail ──────────────────────────────────
    async function loadDetail() {
        try {
            const res = await axios.get(`/api/transactions/${trxId}`);
            const t   = res.data?.data;
            if (!t) throw new Error('Not found');
            render(t);
        } catch (e) {
            if (e.response?.status === 401) { window.location.href = '/login'; return; }
        }
    }

    function render(t) {
        document.getElementById('header-kode').textContent = t.kode_transaksi || '-';
        document.getElementById('trx-kode').textContent    = t.kode_transaksi || '-';

        document.getElementById('trx-badge').innerHTML =
            `<span class="status-badge badge-${t.status}">${statusLabel[t.status] || t.status}</span>`;

        // Timeline
        const isCancelled = t.status === 'cancelled';
        const activeIdx   = timelineSteps.findIndex(s => s.key === t.status);
        const tlEl        = document.getElementById('status-timeline');

        if (isCancelled) {
            tlEl.innerHTML = `<span style="color:var(--status-cancelled);font-size:0.88rem;font-weight:600">
                <i class="fas fa-times-circle" style="margin-right:6px"></i>Order has been cancelled.</span>`;
        } else {
            tlEl.innerHTML = timelineSteps.map((step, i) => {
                const done   = i < activeIdx;
                const active = i === activeIdx;
                return `
                <div class="timeline-step ${done ? 'done' : ''} ${active ? 'active' : ''}">
                    <div class="tl-dot">
                        <i class="fas ${done ? 'fa-check' : step.icon}" style="font-size:0.65rem"></i>
                    </div>
                    <div class="tl-label">${step.label}</div>
                </div>`;
            }).join('');
        }

        document.getElementById('trx-date').textContent    = fmtDate(t.created_at);
        document.getElementById('trx-updated').textContent = fmtDate(t.updated_at);

        document.getElementById('trx-username').textContent = t.username || '-';
        document.getElementById('trx-email').textContent    = t.email    || '-';
        document.getElementById('trx-phone').textContent    = t.nomor_telepon || '-';

        document.getElementById('trx-alamat').textContent    = t.alamat_pengiriman    || '-';
        document.getElementById('trx-kelurahan').textContent = t.kelurahan_pengiriman || '-';
        document.getElementById('trx-kecamatan').textContent = t.kecamatan_pengiriman || '-';
        document.getElementById('trx-kabupaten').textContent = t.kabupaten_pengiriman || '-';
        document.getElementById('trx-provinsi').textContent  = t.provinsi_pengiriman  || '-';

        document.getElementById('trx-kurir').textContent   = (t.kurir || '-').toUpperCase();
        document.getElementById('trx-layanan').textContent = t.layanan_kurir || '-';

        document.getElementById('items-list').innerHTML = (t.items || []).map(item => `
            <div class="order-item">
                <img src="${item.foto_url || '/img/placeholder.jpg'}" alt="${item.nama_barang || ''}">
                <div class="item-info">
                    <div class="item-name">${item.nama_barang || '-'}</div>
                    <div class="item-meta">${item.varian || '-'} | ${item.ukuran || '-'}</div>
                </div>
                <div class="item-price">
                    <div class="qty">×${item.qty} &times; ${fmt(item.harga_satuan)}</div>
                    <div class="total">${fmt(item.harga_total)}</div>
                </div>
            </div>
        `).join('');

        document.getElementById('sum-subtotal').textContent = fmt(t.jumlah_harga);
        document.getElementById('sum-ongkir').textContent   = fmt(t.biaya_ongkir);
        document.getElementById('sum-total').textContent    = fmt(t.total_harga);

        // Tampilkan tombol bayar hanya jika status pending
        if (t.status === 'pending') {
            document.getElementById('pay-section').style.display = 'block';
        }
    }

    // ── Pay button ───────────────────────────────────
    document.getElementById('btn-pay').addEventListener('click', async function() {
        this.disabled = true;
        this.innerHTML = '<span class="spinner"></span> Preparing payment...';
        this.classList.add('loading');

        try {
            const res = await axios.post(`/api/transactions/${trxId}/pay`);
            const snapToken = res.data?.data?.snap_token;

            if (!snapToken) throw new Error('Snap token tidak ditemukan');

            // Buka popup Midtrans
            window.snap.pay(snapToken, {
                onSuccess: function(result) {
                    // Midtrans konfirmasi sukses di frontend
                    // Status DB akan diupdate via webhook
                    window.location.href = `/orders/${trxId}?success=paid`;
                },
                onPending: function(result) {
                    // Pembayaran pending (transfer bank, dll)
                    window.location.reload();
                },
                onError: function(result) {
                    alert('Payment failed: ' + (result.status_message || 'Please try again.'));
                    resetPayButton();
                },
                onClose: function() {
                    // User menutup popup tanpa bayar
                    resetPayButton();
                }
            });

        } catch (e) {
            alert(e.response?.data?.message || 'Failed to initiate payment. Please try again.');
            resetPayButton();
        }
    });

    function resetPayButton() {
        const btn = document.getElementById('btn-pay');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-lock"></i> Pay Now';
        btn.classList.remove('loading');
    }

    loadDetail();
})();
</script>
@endpush

</x-user.layout>