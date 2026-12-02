<div class="student-courses py-3 py-md-4">
    <div class="container">
        
        <!-- Header Banner -->
        <div class="card-sp mb-4 text-white overflow-hidden position-relative" style="background: linear-gradient(135deg, rgb(48, 98, 135) 0%, rgb(34, 72, 100) 100%);">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge mb-2 px-3 py-2" style="background-color: var(--sp-green); color: #fff; font-size: 0.8rem; font-weight: 700;">STUDENT LEARNING</span>
                    <h1 class="fw-extrabold fs-2 fs-md-1 mb-1">Your Courses</h1>
                    <p class="text-white-50 mb-0">Browse and access all your enrolled courses and tier materials.</p>
                </div>
                <div>
                    <a href="<?php echo site_url('student'); ?>" class="btn btn-sm btn-outline-light px-3 py-2" style="border-radius: 8px;">
                        <i class="ri-arrow-left-line me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <?php if(!empty($enrolled_courses)): ?>
            <div class="row g-3 g-md-4">
                <?php foreach($enrolled_courses as $c): ?>
                    <?php 
                    $tk = isset($c->tier_key) ? strtoupper($c->tier_key) : 'BASIC';
                    $pill_class = 'pill-sp-blue';
                    if ($tk === 'STANDARD' || $tk === 'ADVANCED' || $tk === 'PREMIUM') {
                        $pill_class = 'pill-sp-green';
                    }
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card-sp h-100 d-flex flex-column justify-content-between bg-white border">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="<?php echo $pill_class; ?>">
                                        <?php echo $tk; ?> TIER
                                    </span>
                                    <?php if(!empty($c->duration)): ?>
                                        <span class="small text-muted fw-semibold"><i class="ri-time-line"></i> <?php echo htmlspecialchars($c->duration); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h5 class="fw-bold mb-2 text-dark fs-6 fs-md-5"><?php echo htmlspecialchars($c->title); ?></h5>
                                <p class="small text-muted mb-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?php echo strip_tags($c->description); ?>
                                </p>
                                <?php if(isset($c->total_hours) && $c->total_hours > 0): ?>
                                    <div class="mt-2 mb-3 p-2 rounded bg-light border">
                                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                                            <span class="text-muted fw-semibold"><i class="ri-time-line me-1"></i>Hours Progress</span>
                                            <span class="fw-bold <?php echo ($c->progress_percentage >= 100) ? 'text-success' : 'text-primary'; ?>">
                                                <?php echo (float)$c->completed_hours; ?> / <?php echo (int)$c->total_hours; ?> hrs (<?php echo $c->progress_percentage; ?>%)
                                            </span>
                                        </div>
                                        <div class="progress" style="height: 6px; border-radius: 999px;">
                                            <div class="progress-bar" style="width: <?php echo $c->progress_percentage; ?>%; background-color: <?php echo ($c->progress_percentage >= 100) ? '#16a34a' : 'var(--sp-blue)'; ?>; border-radius: 999px;"></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex flex-column gap-2 mt-3">
                                <a href="<?php echo site_url('student/course/'.$c->id); ?>" class="btn btn-sp-primary w-100">
                                    Access Materials <i class="ri-arrow-right-line ms-1"></i>
                                </a>
                                <a href="<?php echo site_url('student/course_progress/'.$c->id); ?>" class="btn btn-sp-outline w-100">
                                    <i class="ri-line-chart-line me-1"></i> Track Progress
                                </a>
                                <?php if(!empty($c->certificate)): ?>
                                    <a href="<?php echo site_url('student/certificate/'.$c->certificate->credential_id); ?>" class="btn btn-sp-accent text-white w-100" target="_blank">
                                        <i class="ri-award-line me-1"></i> Download PDF Certificate
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card-sp text-center py-5">
                <i class="ri-book-3-line text-muted display-4 mb-2 d-block"></i>
                <h5 class="fw-bold mb-1">No Enrolled Courses Found</h5>
                <p class="small text-muted mb-3">You are not enrolled in any courses yet.</p>
                <a href="<?php echo site_url('courses'); ?>" class="btn btn-sp-primary">
                    Explore Courses <i class="ri-arrow-right-line ms-1"></i>
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>
