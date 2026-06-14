$(function () {
    const cartKey = 'babycare-cart';

    function getCart() {
        return JSON.parse(localStorage.getItem(cartKey) || '[]');
    }

    function saveCart(cart) {
        localStorage.setItem(cartKey, JSON.stringify(cart));
    }

    function updateCartCount() {
        const count = getCart().reduce((sum, item) => sum + item.quantity, 0);
        if ($('#cart-count').length) {
            $('#cart-count').text(count);
        }
    }

    function formatPrice(value) {
        return '₹' + Number(value).toFixed(2);
    }

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function showMessage(message, type = 'info') {
        const alert = $('<div>').addClass('alert').text(message);
        if (type === 'error') {
            alert.css({ background: '#ffe7e7', color: '#7d2323', borderColor: '#f2c2c2' });
        }
        $('main .container').prepend(alert);
        setTimeout(() => alert.fadeOut(300, () => alert.remove()), 4000);
    }

    function renderProducts(products) {
        const grid = $('#products-grid');
        if (!grid.length) return;
        grid.empty();
        products.forEach(product => {
            const card = $(
                `<article class="product-card">
                    <img src="${product.image}" alt="${product.name}" />
                    <div class="product-content">
                        <h3>${product.name}</h3>
                        <p>${product.description}</p>
                        <div class="price">${formatPrice(product.price)}</div>
                        <div class="product-actions">
                            <a class="btn" href="product.html?id=${product.id}">View Details</a>
                            <div style="display:flex;gap:8px;margin-top:8px">
                                <input type="number" min="1" value="1" class="qty-input" data-id="${product.id}" style="width:80px;padding:8px;border-radius:8px;border:1px solid #e5e5e5;" />
                                <button class="btn add-to-cart" data-id="${product.id}">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>`
            );
            grid.append(card);
        });
    }

    function renderHeroProducts(products) {
        const hero = $('#hero-products');
        if (!hero.length) return;
        hero.empty();
        // show up to 4 products
        products.slice(0, 4).forEach(product => {
            const card = $(
                `<div class="card">
                    <img src="${product.image}" alt="${product.name}" />
                    <h4>${product.name}</h4>
                    <div class="price">${formatPrice(product.price)}</div>
                </div>`
            );
            hero.append(card);
        });
    }

    // Client-side search + filter
    $('#product-search').on('input', function () {
        const q = $(this).val().trim().toLowerCase();
        const cards = $('#products-grid .product-card');
        if (!q) {
            cards.show();
            return;
        }
        cards.each(function () {
            const name = $(this).find('h3').text().toLowerCase();
            const desc = $(this).find('p').text().toLowerCase();
            if (name.includes(q) || desc.includes(q)) $(this).show(); else $(this).hide();
        });
    });

    function getQueryParam(param) {
        const params = new URLSearchParams(window.location.search);
        return params.get(param);
    }

    function renderProductDetail(product) {
        if (!product) {
            $('#product-detail').addClass('hidden');
            $('#product-error').removeClass('hidden');
            return;
        }
        $('#detail-name').text(product.name);
        $('#detail-category').text(product.category);
        $('#detail-price').text(formatPrice(product.price));
        $('#detail-description').text(product.description);
        $('.detail-image').html(`<img src="${product.image}" alt="${product.name}" />`);
        $('#detail-add-to-cart')
            .attr('data-id', product.id)
            .attr('data-name', product.name)
            .attr('data-price', product.price);
        $('#product-detail').removeClass('hidden');
        $('#product-error').addClass('hidden');
    }

    function loadProductDetail() {
        const detailSection = $('#product-detail');
        if (!detailSection.length) return;
        const id = getQueryParam('id');
        if (!id) {
            renderProductDetail(null);
            return;
        }

        // Try PHP API first, fall back to static products.json when unavailable
        $.getJSON(`api-products.php?id=${encodeURIComponent(id)}`).done(response => {
            if (response.product) {
                const product = response.product;
                if (!product.image) {
                    product.image = 'https://via.placeholder.com/400x300?text=Baby+Product';
                }
                renderProductDetail(product);
            } else {
                renderProductDetail(null);
            }
        }).fail(() => {
            $.getJSON('products.json').done(localResp => {
                const product = (localResp.products || []).find(p => String(p.id) === String(id));
                if (product) renderProductDetail(product);
                else renderProductDetail(null);
            }).fail(() => renderProductDetail(null));
        });
    }

    function loadProducts() {
        const grid = $('#products-grid');
        if (!grid.length) return;
        // Try PHP API first, then fall back to static products.json for static server compatibility
        $.getJSON('api-products.php').done(response => {
            if (response.products) {
                response.products.forEach(product => {
                    if (!product.image) {
                        product.image = 'https://via.placeholder.com/400x300?text=Baby+Product';
                    }
                });
                renderProducts(response.products);
                renderHeroProducts(response.products);
            }
        }).fail(() => {
            $.getJSON('products.json').done(response => {
                const products = response.products || [];
                products.forEach(product => {
                    if (!product.image) product.image = 'https://via.placeholder.com/400x300?text=Baby+Product';
                });
                renderProducts(products);
                renderHeroProducts(products);
            }).fail(() => {
                showMessage('Unable to load products at the moment.', 'error');
            });
        });
    }

    function addToCart(product) {
        const cart = getCart();
        const existing = cart.find(item => item.id === product.id);
        const qty = Number(product.quantity) || 1;
        if (existing) {
            existing.quantity = (Number(existing.quantity) || 0) + qty;
        } else {
            cart.push({ ...product, quantity: qty });
        }
        saveCart(cart);
        updateCartCount();
        showMessage(`${product.name} added to cart.`);
    }

    function renderCheckout() {
        const cart = getCart();
        const cartItems = $('#cart-items');
        const checkoutSection = $('#checkout-section');
        const cartEmpty = $('#cart-empty');
        if (!cartItems.length) return;

        if (!cart.length) {
            cartEmpty.removeClass('hidden');
            checkoutSection.addClass('hidden');
            return;
        }
        cartEmpty.addClass('hidden');
        checkoutSection.removeClass('hidden');

        cartItems.empty();
        let total = 0;
        cart.forEach(item => {
            total += item.price * item.quantity;
            const line = $(
                `<li>
                    <div>
                        <strong>${item.name}</strong>
                        <span>${item.quantity} × ${formatPrice(item.price)}</span>
                    </div>
                    <button class="remove-item" data-id="${item.id}">Remove</button>
                </li>`
            );
            cartItems.append(line);
        });
        $('#cart-total').text(formatPrice(total));
    }

    function getOrderConfirmation() {
        if (!window.sessionStorage) return null;
        const raw = sessionStorage.getItem('babycare-last-order');
        if (!raw) return null;
        try {
            return JSON.parse(raw);
        } catch (e) {
            return null;
        }
    }

    function renderOrderConfirmation() {
        const confirmationContainer = $('#order-confirmation');
        if (!confirmationContainer.length) return;
        const order = getOrderConfirmation();
        if (!order) {
            confirmationContainer.html(`
                <div class="panel">
                    <h2>Order confirmation unavailable</h2>
                    <p>We could not load your order details right now. Please return to <a href="products.html">Products</a> and try again.</p>
                </div>
            `);
            return;
        }

        const safeOrderId = escapeHtml(order.orderId);
        const safeCreatedAt = escapeHtml(order.createdAt);
        const safeEmail = escapeHtml(order.email);
        const safeAddress = escapeHtml(order.address);
        const lines = order.items.map(item => {
            const quantity = Number(item.quantity) || 1;
            const unitPrice = Number(item.price) || 0;
            const lineTotal = quantity * unitPrice;
            return `
                <li>
                    <div>
                        <strong>${escapeHtml(item.name)}</strong>
                        <span>Qty: ${quantity} | Unit: ${formatPrice(unitPrice)}</span>
                    </div>
                    <span>${formatPrice(lineTotal)}</span>
                </li>
            `;
        }).join('');
        const safePayment = escapeHtml(order.paymentMethod || 'Cash on Delivery');
        const isCod = (order.paymentMethod || '').toLowerCase().includes('cash');
        const paymentBadgeClass = isCod ? 'cod' : 'online';
        const paymentIcon = isCod ? '💵' : '💳';
        confirmationContainer.html(`
            <div class="panel">
                <div class="order-success">
                    <h1>Thank you for your order!</h1>
                    <p>Your order <strong>#${safeOrderId}</strong> is confirmed.</p>
                    <p>We are preparing your package and will email the shipping details to <strong>${safeEmail}</strong>.</p>
                </div>
                <section class="order-summary">
                    <h2>Order summary</h2>
                    <div class="order-info-row"><span>Order number</span><span>#${safeOrderId}</span></div>
                    <div class="order-info-row"><span>Order date</span><span>${safeCreatedAt}</span></div>
                    <div class="order-info-row"><span>Shipping to</span><span>${safeAddress}</span></div>
                    <div class="order-info-row"><span>Payment method</span><span class="payment-badge ${paymentBadgeClass}">${paymentIcon} ${safePayment}</span></div>
                    <div class="order-info-row"><span>Total</span><span>${formatPrice(order.total)}</span></div>
                    <h3>Ordered products</h3>
                    <ul class="order-items">${lines}</ul>
                    <a class="btn" href="products.html">Continue Shopping</a>
                </section>
            </div>
        `);
        sessionStorage.removeItem('babycare-last-order');
    }

    function clearCart() {
        localStorage.removeItem(cartKey);
        updateCartCount();
    }

    $(document).on('click', '.add-to-cart', function () {
        const id = Number($(this).data('id'));
        const name = $(this).data('name') || $(this).closest('.product-card').find('h3').text();
        const priceText = $(this).data('price') || $(this).closest('.product-card').find('.price').text();
        const price = Number(String(priceText).replace(/[^0-9.-]+/g, '')) || 0;
        const qtyInput = $(this).closest('.product-card').find('.qty-input');
        const qty = qtyInput.length ? Math.max(1, Number(qtyInput.val()) || 1) : 1;
        addToCart({ id, name, price, quantity: qty });
    });

    $(document).on('click', '.remove-item', function () {
        const id = Number($(this).data('id'));
        const cart = getCart().filter(item => item.id !== id);
        saveCart(cart);
        renderCheckout();
        updateCartCount();
    });

    // Payment method selection toggle
    $(document).on('change', 'input[name="paymentMethod"]', function () {
        $('.payment-option').removeClass('selected');
        $(this).closest('.payment-option').addClass('selected');
    });

    $('#checkout-form').on('submit', function (event) {
        event.preventDefault();
        const cart = getCart();
        if (!cart.length) {
            showMessage('Your cart is empty.', 'error');
            return;
        }
        const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const payload = {
            customerName: $('#customerName').val().trim(),
            email: $('#email').val().trim(),
            address: $('#address').val().trim(),
            paymentMethod: $('input[name="paymentMethod"]:checked').val() || 'Cash on Delivery',
            items: cart,
            total,
        };

        $.ajax({
            url: 'order.php',
            method: 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            dataType: 'json',
        }).done(response => {
            if (response.success) {
                const confirmedOrder = {
                    orderId: response.order_id || Math.floor(Date.now() / 1000),
                    createdAt: response.created_at || new Date().toLocaleString(),
                    email: payload.email,
                    address: payload.address,
                    paymentMethod: payload.paymentMethod,
                    total: payload.total,
                    items: payload.items
                };
                sessionStorage.setItem('babycare-last-order', JSON.stringify(confirmedOrder));
                clearCart();
                renderCheckout();
                window.location.href = 'order-confirmation.html';
            } else {
                $('#checkout-message').removeClass('hidden').addClass('alert error').text(response.message || 'Unable to complete order.');
            }
        }).fail(() => {
            $('#checkout-message').removeClass('hidden').addClass('alert error').text('Order service unavailable. Please run the full PHP backend to complete checkout.');
        });
    });

    updateCartCount();
    loadProductDetail();
    loadProducts();
    renderCheckout();
    renderOrderConfirmation();
});
