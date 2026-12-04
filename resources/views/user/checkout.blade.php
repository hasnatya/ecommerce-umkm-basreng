<x-user.layout title="Checkout">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
    @endpush
    
<div id="checkout-header">
    <h2>Checkout</h2>
    <p class="breadcrumb">Cart &rsaquo; <span>Checkout</span></p>
</div>

<div class="checkout-wrap">

    <!-- LEFT COLUMN -->
    <div class="left-col">

        <!-- Alert -->
        <div id="checkout-alert" class="alert error"></div>

        <!-- User Info -->
        <div class="card">
            <div class="card-head">
                <div class="icon"><i class="fas fa-user"></i></div>
                <h3>Buyer Information</h3>
            </div>
            <div class="card-body">
                <div class="user-info-grid" id="user-info-grid">
                    <div class="info-item">
                        <label>Username</label>
                        <p id="ui-username"><span class="skeleton" style="width:120px;display:inline-block"></span></p>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <p id="ui-email"><span class="skeleton" style="width:160px;display:inline-block"></span></p>
                    </div>
                    <div class="info-item">
                        <label>Phone Number</label>
                        <p id="ui-phone"><span class="skeleton" style="width:110px;display:inline-block"></span></p>
                    </div>
                    <div class="info-item">
                        <label>Full Name</label>
                        <p id="ui-name"><span class="skeleton" style="width:130px;display:inline-block"></span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Address -->
        <div class="card">
            <div class="card-head">
                <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Delivery Address</h3>
            </div>
            <div class="card-body">
                <div class="address-list" id="address-list">
                    <div class="empty-state"><i class="fas fa-circle-notch fa-spin"></i>Loading address...</div>
                </div>
                <div style="margin-top:12px">
                    <button class="btn-add-address" onclick="window.location.href='/address/add?redirect=checkout'">
                        <i class="fas fa-plus"></i> Add New Address
                    </button>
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
                <div class="shipping-section">
                    <div class="field-group">
                        <label class="field-label">Courier</label>
                        <select id="courier-select" class="styled-select">
                            <option value="">-- Select Courier --</option>
                            <option value="jne">JNE</option>
                            <option value="pos">POS Indonesia</option>
                            <option value="tiki">TIKI</option>
                            <option value="anteraja">Anteraja</option>
                            <option value="jnt">J&T Express</option>
                            <option value="sicepat">SiCepat</option>
                        </select>
                    </div>
                    <div class="field-group" id="service-wrap" style="display:none">
                        <label class="field-label">Service</label>
                        <select id="service-select" class="styled-select">
                            <option value="">-- Select Service --</option>
                        </select>
                    </div>
                    <div id="shipping-cost-display" class="shipping-cost-display">
                        <i class="fas fa-info-circle" style="margin-right:6px;opacity:0.5"></i>
                        Select a courier and destination address to view shipping costs
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /left-col -->

    <!-- RIGHT COLUMN -->
    <div class="right-col">

        <!-- Order Items -->
        <div class="card">
            <div class="card-head">
                <div class="icon"><i class="fas fa-shopping-bag"></i></div>
                <h3>Ordered Products</h3>
            </div>
            <div class="card-body">
                <div class="order-items" id="order-items">
                    <div class="empty-state"><i class="fas fa-circle-notch fa-spin"></i>Loading products...</div>
                </div>
            </div>
        </div>

        <!-- Summary -->
        <div class="card">
            <div class="card-head">
                <div class="icon"><i class="fas fa-receipt"></i></div>
                <h3>Order Summary</h3>
            </div>
            <div class="card-body">
                <div class="summary-rows">
                    <div class="summary-row">
                        <span>Subtotal Products</span>
                        <span id="sum-subtotal">Rp0</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping Cost</span>
                        <span id="sum-ongkir">-</span>
                    </div>
                </div>
                <hr class="summary-divider">
                <div class="summary-total">
                    <span>Total Payment</span>
                    <span class="total-price" id="sum-total">Rp0</span>
                </div>

                <button id="btn-place-order" disabled>Create Order</button>
                <p style="font-size:0.75rem;color:var(--muted);text-align:center;margin-top:10px">
                    By clicking the button above, you agree to our terms and conditions.
                </p>
            </div>
        </div>

    </div><!-- /right-col -->

</div><!-- /checkout-wrap -->

<!-- Success Modal -->
<div id="success-modal" style="
    display:none; position:fixed; inset:0; z-index:9999;
    background:rgba(44,36,22,0.55); backdrop-filter:blur(4px);
    align-items:center; justify-content:center;">
    <div style="
        background:#fff; border-radius:20px; padding:40px 36px;
        text-align:center; max-width:380px; width:90%;
        box-shadow:0 20px 60px rgba(44,36,22,0.2);
        animation:popIn 0.35s cubic-bezier(.34,1.56,.64,1);">
        <div style="
            width:72px; height:72px; border-radius:50%;
            background:rgba(74,124,89,0.12);
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 20px;">
            <i class="fas fa-check-circle" style="font-size:2.2rem;color:#4A7C59"></i>
        </div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:#2C2416;margin-bottom:10px">
            Order Successful!
        </h3>
        <p style="font-size:0.92rem;color:#8C7B6B;line-height:1.6;margin-bottom:24px">
            Thank you for shopping with us.<br>
            Your order is being processed.
        </p>
        <div id="modal-countdown" style="
            font-size:0.8rem;color:#8C7B6B;margin-bottom:16px"></div>
        <button onclick="window.location.href='/'" style="
            width:100%; padding:13px;
            background:#C8553D; color:white; border:none;
            border-radius:10px; font-family:'DM Sans',sans-serif;
            font-size:0.95rem; font-weight:600; cursor:pointer;">
            Back to Home
        </button>
    </div>
</div>

<style>
@keyframes popIn {
    from { opacity:0; transform:scale(0.85); }
    to   { opacity:1; transform:scale(1); }
}
</style>

@push('scripts')
<script>
(function() {
    const TOKEN = localStorage.getItem('auth_token');
    if (!TOKEN) { window.location.href = '/login'; return; }
    axios.defaults.headers.common['Authorization'] = `Bearer ${TOKEN}`;

    // ── State ───────────────────────────────────────────────
    let state = {
        user: null,
        addresses: [],
        selectedAddressId: null,
        orderItems: [],      // [{product_id, qty, harga_satuan, harga_total, product}]
        subtotal: 0,
        ongkir: 0,
        selectedCourier: '',
        selectedService: '',
        selectedServiceCost: 0,
        allServices: [],
        mode: 'cart',        // 'cart' | 'direct'
    };

    // ── Helpers ─────────────────────────────────────────────
    const fmt = n => 'Rp' + new Intl.NumberFormat('id-ID').format(n ?? 0);

    function showAlert(msg, type = 'error') {
        const el = document.getElementById('checkout-alert');
        el.textContent = msg;
        el.className = `alert ${type} show`;
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    function hideAlert() {
        document.getElementById('checkout-alert').className = 'alert error';
    }

    // ── Parse URL source ────────────────────────────────────
    function parseSource() {
        const params = new URLSearchParams(window.location.search);

        if (params.has('product_id')) {
            // Direct buy from sidebar
            state.mode = 'direct';
            state.orderItems = [{
                product_id: params.get('product_id'),
                qty: parseInt(params.get('qty') || '1'),
            }];
        } else if (params.has('items[]')) {
            // From cart page
            state.mode = 'cart';
            // items are JSON strings
            const rawItems = params.getAll('items[]');
            state.orderItems = rawItems.map(r => {
                try { return JSON.parse(r); } catch { return null; }
            }).filter(Boolean);
        }
    }

    // ── Load user profile ───────────────────────────────────
    async function loadUser() {
        try {
            const res = await axios.get('/api/auth/me');
            state.user = res.data?.data || res.data;
            document.getElementById('ui-username').textContent = state.user.username || '-';
            document.getElementById('ui-email').textContent    = state.user.email    || '-';
            document.getElementById('ui-phone').textContent    = state.user.nomor_telepon || '-';
            document.getElementById('ui-name').textContent     = state.user.nama_lengkap  || state.user.name || '-';
        } catch (e) {
            if (e.response?.status === 401) { window.location.href = '/login'; return; }
        }
    }

    // ── Load addresses ──────────────────────────────────────
    async function loadAddresses() {
        try {
            const res = await axios.get('/api/user/addresses');
            state.addresses = res.data?.data || [];
            renderAddresses();

            // Auto-select default
            const def = state.addresses.find(a => a.is_default);
            if (def) selectAddress(def.id);
        } catch (e) {
            document.getElementById('address-list').innerHTML =
                '<div class="empty-state"><i class="fas fa-exclamation-circle"></i>Gagal memuat alamat.</div>';
        }
    }

    function renderAddresses() {
        const el = document.getElementById('address-list');
        if (!state.addresses.length) {
            el.innerHTML = '<div class="empty-state"><i class="fas fa-map-marker-alt"></i>Belum ada alamat tersimpan.<br>Tambahkan alamat terlebih dahulu.</div>';
            return;
        }
        el.innerHTML = state.addresses.map(a => `
            <div class="address-card ${a.id == state.selectedAddressId ? 'selected' : ''}"
                 onclick="selectAddressGlobal(${a.id})">
                <div class="address-radio"></div>
                <div class="address-info">
                    <div class="addr-label">
                        ${a.label || 'Alamat'}
                        ${a.is_default ? '<span class="default-badge">Default</span>' : ''}
                    </div>
                    <div class="addr-name">${state.user?.username || ''}</div>
                    <div class="addr-detail">
                        ${a.alamat}, ${a.kelurahan}, ${a.kecamatan},<br>
                        ${a.kabupaten}, ${a.provinsi}
                    </div>
                </div>
            </div>
        `).join('');
    }

    window.selectAddressGlobal = function(id) { selectAddress(id); };

    function selectAddress(id) {
        state.selectedAddressId = id;
        renderAddresses();
        if (state.selectedCourier) fetchShippingCost();
    }

    // ── Load product details for order items ─────────────────
    async function loadOrderProducts() {
        const el = document.getElementById('order-items');
        if (!state.orderItems.length) {
            el.innerHTML = '<div class="empty-state">Tidak ada produk dipilih.</div>';
            return;
        }

        try {
            // Enrich each item with product data
            const enriched = await Promise.all(state.orderItems.map(async item => {
                try {
                    const res = await axios.get(`/api/products/${item.product_id}`);
                    const p = res.data?.data || res.data;
                    const hargaSatuan = item.price || p.harga || 0;
                    return {
                        product_id:   item.product_id,
                        qty:          item.qty,
                        harga_satuan: hargaSatuan,
                        harga_total:  hargaSatuan * item.qty,
                        product:      p,
                    };
                } catch { return null; }
            }));

            state.orderItems = enriched.filter(Boolean);
            state.subtotal = state.orderItems.reduce((s, i) => s + i.harga_total, 0);

            el.innerHTML = state.orderItems.map(item => `
                <div class="order-item">
                    <img src="${item.product?.foto_url || '/img/placeholder.jpg'}" alt="${item.product?.nama_barang || ''}">
                    <div class="order-item-info">
                        <div class="item-name">${item.product?.nama_barang || '-'}</div>
                        <div class="item-meta">${item.product?.varian || '-'} | ${item.product?.ukuran || '-'}</div>
                    </div>
                    <div class="order-item-price">
                        <span class="qty-badge">×${item.qty}</span>
                        ${fmt(item.harga_total)}
                    </div>
                </div>
            `).join('');

            updateSummary();
        } catch (e) {
            el.innerHTML = '<div class="empty-state">Gagal memuat produk.</div>';
        }
    }

    // ── If mode = cart, load from actual cart API ────────────
    async function loadFromCart() {
        try {
            const res = await axios.get('/api/cart');
            const data = res.data?.data || {};
            const items = data.items || [];

            // Filter only selected items if we have cart_item_ids from URL
            const params = new URLSearchParams(window.location.search);
            const selectedRaw = params.getAll('items[]').map(r => {
                try { return JSON.parse(r); } catch { return null; }
            }).filter(Boolean);

            const selectedIds = selectedRaw.map(i => String(i.cart_item_id));

            const filtered = selectedIds.length
                ? items.filter(i => selectedIds.includes(String(i.cart_item_id)))
                : items;

            state.orderItems = filtered.map(item => ({
                product_id:   item.product_id,
                qty:          item.qty,
                harga_satuan: item.harga_satuan,
                harga_total:  item.harga_total,
                product:      item.product,
            }));

            state.subtotal = state.orderItems.reduce((s, i) => s + i.harga_total, 0);
            renderOrderItems();
            updateSummary();
        } catch (e) {
            document.getElementById('order-items').innerHTML =
                '<div class="empty-state">Gagal memuat item keranjang.</div>';
        }
    }

    function renderOrderItems() {
        const el = document.getElementById('order-items');
        if (!state.orderItems.length) {
            el.innerHTML = '<div class="empty-state">Tidak ada produk dipilih.</div>';
            return;
        }
        el.innerHTML = state.orderItems.map(item => `
            <div class="order-item">
                <img src="${item.product?.foto_url || (item.product?.foto ? '/storage/' + item.product.foto : '/img/placeholder.jpg')}" alt="${item.product?.nama_barang || ''}">
                <div class="order-item-info">
                    <div class="item-name">${item.product?.nama_barang || '-'}</div>
                    <div class="item-meta">${item.product?.varian || '-'} | ${item.product?.ukuran || '-'}</div>
                </div>
                <div class="order-item-price">
                    <span class="qty-badge">×${item.qty}</span>
                    ${fmt(item.harga_total)}
                </div>
            </div>
        `).join('');
    }

    // ── Summary ─────────────────────────────────────────────
    function updateSummary() {
        document.getElementById('sum-subtotal').textContent = fmt(state.subtotal);
        document.getElementById('sum-ongkir').textContent =
            state.selectedServiceCost > 0 ? fmt(state.selectedServiceCost) : '-';
        const total = state.subtotal + (state.selectedServiceCost || 0);
        document.getElementById('sum-total').textContent = fmt(total);
        updateOrderButton();
    }

    function updateOrderButton() {
        const btn = document.getElementById('btn-place-order');
        const ok = state.selectedAddressId
            && state.selectedCourier
            && state.selectedService
            && state.orderItems.length > 0;
        btn.disabled = !ok;
    }

    // ── Shipping cost ────────────────────────────────────────
    async function fetchShippingCost() {
    if (!state.selectedAddressId || !state.selectedCourier) return;

    const address = state.addresses.find(a => a.id == state.selectedAddressId);
    if (!address?.district_id) {
        document.getElementById('shipping-cost-display').innerHTML =
            '<i class="fas fa-exclamation-triangle" style="margin-right:6px;color:var(--warning)"></i>Address does not have a district_id';
        return;
    }

    const display = document.getElementById('shipping-cost-display');
    display.innerHTML = '<span class="spinner"></span> Fetching shipping cost...';
    display.className = 'shipping-cost-display';

    const weight = state.orderItems.reduce((s, i) => s + (i.qty * 1), 0) || 200;

    try {
        const res = await axios.post('/api/shipping/cost', {
            courier:     state.selectedCourier,
            origin:      '{{ config("app.store_district_id", "0") }}',
            destination: address.district_id,
            weight,
        });

        // Struktur Binderbyte: { data: { results: [ { costs: [...] } ] } }
        const results  = res.data?.data?.data?.results || [];
        const services = results.flatMap(r => r.costs || []);

        state.allServices = services;

        const sel = document.getElementById('service-select');
        sel.innerHTML = '<option value="">-- Choose Service --</option>';
        services.forEach(svc => {
            const cost = parseFloat(svc.price ?? 0);
            const etd  = svc.estimated ?? '-';
            const opt  = document.createElement('option');
            opt.value       = svc.service;
            opt.dataset.cost = cost;
            opt.textContent  = `${svc.service} – ${fmt(cost)} (${etd})`;
            sel.appendChild(opt);
        });

        document.getElementById('service-wrap').style.display = 'flex';

        if (services.length) {
            sel.selectedIndex = 1;
            sel.dispatchEvent(new Event('change'));
            display.className = 'shipping-cost-display loaded';
        } else {
            display.innerHTML = '<i class="fas fa-info-circle" style="margin-right:6px"></i>No services available for this courier.';
        }

    } catch (e) {
        console.log('Ongkir error:', e.response?.status, e.response?.data);
        display.innerHTML = '<i class="fas fa-exclamation-circle" style="margin-right:6px;color:var(--terracotta)"></i>Failed to fetch shipping cost. Please try again.';
        display.className = 'shipping-cost-display';
    }
}
    // Courier change
    document.getElementById('courier-select').addEventListener('change', function() {
        state.selectedCourier = this.value;
        state.selectedService = '';
        state.selectedServiceCost = 0;
        document.getElementById('service-wrap').style.display = 'none';
        updateSummary();
        if (state.selectedCourier && state.selectedAddressId) fetchShippingCost();
    });

    // Service change
    document.getElementById('service-select').addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        state.selectedService = this.value;
        state.selectedServiceCost = parseFloat(opt.dataset.cost || 0);
        const display = document.getElementById('shipping-cost-display');
        if (state.selectedService) {
            display.className = 'shipping-cost-display loaded';
            display.innerHTML = `<i class="fas fa-check-circle" style="margin-right:6px;color:var(--success)"></i>
                <strong>${state.selectedService}</strong>&nbsp;&mdash;&nbsp;${fmt(state.selectedServiceCost)}`;
        }
        updateSummary();
    });

    // ── Place Order ──────────────────────────────────────────
    document.getElementById('btn-place-order').addEventListener('click', async function() {
        hideAlert();
        this.disabled = true;
        this.innerHTML = '<span class="spinner"></span> Memproses...';
        this.classList.add('loading');

        try {
            let res;
            if (state.mode === 'cart') {
                res = await axios.post('/api/transactions/checkout', {
                    address_id:    state.selectedAddressId,
                    courier:       state.selectedCourier,
                    layanan_kurir: state.selectedService,
                    biaya_ongkir:  state.selectedServiceCost,
                });
            } else {
                const items = state.orderItems.map(i => ({
                    product_id: parseInt(i.product_id),
                    qty:        i.qty,
                }));
                res = await axios.post('/api/transactions', {
                    address_id:    state.selectedAddressId,
                    courier:       state.selectedCourier,
                    layanan_kurir: state.selectedService,
                    biaya_ongkir:  state.selectedServiceCost,
                    items,
                });
            }

            const trx = res.data?.data;
            showSuccessModal();

        } catch (e) {
            const msg = e.response?.data?.message || 'Gagal membuat pesanan. Silakan coba lagi.';
            showAlert(msg);
            this.disabled = false;
            this.textContent = 'Buat Pesanan';
            this.classList.remove('loading');
            updateOrderButton();
        }
    });

    function showSuccessModal() {
        const modal = document.getElementById('success-modal');
        modal.style.display = 'flex';

        let sisa = 5;
        const countdownEl = document.getElementById('modal-countdown');
        countdownEl.textContent = `Mengalihkan ke beranda dalam ${sisa} detik...`;

        const interval = setInterval(() => {
            sisa--;
            if (sisa <= 0) {
                clearInterval(interval);
                window.location.href = '/';
                return;
            }
            countdownEl.textContent = `Mengalihkan ke beranda dalam ${sisa} detik...`;
        }, 1000);
    }

    // ── Init ─────────────────────────────────────────────────
    parseSource();
    Promise.all([loadUser(), loadAddresses()]).then(() => {
        if (state.mode === 'cart') {
            loadFromCart();
        } else {
            loadOrderProducts();
        }
    });

})();
</script>
@endpush

</x-user.layout>