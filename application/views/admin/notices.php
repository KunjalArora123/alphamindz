<div class="data-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <h2 style="margin: 0; color: #2c3e50;"><i class="ri-notification-3-line"></i> Student Notice Board</h2>
        
        <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <a href="<?php echo site_url('admin/add_notice'); ?>" style="background-color: #27ae60; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; transition: background-color 0.2s;">
                <i class="ri-add-line" style="font-size: 18px;"></i> Post New Notice
            </a>
        </div>
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;" id="noticesTable">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px; text-align: left; width: 60px;">ID</th>
                    <th style="padding: 12px; text-align: left;">Notice Details</th>
                    <th style="padding: 12px; text-align: left; width: 130px;">Badge / Priority</th>
                    <th style="padding: 12px; text-align: left; width: 110px;">Status</th>
                    <th style="padding: 12px; text-align: left; width: 130px;">Publish Date</th>
                    <th style="padding: 12px; text-align: right; width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($notices)): ?>
                    <?php foreach($notices as $n): ?>
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td style="padding: 12px; color: #777; font-weight: bold;"><?php echo $n->id; ?></td>
                            <td style="padding: 12px;">
                                <div style="font-weight: 600; color: #2c3e50; font-size: 15px; margin-bottom: 4px;"><?php echo htmlspecialchars($n->title); ?></div>
                                <div style="font-size: 13px; color: #64748b; line-height: 1.4;"><?php echo nl2br(htmlspecialchars($n->content)); ?></div>
                                <?php if(!empty($n->action_link)): ?>
                                    <div style="font-size: 12px; color: #3498db; margin-top: 4px;">
                                        <a href="<?php echo htmlspecialchars($n->action_link); ?>" target="_blank"><i class="ri-external-link-line"></i> <?php echo !empty($n->action_label) ? htmlspecialchars($n->action_label) : htmlspecialchars($n->action_link); ?></a>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px;">
                                <?php 
                                    $badge_class = 'bg-secondary';
                                    $badge_bg = '#f1f5f9';
                                    $badge_color = '#475569';
                                    $p = strtoupper($n->badge_type);
                                    if ($p === 'URGENT') {
                                        $badge_bg = '#fee2e2';
                                        $badge_color = '#dc2626';
                                    } elseif ($p === 'IMPORTANT') {
                                        $badge_bg = '#fef3c7';
                                        $badge_color = '#b45309';
                                    } elseif ($p === 'UPDATE') {
                                        $badge_bg = 'var(--sp-green-light, #dcfce7)';
                                        $badge_color = '#15803d';
                                    } elseif ($p === 'INFO') {
                                        $badge_bg = '#e0f2fe';
                                        $badge_color = '#0369a1';
                                    }
                                ?>
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 700; background-color: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>;">
                                    <?php echo htmlspecialchars($n->badge_type); ?>
                                </span>
                            </td>
                            <td style="padding: 12px;">
                                <?php if($n->status === 'active'): ?>
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">Active</span>
                                <?php else: ?>
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background-color: #e2e3e5; color: #383d41; border: 1px solid #d6d8db;">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px; color: #6c757d; font-size: 13px;">
                                <?php echo !empty($n->publish_date) ? date('M d, Y', strtotime($n->publish_date)) : '-'; ?>
                            </td>
                            <td style="padding: 12px; text-align: right; white-space: nowrap;">
                                <a href="<?php echo site_url('admin/edit_notice/'.$n->id); ?>" style="color: #3498db; text-decoration: none; margin-right: 12px; font-size: 16px;" title="Edit Notice">
                                    <i class="ri-edit-line"></i>
                                </a>
                                <a href="<?php echo site_url('admin/delete_notice/'.$n->id); ?>" onclick="return confirm('Are you sure you want to delete this notice?');" style="color: #e74c3c; text-decoration: none; font-size: 16px;" title="Delete Notice">
                                    <i class="ri-delete-bin-line"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="padding: 30px; text-align: center; color: #7f8c8d;">
                            <i class="ri-notification-3-line" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                            No notices found. Click "Post New Notice" to broadcast an announcement to students.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
