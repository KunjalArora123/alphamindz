<div class="card" style="border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #e2e8f0;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; background-color: #f8fafc; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; border-top-left-radius: 10px; border-top-right-radius: 10px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h3 style="margin: 0; color: #1e293b; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="ri-time-line" style="color: #2563eb;"></i> Student Course Progress Tracking
            </h3>
            <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13px;">Monitor student completed hours vs total allocated tier duration and log session records.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="<?php echo site_url('admin/courses'); ?>" class="btn btn-secondary" style="padding: 8px 14px; background-color: #64748b; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px;">Courses List</a>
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

        <!-- Filter bar -->
        <form method="GET" action="<?php echo site_url('admin/course_progress'); ?>" style="display: flex; gap: 14px; margin-bottom: 24px; flex-wrap: wrap; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; align-items: flex-end;">
            <div style="flex: 2; min-width: 220px;">
                <label style="display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px;">Search Student</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search student name, email, or course..." style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box;">
            </div>
            <div style="flex: 2; min-width: 200px;">
                <label style="display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px;">Filter by Course</label>
                <select name="course_id" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box; background: #fff;">
                    <option value="">-- All Courses --</option>
                    <?php foreach($courses as $c): ?>
                        <option value="<?php echo $c->id; ?>" <?php echo ($selected_course_id == $c->id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c->title); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button type="submit" style="padding: 9px 16px; background-color: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 600; font-size: 14px; cursor: pointer;">
                    <i class="ri-filter-3-line"></i> Filter
                </button>
                <?php if(!empty($search) || !empty($selected_course_id)): ?>
                    <a href="<?php echo site_url('admin/course_progress'); ?>" style="margin-left: 8px; padding: 9px 14px; background-color: #e2e8f0; color: #475569; text-decoration: none; border-radius: 6px; font-size: 14px;">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Enrollments & Progress Table -->
        <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 8px;">
            <table class="table" style="width: 100%; border-collapse: collapse; min-width: 800px;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Student</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Course</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Tier</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Hours Progress</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 700; color: #475569;">Last Logged Session</th>
                        <th style="padding: 12px 16px; text-align: right; font-size: 13px; font-weight: 700; color: #475569;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($enrollments)): foreach($enrollments as $row): ?>
                    <?php 
                        $total_hours = (int)$row->total_tier_hours;
                        $completed_hours = (float)$row->total_completed_hours;
                        $pct = ($total_hours > 0) ? min(100, round(($completed_hours / $total_hours) * 100)) : 0;
                        $is_complete = ($total_hours > 0 && $completed_hours >= $total_hours);
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px;">
                            <div style="font-weight: 700; color: #0f172a; font-size: 14px;">
                                <?php echo htmlspecialchars($row->student_name); ?>
                            </div>
                            <div style="font-size: 12px; color: #64748b;">
                                <?php echo htmlspecialchars($row->email); ?>
                            </div>
                        </td>
                        <td style="padding: 14px 16px; font-weight: 600; color: #1e293b; font-size: 14px;">
                            <?php echo htmlspecialchars($row->course_title); ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <span style="background-color: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; text-transform: uppercase;">
                                <?php echo htmlspecialchars($row->tier_key ?: 'basic'); ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px; min-width: 200px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; font-size: 13px;">
                                <span style="font-weight: 700; color: <?php echo $is_complete ? '#16a34a' : '#2563eb'; ?>;">
                                    <?php echo (float)$completed_hours; ?> / <?php echo $total_hours; ?> hrs
                                </span>
                                <span style="font-size: 12px; color: #64748b; font-weight: 600;">
                                    <?php echo $pct; ?>%
                                </span>
                            </div>
                            <div style="width: 100%; height: 8px; background-color: #e2e8f0; border-radius: 999px; overflow: hidden;">
                                <div style="height: 100%; width: <?php echo $pct; ?>%; background: <?php echo $is_complete ? 'linear-gradient(90deg, #16a34a, #22c55e)' : 'linear-gradient(90deg, #2563eb, #3b82f6)'; ?>; border-radius: 999px;"></div>
                            </div>
                        </td>
                        <td style="padding: 14px 16px; color: #64748b; font-size: 13px;">
                            <?php if(!empty($row->last_session_date)): ?>
                                <i class="ri-calendar-line" style="color: #94a3b8;"></i> <?php echo date('M d, Y', strtotime($row->last_session_date)); ?>
                                <span style="font-size: 11px; color: #94a3b8; display: block;">(<?php echo $row->total_sessions_count; ?> logged sessions)</span>
                            <?php else: ?>
                                <span style="color: #94a3b8; font-style: italic;">No logs yet</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                            <a href="<?php echo site_url('admin/manage_progress/'.$row->user_id.'/'.$row->course_id); ?>" class="btn btn-sm btn-primary" style="padding: 7px 14px; background-color: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="ri-time-line"></i> Manage & Log Hours
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="6" style="padding: 30px; text-align: center; color: #64748b;">
                            <i class="ri-inbox-line" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                            No student enrollments match the selected criteria.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
