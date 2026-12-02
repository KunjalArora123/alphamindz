<div class="cart-header-banner" style="background: #f8f9fa; padding: 50px 20px; text-align: center; border-bottom: 1px solid #e9ecef;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
        <h1 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; color: #2c3e50; margin-bottom: 10px;">Your Shopping Cart</h1>
        <p style="color: #6c757d; font-size: 1rem;">Review your selected e-books, products, and assessment tests before checkout.</p>
    </div>
</div>

<div class="container" style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <?php if($this->session->flashdata('error')): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px 20px; border-radius: 6px; margin-bottom: 25px; border: 1px solid #f5c6cb;">
            <i class="ri-error-warning-line"></i> <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('success')): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px 20px; border-radius: 6px; margin-bottom: 25px; border: 1px solid #c3e6cb;">
            <i class="ri-checkbox-circle-line"></i> <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if(!empty($cart)): ?>
        <div class="cart-wrapper" style="display: grid; grid-template-columns: 1fr 340px; gap: 30px; align-items: start;">
            
            <!-- Cart Items List -->
            <div class="cart-items-section">
                <div class="cart-table-container" style="background: #fff; border: 1px solid #e9ecef; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                    <div style="padding: 20px; background: #f8f9fa; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 600; color: #2c3e50; font-size: 1.1rem;">Cart Items (<?php echo count($cart); ?>)</span>
                        <a href="<?php echo site_url('cart/clear'); ?>" onclick="return confirm('Clear all items from your cart?');" style="color: #e74c3c; text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                            <i class="ri-delete-bin-line"></i> Clear Cart
                        </a>
                    </div>

                    <div class="cart-items-list">
                        <?php foreach($cart as $item): ?>
                            <div class="cart-item-row" id="row_<?php echo $item['key']; ?>" style="display: flex; align-items: center; justify-content: space-between; padding: 20px; border-bottom: 1px solid #f1f3f5; gap: 20px; flex-wrap: wrap;">
                                
                                <div style="display: flex; align-items: center; gap: 15px; flex: 1; min-width: 250px;">
                                    <div style="width: 60px; height: 60px; background: #f1f3f5; border-radius: 6px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;">
                                        <?php if(!empty($item['image_url'])): ?>
                                            <img src="<?php echo $item['image_url']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" style="width: 100%; height: 100%; object-fit: contain;">
                                        <?php elseif($item['type'] === 'assessment'): ?>
                                            <i class="ri-file-list-3-line" style="font-size: 1.8rem; color: #3498db;"></i>
                                        <?php else: ?>
                                            <i class="ri-book-2-line" style="font-size: 1.8rem; color: #2ecc71;"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="margin-bottom: 4px;">
                                            <?php if($item['type'] === 'assessment'): ?>
                                                <span style="background: #ebf5fb; color: #2980b9; font-size: 0.75rem; font-weight: 600; padding: 2px 8px; border-radius: 4px; display: inline-block; margin-bottom: 4px;">Assessment Test</span>
                                            <?php elseif($item['type'] === 'course'): ?>
                                                <span style="background: #fdf2e9; color: #d35400; font-size: 0.75rem; font-weight: 600; padding: 2px 8px; border-radius: 4px; display: inline-block; margin-bottom: 4px;">Course</span>
                                            <?php else: ?>
                                                <span style="background: #eafaf1; color: #27ae60; font-size: 0.75rem; font-weight: 600; padding: 2px 8px; border-radius: 4px; display: inline-block; margin-bottom: 4px;">Product</span>
                                            <?php endif; ?>
                                        </div>
                                        <h4 style="margin: 0; font-size: 1rem; color: #2c3e50; font-weight: 600;">
                                            <?php echo htmlspecialchars($item['title']); ?>
                                        </h4>
                                        <div style="font-size: 0.9rem; color: #7f8c8d; margin-top: 2px;">
                                            Price: ₹<?php echo number_format($item['price'], 2); ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quantity Controls -->
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <?php if($item['type'] === 'assessment' || $item['type'] === 'course'): ?>
                                        <span style="font-size: 0.85rem; color: #7f8c8d; background: #f8f9fa; padding: 6px 12px; border-radius: 4px; border: 1px solid #dee2e6;">Single Access</span>
                                    <?php else: ?>
                                        <div style="display: flex; align-items: center; border: 1px solid #ced4da; border-radius: 4px; overflow: hidden;">
                                            <button type="button" onclick="updateQty('<?php echo $item['key']; ?>', <?php echo $item['qty'] - 1; ?>)" style="background: #f8f9fa; border: none; padding: 6px 12px; cursor: pointer; color: #495057;">-</button>
                                            <input type="text" value="<?php echo $item['qty']; ?>" readonly style="width: 40px; text-align: center; border: none; font-size: 0.9rem; font-weight: 600;">
                                            <button type="button" onclick="updateQty('<?php echo $item['key']; ?>', <?php echo $item['qty'] + 1; ?>)" style="background: #f8f9fa; border: none; padding: 6px 12px; cursor: pointer; color: #495057;">+</button>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Item Total & Remove -->
                                <div style="display: flex; align-items: center; gap: 20px;">
                                    <div style="font-weight: 700; color: #2c3e50; font-size: 1.1rem; min-width: 90px; text-align: right;">
                                        ₹<span id="subtotal_<?php echo $item['key']; ?>"><?php echo number_format($item['price'] * $item['qty'], 2); ?></span>
                                    </div>
                                    <a href="<?php echo site_url('cart/remove/' . $item['key']); ?>" style="color: #adb5bd; text-decoration: none; font-size: 1.2rem; transition: color 0.2s;" onmouseover="this.style.color='#e74c3c'" onmouseout="this.style.color='#adb5bd'">
                                        <i class="ri-close-circle-line"></i>
                                    </a>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <a href="<?php echo site_url('shop'); ?>" style="color: #3498db; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="ri-arrow-left-line"></i> Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="cart-summary-section" style="background: #fff; border: 1px solid #e9ecef; border-radius: 8px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                <h3 style="font-family: 'Playfair Display', serif; margin: 0 0 20px 0; color: #2c3e50; font-size: 1.4rem;">Order Summary</h3>
                
                <!-- Coupon Code Box -->
                <div class="coupon-section" style="margin-bottom: 20px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 14px;">
                    <div style="font-size: 0.88rem; font-weight: 600; color: #334155; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
                        <i class="ri-coupon-3-line" style="color: #2563eb; font-size: 1.05rem;"></i> Have a Coupon Code?
                    </div>

                    <?php if(!empty($applied_coupon)): ?>
                        <!-- Applied Coupon State -->
                        <div id="appliedCouponBox" style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 6px; padding: 10px 12px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <span style="font-weight: 700; color: #065f46; font-family: monospace; font-size: 0.95rem; background: #d1fae5; padding: 2px 8px; border-radius: 4px; letter-spacing: 0.5px;">
                                    <?php echo htmlspecialchars($applied_coupon['code']); ?>
                                </span>
                                <div style="font-size: 0.78rem; color: #047857; margin-top: 3px;">
                                    <i class="ri-check-line"></i> <?php echo ($applied_coupon['discount_type'] === 'percentage') ? floatval($applied_coupon['discount_value']) . '% OFF' : '₹' . number_format($applied_coupon['discount_value'], 2) . ' OFF'; ?> applied
                                </div>
                            </div>
                            <button type="button" onclick="removeCoupon()" title="Remove coupon" style="background: none; border: none; color: #ef4444; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; border-radius: 4px; transition: background 0.2s;" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='none'">
                                <i class="ri-close-line"></i> Remove
                            </button>
                        </div>
                    <?php else: ?>
                        <!-- Coupon Input Form -->
                        <div id="couponInputContainer">
                            <form id="couponForm" onsubmit="applyCoupon(event)" style="display: flex; gap: 8px;">
                                <input type="text" 
                                       id="couponCodeInput" 
                                       name="coupon_code" 
                                       placeholder="Enter coupon code" 
                                       required
                                       style="flex: 1; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.88rem; text-transform: uppercase; font-family: monospace; font-weight: 700; outline: none; letter-spacing: 0.5px; box-sizing: border-box;"
                                       oninput="this.value = this.value.toUpperCase()">
                                <button type="submit" 
                                        id="btnApplyCoupon" 
                                        style="background: #2563eb; color: #ffffff; border: none; padding: 9px 16px; border-radius: 6px; font-weight: 600; font-size: 0.88rem; cursor: pointer; white-space: nowrap; transition: background 0.2s;"
                                        onmouseover="this.style.background='#1d4ed8'"
                                        onmouseout="this.style.background='#2563eb'">
                                    Apply
                                </button>
                            </form>
                            <div id="couponMsg" style="margin-top: 8px; font-size: 0.82rem; display: none;"></div>
                        </div>
                    <?php endif; ?>

                    <!-- Public Available Coupons List -->
                    <?php if(!empty($public_coupons) && empty($applied_coupon)): ?>
                        <div style="margin-top: 14px; border-top: 1px dashed #cbd5e1; padding-top: 12px;">
                            <div style="font-size: 0.8rem; font-weight: 700; color: #1e3a8a; margin-bottom: 8px; display: flex; align-items: center; gap: 4px;">
                                <i class="ri-gift-line" style="color: #2563eb;"></i> Available Offers & Coupons:
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <?php foreach($public_coupons as $pc): ?>
                                    <div style="background: #ffffff; border: 1px dashed #93c5fd; border-radius: 6px; padding: 8px 10px; display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <span style="font-family: monospace; font-weight: 700; color: #1d4ed8; font-size: 0.88rem; background: #eff6ff; padding: 2px 6px; border-radius: 4px;">
                                                <?php echo htmlspecialchars($pc->code); ?>
                                            </span>
                                            <span style="font-size: 0.78rem; font-weight: 600; color: #16a34a; margin-left: 6px;">
                                                <?php echo ($pc->discount_type === 'percentage') ? floatval($pc->discount_value) . '% OFF' : '₹' . number_format($pc->discount_value, 2) . ' OFF'; ?>
                                            </span>
                                            <?php if(!empty($pc->min_spend) && floatval($pc->min_spend) > 0): ?>
                                                <span style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 2px;">
                                                    Min spend: ₹<?php echo number_format($pc->min_spend, 2); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" onclick="selectAndApplyCoupon('<?php echo htmlspecialchars($pc->code); ?>')" style="background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; border-radius: 4px; padding: 4px 10px; font-size: 0.78rem; font-weight: 700; cursor: pointer;">
                                            Apply
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 12px; color: #6c757d; font-size: 0.95rem;">
                    <span>Subtotal</span>
                    <span style="font-weight: 600; color: #2c3e50;">₹<span id="cartSubtotal"><?php echo number_format($subtotal, 2); ?></span></span>
                </div>
                
                <!-- Coupon Discount Row -->
                <div id="discountRow" style="display: <?php echo (!empty($applied_coupon) && $discount > 0) ? 'flex' : 'none'; ?>; justify-content: space-between; margin-bottom: 12px; color: #16a34a; font-size: 0.95rem;">
                    <span>Coupon Discount (<strong id="appliedCodeText" style="font-family: monospace;"><?php echo !empty($applied_coupon) ? htmlspecialchars($applied_coupon['code']) : ''; ?></strong>)</span>
                    <span style="font-weight: 700;">-₹<span id="cartDiscount"><?php echo number_format($discount, 2); ?></span></span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 20px; color: #6c757d; font-size: 0.95rem;">
                    <span>Instant Digital Access</span>
                    <span style="color: #27ae60; font-weight: 600;">FREE</span>
                </div>

                <hr style="border: none; border-top: 1px solid #e9ecef; margin: 15px 0;">

                <div style="display: flex; justify-content: space-between; margin-bottom: 25px;">
                    <span style="font-weight: 700; color: #2c3e50; font-size: 1.2rem;">Total</span>
                    <span style="font-weight: 700; color: #e74c3c; font-size: 1.3rem;">₹<span id="cartTotal"><?php echo number_format($total, 2); ?></span></span>
                </div>

                <a href="<?php echo site_url('cart/checkout'); ?>" class="btn-primary" style="display: block; text-align: center; width: 100%; padding: 14px; border-radius: 6px; font-size: 1.05rem; font-weight: 600; box-sizing: border-box; text-decoration: none;">
                    Proceed to Checkout <i class="ri-arrow-right-line"></i>
                </a>
            </div>

        </div>

    <?php else: ?>
        <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: 12px; border: 1px solid #e9ecef; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
            <div style="font-size: 4rem; color: #ced4da; margin-bottom: 15px;">
                <i class="ri-shopping-cart-2-line"></i>
            </div>
            <h2 style="font-family: 'Playfair Display', serif; color: #2c3e50; margin-bottom: 10px;">Your Cart is Empty</h2>
            <p style="color: #6c757d; margin-bottom: 30px;">Looks like you haven't added any products or assessment tests to your cart yet.</p>
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                <a href="<?php echo site_url('shop'); ?>" class="btn-primary" style="padding: 10px 24px;">Browse Shop</a>
                <a href="<?php echo site_url('assessments'); ?>" class="btn-primary" style="background: #34495e; padding: 10px 24px;">Explore Assessments</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function applyCoupon(e) {
    if (e) e.preventDefault();
    var codeInput = document.getElementById('couponCodeInput');
    var code = codeInput ? codeInput.value.trim() : '';
    if (!code) return;

    var btn = document.getElementById('btnApplyCoupon');
    if (btn) {
        btn.disabled = true;
        btn.innerText = 'Applying...';
    }

    var msgBox = document.getElementById('couponMsg');
    if (msgBox) {
        msgBox.style.display = 'none';
    }

    var formData = new FormData();
    formData.append('coupon_code', code);

    fetch('<?php echo site_url("cart/apply_coupon"); ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (btn) {
            btn.disabled = false;
            btn.innerText = 'Apply';
        }
        if (data.status === 'success') {
            window.location.reload();
        } else {
            if (msgBox) {
                msgBox.style.display = 'block';
                msgBox.style.color = '#dc2626';
                msgBox.innerHTML = '<i class="ri-error-warning-line"></i> ' + (data.message || 'Failed to apply coupon.');
            }
        }
    })
    .catch(err => {
        if (btn) {
            btn.disabled = false;
            btn.innerText = 'Apply';
        }
        console.error(err);
    });
}

function removeCoupon() {
    fetch('<?php echo site_url("cart/remove_coupon"); ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        window.location.reload();
    })
    .catch(err => {
        window.location.href = '<?php echo site_url("cart/remove_coupon"); ?>';
    });
}

function selectAndApplyCoupon(code) {
    var codeInput = document.getElementById('couponCodeInput');
    if (codeInput) {
        codeInput.value = code;
    }
    applyCoupon();
}

function updateQty(key, newQty) {
    var formData = new FormData();
    formData.append('key', key);
    formData.append('qty', newQty);

    fetch('<?php echo site_url("cart/update"); ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            if (data.item_qty <= 0) {
                var row = document.getElementById('row_' + key);
                if (row) row.remove();
            } else {
                var subElem = document.getElementById('subtotal_' + key);
                if (subElem) subElem.innerText = data.item_subtotal;
            }
            document.getElementById('cartSubtotal').innerText = data.subtotal;
            if (document.getElementById('cartDiscount')) {
                document.getElementById('cartDiscount').innerText = data.discount;
            }
            document.getElementById('cartTotal').innerText = data.total;
            var badge = document.getElementById('headerCartCount');
            if (badge) badge.innerText = data.cart_count;

            if (data.cart_count <= 0) {
                window.location.reload();
            }
        }
    })
    .catch(err => console.error(err));
}
</script>

<style>
@media (max-width: 850px) {
    .cart-wrapper {
        grid-template-columns: 1fr !important;
    }
}
</style>
