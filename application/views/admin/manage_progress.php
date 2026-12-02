<div class="card" style="border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #e2e8f0;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; background-color: #f8fafc; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; border-top-left-radius: 10px; border-top-right-radius: 10px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h3 style="margin: 0; color: #1e293b; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="ri-user-star-line" style="color: #2563eb;"></i> Student Progress: <?php echo htmlspecialchars($student_name); ?>
            </h3>
            <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13px;">
                Course: <strong><?php echo htmlspecialchars($course->title); ?></strong> | 
                Tier: <span style="text-transform: uppercase; font-weight: 700; color: #0284c7;"><?php echo htmlspecialchars($enrollment->tier_key ?: 'basic'); ?></span> | 
                Total Course Duration: <strong><?php echo (int)$total_hours; ?> Hours</strong>
            </p>
        </div>
        <div>
            <a href="<?php echo site_url('admin/course_progress?course_id='.$course->id); ?>" class="btn btn-secondary" style="padding: 8px 14px; background-color: #64748b; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px;">Back to Progress List</a>
        </div>
    </div>
    
    <div class="card-body" style="padding: 24px;">
        
        <?php if($this->session->flashdata('success')): ?>
            <div style="color: #065f46; background-color: #d1fae5; border: 1px solid #a7f3d0; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div style="color: #991b1b; background-color: #fee2e2; border: 1px solid #fecaca; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <!-- Progress Overview Widget -->
        <?php 
            $pct = ($total_hours > 0) ? min(100, round(($completed_hours / $total_hours) * 100)) : 0;
            $remaining = max(0, $total_hours - $completed_hours);
            $is_complete = ($total_hours > 0 && $completed_hours >= $total_hours);
        ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
                <span style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Course Duration</span>
                <h4 style="margin: 6px 0 0 0; color: #0f172a; font-size: 24px; font-weight: 800;"><?php echo (int)$total_hours; ?> <span style="font-size: 14px; font-weight: 500; color: #64748b;">hours</span></h4>
            </div>
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 16px;">
                <span style="font-size: 12px; color: #1e40af; font-weight: 600; text-transform: uppercase;">Completed Hours</span>
                <h4 style="margin: 6px 0 0 0; color: #1d4ed8; font-size: 24px; font-weight: 800;"><?php echo (float)$completed_hours; ?> <span style="font-size: 14px; font-weight: 500; color: #1e40af;">hours</span></h4>
            </div>
            <div style="background: <?php echo $is_complete ? '#f0fdf4' : '#fffbeb'; ?>; border: 1px solid <?php echo $is_complete ? '#bbf7d0' : '#fef3c7'; ?>; border-radius: 8px; padding: 16px;">
                <span style="font-size: 12px; color: <?php echo $is_complete ? '#166534' : '#92400e'; ?>; font-weight: 600; text-transform: uppercase;">Remaining Hours</span>
                <h4 style="margin: 6px 0 0 0; color: <?php echo $is_complete ? '#15803d' : '#b45309'; ?>; font-size: 24px; font-weight: 800;"><?php echo (float)$remaining; ?> <span style="font-size: 14px; font-weight: 500;">hours</span></h4>
            </div>
            <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px; padding: 16px;">
                <span style="font-size: 12px; color: #6b21a8; font-weight: 600; text-transform: uppercase;">Completion Rate</span>
                <h4 style="margin: 6px 0 0 0; color: #7e22ce; font-size: 24px; font-weight: 800;"><?php echo $pct; ?>%</h4>
            </div>
        </div>

        <!-- Progress Bar -->
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 28px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; font-weight: 600;">
                <span style="color: #475569;">Overall Progress Tracking</span>
                <span style="color: <?php echo $is_complete ? '#16a34a' : '#2563eb'; ?>; font-weight: 700;"><?php echo (float)$completed_hours; ?> / <?php echo (int)$total_hours; ?> hours completed</span>
            </div>
            <div style="width: 100%; height: 12px; background-color: #e2e8f0; border-radius: 999px; overflow: hidden;">
                <div style="height: 100%; width: <?php echo $pct; ?>%; background: <?php echo $is_complete ? 'linear-gradient(90deg, #16a34a, #22c55e)' : 'linear-gradient(90deg, #2563eb, #3b82f6)'; ?>; border-radius: 999px; transition: width 0.3s;"></div>
            </div>
        </div>

        <!-- Log Completed Hours Form -->
        <div style="background: linear-gradient(135deg, #f0fdf4, #eff6ff); padding: 22px; border-radius: 8px; margin-bottom: 28px; border: 1px solid #bbf7d0; box-shadow: 0 2px 8px rgba(34,197,94,0.06);">
            <h4 style="margin: 0 0 14px 0; color: #166534; font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="ri-add-circle-line" style="color: #16a34a; font-size: 20px;"></i> Log Completed Hours for Student
            </h4>

            <form action="<?php echo site_url('admin/add_course_progress'); ?>" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; align-items: flex-end;">
                <input type="hidden" name="user_id" value="<?php echo $student->id; ?>">
                <input type="hidden" name="course_id" value="<?php echo $course->id; ?>">

                <div>
                    <label style="display: block; margin-bottom: 4px; font-weight: 600; color: #166534; font-size: 13px;">Date Completed *</label>
                    <input type="date" name="session_date" required value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" style="width: 100%; padding: 9px 12px; border: 1px solid #86efac; border-radius: 6px; font-size: 14px; box-sizing: border-box; background: #fff;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 4px; font-weight: 600; color: #166534; font-size: 13px;">Hours Completed *</label>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <input type="number" step="any" min="0.1" max="24" name="hours_completed" required placeholder="e.g. 1, 1.5, 2" style="width: 100%; padding: 9px 12px; border: 1px solid #86efac; border-radius: 6px; font-size: 14px; box-sizing: border-box; background: #fff;">
                        <span style="font-size: 13px; font-weight: 700; color: #166534;">hrs</span>
                    </div>
                </div>

                <div style="flex: 2;">
                    <label style="display: block; margin-bottom: 4px; font-weight: 600; color: #166534; font-size: 13px;">Activity / Session Notes (Optional)</label>
                    <input type="text" name="notes" placeholder="e.g. Module 1 Practice Session & Dialogue" style="width: 100%; padding: 9px 12px; border: 1px solid #86efac; border-radius: 6px; font-size: 14px; box-sizing: border-box; background: #fff;">
                </div>

                <div>
                    <button type="submit" style="width: 100%; padding: 10px 18px; background-color: #16a34a; color: white; border: none; border-radius: 6px; font-weight: 700; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                        <i class="ri-check-line"></i> Save Entry
                    </button>
                </div>
            </form>
        </div>

        <!-- History of Logged Sessions -->
        <h4 style="margin: 0 0 14px 0; color: #1e293b; font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
            <i class="ri-history-line" style="color: #64748b;"></i> Date-Wise Logged Progress History
        </h4>

        <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 8px;">
            <table class="table" style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">#</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Date Completed</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Hours Logged</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Session Notes</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Logged At</th>
                        <th style="padding: 12px 16px; text-align: right; font-size: 13px; font-weight: 700; color: #475569;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($progress_logs)): $idx = 1; foreach($progress_logs as $log): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px; color: #64748b; font-size: 13px;"><?php echo $idx++; ?></td>
                        <td style="padding: 12px 16px; font-weight: 700; color: #0f172a; font-size: 14px;">
                            <i class="ri-calendar-check-line" style="color: #16a34a; margin-right: 4px;"></i>
                            <?php echo date('M d, Y (D)', strtotime($log->session_date)); ?>
                        </td>
                        <td style="padding: 12px 16px;">
                            <span style="background-color: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: 700;">
                                +<?php echo (float)$log->hours_completed; ?> hrs
                            </span>
                        </td>
                        <td style="padding: 12px 16px; color: #475569; font-size: 13px;">
                            <?php echo $log->notes ? htmlspecialchars($log->notes) : '<span style="color: #94a3b8; font-style: italic;">No notes provided</span>'; ?>
                        </td>
                        <td style="padding: 12px 16px; color: #94a3b8; font-size: 12px;">
                            <?php echo date('M d, Y h:i A', strtotime($log->created_at)); ?>
                        </td>
                        <td style="padding: 12px 16px; text-align: right;">
                            <a href="<?php echo site_url('admin/delete_course_progress/'.$log->id.'/'.$student->id.'/'.$course->id); ?>" onclick="return confirm('Delete this progress record? The completed hours will be deducted.');" style="color: #dc2626; text-decoration: none; font-size: 13px; font-weight: 600;">
                                <i class="ri-delete-bin-line"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="6" style="padding: 30px; text-align: center; color: #64748b;">
                            <i class="ri-calendar-line" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                            No hours logged for this student yet. Use the form above to add completed hours with dates.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
