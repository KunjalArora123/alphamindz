<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1e293b;">
                <i class="ri-notification-3-line text-primary me-2"></i>My Notifications
            </h2>
            <p class="text-muted mb-0" style="font-size: 0.92rem;">Course updates and announcements from AlphaMindz.</p>
        </div>
    </div>

    <?php if (!empty($notifications)): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($notifications as $n): ?>
                <div class="card border-0 shadow-sm" style="border-left: 4px solid <?php echo $n->is_read ? '#cbd5e1' : '#2563eb'; ?> !important; border-radius: 10px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <?php if (!empty($n->course_title)): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2" style="font-size: 0.78rem;">
                                        <i class="ri-book-open-line me-1"></i><?php echo htmlspecialchars($n->course_title); ?>
                                    </span>
                                <?php endif; ?>
                                <h5 class="fw-bold mb-0" style="color: #0f172a;"><?php echo htmlspecialchars($n->title); ?></h5>
                            </div>
                            <small class="text-muted">
                                <i class="ri-time-line me-1"></i><?php echo date('d M Y, h:i A', strtotime($n->created_at)); ?>
                            </small>
                        </div>
                        <p class="mb-0 text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                            <?php echo nl2br(htmlspecialchars($n->message)); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body">
                <i class="ri-notification-off-line text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 fw-bold text-secondary">No Notifications Yet</h5>
                <p class="text-muted mb-0">You're all caught up! Any course updates from your instructors will appear here.</p>
            </div>
        </div>
    <?php endif; ?>
</div>
