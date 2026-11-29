<div class="form-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 2px solid #f1f3f5; padding-bottom: 16px;">
        <h2 style="margin: 0; color: #2c3e50;"><i class="ri-notification-3-line"></i> <?php echo isset($notice) ? 'Edit Notice' : 'Post New Notice'; ?></h2>
        <a href="<?php echo site_url('admin/notices'); ?>" style="color: #6c757d; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
            <i class="ri-arrow-left-line"></i> Back to Notices
        </a>
    </div>

    <form action="<?php echo isset($notice) ? site_url('admin/update_notice/'.$notice->id) : site_url('admin/save_notice'); ?>" method="POST">
        
        <div class="form-group" style="margin-bottom: 20px;">
            <label for="title" style="font-weight: 600; color: #343a40; display: block; margin-bottom: 6px;">Notice Title <span style="color: red;">*</span></label>
            <input type="text" id="title" name="title" value="<?php echo isset($notice) ? htmlspecialchars($notice->title) : ''; ?>" placeholder="e.g. Upcoming Live Assessment Schedule" required style="width: 100%; padding: 10px 14px; border: 1px solid #ced4da; border-radius: 6px; font-size: 15px; box-sizing: border-box;">
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label for="content" style="font-weight: 600; color: #343a40; display: block; margin-bottom: 6px;">Notice Message / Content <span style="color: red;">*</span></label>
            <textarea id="content" name="content" rows="4" placeholder="Enter notice details for students..." required style="width: 100%; padding: 10px 14px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; box-sizing: border-box;"><?php echo isset($notice) ? htmlspecialchars($notice->content) : ''; ?></textarea>
        </div>

        <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px;" class="form-group">
            <div style="flex: 1; min-width: 200px;">
                <label for="badge_type" style="font-weight: 600; color: #343a40; display: block; margin-bottom: 6px;">Notice Badge / Category</label>
                <select id="badge_type" name="badge_type" style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box;">
                    <option value="URGENT" <?php echo (isset($notice) && strtoupper($notice->badge_type) == 'URGENT') ? 'selected' : ''; ?>>URGENT (Red)</option>
                    <option value="IMPORTANT" <?php echo (isset($notice) && strtoupper($notice->badge_type) == 'IMPORTANT') ? 'selected' : ''; ?>>IMPORTANT (Amber)</option>
                    <option value="UPDATE" <?php echo (isset($notice) && strtoupper($notice->badge_type) == 'UPDATE') ? 'selected' : (!isset($notice) ? 'selected' : ''); ?>>UPDATE (Green)</option>
                    <option value="INFO" <?php echo (isset($notice) && strtoupper($notice->badge_type) == 'INFO') ? 'selected' : ''; ?>>INFO (Blue)</option>
                    <option value="GENERAL" <?php echo (isset($notice) && strtoupper($notice->badge_type) == 'GENERAL') ? 'selected' : ''; ?>>GENERAL (Gray)</option>
                </select>
            </div>

            <div style="flex: 1; min-width: 200px;">
                <label for="publish_date" style="font-weight: 600; color: #343a40; display: block; margin-bottom: 6px;">Publish Date</label>
                <input type="date" id="publish_date" name="publish_date" value="<?php echo isset($notice) ? $notice->publish_date : date('Y-m-d'); ?>" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="flex: 1; min-width: 200px;">
                <label for="status" style="font-weight: 600; color: #343a40; display: block; margin-bottom: 6px;">Display Status</label>
                <select id="status" name="status" style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box;">
                    <option value="active" <?php echo (isset($notice) && $notice->status == 'active') ? 'selected' : ''; ?>>Active (Visible to Students)</option>
                    <option value="inactive" <?php echo (isset($notice) && $notice->status == 'inactive') ? 'selected' : ''; ?>>Inactive (Hidden)</option>
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;" class="form-group">
            <div style="flex: 1; min-width: 240px;">
                <label for="action_link" style="font-weight: 600; color: #343a40; display: block; margin-bottom: 6px;">Action Link URL <small style="color: #6c757d;">(Optional)</small></label>
                <input type="text" id="action_link" name="action_link" value="<?php echo isset($notice) ? htmlspecialchars($notice->action_link) : ''; ?>" placeholder="e.g. /student/assessment or https://..." style="width: 100%; padding: 10px 14px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; box-sizing: border-box;">
            </div>

            <div style="flex: 1; min-width: 240px;">
                <label for="action_label" style="font-weight: 600; color: #343a40; display: block; margin-bottom: 6px;">Action Button Label <small style="color: #6c757d;">(Optional)</small></label>
                <input type="text" id="action_label" name="action_label" value="<?php echo isset($notice) ? htmlspecialchars($notice->action_label) : ''; ?>" placeholder="e.g. View Test Schedule" style="width: 100%; padding: 10px 14px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; box-sizing: border-box;">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 24px; background: #f8fafc; padding: 14px 18px; border-radius: 8px; border: 1px solid #e2e8f0;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; margin-bottom: 0; font-weight: 600; color: #1e293b;">
                <input type="checkbox" name="send_email_notification" value="1" <?php echo !isset($notice) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: #27ae60; cursor: pointer;">
                <span><i class="ri-mail-send-line text-success"></i> Broadcast email notification to all registered students</span>
            </label>
            <small style="display: block; color: #64748b; margin-top: 4px; margin-left: 28px;">
                An email announcement with this notice will be sent to all active students from <strong>no-reply@alphamindz.com</strong>.
            </small>
        </div>

        <div style="border-top: 2px solid #f1f3f5; padding-top: 20px; display: flex; justify-content: flex-end; gap: 12px;">
            <a href="<?php echo site_url('admin/notices'); ?>" style="padding: 10px 20px; background-color: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600;">Cancel</a>
            <button type="submit" style="padding: 10px 24px; background-color: #27ae60; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px;">
                <i class="ri-save-line me-1"></i> <?php echo isset($notice) ? 'Update Notice' : 'Post Notice'; ?>
            </button>
        </div>
    </form>
</div>
