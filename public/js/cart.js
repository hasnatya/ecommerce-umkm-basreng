const cartItemsBody = document.getElementById('cart-items-body');
const cartSubtotalElement = document.getElementById('cart-subtotal');
const cartTotalElement = document.getElementById('cart-total');
const checkoutButton = document.getElementById('checkout-button');

function formatPrice(amount) {
    return `Rp${new Intl.NumberFormat('id-ID').format(amount)}`;
}

function renderCartItems(items) {
    if (!cartItemsBody) return;
    
    if (items.length === 0) {
        cartItemsBody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:40px;">🛒 Your cart is empty</td></tr>';
        if (checkoutButton) checkoutButton.disabled = true;
        return;
    }
    
    cartItemsBody.innerHTML = items.map((item) => {
        const imageUrl = item.product?.foto_url || item.product?.foto ? (item.product.foto_url || `/storage/${item.product.foto}`) : '/img/placeholder.jpg';
        const variantText = item.variant_name || item.product?.varian || '-';
        const sizeText = item.size || item.product?.ukuran || '-';
        
        return `
            <tr data-cart-item-id="${item.cart_item_id}">
                <td><input type="checkbox" class="cart-select-item" data-cart-item-id="${item.cart_item_id}" data-price="${item.harga_satuan}" data-qty="${item.qty}"></td>
                <td><button class="remove-item" data-cart-item-id="${item.cart_item_id}"><i class="fas fa-trash-alt"></i></button></td>
                <td><img src="${imageUrl}" alt="${item.product?.nama_barang || ''}" width="70"></td>
                <td>
                    <div class="product-info">
                        <span class="product-name">${item.product?.nama_barang || '-'}</span>
                        <span class="product-variant">${variantText} | ${sizeText}</span>
                    </div>
                </td>
                <td>${formatPrice(item.harga_satuan)}</td>
                <td><input type="number" min="1" value="${item.qty}" class="cart-item-qty" data-cart-item-id="${item.cart_item_id}"></td>
                <td>${formatPrice(item.harga_total)}</td>
            </tr>
        `;
    }).join('');
    
     updateCartTotals(0);
    if (checkoutButton) checkoutButton.disabled = false;
}

function updateCartTotals(total) {
    if (cartSubtotalElement) {
        cartSubtotalElement.textContent = formatPrice(total);
    }
    if (cartTotalElement) {
        cartTotalElement.textContent = formatPrice(total);
    }
}

function showCartMessage(message) {
    if (!cartItemsBody) return;
    cartItemsBody.innerHTML = `<tr><td colspan="7">${message}</td></tr>`;
}

async function loadCart() {
    if (!cartItemsBody) return;

    try {
        const token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '/login';
            return;
        }

        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        const response = await axios.get('/api/cart');
        const data = response.data?.data || {};
        const items = data.items || [];

        renderCartItems(items);
        updateCartTotals(0);
    } catch (error) {
        if (error.response?.status === 401) {
            window.location.href = '/login';
            return;
        }
        console.error('Error loading cart:', error);
        showCartMessage('Failed to load cart. Please refresh the page.');
    }
}

async function changeCartQuantity(cartItemId, qty) {
    try {
        const token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '/login';
            return;
        }

        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        await axios.put(`/api/cart/items/${cartItemId}`, { qty });
        await loadCart();
    } catch (error) {
        if (error.response?.status === 401) {
            window.location.href = '/login';
            return;
        }
        alert(error.response?.data?.message || 'Failed to update item quantity.');
        await loadCart();
    }
}

async function removeCartItem(cartItemId) {
    try {
        const token = localStorage.getItem('auth_token');
        if (!token) {
            window.location.href = '/login';
            return;
        }

        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        await axios.delete(`/api/cart/items/${cartItemId}`);
        await loadCart();
    } catch (error) {
        if (error.response?.status === 401) {
            window.location.href = '/login';
            return;
        }
        alert(error.response?.data?.message || 'Failed to remove item from cart.');
    }
}

// Update selected items and checkout button
function updateCheckoutButtonState() {
    const selectedItems = document.querySelectorAll('.cart-select-item:checked');
    if (checkoutButton) {
        checkoutButton.disabled = selectedItems.length === 0;
    }

    let total = 0;
    selectedItems.forEach(cb => {
        total += parseFloat(cb.dataset.price || 0) * parseInt(cb.dataset.qty || 0);
    });
    updateCartTotals(total);
}

// Function to get selected cart items
function getSelectedCartItems() {
    const selected = [];
    document.querySelectorAll('.cart-select-item:checked').forEach(cb => {
        selected.push({
            cart_item_id: cb.dataset.cartItemId,
            price: parseFloat(cb.dataset.price),
            qty: parseInt(cb.dataset.qty)
        });
    });
    return selected;
}

// Event Listeners
if (cartItemsBody) {
    // Event untuk perubahan quantity
    cartItemsBody.addEventListener('change', (event) => {
        const input = event.target.closest('.cart-item-qty');
        if (!input) return;

        const cartItemId = input.dataset.cartItemId;
        const qty = Number(input.value);
        if (cartItemId && qty >= 1) {
            changeCartQuantity(cartItemId, qty);
        }
    });

    // Event untuk tombol remove
    cartItemsBody.addEventListener('click', (event) => {
        const button = event.target.closest('.remove-item');
        if (!button) return;

        const cartItemId = button.dataset.cartItemId;
        if (cartItemId) {
            if (confirm('Remove this product from the cart?')) {
                removeCartItem(cartItemId);
            }
        }
    });

    // Event untuk checkbox item
    cartItemsBody.addEventListener('change', (e) => {
        if (e.target.classList.contains('cart-select-item')) {
            updateCheckoutButtonState();
            
            // Update select all checkbox state
            const selectAllCheckbox = document.getElementById('select-all-cart');
            if (selectAllCheckbox) {
                const allCheckboxes = document.querySelectorAll('.cart-select-item');
                const checkedCheckboxes = document.querySelectorAll('.cart-select-item:checked');
                selectAllCheckbox.checked = allCheckboxes.length === checkedCheckboxes.length;
            }
        }
    });
}

// Select all checkbox functionality
const selectAllCheckbox = document.getElementById('select-all-cart');
if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('change', (e) => {
        const checkboxes = document.querySelectorAll('.cart-select-item');
        checkboxes.forEach(cb => cb.checked = e.target.checked);
        updateCheckoutButtonState();
    });
}

// Checkout button handler
if (checkoutButton) {
    checkoutButton.addEventListener('click', async () => {
        const selectedItems = getSelectedCartItems();
        if (selectedItems.length === 0) {
            alert('Select at least one product to checkout');
            return;
        }
        
        // Redirect ke halaman checkout dengan data selected items
        const params = new URLSearchParams();
        selectedItems.forEach(item => {
            params.append('items[]', JSON.stringify(item));
        });
        window.location.href = `/checkout?${params.toString()}`;
    });
}

// Load cart on page ready
loadCart();