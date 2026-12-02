<div id="pdf-report-content" style="font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; background: #ffffff; padding: 28px 32px; max-width: 780px; margin: 0 auto; box-sizing: border-box;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #1e3a8a; padding-bottom: 16px; margin-bottom: 22px;">
        <div>
            <h1 style="margin: 0; font-size: 22px; color: #1e3a8a; font-weight: 800; letter-spacing: -0.3px;">ALPHAMINDZ</h1>
            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Official Student Assessment Summary Report</div>
        </div>
        <div style="text-align: right; font-size: 11.5px; color: #475569;">
            <div><strong>Attempt ID:</strong> #<?php echo (int)$attempt->id; ?></div>
            <div><strong>Generated:</strong> <?php echo date('d M Y, h:i A'); ?></div>
        </div>
    </div>

    <!-- Student & Test Info Grid -->
    <div style="display: flex; gap: 16px; margin-bottom: 22px;">
        <div style="flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2563eb; margin-bottom: 8px; letter-spacing: 0.5px;">Student Information</div>
            <div style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px;"><?php echo htmlspecialchars($student_name); ?></div>
            <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                <div><strong>Student ID:</strong> #<?php echo (int)$attempt->user_id; ?></div>
                <div><strong>Username:</strong> <?php echo htmlspecialchars($attempt->username); ?></div>
                <div><strong>Email:</strong> <?php echo htmlspecialchars($attempt->email); ?></div>
                <?php if (!empty($attempt->phone)): ?>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($attempt->phone); ?></div>
                <?php endif; ?>
                <div style="margin-top: 4px;">
                    <strong>MBTI Code:</strong>
                    <?php if (!empty($student_mbti_code)): ?>
                        <span style="display: inline-block; background: #dbeafe; color: #1e3a8a; font-weight: 800; padding: 1px 8px; border-radius: 4px; letter-spacing: 1px; font-size: 11.5px;">
                            <?php echo htmlspecialchars($student_mbti_code); ?>
                        </span>
                    <?php else: ?>
                        <span style="color: #94a3b8;">Not Attempted</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2563eb; margin-bottom: 8px; letter-spacing: 0.5px;">Assessment Details</div>
            <div style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px;"><?php echo htmlspecialchars($attempt->subject); ?></div>
            <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                <div><strong>Completed On:</strong> <?php echo !empty($attempt->completed_at) ? date('d M Y, h:i A', strtotime($attempt->completed_at)) : 'N/A'; ?></div>
                <div><strong>Total Questions:</strong> <?php echo (int)$attempt->total_questions; ?></div>
                <div><strong>Questions Answered:</strong> <?php echo (int)$total_answered; ?></div>
                <div><strong>Raw Score:</strong> <?php echo (int)$attempt->score; ?> / <?php echo (int)$attempt->total_questions; ?></div>
            </div>
        </div>
    </div>

    <?php if ($is_mbti && $mbti_data): ?>
        <!-- MBTI Personality & Compliance Section -->
        <div style="border: 1px solid #bfdbfe; background: #eff6ff; border-radius: 8px; padding: 16px 18px; margin-bottom: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #1e40af; letter-spacing: 0.5px;">MBTI Personality Profile</div>
                    <div style="font-size: 26px; font-weight: 800; color: #1e3a8a; letter-spacing: 2px; margin-top: 2px;">
                        <?php echo htmlspecialchars($mbti_data->type_code); ?>
                    </div>
                </div>
                <div style="text-align: right;">
                    <span style="display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: <?php echo $mbti_data->is_compliant ? '#dcfce7' : '#fef3c7'; ?>; color: <?php echo $mbti_data->is_compliant ? '#166534' : '#92400e'; ?>;">
                        <?php echo htmlspecialchars($mbti_data->compliance_label); ?>
                    </span>
                    <div style="font-size: 11.5px; color: #475569; margin-top: 5px;">
                        Items Answered: <strong><?php echo (int)$mbti_data->answered_count; ?> / <?php echo (int)$mbti_data->total_items; ?></strong>
                    </div>
                </div>
            </div>

            <!-- 4 Dichotomy Bars -->
            <?php
                $pairs = array(
                    array('E', 'Extraversion', 'I', 'Introversion'),
                    array('S', 'Sensing',      'N', 'Intuition'),
                    array('T', 'Thinking',     'F', 'Feeling'),
                    array('J', 'Judging',      'P', 'Perceiving')
                );
            ?>
            <table style="width: 100%; border-collapse: collapse; font-size: 12px; background: #ffffff; border-radius: 6px; overflow: hidden;">
                <thead>
                    <tr style="background: #dbeafe; color: #1e3a8a;">
                        <th style="padding: 8px 12px; text-align: left;">Trait A</th>
                        <th style="padding: 8px 12px; text-align: center;">Score</th>
                        <th style="padding: 8px 12px; text-align: center;">Dominant</th>
                        <th style="padding: 8px 12px; text-align: center;">Score</th>
                        <th style="padding: 8px 12px; text-align: right;">Trait B</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pairs as $p):
                        $a = $p[0]; $a_name = $p[1];
                        $b = $p[2]; $b_name = $p[3];
                        $sa = (int)$mbti_data->scores[$a];
                        $sb = (int)$mbti_data->scores[$b];
                        $dom = ($sa >= $sb) ? "$a ($a_name)" : "$b ($b_name)";
                    ?>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 8px 12px; font-weight: 600;"><?php echo "$a - $a_name"; ?></td>
                            <td style="padding: 8px 12px; text-align: center; font-weight: 700; color: #1d4ed8;"><?php echo $sa; ?></td>
                            <td style="padding: 8px 12px; text-align: center; font-weight: 700; color: #0f172a;"><?php echo $dom; ?></td>
                            <td style="padding: 8px 12px; text-align: center; font-weight: 700; color: #1d4ed8;"><?php echo $sb; ?></td>
                            <td style="padding: 8px 12px; text-align: right; font-weight: 600;"><?php echo "$b - $b_name"; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <!-- Standard Performance Metrics -->
        <div style="margin-bottom: 22px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #334155; margin-bottom: 10px; letter-spacing: 0.5px;">Overall Performance Summary</div>
            <div style="display: flex; gap: 12px;">
                <div style="flex: 1; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; text-align: center; background: #f8fafc;">
                    <div style="font-size: 11px; color: #64748b; font-weight: 600;">Accuracy</div>
                    <div style="font-size: 22px; font-weight: 800; color: <?php echo ($accuracy >= 75) ? '#16a34a' : (($accuracy >= 50) ? '#d97706' : '#dc2626'); ?>; margin-top: 4px;">
                        <?php echo $accuracy; ?>%
                    </div>
                </div>
                <div style="flex: 1; border: 1px solid #bbf7d0; border-radius: 8px; padding: 12px; text-align: center; background: #f0fdf4;">
                    <div style="font-size: 11px; color: #166534; font-weight: 600;">Correct Answers</div>
                    <div style="font-size: 22px; font-weight: 800; color: #16a34a; margin-top: 4px;">
                        <?php echo (int)$correct_count; ?>
                    </div>
                </div>
                <div style="flex: 1; border: 1px solid #fecaca; border-radius: 8px; padding: 12px; text-align: center; background: #fef2f2;">
                    <div style="font-size: 11px; color: #991b1b; font-weight: 600;">Incorrect Answers</div>
                    <div style="font-size: 22px; font-weight: 800; color: #dc2626; margin-top: 4px;">
                        <?php echo (int)$incorrect_count; ?>
                    </div>
                </div>
                <div style="flex: 1; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; text-align: center; background: #f8fafc;">
                    <div style="font-size: 11px; color: #64748b; font-weight: 600;">Total Answered</div>
                    <div style="font-size: 22px; font-weight: 800; color: #0f172a; margin-top: 4px;">
                        <?php echo (int)$total_answered; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Section-Wise Score Breakdown -->
    <?php if (!empty($section_scores)): ?>
        <div style="margin-bottom: 22px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #334155; margin-bottom: 10px; letter-spacing: 0.5px;">Section-Wise Score Breakdown</div>
            <table style="width: 100%; border-collapse: collapse; font-size: 12.5px; border: 1px solid #e2e8f0;">
                <thead>
                    <tr style="background: #f1f5f9; color: #334155; border-bottom: 2px solid #cbd5e1;">
                        <th style="padding: 9px 10px; text-align: left;">Section / Part Name</th>
                        <th style="padding: 9px 8px; text-align: center; width: 70px;">Total Qs</th>
                        <th style="padding: 9px 8px; text-align: center; width: 80px;">Attempted</th>
                        <th style="padding: 9px 8px; text-align: center; width: 70px;">Wrong</th>
                        <th style="padding: 9px 8px; text-align: center; width: 80px;">Scored</th>
                        <th style="padding: 9px 8px; text-align: center; width: 70px;">%</th>
                        <th style="padding: 9px 10px; text-align: left; width: 110px;">Progress</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($section_scores as $sec): ?>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 9px 10px; font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($sec->part_name); ?></td>
                            <td style="padding: 9px 8px; text-align: center; color: #475569; font-weight: 600;"><?php echo (int)$sec->total; ?></td>
                            <td style="padding: 9px 8px; text-align: center; color: #1d4ed8; font-weight: 700;"><?php echo (int)$sec->attempted; ?> / <?php echo (int)$sec->total; ?></td>
                            <td style="padding: 9px 8px; text-align: center; color: #dc2626; font-weight: 700;"><?php echo (int)$sec->wrong; ?></td>
                            <td style="padding: 9px 8px; text-align: center; color: #16a34a; font-weight: 700;"><?php echo (int)$sec->score; ?> / <?php echo (int)$sec->total; ?></td>
                            <td style="padding: 9px 8px; text-align: center; font-weight: 700; color: <?php echo ($sec->percentage >= 75) ? '#16a34a' : (($sec->percentage >= 50) ? '#d97706' : '#dc2626'); ?>;">
                                <?php echo $sec->percentage; ?>%
                            </td>
                            <td style="padding: 9px 10px;">
                                <div style="width: 100%; background: #e2e8f0; height: 8px; border-radius: 4px; overflow: hidden;">
                                    <div style="width: <?php echo min(100, max(0, $sec->percentage)); ?>%; background: <?php echo ($sec->percentage >= 75) ? '#16a34a' : (($sec->percentage >= 50) ? '#d97706' : '#dc2626'); ?>; height: 100%;"></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Footer -->
    <div style="border-top: 1px solid #e2e8f0; padding-top: 12px; margin-top: 24px; display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8;">
        <div>AlphaMindz &bull; Confidential Assessment Summary</div>
        <div>Report ID: AMZ-<?php echo (int)$attempt->user_id; ?>-<?php echo (int)$attempt->id; ?></div>
    </div>
</div>
