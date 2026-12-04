<x-user.layout title="Cart">
    <section id="page-header">
        <h2>Shopping Cart</h2>
        <p>Lihat dan kelola produk di keranjang Anda.</p>
    </section>

    <section id="cart" class="section-p1">
        <table width="100%">
            <thead>
            <tr>
            <th><input type="checkbox" id="select-all-cart"></th> 
            <th>Remove</th>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
    </thead>
            <tbody id="cart-items-body">
                <tr>
                    <td colspan="7">Load Cart...</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="cart-add" class="section-p1">
        <div id="coupon">
            <h3>Apply Coupon</h3>
            <div>
                <input type="text" placeholder="Enter Your Coupon">
                <button class="normal">Apply</button>
            </div>
        </div>

        <div id="subtotal">
            <h3>Cart Totals</h3>
            <table>
                <tr>
                    <td>Cart Subtotal</td>
                    <td id="cart-subtotal">Rp0</td>
                </tr>
                <tr>
                    <td><strong>Total</strong></td>
                    <td id="cart-total"><strong>Rp0</strong></td>
                </tr>
            </table>
            <button class="normal" id="checkout-button" disabled>Checkout</button>
        </div>
    </section>

    @push('scripts')
        <script src="{{ asset('js/cart.js') }}"></script>
    @endpush
</x-user.layout>