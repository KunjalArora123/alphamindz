<div class="data-card" style="margin-bottom: 25px;">
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0; color: #1e293b; font-size: 22px; font-weight: 700;">
            <i class="ri-notification-3-line" style="color: #2563eb;"></i> Course-Wise Student Notifications
        </h2>
        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13.5px;">
            Send in-portal notifications (and optional emails) to all students or specific students enrolled in a course.
        </p>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 13.5px; font-weight: 600;">
            <i class="ri-checkbox-circle-line"></i> <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 13.5px; font-weight: 600;">
            <i class="ri-error-warning-line"></i> <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo site_url('admin/send_course_notification'); ?>" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Select Course *</label>
                <select name="course_id" id="notifCourseSelect" required onchange="loadCourseStudents(this.value)" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background: #fff;">
                    <option value="">-- Choose a Course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?php echo (int)$c->id; ?>"><?php echo htmlspecialchars($c->title); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Recipients *</label>
                <div style="display: flex; gap: 16px; padding-top: 8px;">
                    <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; cursor: pointer; font-weight: 600; color: #1e293b;">
                        <input type="radio" name="target_type" value="all" checked onchange="toggleStudentPicker(false)"> All Enrolled Students
                    </label>
                    <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; cursor: pointer; font-weight: 600; color: #1e293b;">
                        <input type="radio" name="target_type" value="selected" onchange="toggleStudentPicker(true)"> Specific Student(s)
                    </label>
                </div>
            </div>
        </div>

        <!-- Specific Student Picker (Hidden by default) -->
        <div id="studentPickerBox" style="display: none; margin-bottom: 16px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px 14px;">
            <div style="font-size: 12.5px; font-weight: 700; color: #475569; margin-bottom: 8px;">Select Student(s) in this Course:</div>
            <div id="studentCheckboxes" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 8px; max-height: 200px; overflow-y: auto;">
                <span style="color: #94a3b8; font-size: 13px;">Please select a course first.</span>
            </div>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Notification Title *</label>
            <input type="text" name="title" required placeholder="e.g., Live Session Rescheduled / New Study Material Added" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Message *</label>
            <textarea name="message" rows="4" required placeholder="Write your notification message for the student(s)..." style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; resize: vertical;"></textarea>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; color: #334155; font-weight: 600; cursor: pointer;">
                <input type="checkbox" name="send_email" value="1"> Also send Email notification to selected student(s)
            </label>

            <button type="submit" style="background: #2563eb; color: #ffffff; border: none; padding: 10px 22px; border-radius: 6px; font-weight: 700; font-size: 13.5px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="ri-send-plane-fill"></i> Send Notification
            </button>
        </div>
    </form>
</div>

<!-- Recent Sent Notifications -->
<div class="data-card">
    <h3 style="margin: 0 0 15px 0; font-size: 17px; color: #1e293b; font-weight: 700;">
        <i class="ri-history-line" style="color: #64748b;"></i> Recent Sent Notifications
    </h3>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; color: #334155;">
                    <th style="padding: 10px 12px; text-align: left;">Date</th>
                    <th style="padding: 10px 12px; text-align: left;">Course</th>
                    <th style="padding: 10px 12px; text-align: left;">Student</th>
                    <th style="padding: 10px 12px; text-align: left;">Title &amp; Message</th>
                    <th style="padding: 10px 12px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_notifications)): ?>
                    <?php foreach ($recent_notifications as $rn): ?>
                        <?php $rn_name = trim($rn->first_name . ' ' . $rn->last_name) ?: $rn->username; ?>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px 12px; color: #64748b; white-space: nowrap;"><?php echo date('d M Y, h:i A', strtotime($rn->created_at)); ?></td>
                            <td style="padding: 10px 12px; font-weight: 600; color: #1d4ed8;"><?php echo htmlspecialchars($rn->course_title ?: 'General'); ?></td>
                            <td style="padding: 10px 12px;">
                                <div style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($rn_name); ?></div>
                                <div style="font-size: 11.5px; color: #64748b;"><?php echo htmlspecialchars($rn->email); ?></div>
                            </td>
                            <td style="padding: 10px 12px;">
                                <div style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($rn->title); ?></div>
                                <div style="color: #475569; font-size: 12.5px; margin-top: 2px;"><?php echo nl2br(htmlspecialchars($rn->message)); ?></div>
                            </td>
                            <td style="padding: 10px 12px; text-align: center;">
                                <?php if ($rn->is_read): ?>
                                    <span style="background: #dcfce7; color: #166534; padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: 700;">Read</span>
                                <?php else: ?>
                                    <span style="background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: 700;">Unread</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 28px; text-align: center; color: #94a3b8;">No notifications sent yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleStudentPicker(show) {
    document.getElementById('studentPickerBox').style.display = show ? 'block' : 'none';
}

function loadCourseStudents(courseId) {
    var box = document.getElementById('studentCheckboxes');
    if (!courseId) {
        box.innerHTML = '<span style="color: #94a3b8; font-size: 13px;">Please select a course first.</span>';
        return;
    }
    box.innerHTML = '<span style="color: #64748b; font-size: 13px;">Loading enrolled students...</span>';
    var url = '<?php echo site_url("admin/get_course_enrolled_students/__CID__"); ?>'.replace('__CID__', courseId);
    fetch(url, { credentials: 'same-origin' })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (!data.students || data.students.length === 0) {
                box.innerHTML = '<span style="color: #dc2626; font-size: 13px;">No students enrolled in this course yet.</span>';
                return;
            }
            var html = '';
            data.students.forEach(function(s) {
                html += '<label style="display: flex; align-items: center; gap: 8px; font-size: 13px; padding: 6px 8px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer;">'
                      + '<input type="checkbox" name="student_ids[]" value="' + s.id + '"> '
                      + '<span><strong>' + escapeHtml(s.name) + '</strong><br><small style="color:#64748b;">' + escapeHtml(s.email) + '</small></span>'
                      + '</label>';
            });
            box.innerHTML = html;
        })
        .catch(function() {
            box.innerHTML = '<span style="color: #dc2626; font-size: 13px;">Failed to load students.</span>';
        });
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}
</script>
