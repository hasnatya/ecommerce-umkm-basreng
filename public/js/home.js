const homeProductsContainer = document.getElementById('home-products');

function formatPrice(amount) {
    return `Rp${new Intl.NumberFormat('id-ID').format(amount)}`;
}

function renderHomeProducts(products) {
    if (!homeProductsContainer) return;

    if (products.length === 0) {
        homeProductsContainer.innerHTML = '<div class="loader">Produk tidak ditemukan.</div>';
        return;
    }

    // dedupe products by nama_barang (show one card per product name)
    const unique = [];
    const seen = new Set();
    products.forEach(p => {
        if (!seen.has(p.nama_barang)) {
            seen.add(p.nama_barang);
            unique.push(p);
        }
    });

    homeProductsContainer.innerHTML = unique
        .map((product) => {
            const imageUrl = product.foto_url || '/img/placeholder.jpg';
            
            return `
                <div class="pro">
                    <img src="${imageUrl}" alt="${product.nama_barang}" onerror="this.src='/img/placeholder.jpg'">
                    <div class="decs">
                        <span>Spicy Crunch</span>
                        <h5>${product.nama_barang}</h5>
                        <div class="star">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>${formatPrice(product.harga)}</h4>
                        <button class="cart-btn" data-product-id="${product.id}" data-product-name="${encodeURIComponent(product.nama_barang)}">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            `;
        })
        .join('');
}

// Update event listener - BUKA SIDEBAR, bukan langsung add to cart
if (homeProductsContainer) {
    homeProductsContainer.addEventListener('click', (event) => {
        const button = event.target.closest('.cart-btn');
        if (!button) return;
        
        const productName = decodeURIComponent(button.dataset.productName || '');
        const productId = button.dataset.productId;
        
        // open sidebar instead of direct add
        if (productName) {
            // use global sidebar helper
            if (typeof window.showProductSidebar === 'function') {
                window.showProductSidebar(productName, productId);
            } else {
                console.warn('showProductSidebar not loaded yet');
                // fallback: langsung add to cart
                addToCart(productId);
            }
        }
    });
}

function showHomeMessage(message, isError = true) {
    if (!homeProductsContainer) return;
    homeProductsContainer.innerHTML = `<div class="loader" style="color:${isError ? '#d32f2f' : '#0a7f3c'};">${message}</div>`;
}

async function loadHomeProducts() {
    if (!homeProductsContainer) return;

    try {
        const response = await axios.get('/api/products?per_page=50');
        const products = response.data?.data?.data || [];
        renderHomeProducts(products);
    } catch (error) {
        console.error('Error loading products:', error);
        showHomeMessage('Gagal memuat produk. Coba lagi nanti.');
    }
}

async function addToCart(productId) {
    try {
        const authToken = localStorage.getItem('auth_token');

        if (!authToken) {
            window.location.href = '/login';
            return;
        }

        axios.defaults.headers.common['Authorization'] = `Bearer ${authToken}`;
        await axios.post('/api/cart/items', {
            product_id: productId,
            qty: 1,
        });

        alert('Produk berhasil ditambahkan ke keranjang.');
    } catch (error) {
        if (error.response?.status === 401) {
            window.location.href = '/login';
            return;
        }

        const message = error.response?.data?.message || 'Gagal menambahkan produk ke keranjang.';
        alert(message);
    }
}

// Load products when page ready
loadHomeProducts();