<div class="student-certificates py-3 py-md-4">
    <div class="container">
        
        <!-- Header Banner -->
        <div class="card-sp mb-4 text-white overflow-hidden position-relative" style="background: linear-gradient(135deg, rgb(48, 98, 135) 0%, rgb(34, 72, 100) 100%);">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge mb-2 px-3 py-2" style="background-color: var(--sp-green); color: #fff; font-size: 0.8rem; font-weight: 700;">ACCREDITATIONS</span>
                    <h1 class="fw-extrabold fs-2 fs-md-1 mb-1">Your Certificates</h1>
                    <p class="text-white-50 mb-0">View and download official certificates earned from completed courses.</p>
                </div>
                <div>
                    <a href="<?php echo site_url('student'); ?>" class="btn btn-sm btn-outline-light px-3 py-2" style="border-radius: 8px;">
                        <i class="ri-arrow-left-line me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <?php if(!empty($certificates)): ?>
            <div class="row g-3 g-md-4">
                <?php foreach($certificates as $cert): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card-sp h-100 d-flex flex-column justify-content-between bg-white border">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="pill-sp-green">
                                        <i class="ri-award-fill me-1"></i> <?php echo strtoupper($cert->tier_key); ?> TIER
                                    </span>
                                    <span class="small text-muted fw-semibold">
                                        <i class="ri-calendar-line"></i> <?php echo date('M d, Y', strtotime($cert->issue_date)); ?>
                                    </span>
                                </div>
                                <h5 class="fw-bold mb-2 text-dark fs-6 fs-md-5">
                                    <?php echo htmlspecialchars($cert->course_title ? $cert->course_title : 'Course Certificate'); ?>
                                </h5>
                                <p class="small text-muted mb-2">
                                    Credential ID: <strong class="text-dark font-monospace"><?php echo htmlspecialchars($cert->credential_id); ?></strong>
                                </p>
                            </div>
                            <div class="mt-3">
                                <a href="<?php echo site_url('student/certificate/'.$cert->credential_id); ?>" class="btn btn-sp-accent text-white w-100" target="_blank">
                                    <i class="ri-download-2-line me-1"></i> Download PDF Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card-sp text-center py-5">
                <i class="ri-award-line text-muted display-4 mb-2 d-block"></i>
                <h5 class="fw-bold mb-1">No Certificates Found</h5>
                <p class="small text-muted mb-3">You haven't earned any certificates yet. Complete enrolled course requirements to earn your credentials.</p>
                <a href="<?php echo site_url('student/courses'); ?>" class="btn btn-sp-primary">
                    View Your Courses <i class="ri-arrow-right-line ms-1"></i>
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>
