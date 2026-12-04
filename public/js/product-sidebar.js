(function(){
    const sidebar = document.getElementById('product-sidebar');
    if (!sidebar) return;

    const closeBtn = document.getElementById('ps-close');
    const imgEl = document.getElementById('ps-image');
    const nameEl = document.getElementById('ps-name');
    const variantLabel = document.getElementById('ps-variant');
    const priceEl = document.getElementById('ps-price');
    const descEl = document.getElementById('ps-desc');
    const variantSelect = document.getElementById('ps-variant-select');
    const sizeSelect = document.getElementById('ps-size-select');
    const qtyInput = document.getElementById('ps-qty');
    const addCartBtn = document.getElementById('ps-add-cart');
    const buyBtn = document.getElementById('ps-buy');

    let currentProducts = []; // variants list
    let selectedProductId = null;

    function openSidebar(){
        sidebar.classList.add('open');
        sidebar.setAttribute('aria-hidden','false');
    }
    function closeSidebar(){
        sidebar.classList.remove('open');
        sidebar.setAttribute('aria-hidden','true');
    }

    closeBtn?.addEventListener('click', closeSidebar);

    // Called by other scripts to show product variants by name
    window.showProductSidebar = async function(productName, exampleProductId){
        try {
            // Fetch variants by search
            const response = await axios.get('/api/products', { params: { search: productName, per_page: 50 } });
            const products = response.data?.data?.data || [];
            if (!products.length) {
                alert('Produk tidak ditemukan');
                return;
            }

            currentProducts = products;

            // Populate UI with first product
            const first = products[0];
            selectedProductId = first.id;
            imgEl.src = first.foto_url || (first.foto ? `/storage/${first.foto}` : '/img/placeholder.jpg');
            nameEl.textContent = first.nama_barang;
            priceEl.textContent = `Rp${new Intl.NumberFormat('id-ID').format(first.harga)}`;
            descEl.textContent = first.deskripsi || '';

            // Build variant list: display only part after hyphen if pattern like "spicy crunch - pedas gila"
            variantSelect.innerHTML = '';
            const variantSet = [];
            products.forEach(p => {
                // derive display name
                let label = p.varian || p.nama_barang;
                if (label.includes(' - ')) label = label.split(' - ').pop().trim();
                if (!variantSet.includes(label)) variantSet.push(label);
            });
            variantSet.forEach((v, idx) => {
            const opt = document.createElement('option');
            opt.value = v;
            opt.textContent = v;
            variantSelect.appendChild(opt);
        });

        updateSizeOptionsForVariant(variantSet[0]);

        // select change handlers to pick a variant product id
        function pickBestMatch() {
            const selVar = variantSelect.value;
            const selSize = sizeSelect.value;
            
            // Filter berdasarkan varian yang dipilih
            const filteredByVariant = products.filter(p => {
                let varLabel = p.varian || p.nama_barang;
                if (varLabel.includes(' - ')) varLabel = varLabel.split(' - ').pop().trim();
                return varLabel === selVar;
            });
            
            if (filteredByVariant.length === 0) {
                console.warn('No products found for variant:', selVar);
                return;
            }
            
            // Cari produk dengan ukuran yang dipilih
            let found = filteredByVariant.find(p => p.ukuran === selSize);
            
            // Jika tidak ditemukan, ambil produk pertama dari varian tersebut
            if (!found) {
                found = filteredByVariant[0];
                // Sync ukuran di dropdown dengan ukuran yang tersedia
                if (found && found.ukuran) {
                    const sizeOptions = Array.from(sizeSelect.options);
                    const sizeExists = sizeOptions.some(opt => opt.value === found.ukuran);
                    if (sizeExists) {
                        sizeSelect.value = found.ukuran;
                    }
                }
            }
            
            if (!found) {
                console.warn('No product found for variant:', selVar, 'size:', selSize);
                return;
            }
            
            selectedProductId = found.id;
            imgEl.src = found.foto_url || (found.foto ? `/storage/${found.foto}` : '/img/placeholder.jpg');
            priceEl.textContent = `Rp${new Intl.NumberFormat('id-ID').format(found.harga)}`;
            descEl.textContent = found.deskripsi || '';
        }

        // Fungsi terpisah untuk update opsi ukuran berdasarkan varian
        function updateSizeOptionsForVariant(selectedVariant) {
            // Filter produk berdasarkan varian yang dipilih
            const filteredByVariant = products.filter(p => {
                let varLabel = p.varian || p.nama_barang;
                if (varLabel.includes(' - ')) varLabel = varLabel.split(' - ').pop().trim();
                return varLabel === selectedVariant;
            });
            
            // Ambil ukuran unik dari varian ini
            const availableSizes = [...new Set(filteredByVariant.map(p => p.ukuran).filter(Boolean))];
            
            if (availableSizes.length > 0) {
                // Simpan ukuran yang sedang dipilih sebelumnya
                const currentSize = sizeSelect.value;
                
                // Reset dropdown ukuran
                sizeSelect.innerHTML = '';
                availableSizes.forEach(size => {
                    const opt = document.createElement('option');
                    opt.value = size;
                    opt.textContent = size;
                    sizeSelect.appendChild(opt);
                });
                
                // Set ukuran ke yang sebelumnya jika masih tersedia, atau ke yang pertama
                if (currentSize && availableSizes.includes(currentSize)) {
                    sizeSelect.value = currentSize;
                } else {
                    sizeSelect.value = availableSizes[0];
                }
            } else {
                // Jika tidak ada ukuran, tampilkan default
                sizeSelect.innerHTML = '<option value="Default">Default</option>';
            }
            
            // Trigger pickBestMatch untuk update harga dan gambar
            pickBestMatch();
        }

        // Modified variant change handler
        variantSelect.onchange = () => {
            const selectedVariant = variantSelect.value;
            updateSizeOptionsForVariant(selectedVariant);
        };

        // Modified size change handler
        sizeSelect.onchange = () => {
            pickBestMatch();
        };

            openSidebar();
        } catch (err) {
            console.error(err);
            alert('Gagal memuat detail produk.');
        }
    };

    // Add to cart
    addCartBtn?.addEventListener('click', async () => {
        try {
            const token = localStorage.getItem('auth_token');
            if (!token) { window.location.href = '/login'; return; }
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            const qty = Number(qtyInput.value) || 1;
            await axios.post('/api/cart/items', { product_id: selectedProductId, qty });
            alert('Produk ditambahkan ke keranjang');
            closeSidebar();
        } catch (err) {
            console.error(err);
            if (err.response?.status === 401) { window.location.href = '/login'; return; }
            alert(err.response?.data?.message || 'Gagal menambahkan ke keranjang');
        }
    });

    // Buy now -> redirect to quick checkout with item in query
    buyBtn?.addEventListener('click', () => {
        const qty = Number(qtyInput.value) || 1;
        const params = new URLSearchParams({ product_id: selectedProductId, qty });
        window.location.href = `/checkout?${params.toString()}`;
    });
})();