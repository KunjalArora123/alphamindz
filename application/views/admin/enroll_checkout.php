<div class="card" style="border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #e2e8f0;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; background-color: #f8fafc; padding: 18px 24px; border-bottom: 1px solid #e2e8f0; border-top-left-radius: 10px; border-top-right-radius: 10px;">
        <div>
            <h3 style="margin: 0; color: #1e293b; font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                <i class="ri-shopping-cart-2-line" style="color: #2563eb;"></i> Enroll a New Student: <?php echo htmlspecialchars($course->title); ?>
            </h3>
            <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13px;">Follow the standard website checkout flow: register student, choose tier, apply coupon, and scan payment QR to complete order.</p>
        </div>
        <a href="<?php echo site_url('admin/enroll_students/'.$course->id); ?>" class="btn btn-secondary" style="padding: 8px 16px; background-color: #64748b; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px;">
            <i class="ri-arrow-left-line"></i> Back to Enrollment
        </a>
    </div>

    <div class="card-body" style="padding: 28px;">
        <?php if($this->session->flashdata('error')): ?>
            <div style="color: #991b1b; background-color: #fee2e2; border: 1px solid #fecaca; padding: 12px 16px; border-radius: 6px; margin-bottom: 24px; font-size: 14px;">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo site_url('admin/process_enroll_checkout/'.$course->id); ?>" method="POST" enctype="multipart/form-data" id="adminEnrollCheckoutForm">
            <div style="display: grid; grid-template-columns: 1fr 380px; gap: 30px; align-items: start;">
                
                <!-- Main Flow (Left Column) -->
                <div>
                    
                    <!-- STEP 1: Student Information -->
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                            <span style="background: #2563eb; color: #ffffff; width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">1</span>
                            <h4 style="margin: 0; color: #0f172a; font-size: 16px; font-weight: 700;">Student Registration Details</h4>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 6px; font-size: 13px;">Student Full Name *</label>
                                <input type="text" name="customer_name" id="customer_name" required placeholder="e.g. Rahul Sharma" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 6px; font-size: 13px;">Email Address *</label>
                                <input type="email" name="customer_email" id="customer_email" required placeholder="student@example.com" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 6px; font-size: 13px;">Phone Number</label>
                                <input type="tel" name="customer_phone" placeholder="e.g. 9876543210" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 6px; font-size: 13px;">Password</label>
                                <input type="text" name="password" value="Alpha@1234" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box; font-weight: 600; color: #2563eb;">
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Course Tier Selection -->
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                            <span style="background: #2563eb; color: #ffffff; width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">2</span>
                            <h4 style="margin: 0; color: #0f172a; font-size: 16px; font-weight: 700;">Select Course Pricing Tier</h4>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
                            <?php 
                            $badge_colors = array(
                                'basic' => '#0284c7',
                                'standard' => '#ea580c',
                                'advanced' => '#16a34a',
                                'premium' => '#9333ea'
                            );
                            $first = true;
                            foreach($tiers as $t): 
                                $bcolor = isset($badge_colors[$t->tier_key]) ? $badge_colors[$t->tier_key] : '#2563eb';
                            ?>
                                <label style="display: block; border: 2px solid <?php echo $first ? $bcolor : '#e2e8f0'; ?>; border-radius: 8px; padding: 16px; cursor: pointer; transition: all 0.2s; position: relative; background: #fff;" class="tier-card" onclick="selectTier(this, '<?php echo $t->tier_key; ?>', '<?php echo htmlspecialchars($t->tier_name); ?>', <?php echo (float)$t->price; ?>, <?php echo (int)$t->delivery_policy; ?>)">
                                    <input type="radio" name="tier_key" value="<?php echo htmlspecialchars($t->tier_key); ?>" <?php echo $first ? 'checked' : ''; ?> style="position: absolute; top: 14px; right: 14px;">
                                    <span style="display: inline-block; background: <?php echo $bcolor; ?>; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">
                                        <?php echo htmlspecialchars($t->tier_name); ?>
                                    </span>
                                    <div style="font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                                        ₹<?php echo number_format($t->price, 2); ?>
                                    </div>
                                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">
                                        <i class="ri-time-line"></i> <?php echo (int)$t->delivery_policy; ?> Hours Total
                                    </div>
                                    <?php if(!empty($t->description)): ?>
                                        <div style="font-size: 11px; color: #475569; margin-top: 6px; font-weight: 500;">
                                            <?php echo htmlspecialchars($t->description); ?>
                                        </div>
                                    <?php endif; ?>
                                </label>
                            <?php 
                                $first = false;
                            endforeach; 
                            ?>
                        </div>
                    </div>

                    <!-- STEP 3: Payment QR Code & Verification -->
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                            <span style="background: #16a34a; color: #ffffff; width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">3</span>
                            <h4 style="margin: 0; color: #0f172a; font-size: 16px; font-weight: 700;">Scan Payment QR Code & Order Verification</h4>
                        </div>

                        <!-- Payment QR Code Box (Matching Website Checkout) -->
                        <div style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 22px;">
                            <div style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 700; margin-bottom: 8px;">Scan QR Code to Pay</div>
                            
                            <div style="background: #ffffff; padding: 12px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 12px rgba(0,0,0,0.08); margin: 6px 0;">
                                <img src="<?php echo base_url('assets/images/payment_qr.png'); ?>" alt="Payment QR Code" style="width: 180px; height: 180px; object-fit: contain; display: block;">
                            </div>

                            <div style="margin-top: 10px;">
                                <span style="font-size: 13px; color: #475569;">Amount Payable:</span>
                                <div id="qr_payable_amount" style="font-size: 26px; font-weight: 800; color: #1e293b; margin-top: 2px;">
                                    ₹<?php echo number_format($tiers[0]->price ?? 0, 2); ?>
                                </div>
                            </div>
                            <div style="margin-top: 8px; font-size: 12px; color: #64748b;">
                                <i class="ri-phone-find-line"></i> Open Google Pay, PhonePe, Paytm or any UPI App to scan
                            </div>
                        </div>

                        <input type="hidden" name="payment_method" value="qr_code">

                        <div style="margin-bottom: 18px;">
                            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 6px; font-size: 13px;">Transaction ID / UTR / Reference *</label>
                            <input type="text" name="transaction_id" required placeholder="e.g. 12-digit UPI UTR / Ref No." value="ADMIN-PAY-<?php echo strtoupper(substr(md5(uniqid()), 0, 8)); ?>" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box;">
                            <span style="font-size: 12px; color: #94a3b8; margin-top: 4px; display: block;">Enter the 12-digit UPI Ref/UTR No. or payment reference number.</span>
                        </div>

                        <div>
                            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 6px; font-size: 13px;">Payment Proof Screenshot *</label>
                            <input type="file" name="payment_proof" id="payment_proof" required accept="image/*" style="width: 100%; padding: 10px; border: 1px dashed #cbd5e1; border-radius: 6px; font-size: 13px; background: #f8fafc; cursor: pointer; box-sizing: border-box;" onchange="previewScreenshot(this)">
                            <span style="font-size: 12px; color: #94a3b8; margin-top: 4px; display: block;">Mandatory: Upload screenshot of completed payment confirmation screen (JPG, PNG, WEBP).</span>
                            <div id="screenshot_preview_container" style="display: none; margin-top: 12px; text-align: center; background: #f1f5f9; padding: 10px; border-radius: 6px;">
                                <img id="screenshot_preview" src="#" alt="Screenshot Preview" style="max-width: 100%; max-height: 180px; border-radius: 4px; border: 1px solid #cbd5e1;">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Sticky Order Summary Sidebar (Right Column) -->
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; position: sticky; top: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <h4 style="margin: 0 0 16px 0; color: #0f172a; font-size: 16px; font-weight: 700; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                        Order Summary
                    </h4>

                    <div style="margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #f1f5f9;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 0.5px;">Selected Course</span>
                        <div style="font-size: 15px; font-weight: 700; color: #0f172a; margin-top: 4px;">
                            <?php echo htmlspecialchars($course->title); ?>
                        </div>
                        <div style="margin-top: 6px;">
                            <span id="summary_tier_badge" style="background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 700;">
                                <?php echo htmlspecialchars($tiers[0]->tier_name ?? 'Basic'); ?> Tier
                            </span>
                            <span id="summary_duration" style="font-size: 12px; color: #64748b; margin-left: 6px;">
                                (<span id="summary_hours_val"><?php echo (int)($tiers[0]->delivery_policy ?? 0); ?></span> hrs)
                            </span>
                        </div>
                    </div>

                    <!-- COUPON CODE SECTION -->
                    <div style="margin-bottom: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="ri-coupon-3-line" style="color: #2563eb;"></i> Apply Coupon Code
                        </label>
                        <div style="display: flex; gap: 6px;">
                            <input type="text" name="coupon_code" id="coupon_code_input" placeholder="e.g. 50PERCENT" style="flex: 1; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-transform: uppercase; font-weight: 700; color: #0f172a;">
                            <button type="button" id="btnApplyCoupon" onclick="applyCouponCode()" style="padding: 8px 14px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap;">
                                Apply
                            </button>
                        </div>
                        <div id="coupon_feedback" style="font-size: 12px; margin-top: 6px; display: none;"></div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; color: #475569;">
                            <span>Course Fee</span>
                            <span id="summary_subtotal">₹<?php echo number_format($tiers[0]->price ?? 0, 2); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; color: #16a34a; font-weight: 600;">
                            <span>Coupon Discount</span>
                            <span id="summary_discount">-₹0.00</span>
                        </div>
                        <div style="border-top: 2px solid #e2e8f0; padding-top: 12px; margin-top: 12px; display: flex; justify-content: space-between; align-items: baseline;">
                            <span style="font-size: 15px; font-weight: 700; color: #0f172a;">Total Payable:</span>
                            <span id="summary_total" style="font-size: 22px; font-weight: 800; color: #1e293b;">
                                ₹<?php echo number_format($tiers[0]->price ?? 0, 2); ?>
                            </span>
                        </div>
                    </div>

                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 12px; color: #166534; line-height: 1.4;">
                        <i class="ri-shield-check-fill" style="color: #16a34a; font-size: 14px;"></i>
                        Order will be marked <strong>Completed</strong> automatically. Student account will be registered and course unlocked in student portal.
                    </div>

                    <button type="submit" style="width: 100%; padding: 14px 20px; background: #16a34a; color: #ffffff; border: none; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(22,163,74,0.3); transition: background 0.2s;" onmouseover="this.style.background='#15803d'" onmouseout="this.style.background='#16a34a'">
                        <i class="ri-check-double-line" style="font-size: 18px;"></i> Complete Enrollment Order
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

<script>
var currentTierPrice = <?php echo (float)($tiers[0]->price ?? 0); ?>;
var appliedDiscount = 0.00;
var activeCouponCode = '';

function formatINR(val) {
    return '₹' + Number(val).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

function updateTotals() {
    var finalTotal = Math.max(0, currentTierPrice - appliedDiscount);
    document.getElementById('summary_subtotal').innerText = formatINR(currentTierPrice);
    document.getElementById('summary_discount').innerText = '-₹' + Number(appliedDiscount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('summary_total').innerText = formatINR(finalTotal);
    document.getElementById('qr_payable_amount').innerText = formatINR(finalTotal);
}

function selectTier(cardEl, tierKey, tierName, price, hours) {
    document.querySelectorAll('.tier-card').forEach(function(el) {
        el.style.borderColor = '#e2e8f0';
    });
    cardEl.style.borderColor = '#2563eb';
    cardEl.querySelector('input[type="radio"]').checked = true;

    currentTierPrice = Number(price);

    // Update details
    document.getElementById('summary_tier_badge').innerText = tierName + ' Tier';
    document.getElementById('summary_hours_val').innerText = hours;
    
    // Re-validate coupon if already entered
    if (activeCouponCode !== '') {
        applyCouponCode();
    } else {
        updateTotals();
    }
}

function applyCouponCode() {
    var code = document.getElementById('coupon_code_input').value.trim();
    var feedbackEl = document.getElementById('coupon_feedback');

    if (!code) {
        feedbackEl.style.display = 'block';
        feedbackEl.style.color = '#dc2626';
        feedbackEl.innerText = 'Please enter a coupon code.';
        appliedDiscount = 0.00;
        activeCouponCode = '';
        updateTotals();
        return;
    }

    var formData = new FormData();
    formData.append('coupon_code', code);
    formData.append('price', currentTierPrice);

    fetch('<?php echo site_url("admin/validate_checkout_coupon"); ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        feedbackEl.style.display = 'block';
        if (data.status === 'success') {
            feedbackEl.style.color = '#16a34a';
            feedbackEl.innerText = data.message;
            appliedDiscount = data.discount;
            activeCouponCode = data.code;
        } else {
            feedbackEl.style.color = '#dc2626';
            feedbackEl.innerText = data.message;
            appliedDiscount = 0.00;
            activeCouponCode = '';
        }
        updateTotals();
    })
    .catch(function() {
        feedbackEl.style.display = 'block';
        feedbackEl.style.color = '#dc2626';
        feedbackEl.innerText = 'Could not validate coupon. Please try again.';
    });
}

function previewScreenshot(input) {
    var previewContainer = document.getElementById('screenshot_preview_container');
    var previewImg = document.getElementById('screenshot_preview');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.style.display = 'none';
    }
}
</script>
