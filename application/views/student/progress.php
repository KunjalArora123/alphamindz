<div class="student-progress py-3 py-md-4">
    <div class="container">
        
        <!-- Header Banner -->
        <div class="card-sp mb-4 text-white overflow-hidden position-relative" style="background: linear-gradient(135deg, rgb(48, 98, 135) 0%, rgb(34, 72, 100) 100%);">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge mb-2 px-3 py-2" style="background-color: var(--sp-green); color: #fff; font-size: 0.8rem; font-weight: 700;">
                        <?php echo strtoupper($enrollment->tier_key ?: 'BASIC'); ?> TIER
                    </span>
                    <h1 class="fw-extrabold fs-2 fs-md-1 mb-1">Track Progress: <?php echo htmlspecialchars($course->title); ?></h1>
                    <p class="text-white-50 mb-0">Track your completed hours, session history, and total course duration.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?php echo site_url('student/course/'.$course->id); ?>" class="btn btn-sm btn-sp-accent text-white px-3 py-2" style="border-radius: 8px;">
                        <i class="ri-book-read-line me-1"></i> Access Materials
                    </a>
                    <a href="<?php echo site_url('student/courses'); ?>" class="btn btn-sm btn-outline-light px-3 py-2" style="border-radius: 8px;">
                        <i class="ri-arrow-left-line me-1"></i> Back to Courses
                    </a>
                </div>
            </div>
        </div>

        <?php 
            $pct = ($total_hours > 0) ? min(100, round(($completed_hours / $total_hours) * 100)) : 0;
            $remaining = max(0, $total_hours - $completed_hours);
            $is_complete = ($total_hours > 0 && $completed_hours >= $total_hours);
        ?>

        <!-- Summary Metrics Row -->
        <div class="row g-3 g-md-4 mb-4">
            <div class="col-6 col-md-3">
                <div class="card-sp h-100 bg-white border text-center p-3 p-md-4">
                    <span class="small text-muted fw-bold text-uppercase d-block mb-1">Total Duration</span>
                    <h2 class="fw-extrabold text-dark mb-0 fs-2"><?php echo (int)$total_hours; ?> <span class="fs-6 fw-normal text-muted">hrs</span></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sp h-100 bg-white border text-center p-3 p-md-4" style="border-top: 4px solid var(--sp-blue) !important;">
                    <span class="small text-primary fw-bold text-uppercase d-block mb-1">Completed Hours</span>
                    <h2 class="fw-extrabold text-primary mb-0 fs-2"><?php echo (float)$completed_hours; ?> <span class="fs-6 fw-normal text-muted">hrs</span></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sp h-100 bg-white border text-center p-3 p-md-4" style="border-top: 4px solid <?php echo $is_complete ? 'var(--sp-green)' : '#f59e0b'; ?> !important;">
                    <span class="small fw-bold text-uppercase d-block mb-1" style="color: <?php echo $is_complete ? 'var(--sp-green)' : '#d97706'; ?>;">Remaining Hours</span>
                    <h2 class="fw-extrabold mb-0 fs-2" style="color: <?php echo $is_complete ? 'var(--sp-green)' : '#d97706'; ?>;"><?php echo (float)$remaining; ?> <span class="fs-6 fw-normal text-muted">hrs</span></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sp h-100 bg-white border text-center p-3 p-md-4" style="border-top: 4px solid #8b5cf6 !important;">
                    <span class="small fw-bold text-uppercase d-block mb-1" style="color: #7c3aed;">Completion Rate</span>
                    <h2 class="fw-extrabold mb-0 fs-2" style="color: #7c3aed;"><?php echo $pct; ?>%</h2>
                </div>
            </div>
        </div>

        <!-- Overall Progress Bar Card -->
        <div class="card-sp bg-white border p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0 text-dark"><i class="ri-pie-chart-line text-primary me-2"></i>Course Completion Progress</h5>
                <span class="badge px-3 py-2 fs-6 fw-bold <?php echo $is_complete ? 'bg-success text-white' : 'bg-primary text-white'; ?>">
                    <?php echo (float)$completed_hours; ?> of <?php echo (int)$total_hours; ?> hours completed
                </span>
            </div>
            <p class="text-muted small mb-3">Your completed training hours are updated by our administration and certified trainers as you attend classes and finish modules.</p>
            
            <div class="progress" style="height: 16px; border-radius: 999px; background-color: #f1f5f9;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?php echo $pct; ?>%; background: <?php echo $is_complete ? 'linear-gradient(90deg, #16a34a, #22c55e)' : 'linear-gradient(90deg, #2563eb, #3b82f6)'; ?>; border-radius: 999px;" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="d-flex justify-content-between text-muted small mt-2">
                <span>0 hrs</span>
                <span><?php echo (int)$total_hours; ?> hrs</span>
            </div>
        </div>

        <!-- Date-Wise Completed Hours History -->
        <div class="card-sp bg-white border p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1 text-dark"><i class="ri-calendar-check-line text-success me-2"></i>Date-Wise Completed Hours History</h5>
                    <p class="text-muted small mb-0">Record of hours completed on each specific date.</p>
                </div>
                <span class="badge bg-light text-dark border px-3 py-2 fw-semibold">
                    <?php echo count($progress_logs); ?> Sessions Recorded
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="font-size: 13px; font-weight: 700; color: #475569;">#</th>
                            <th style="font-size: 13px; font-weight: 700; color: #475569;">Session Date</th>
                            <th style="font-size: 13px; font-weight: 700; color: #475569;">Hours Completed</th>
                            <th style="font-size: 13px; font-weight: 700; color: #475569;">Activity / Training Topic</th>
                            <th style="font-size: 13px; font-weight: 700; color: #475569;">Recorded On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($progress_logs)): $i = 1; foreach($progress_logs as $log): ?>
                            <tr>
                                <td class="text-muted small"><?php echo $i++; ?></td>
                                <td>
                                    <span class="fw-bold text-dark">
                                        <i class="ri-calendar-event-line text-primary me-1"></i>
                                        <?php echo date('M d, Y (l)', strtotime($log->session_date)); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-bold fs-6">
                                        +<?php echo (float)$log->hours_completed; ?> hrs
                                    </span>
                                </td>
                                <td class="text-muted">
                                    <?php echo !empty($log->notes) ? htmlspecialchars($log->notes) : '<span class="text-muted fst-italic">Training Session</span>'; ?>
                                </td>
                                <td class="text-muted small">
                                    <?php echo date('M d, Y h:i A', strtotime($log->created_at)); ?>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="ri-time-line text-muted display-4 mb-2 d-block"></i>
                                    <h6 class="fw-bold text-dark mb-1">No Session Hours Logged Yet</h6>
                                    <p class="small text-muted mb-0">Your completed training hours will appear here as soon as your instructor or admin logs your completed sessions.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>
