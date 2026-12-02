    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header" style="text-align: center; padding: 16px 10px;">
            <img src="<?php echo base_url('assets/images/logo.png?v='.filemtime(FCPATH.'assets/images/logo.png')); ?>" alt="AlphaMindz" style="height: 38px; width: auto; background: #ffffff; padding: 4px 10px; border-radius: 6px;">
        </div>

        <!-- Sidebar Tools Search Box -->
        <div class="sidebar-search" style="padding: 10px 14px 4px 14px; position: relative;">
            <div style="position: relative; display: flex; align-items: center;">
                <i class="ri-search-line" style="position: absolute; left: 10px; color: #94a3b8; font-size: 14px; pointer-events: none;"></i>
                <input type="text" id="adminSidebarSearch" placeholder="Search menu / tools..." autocomplete="off" style="width: 100%; padding: 7px 28px 7px 30px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 6px; color: #fff; font-size: 12.5px; outline: none; transition: all 0.2s; box-sizing: border-box;" onfocus="this.style.background='rgba(255,255,255,0.14)'; this.style.borderColor='#38bdf8';" onblur="this.style.background='rgba(255,255,255,0.08)'; this.style.borderColor='rgba(255,255,255,0.15)';">
                <button type="button" id="clearSidebarSearch" style="position: absolute; right: 8px; background: none; border: none; color: #94a3b8; cursor: pointer; display: none; padding: 2px; font-size: 13px;" onclick="clearAdminSearch()"><i class="ri-close-line"></i></button>
            </div>
            <div id="sidebarSearchCount" style="display: none; font-size: 11px; color: #38bdf8; padding: 4px 4px 0 4px; font-weight: 600;"></div>
        </div>

        <ul class="sidebar-menu" id="adminSidebarMenu">
            <li>
                <a href="<?php echo site_url('admin/dashboard'); ?>" class="<?php echo ($this->uri->segment(2) == 'dashboard' || $this->uri->segment(2) == '') ? 'active' : ''; ?>">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/courses'); ?>" class="<?php echo ($this->uri->segment(2) == 'courses' || $this->uri->segment(2) == 'add_course' || $this->uri->segment(2) == 'edit_course') ? 'active' : ''; ?>">
                    <i class="ri-book-open-line"></i> Courses
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/course_progress'); ?>" class="<?php echo ($this->uri->segment(2) == 'course_progress' || $this->uri->segment(2) == 'manage_progress') ? 'active' : ''; ?>">
                    <i class="ri-time-line"></i> Course Progress
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/course_notifications'); ?>" class="<?php echo ($this->uri->segment(2) == 'course_notifications') ? 'active' : ''; ?>">
                    <i class="ri-notification-3-line"></i> Course Notifications
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/manage_assessments'); ?>" class="<?php echo (in_array($this->uri->segment(2), ['manage_assessments', 'add_assessment', 'edit_assessment', 'manage_questions', 'edit_question'])) ? 'active' : ''; ?>">
                    <i class="ri-file-list-3-line"></i> Manage Assessments
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/assessments'); ?>" class="<?php echo ($this->uri->segment(2) == 'assessments') ? 'active' : ''; ?>">
                    <i class="ri-shield-keyhole-line"></i> Student Test Access
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/appeared_tests'); ?>" class="<?php echo ($this->uri->segment(2) == 'appeared_tests') ? 'active' : ''; ?>">
                    <i class="ri-file-paper-2-line"></i> Appeared Tests
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/summary_report'); ?>" class="<?php echo ($this->uri->segment(2) == 'summary_report') ? 'active' : ''; ?>">
                    <i class="ri-file-chart-line"></i> Summary report
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/products'); ?>" class="<?php echo ($this->uri->segment(2) == 'products') ? 'active' : ''; ?>">
                    <i class="ri-store-2-line"></i> Shop Products
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/orders'); ?>" class="<?php echo ($this->uri->segment(2) == 'orders') ? 'active' : ''; ?>">
                    <i class="ri-shopping-bag-3-line"></i> Manage Orders
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/coupons'); ?>" class="<?php echo in_array($this->uri->segment(2), array('coupons', 'add_coupon', 'edit_coupon')) ? 'active' : ''; ?>">
                    <i class="ri-coupon-3-line"></i> Coupons
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/certificates'); ?>" class="<?php echo ($this->uri->segment(2) == 'certificates') ? 'active' : ''; ?>">
                    <i class="ri-award-line"></i> Certification
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/notices'); ?>" class="<?php echo in_array($this->uri->segment(2), array('notices', 'add_notice', 'edit_notice')) ? 'active' : ''; ?>">
                    <i class="ri-notification-3-line"></i> Notice Board
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/book_delivery'); ?>" class="<?php echo ($this->uri->segment(2) == 'book_delivery') ? 'active' : ''; ?>">
                    <i class="ri-book-read-line"></i> Book Delivery
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/articles'); ?>" class="<?php echo in_array($this->uri->segment(2), array('articles', 'add_article', 'edit_article')) ? 'active' : ''; ?>">
                    <i class="ri-article-line"></i> Articles
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/blogs'); ?>" class="<?php echo in_array($this->uri->segment(2), array('blogs', 'add_blog', 'edit_blog')) ? 'active' : ''; ?>">
                    <i class="ri-quill-pen-line"></i> Blogs
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/career_facts'); ?>" class="<?php echo in_array($this->uri->segment(2), array('career_facts', 'add_career_fact', 'edit_career_fact')) ? 'active' : ''; ?>">
                    <i class="ri-briefcase-line"></i> Career Facts
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/downloadable_guides'); ?>" class="<?php echo in_array($this->uri->segment(2), array('downloadable_guides', 'add_guide_category', 'edit_guide_category', 'add_guide_file', 'edit_guide_file')) ? 'active' : ''; ?>">
                    <i class="ri-file-pdf-line"></i> Downloadable Guides
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/gallery'); ?>" class="<?php echo in_array($this->uri->segment(2), array('gallery', 'add_gallery_item', 'edit_gallery_item')) ? 'active' : ''; ?>">
                    <i class="ri-gallery-line"></i> Gallery
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/latest_news'); ?>" class="<?php echo ($this->uri->segment(2) == 'latest_news' || $this->uri->segment(2) == 'add_latest_news' || $this->uri->segment(2) == 'edit_latest_news') ? 'active' : ''; ?>">
                    <i class="ri-newspaper-line"></i> Latest News
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/testimonials'); ?>" class="<?php echo in_array($this->uri->segment(2), array('testimonials', 'add_testimonial', 'edit_testimonial')) ? 'active' : ''; ?>">
                    <i class="ri-feedback-line"></i> Testimonials
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/main_website'); ?>" class="<?php echo ($this->uri->segment(2) == 'main_website') ? 'active' : ''; ?>">
                    <i class="ri-global-line"></i> Main Website
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/about'); ?>" class="<?php echo in_array($this->uri->segment(2), array('about', 'add_team_member', 'edit_team_member')) ? 'active' : ''; ?>">
                    <i class="ri-information-line"></i> About Us
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/users'); ?>" class="<?php echo ($this->uri->segment(2) == 'users' || $this->uri->segment(2) == 'edit_user') ? 'active' : ''; ?>">
                    <i class="ri-group-line"></i> Users
                </a>
            </li>
            <li>
                <a href="<?php echo site_url('admin/clear_cache'); ?>" onclick="return confirm('Clear application and system cache?');" style="color: #0284c7;">
                    <i class="ri-refresh-line"></i> Clear Cache
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Wrapper Start -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <h1><?php echo isset($page_title) ? $page_title : 'Admin Dashboard'; ?></h1>
            <div style="display: flex; align-items: center; gap: 10px;">
                <a href="<?php echo site_url('admin/clear_cache'); ?>" title="Clear System Cache" onclick="return confirm('Clear application and system cache?');" style="background: #0284c7; color: #fff; padding: 7px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;"><i class="ri-refresh-line"></i> Clear Cache</a>
                <a href="<?php echo site_url('admin/logout'); ?>" class="btn-logout"><i class="ri-logout-circle-r-line"></i> Logout</a>
            </div>
        </div>

        <!-- Page Content Start -->
        <div class="content-container">
            <?php if($this->session->flashdata('success')): ?>
                <div style="color: #155724; background-color: #d4edda; padding: 10px; border-radius: 4px; margin-bottom: 16px;">
                    <?php echo $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>
            <?php if($this->session->flashdata('error')): ?>
                <div style="color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 16px;">
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
