<section style="padding: 80px 20px; background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); min-height: 60vh; display: flex; align-items: center; justify-content: center;">
    <div style="max-width: 600px; width: 100%; text-align: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 48px 32px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);">
        <div style="display: inline-flex; align-items: center; justify-content: center; width: 80px; height: 80px; border-radius: 50%; background: #eff6ff; color: #2563eb; font-size: 36px; margin-bottom: 20px;">
            <i class="ri-compass-3-line"></i>
        </div>

        <h1 style="font-size: 64px; font-weight: 800; color: #1e3a8a; margin: 0; line-height: 1;">404</h1>
        <h2 style="font-size: 24px; font-weight: 700; color: #0f172a; margin: 12px 0 10px 0;">Page Not Found</h2>
        <p style="font-size: 15px; color: #64748b; line-height: 1.6; margin: 0 0 28px 0;">
            Oops! The page you are looking for might have been moved, deleted, or the URL may be incorrect.
        </p>

        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo base_url(); ?>" style="background: #2563eb; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14.5px; display: inline-flex; align-items: center; gap: 8px;">
                <i class="ri-home-4-line"></i> Back to Home
            </a>
            <a href="<?php echo site_url('courses'); ?>" style="background: #f1f5f9; color: #1e293b; text-decoration: none; padding: 12px 22px; border-radius: 8px; font-weight: 600; font-size: 14.5px; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #cbd5e1;">
                <i class="ri-book-open-line"></i> Explore Courses
            </a>
            <a href="<?php echo site_url('reachus'); ?>" style="background: #f1f5f9; color: #1e293b; text-decoration: none; padding: 12px 22px; border-radius: 8px; font-weight: 600; font-size: 14.5px; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #cbd5e1;">
                <i class="ri-customer-service-2-line"></i> Contact Us
            </a>
        </div>
    </div>
</section>
