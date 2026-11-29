<div class="student-dashboard py-3 py-md-4">
    <div class="container">
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background-color: var(--sp-green-light); color: var(--sp-green-dark);">
                <i class="ri-checkbox-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <i class="ri-error-warning-fill me-2"></i> <?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Mobile-First Welcome Hero Banner -->
        <div class="card-sp mb-4 text-white overflow-hidden position-relative" style="background: linear-gradient(135deg, rgb(48, 98, 135) 0%, rgb(34, 72, 100) 100%);">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <span class="badge mb-2 px-3 py-2" style="background-color: var(--sp-green); color: #fff; font-size: 0.8rem; font-weight: 700;">STUDENT DASHBOARD</span>
                    <h1 class="fw-extrabold fs-2 fs-md-1 mb-2">Welcome back, <?php echo htmlspecialchars($first_name); ?>! 👋</h1>
                    <?php 
                        $display_email = !empty($user_email) ? $user_email : $this->session->userdata('user_email');
                        if (empty($display_email) && $this->session->userdata('user_id')) {
                            $u = $this->db->get_where('users', array('id' => (int)$this->session->userdata('user_id')))->row();
                            if ($u && !empty($u->email)) {
                                $display_email = $u->email;
                            }
                        }
                    ?>
                    <p class="mb-2 text-white-50 small d-flex align-items-center">
                        <i class="ri-mail-line me-1"></i> 
                        <?php echo !empty($display_email) ? htmlspecialchars($display_email) : '<span class="fst-italic opacity-75">No email address found</span>'; ?>
                    </p>
                    <p class="text-white-50 mb-3 mb-md-0">Track your tier access privileges and assessment performance in real time.</p>
                </div>
                
            </div>
        </div>

        <!-- Student Notice Board (Prominent Notification Strip / Feed) -->
        <?php if(!empty($notices)): ?>
        <div class="card-sp mb-4 border-0 shadow-sm" style="background: #ffffff; border-left: 4px solid var(--sp-blue) !important;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background-color: var(--sp-blue-light); color: var(--sp-blue);">
                        <i class="ri-notification-3-fill fs-5"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0 text-sp-blue">Notice Board</h5>
                        <small class="text-muted">Important updates, scheduled tests & announcements</small>
                    </div>
                </div>
                <span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded-pill fw-semibold" style="font-size: 0.75rem;">
                    <i class="ri-broadcast-line me-1"></i> <?php echo count($notices); ?> Notice<?php echo count($notices) > 1 ? 's' : ''; ?>
                </span>
            </div>

            <div class="d-flex flex-column gap-3">
                <?php foreach($notices as $notice): ?>
                    <?php 
                        $badge_bg = '#f1f5f9';
                        $badge_color = '#475569';
                        $b_type = strtoupper($notice->badge_type);
                        if ($b_type === 'URGENT') {
                            $badge_bg = '#fee2e2';
                            $badge_color = '#dc2626';
                        } elseif ($b_type === 'IMPORTANT') {
                            $badge_bg = '#fef3c7';
                            $badge_color = '#b45309';
                        } elseif ($b_type === 'UPDATE') {
                            $badge_bg = 'var(--sp-green-light, #dcfce7)';
                            $badge_color = 'var(--sp-green-dark, #15803d)';
                        } elseif ($b_type === 'INFO') {
                            $badge_bg = 'var(--sp-blue-light, #e0f2fe)';
                            $badge_color = 'var(--sp-blue, #0369a1)';
                        }
                    ?>
                    <div class="p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge" style="background-color: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>; font-size: 0.72rem; font-weight: 700;">
                                    <?php echo htmlspecialchars($notice->badge_type); ?>
                                </span>
                                <h6 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($notice->title); ?></h6>
                            </div>
                            <span class="small text-muted fw-medium">
                                <i class="ri-calendar-line me-1"></i> <?php echo !empty($notice->publish_date) ? date('M d, Y', strtotime($notice->publish_date)) : date('M d, Y'); ?>
                            </span>
                        </div>
                        <p class="small text-muted mb-0" style="white-space: pre-line;">
                            <?php echo htmlspecialchars($notice->content); ?>
                        </p>
                        <?php if(!empty($notice->action_link)): ?>
                            <div class="mt-2 pt-2 border-top">
                                <a href="<?php echo htmlspecialchars($notice->action_link); ?>" class="small fw-bold text-decoration-none d-inline-flex align-items-center" style="color: var(--sp-blue);">
                                    <?php echo !empty($notice->action_label) ? htmlspecialchars($notice->action_label) : 'View Details'; ?> <i class="ri-arrow-right-line ms-1"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Action Cards Grid (Mobile First) -->
        <div class="row g-3 g-md-4 mb-4">
            <div class="col-12">
                <div class="card-sp h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="p-3 rounded-3 me-3" style="background-color: var(--sp-green-light); color: var(--sp-green-dark);">
                                <i class="ri-task-line fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-sp-green">Assessments</h5>
                                <span class="small text-muted">Online Tests</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-4">Evaluate your knowledge with real-time test attempts and immediate feedback.</p>
                    </div>
                    <a href="<?php echo site_url('student/assessment'); ?>" class="btn btn-sp-accent text-white w-100">
                        Take Assessment <i class="ri-arrow-right-line ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Your Courses Card -->
            <div class="col-12 col-md-6">
                <div class="card-sp h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="p-3 rounded-3 me-3" style="background-color: var(--sp-blue-light); color: var(--sp-blue);">
                                <i class="ri-book-read-line fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-sp-blue">Your Courses</h5>
                                <span class="small text-muted"><?php echo !empty($enrolled_courses) ? count($enrolled_courses) : 0; ?> Enrolled</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-4">Access course modules, view-only PDFs, and video lectures based on your active tier level.</p>
                    </div>
                    <a href="<?php echo site_url('student/courses'); ?>" class="btn btn-sp-primary w-100">
                        View Your Courses <i class="ri-arrow-right-line ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Your Certificates Card -->
            <div class="col-12 col-md-6">
                <div class="card-sp h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="p-3 rounded-3 me-3" style="background-color: #fef3c7; color: #d97706;">
                                <i class="ri-award-line fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0" style="color: #b45309;">Your Certificates</h5>
                                <span class="small text-muted">Accreditations & Downloads</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-4">View and download verified PDF certificates for your completed course modules.</p>
                    </div>
                    <a href="<?php echo site_url('student/certificates'); ?>" class="btn w-100 text-white" style="background-color: #d97706; border-radius: 10px; font-weight: 700; min-height: 48px; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(217, 119, 6, 0.25);">
                        View Certificates <i class="ri-arrow-right-line ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

