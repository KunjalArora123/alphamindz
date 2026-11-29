<div class="page-header" style="background: #f8f9fa; padding: 40px 0; text-align: center; border-bottom: 1px solid #dee2e6;">
    <div class="container">
        <h1 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 10px; color: #2c3e50;">Login to Your Account</h1>
    </div>
</div>

<div class="container" style="padding: 60px 20px; max-width: 500px; margin: 0 auto;">
    <div style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;">
        
        <?php if($this->session->flashdata('error')): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 0.95rem;">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('success') || $this->input->get('logged_out')): ?>
            <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 0.95rem;">
                <i class="ri-checkbox-circle-fill me-1"></i> <?php echo $this->session->flashdata('success') ? $this->session->flashdata('success') : 'You have been successfully logged out.'; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo site_url('auth/login'); ?>" method="post">
            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Email Address or Username</label>
                <input type="text" name="email" id="email" placeholder="Enter your email or username" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <label for="password" style="margin-bottom: 0; font-weight: 500; color: #333;">Password</label>
                    <a href="<?php echo site_url('auth/forgot_password'); ?>" style="color: #007bff; text-decoration: none; font-size: 0.88rem; font-weight: 500;">Forgot Password?</a>
                </div>
                <div style="position: relative;">
                    <input type="password" name="password" id="password" placeholder="Enter Password" required style="width: 100%; padding: 12px 42px 12px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    <button type="button" id="togglePassword" aria-label="Toggle password visibility" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #6c757d; padding: 4px; font-size: 1.2rem; display: flex; align-items: center; justify-content: center;">
                        <i class="ri-eye-line" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; border: none; border-radius: 4px; font-size: 1.1rem; cursor: pointer; font-weight: 600;">Log In</button>
        </form>

        <div style="text-align: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee; font-size: 0.95rem;">
            Don't have an account? <a href="<?php echo site_url('auth/register'); ?>" style="color: #007bff; text-decoration: none; font-weight: 500;">Register here</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (togglePassword && passwordInput && toggleIcon) {
        togglePassword.addEventListener('click', function(e) {
            e.preventDefault();
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            toggleIcon.className = isPassword ? 'ri-eye-off-line' : 'ri-eye-line';
        });
    }
});
</script>
