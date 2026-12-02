<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Notification Email Helper
 * Sends email alerts to admin@alphamindz.com when important events occur.
 */
if (!function_exists('send_admin_notification')) {
    function send_admin_notification($type, $details = array()) {
        $ci =& get_instance();
        $config = array();
        include(APPPATH . 'config/email.php');
        $ci->load->library('email');
        $ci->email->initialize($config);
        $ci->email->set_newline("\r\n");

        $prod_url = isset($_SERVER['SITE_URL']) && !empty($_SERVER['SITE_URL']) ? $_SERVER['SITE_URL'] : (getenv('SITE_URL') ?: 'https://alphamindz.com/');
        $prod_base = rtrim($prod_url, '/') . '/';

        $admin_email = 'admin@alphamindz.com';
        $from_email  = isset($_SERVER['FROM_EMAIL']) ? $_SERVER['FROM_EMAIL'] : (getenv('FROM_EMAIL') ?: 'no-reply@alphamindz.com');
        $from_name   = isset($_SERVER['FROM_NAME']) ? $_SERVER['FROM_NAME'] : (getenv('FROM_NAME') ?: 'AlphaMindz Alerts');

        $subject = '';
        $headline = '';
        $badge_text = '';
        $badge_color = '#0284c7';
        $content_rows = '';

        if ($type === 'new_order') {
            $subject = '🛒 New Order Placed: #' . ($details['order_number'] ?? 'N/A') . ' (₹' . number_format($details['total_amount'] ?? 0, 2) . ')';
            $headline = 'New Customer Order Received';
            $badge_text = 'NEW ORDER';
            $badge_color = '#16a34a'; // Green

            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px; width: 140px;"><strong>Order Number:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px; font-weight: 700;">#' . htmlspecialchars($details['order_number'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Customer Name:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . htmlspecialchars($details['customer_name'] ?? 'Guest / User') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Customer Email:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . htmlspecialchars($details['customer_email'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Customer Phone:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . htmlspecialchars($details['customer_phone'] ?? 'N/A') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Total Amount:</strong></td><td style="padding: 8px 0; color: #16a34a; font-size: 16px; font-weight: 800;">₹' . number_format($details['total_amount'] ?? 0, 2) . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Payment Method:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px; text-transform: uppercase;">' . htmlspecialchars($details['payment_method'] ?? 'Online') . '</td></tr>';
            if (!empty($details['items_summary'])) {
                $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px; vertical-align: top;"><strong>Items:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . $details['items_summary'] . '</td></tr>';
            }
            $action_url = $prod_base . 'admin/orders';
            $action_label = 'View Orders in Admin Panel';

        } elseif ($type === 'student_registered') {
            $subject = '👤 New Student Registered: ' . ($details['student_name'] ?? 'Student');
            $headline = 'New Student Account Created';
            $badge_text = 'NEW STUDENT';
            $badge_color = '#0284c7'; // Blue

            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px; width: 140px;"><strong>Student Name:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px; font-weight: 700;">' . htmlspecialchars($details['student_name'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Email Address:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . htmlspecialchars($details['email'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Username:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . htmlspecialchars($details['username'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Registered At:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . date('M d, Y H:i:s') . '</td></tr>';

            $action_url = $prod_base . 'admin/users';
            $action_label = 'Manage Users in Admin Panel';

        } elseif ($type === 'test_completed') {
            $subject = '📝 Test Completed: ' . ($details['subject'] ?? 'Assessment') . ' by ' . ($details['student_name'] ?? 'Student');
            $headline = 'Student Completed Assessment';
            $badge_text = 'TEST COMPLETED';
            $badge_color = '#d97706'; // Amber

            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px; width: 140px;"><strong>Student Name:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px; font-weight: 700;">' . htmlspecialchars($details['student_name'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Student Email:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . htmlspecialchars($details['student_email'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Assessment Title:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px; font-weight: 600;">' . htmlspecialchars($details['subject'] ?? '') . '</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Score:</strong></td><td style="padding: 8px 0; color: #16a34a; font-size: 14px; font-weight: 700;">' . htmlspecialchars($details['score'] ?? 0) . ' / ' . htmlspecialchars($details['total_questions'] ?? 0) . ' (' . htmlspecialchars($details['percentage'] ?? 0) . '%)</td></tr>';
            $content_rows .= '<tr><td style="padding: 8px 0; color: #64748b; font-size: 14px;"><strong>Completed At:</strong></td><td style="padding: 8px 0; color: #1e293b; font-size: 14px;">' . date('M d, Y H:i:s') . '</td></tr>';

            $action_url = $prod_base . 'admin/appeared_tests';
            $action_label = 'View Appeared Tests in Admin Panel';
        } else {
            return false;
        }

        $message = '
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #1e293b;">
    <div style="max-width: 580px; margin: 0 auto; background: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 14px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
        <div style="background: linear-gradient(135deg, rgb(48, 98, 135) 0%, rgb(34, 72, 100) 100%); padding: 25px 30px; text-align: center;">
            <h2 style="color: #ffffff; margin: 0; font-size: 22px;">AlphaMindz Admin Alert</h2>
            <span style="display: inline-block; background-color: rgba(255,255,255,0.2); color: #ffffff; font-size: 11px; padding: 3px 10px; border-radius: 20px; font-weight: 700; text-transform: uppercase; margin-top: 8px;">' . $badge_text . '</span>
        </div>
        
        <div style="padding: 30px; line-height: 1.6;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                <span style="background-color: ' . $badge_color . '; color: #ffffff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 4px; display: inline-block;">' . $badge_text . '</span>
                <strong style="font-size: 17px; color: #0f172a; margin-left: 6px;">' . htmlspecialchars($headline) . '</strong>
            </div>

            <table style="width: 100%; border-collapse: collapse; margin: 20px 0; background: #f8fafc; border-radius: 8px; padding: 15px; border: 1px solid #e2e8f0;">
                <tbody>
                    ' . $content_rows . '
                </tbody>
            </table>

            <div style="text-align: center; margin: 30px 0 15px 0;">
                <a href="' . htmlspecialchars($action_url) . '" style="background: linear-gradient(135deg, rgb(48, 98, 135) 0%, rgb(34, 72, 100) 100%); color: #ffffff; padding: 12px 28px; text-decoration: none; border-radius: 6px; font-weight: 700; font-size: 14px; display: inline-block;">' . htmlspecialchars($action_label) . ' &rarr;</a>
            </div>
        </div>

        <div style="background: #f8fafc; padding: 15px 30px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0;">
            &copy; ' . date('Y') . ' AlphaMindz Notification Engine &bull; Sent to ' . htmlspecialchars($admin_email) . '
        </div>
    </div>
</body>
</html>';

        try {
            $ci->email->clear();
            $ci->email->from($from_email, $from_name);
            $ci->email->to($admin_email);
            $ci->email->subject($subject);
            $ci->email->message($message);
            return $ci->email->send();
        } catch (Exception $e) {
            log_message('error', 'Admin alert email exception: ' . $e->getMessage());
            return false;
        }
    }
}
