<!-- detailproduct.blade.php yang DINAMIS -->
@section('title', 'Product Detail')
<x-user.layout>

@php
    $product = $product ?? null; // Dari controller
@endphp

<section id="details" class="section-p1">
    <div class="single-pro-img">
        <img src="{{ $product->foto_url ?? '/img/placeholder.jpg' }}" width="100%" id="MainImg" alt="">
    </div>

    <div class="single-pro-details">
        <h6>Home / Snack</h6>
        <h4>{{ $product->nama_barang ?? 'Product Name' }}</h4>
        <h2>Rp{{ number_format($product->harga ?? 0, 0, ',', '.') }}</h2>
        
        <select id="product-variant">
            <option value="">Pilih Varian</option>
            @foreach($variants ?? [] as $variant)
                <option value="{{ $variant->id }}" data-price="{{ $variant->harga }}">
                    {{ $variant->varian }} - {{ $variant->ukuran ?? 'Default' }}
                </option>
            @endforeach
        </select>
        
        <input type="number" id="product-qty" value="1" min="1">
        <button class="normal" id="add-to-cart-detail">Add To Cart</button>
        <h4>Product Details</h4>
        <span>{{ $product->deskripsi ?? 'Deskripsi produk akan muncul di sini.' }}</span>
    </div>
</section>

@push('scripts')
<script>
    document.getElementById('add-to-cart-detail')?.addEventListener('click', async () => {
        const variantSelect = document.getElementById('product-variant');
        const productId = variantSelect.value;
        const qty = document.getElementById('product-qty').value;
        
        if (!productId) {
            alert('Pilih varian terlebih dahulu');
            return;
        }
        
        const token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '/login';
            return;
        }
        
        try {
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            await axios.post('/api/cart/items', { product_id: productId, qty: parseInt(qty) });
            alert('Produk ditambahkan ke keranjang');
        } catch (err) {
            console.error(err);
            alert(err.response?.data?.message || 'Gagal menambahkan ke keranjang');
        }
    });
</script>
@endpush

</x-user.layout>