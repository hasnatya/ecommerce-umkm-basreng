@section('title', 'Home')
<x-user.layout>
<section id="hero">
    <h4>Signature Spicy Collection</h4>
    <h2>Crunch That Hits Different</h2>
    <h1>SPICY CRUNCH</h1>
    <p>Perfectly seasoned snacks with bold flavor and irresistible crispiness.</p>
    <button>Explore Menu</button>
</section>

<section id="feature" class="section-p1">
    <h2>Spicy Crunch</h2>
    <div class="fe-container">
        <div class="fe-box">
            <img src="{{asset('img/gambar1.jpg')}}" alt="">
            <h6>Signature Recipe</h6>
        </div>
        <div class="fe-box">
            <img src="{{asset('img/gambar2.jpg')}}" alt="">
            <h6>Smoky Spices</h6>
        </div>
        <div class="fe-box">
            <img src="{{asset('img/gambar3.jpg')}}" alt="">
            <h6>Crunch Perfection</h6>
        </div>
        <div class="fe-box">
            <img src="{{asset('img/gambar4.png')}}" alt="">
            <h6>Handcrafted Taste</h6>
        </div>
        <div class="fe-box">
            <img src="{{asset('img/gambar5.jpg')}}" alt="">
            <h6>Fiery Satisfaction</h6>
        </div>
    </div>
</section>

<section id="product1" class="section-p1">
    <h2>Our Menu's</h2>
    <p>Where Spice Meets Crunchy</p>
    <div class="pro-container" id="home-products">
        <div class="loader">Memuat produk...</div>
    </div>
</section>

<!-- Product Sidebar -->
<div id="product-sidebar" class="product-sidebar" aria-hidden="true">
    <button id="ps-close" class="ps-close"><i class="fas fa-times"></i></button>
    
    <div class="ps-body">
        <div class="ps-media">
            <img id="ps-image" src="/img/placeholder.jpg" alt="Product image">
        </div>
        <div class="ps-info">
            <h3 id="ps-name">Product Name</h3>
            <p class="muted" id="ps-desc">Product description will appear here...</p>
        </div>
    </div>
    
    <div class="ps-details">
        <div class="ps-price">
            <span id="ps-price">Rp0</span>
        </div>
        
        <div class="ps-options">
            <div class="ps-option-group">
                <label>Variant</label>
                <select id="ps-variant-select">
                    <option value="">Loading...</option>
                </select>
            </div>
            <div class="ps-option-group">
                <label>Size</label>
                <select id="ps-size-select">
                    <option value="">Loading...</option>
                </select>
            </div>
            <div class="ps-option-group">
                <label>Quantity</label>
                <input type="number" id="ps-qty" value="1" min="1">
            </div>
        </div>
        
        <div class="ps-actions">
            <button id="ps-add-cart" class="btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
            <button id="ps-buy" class="btn primary"><i class="fas fa-bolt"></i> Buy Now</button>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/home.js') }}"></script>
    <script src="{{ asset('js/product-sidebar.js') }}"></script>
@endpush

</x-user.layout>