<x-user.layout title="Pesanan Saya">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/orders.css') }}">
    @endpush

<div id="orders-header">
    <h2>My Orders</h2>
    <p class="breadcrumb">Account &rsaquo; <span>Orders</span></p>
</div>

<div class="orders-wrap">

    <!-- Status Tabs -->
    <div class="status-tabs" id="status-tabs">
        <button class="tab-btn active" data-status="all">All <span class="tab-count" id="count-all">0</span></button>
        <button class="tab-btn" data-status="pending">Pending <span class="tab-count" id="count-pending">0</span></button>
        <button class="tab-btn" data-status="paid">Paid <span class="tab-count" id="count-paid">0</span></button>
        <button class="tab-btn" data-status="processing">Processing <span class="tab-count" id="count-processing">0</span></button>
        <button class="tab-btn" data-status="shipped">Shipped <span class="tab-count" id="count-shipped">0</span></button>
        <button class="tab-btn" data-status="delivered">Delivered <span class="tab-count" id="count-delivered">0</span></button>
        <button class="tab-btn" data-status="cancelled">Cancelled <span class="tab-count" id="count-cancelled">0</span></button>
    </div>

    <!-- Order List -->
    <div class="order-list" id="order-list">
        <!-- Skeleton loaders -->
        <div class="skeleton-card">
            <div class="skeleton" style="height:14px;width:40%;margin-bottom:12px"></div>
            <div class="skeleton" style="height:48px;width:100%;margin-bottom:10px"></div>
            <div class="skeleton" style="height:12px;width:25%"></div>
        </div>
        <div class="skeleton-card">
            <div class="skeleton" style="height:14px;width:35%;margin-bottom:12px"></div>
            <div class="skeleton" style="height:48px;width:100%;margin-bottom:10px"></div>
            <div class="skeleton" style="height:12px;width:30%"></div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrap" id="pagination-wrap"></div>

</div>

@push('scripts')
<script>
(function() {
    const TOKEN = localStorage.getItem('auth_token');
    if (!TOKEN) { window.location.href = '/login'; return; }
    axios.defaults.headers.common['Authorization'] = `Bearer ${TOKEN}`;

    const fmt = n => 'Rp' + new Intl.NumberFormat('id-ID').format(n ?? 0);

    const statusLabel = {
        pending:    'Waiting for Payment',
        paid:       'Paid',
        processing: 'Processing',
        shipped:    'Shipped',
        delivered:  'Delivered',
        cancelled:  'Cancelled',
    };

    let allTransactions = [];
    let currentStatus   = 'all';
    let currentPage     = 1;
    const perPage       = 10;

    // ── Load all transactions ────────────────────────
    async function loadTransactions() {
        try {
            // Load up to 100 for client-side tab filtering
            const res = await axios.get('/api/transactions?per_page=100');
            const data = res.data?.data;
            // Support both paginated and plain array
            allTransactions = data?.data || data || [];
            updateCounts();
            renderList();
        } catch (e) {
            if (e.response?.status === 401) { window.location.href = '/login'; return; }
            document.getElementById('order-list').innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-exclamation-circle"></i></div>
                    <h3>Failed to Load Orders</h3>
                    <p>Try refreshing the page.</p>
                </div>`;
        }
    }

    // ── Update tab counts ────────────────────────────
    function updateCounts() {
        const statuses = ['pending','paid','processing','shipped','delivered','cancelled'];
        document.getElementById('count-all').textContent = allTransactions.length;
        statuses.forEach(s => {
            const el = document.getElementById(`count-${s}`);
            if (el) el.textContent = allTransactions.filter(t => t.status === s).length;
        });
    }

    // ── Render ───────────────────────────────────────
    function renderList() {
        const filtered = currentStatus === 'all'
            ? allTransactions
            : allTransactions.filter(t => t.status === currentStatus);

        const total    = filtered.length;
        const start    = (currentPage - 1) * perPage;
        const paged    = filtered.slice(start, start + perPage);
        const el       = document.getElementById('order-list');

        if (!paged.length) {
            el.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                    <h3>No Orders Found</h3>
                    <p>Orders with this status are not available.</p>
                </div>`;
            document.getElementById('pagination-wrap').innerHTML = '';
            return;
        }

        el.innerHTML = paged.map(t => {
            const thumbs = (t.items || []).slice(0, 3).map(item =>
                `<img src="${item.foto_url || '/img/placeholder.jpg'}" alt="${item.nama_barang || ''}">`
            ).join('');

            const itemText = t.items?.length === 1
                ? (t.items[0].nama_barang || 'Produk')
                : `${t.items?.[0]?.nama_barang || 'Produk'} +${(t.items?.length || 1) - 1} lainnya`;

            const dateStr = t.created_at
                ? new Date(t.created_at).toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' })
                : '-';

            return `
            <a class="order-card" href="/orders/${t.id}">
                <div class="order-card-head">
                    <div>
                        <div class="order-code">ID Invoice: <span>${t.kode_transaksi || '-'}</span></div>
                        <div class="order-date">${dateStr}</div>
                    </div>
                    <span class="status-badge badge-${t.status}">${statusLabel[t.status] || t.status}</span>
                </div>
                <div class="order-card-body">
                    <div class="order-thumbs">${thumbs}</div>
                    <div class="order-meta">
                        <div class="order-items-text">${itemText}</div>
                        <div class="order-courier">
                            <i class="fas fa-truck" style="font-size:0.7rem"></i>
                            ${(t.kurir || '').toUpperCase()} &mdash; ${t.layanan_kurir || '-'}
                        </div>
                    </div>
                    <div class="order-total">
                        <div class="order-total-label">Total</div>
                        <div class="order-total-value">${fmt(t.total_harga)}</div>
                    </div>
                </div>
                <div class="order-card-footer">
                    <span class="kurir-info">
                        <i class="fas fa-map-marker-alt"></i>
                        ${t.kelurahan_pengiriman || ''}, ${t.kabupaten_pengiriman || ''}
                    </span>
                    <span class="view-detail">See Details <i class="fas fa-chevron-right" style="font-size:0.65rem"></i></span>
                </div>
            </a>`;
        }).join('');

        renderPagination(total);
    }

    function renderPagination(total) {
        const pages = Math.ceil(total / perPage);
        const wrap  = document.getElementById('pagination-wrap');
        if (pages <= 1) { wrap.innerHTML = ''; return; }

        let html = `<button class="page-btn" ${currentPage===1?'disabled':''} onclick="goPage(${currentPage-1})">
                        <i class="fas fa-chevron-left"></i></button>`;
        for (let i = 1; i <= pages; i++) {
            html += `<button class="page-btn ${i===currentPage?'active':''}" onclick="goPage(${i})">${i}</button>`;
        }
        html += `<button class="page-btn" ${currentPage===pages?'disabled':''} onclick="goPage(${currentPage+1})">
                     <i class="fas fa-chevron-right"></i></button>`;
        wrap.innerHTML = html;
    }

    window.goPage = function(page) {
        currentPage = page;
        renderList();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // ── Tab clicks ───────────────────────────────────
    document.getElementById('status-tabs').addEventListener('click', function(e) {
        const btn = e.target.closest('.tab-btn');
        if (!btn) return;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentStatus = btn.dataset.status;
        currentPage   = 1;
        renderList();
    });

    loadTransactions();
})();
</script>
@endpush

</x-user.layout>