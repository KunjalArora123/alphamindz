<div class="data-card" style="margin-bottom: 25px;">
    <!-- Header Title & Subtitle -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="margin: 0; color: #1e293b; font-size: 22px; font-weight: 700;">
                <i class="ri-file-pdf-2-line" style="color: #dc2626;"></i> Summary & Performance Reports
            </h2>
            <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13.5px;">
                Each student's test attempt has its own downloadable PDF report containing full performance, accuracy, section-wise breakdown, and MBTI details.
            </p>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <form method="GET" action="<?php echo site_url('admin/summary_report'); ?>" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin-bottom: 20px; background: #f8fafc; padding: 12px 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <div style="flex: 1; min-width: 220px; position: relative;">
            <i class="ri-search-line" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 15px;"></i>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search student name, email, username, or test..." style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff;">
        </div>

        <div style="width: 240px;">
            <select name="subject" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background: #fff;">
                <option value="">All Test Modules</option>
                <?php foreach($available_subjects as $subj): ?>
                    <option value="<?php echo htmlspecialchars($subj); ?>" <?php echo ($filter_subject === $subj) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($subj); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" style="background: #2563eb; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
            <i class="ri-filter-3-line"></i> Apply Filter
        </button>

        <?php if(!empty($search) || !empty($filter_subject)): ?>
            <a href="<?php echo site_url('admin/summary_report'); ?>" style="color: #64748b; text-decoration: none; font-size: 13px; font-weight: 600; padding: 8px 10px;">
                <i class="ri-close-circle-line"></i> Reset
            </a>
        <?php endif; ?>
    </form>

    <!-- Student Test Attempts List (PDF Download Only) -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
            <thead>
                <tr style="background-color: #f1f5f9; border-bottom: 2px solid #cbd5e1; color: #334155;">
                    <th style="padding: 12px 14px; text-align: left; width: 90px;">Attempt #</th>
                    <th style="padding: 12px 14px; text-align: left;">Student</th>
                    <th style="padding: 12px 14px; text-align: left;">Test / Assessment</th>
                    <th style="padding: 12px 14px; text-align: left; width: 170px;">Completed Date</th>
                    <th style="padding: 12px 14px; text-align: right; width: 180px;">PDF Report</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($attempts)): ?>
                    <?php foreach($attempts as $att): ?>
                        <?php
                            $stu_name = trim($att->first_name . ' ' . $att->last_name) ?: $att->username;
                            $safe_name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $stu_name);
                            $safe_subj = preg_replace('/[^A-Za-z0-9_\-]/', '_', $att->subject);
                            $pdf_filename = "Summary_Report_{$safe_name}_{$safe_subj}_Attempt{$att->attempt_id}.pdf";
                        ?>
                        <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 12px 14px; color: #64748b; font-weight: 700;">#<?php echo (int)$att->attempt_id; ?></td>
                            <td style="padding: 12px 14px;">
                                <div style="font-weight: 700; color: #0f172a; font-size: 14px;">
                                    <?php echo htmlspecialchars($stu_name); ?>
                                </div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <i class="ri-user-3-line"></i> <?php echo htmlspecialchars($att->username); ?>
                                    &bull; <i class="ri-mail-line"></i> <?php echo htmlspecialchars($att->email); ?>
                                </div>
                            </td>
                            <td style="padding: 12px 14px;">
                                <span style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 12.5px; display: inline-block;">
                                    <?php echo htmlspecialchars($att->subject); ?>
                                </span>
                            </td>
                            <td style="padding: 12px 14px; color: #475569; font-size: 13px;">
                                <?php echo !empty($att->completed_at) ? date('d M Y, h:i A', strtotime($att->completed_at)) : 'N/A'; ?>
                            </td>
                            <td style="padding: 12px 14px; text-align: right;">
                                <button type="button"
                                        onclick="downloadSummaryPdf(<?php echo (int)$att->attempt_id; ?>, '<?php echo htmlspecialchars($pdf_filename, ENT_QUOTES); ?>', this)"
                                        style="background: #dc2626; color: #ffffff; border: none; padding: 7px 14px; border-radius: 6px; font-weight: 600; font-size: 12.5px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;">
                                    <i class="ri-file-download-line"></i> Download PDF
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 36px; text-align: center; color: #64748b;">
                            <i class="ri-file-search-line" style="font-size: 28px; display: block; margin-bottom: 8px; color: #94a3b8;"></i>
                            No test attempts found matching your criteria.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- html2pdf.js CDN for client-side PDF generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadSummaryPdf(attemptId, fileName, btn) {
    var originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="ri-loader-4-line"></i> Generating...';
    btn.style.opacity = '0.75';

    var url = '<?php echo site_url("admin/summary_report_pdf/__ATTEMPT_ID__"); ?>'.replace('__ATTEMPT_ID__', attemptId);
    fetch(url, { credentials: 'same-origin' })
        .then(function(response) {
            if (!response.ok) {
                throw new Error('Failed to load report data');
            }
            return response.text();
        })
        .then(function(html) {
            var container = document.createElement('div');
            container.style.position = 'fixed';
            container.style.left = '-9999px';
            container.style.top = '0';
            container.style.width = '780px';
            container.innerHTML = html;
            document.body.appendChild(container);

            var element = container.querySelector('#pdf-report-content') || container;
            var opt = {
                margin:       [10, 10, 10, 10],
                filename:     fileName,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save().then(function() {
                document.body.removeChild(container);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                btn.style.opacity = '1';
            }).catch(function(err) {
                console.error(err);
                document.body.removeChild(container);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                btn.style.opacity = '1';
                alert('Error generating PDF. Please try again.');
            });
        })
        .catch(function(err) {
            console.error(err);
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            btn.style.opacity = '1';
            alert('Failed to fetch report data. Please try again.');
        });
}
</script>
