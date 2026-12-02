<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('session');

        // Check if user is logged in
        if (!$this->session->userdata('user_logged_in') || !$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Please login to access your student panel.');
            redirect('auth/login');
        }
    }

    private function _ensure_enrollment_tables() {
        $this->db->query("CREATE TABLE IF NOT EXISTS `user_enrollments` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `entity_type` VARCHAR(50) NOT NULL DEFAULT 'course',
            `entity_id` INT NOT NULL,
            `tier_key` VARCHAR(50) NOT NULL DEFAULT 'basic',
            `tier_id` INT NULL,
            `enrolled_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `created_by` INT NULL,
            `updated_by` INT NULL,
            INDEX `idx_user_entity` (`user_id`, `entity_type`, `entity_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `course_tiers` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `course_id` INT NOT NULL,
            `tier_key` VARCHAR(50) NOT NULL,
            `tier_name` VARCHAR(100) NOT NULL,
            `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            `description` TEXT,
            `features` TEXT,
            `delivery_policy` TEXT,
            `ebook_policy` TEXT,
            `sort_order` INT DEFAULT 0,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `created_by` INT NULL,
            `updated_by` INT NULL,
            INDEX `idx_course_tier` (`course_id`, `tier_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `course_modules` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `course_id` INT NOT NULL,
            `module_tier` VARCHAR(50) NOT NULL DEFAULT 'basic',
            `title` VARCHAR(255) NOT NULL,
            `content_type` VARCHAR(50) DEFAULT 'pdf',
            `file_path` TEXT,
            `description` TEXT,
            `sort_order` INT DEFAULT 0,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_course_module` (`course_id`, `module_tier`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `course_certificates` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `course_id` INT NOT NULL,
            `credential_id` VARCHAR(100) NOT NULL UNIQUE,
            `tier_key` VARCHAR(50) NOT NULL DEFAULT 'basic',
            `status` VARCHAR(20) NOT NULL DEFAULT 'granted',
            `issue_date` DATE NOT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_user_course` (`user_id`, `course_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `student_notices` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(255) NOT NULL,
            `content` TEXT NOT NULL,
            `badge_type` VARCHAR(50) NOT NULL DEFAULT 'UPDATE',
            `action_link` VARCHAR(255) NULL,
            `action_label` VARCHAR(100) NULL,
            `publish_date` DATE NOT NULL,
            `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_notice_status_date` (`status`, `publish_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `student_course_progress` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `course_id` INT NOT NULL,
            `session_date` DATE NOT NULL,
            `hours_completed` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
            `notes` VARCHAR(255) NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `created_by` INT NULL,
            `updated_by` INT NULL,
            INDEX `idx_user_course` (`user_id`, `course_id`),
            INDEX `idx_session_date` (`session_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    }

    public function index() {
        // Prevent browser from caching dashboard (stale user data)
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Pragma: no-cache');

        $user_id = (int)$this->session->userdata('user_id');
        if (!$user_id) {
            $this->session->sess_destroy();
            redirect('auth/login');
            return;
        }

        // Always get the REAL user from the database – never trust session alone
        $user_profile = $this->db->get_where('users', array('id' => $user_id))->row();
        if (!$user_profile) {
            $this->session->sess_destroy();
            redirect('auth/login');
            return;
        }

        $this->_ensure_enrollment_tables();
        
        // Fetch recent test attempts
        $this->db->where('user_id', $user_id);
        $this->db->order_by('completed_at', 'DESC');
        $this->db->limit(5);
        $data['recent_attempts'] = $this->db->get('test_attempts')->result();

        // Fetch enrolled courses with tier level
        $this->db->select('courses.*, user_enrollments.tier_key, user_enrollments.enrolled_at, courses.id as id');
        $this->db->from('user_enrollments');
        $this->db->join('courses', 'courses.id = user_enrollments.entity_id');
        $this->db->where('user_enrollments.user_id', $user_id);
        $this->db->where('LOWER(TRIM(user_enrollments.entity_type))', 'course');
        $enrolled_courses = $this->db->get()->result();

        // Fetch granted certificates
        $certificates = array();
        $cert_rows = $this->db->get_where('course_certificates', array('user_id' => $user_id, 'status' => 'granted'))->result();
        foreach ($cert_rows as $cr) {
            $certificates[$cr->course_id] = $cr;
        }

        // Fetch progress logs and tier total hours for each enrolled course
        $this->db->where('user_id', $user_id);
        $progress_rows = $this->db->get('student_course_progress')->result();
        $completed_hours_by_course = array();
        foreach ($progress_rows as $pr) {
            if (!isset($completed_hours_by_course[$pr->course_id])) {
                $completed_hours_by_course[$pr->course_id] = 0.0;
            }
            $completed_hours_by_course[$pr->course_id] += (float)$pr->hours_completed;
        }

        foreach ($enrolled_courses as &$ec) {
            $ec->certificate = isset($certificates[$ec->id]) ? $certificates[$ec->id] : null;

            // Tier duration in hours
            $tier_row = $this->db->get_where('course_tiers', array('course_id' => $ec->id, 'tier_key' => $ec->tier_key))->row();
            $ec->total_hours = ($tier_row && !empty($tier_row->delivery_policy)) ? (int)$tier_row->delivery_policy : 0;
            $ec->completed_hours = isset($completed_hours_by_course[$ec->id]) ? $completed_hours_by_course[$ec->id] : 0.0;
            $ec->progress_percentage = ($ec->total_hours > 0) ? min(100, round(($ec->completed_hours / $ec->total_hours) * 100)) : 0;
        }
        $data['enrolled_courses'] = $enrolled_courses;

        // Use the $user_profile we already fetched above (from the guard)
        $data['first_name'] = !empty($user_profile->first_name) ? $user_profile->first_name : $user_profile->username;
        $data['user_name'] = trim($user_profile->first_name . ' ' . $user_profile->last_name);
        $data['user_email'] = !empty($user_profile->email) ? $user_profile->email : $this->session->userdata('user_email');

        // Fetch active student notices
        $this->db->where('status', 'active');
        $this->db->order_by('publish_date', 'DESC');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(10);
        $notices_query = $this->db->get('student_notices');
        $notices = ($notices_query && $notices_query->num_rows() > 0) ? $notices_query->result() : array();

        // Also include course-wise notifications sent to this student
        if ($this->db->table_exists('notifications')) {
            $this->db->select('n.*, c.title as course_title');
            $this->db->from('notifications n');
            $this->db->join('courses c', 'c.id = n.course_id', 'left');
            $this->db->where('n.user_id', (int)$user_id);
            $this->db->order_by('n.created_at', 'DESC');
            $this->db->limit(10);
            $course_notifs = $this->db->get()->result();

            foreach ($course_notifs as $cn) {
                $notices[] = (object) array(
                    'id'           => $cn->id,
                    'badge_type'   => !empty($cn->course_title) ? $cn->course_title : 'COURSE',
                    'title'        => $cn->title,
                    'content'      => $cn->message,
                    'publish_date' => $cn->created_at,
                    'action_link'  => site_url('student/notifications'),
                    'action_label' => 'View Notification'
                );
            }

            usort($notices, function($a, $b) {
                return strtotime($b->publish_date) - strtotime($a->publish_date);
            });
        }

        $data['notices'] = $notices;

        $this->load->view('student/includes/header', array('title' => 'Student Dashboard | AlphaMindz'));
        $this->load->view('student/dashboard', $data);
        $this->load->view('student/includes/footer');
    }

    public function courses() {
        $user_id = (int)$this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth/login');
        }

        // Fetch enrolled courses with tier level
        $this->db->select('courses.*, user_enrollments.tier_key, user_enrollments.enrolled_at, courses.id as id');
        $this->db->from('user_enrollments');
        $this->db->join('courses', 'courses.id = user_enrollments.entity_id');
        $this->db->where('user_enrollments.user_id', $user_id);
        $this->db->where('LOWER(TRIM(user_enrollments.entity_type))', 'course');
        $enrolled_courses = $this->db->get()->result();

        // Fetch granted certificates
        $certificates = array();
        $cert_rows = $this->db->get_where('course_certificates', array('user_id' => $user_id, 'status' => 'granted'))->result();
        foreach ($cert_rows as $cr) {
            $certificates[$cr->course_id] = $cr;
        }

        // Fetch progress logs and tier total hours for each enrolled course
        $this->db->where('user_id', $user_id);
        $progress_rows = $this->db->get('student_course_progress')->result();
        $completed_hours_by_course = array();
        foreach ($progress_rows as $pr) {
            if (!isset($completed_hours_by_course[$pr->course_id])) {
                $completed_hours_by_course[$pr->course_id] = 0.0;
            }
            $completed_hours_by_course[$pr->course_id] += (float)$pr->hours_completed;
        }

        foreach ($enrolled_courses as &$ec) {
            $ec->certificate = isset($certificates[$ec->id]) ? $certificates[$ec->id] : null;

            // Tier duration in hours
            $tier_row = $this->db->get_where('course_tiers', array('course_id' => $ec->id, 'tier_key' => $ec->tier_key))->row();
            $ec->total_hours = ($tier_row && !empty($tier_row->delivery_policy)) ? (int)$tier_row->delivery_policy : 0;
            $ec->completed_hours = isset($completed_hours_by_course[$ec->id]) ? $completed_hours_by_course[$ec->id] : 0.0;
            $ec->progress_percentage = ($ec->total_hours > 0) ? min(100, round(($ec->completed_hours / $ec->total_hours) * 100)) : 0;
        }
        $data['enrolled_courses'] = $enrolled_courses;

        $this->load->view('student/includes/header', array('title' => 'Your Courses | AlphaMindz'));
        $this->load->view('student/courses', $data);
        $this->load->view('student/includes/footer');
    }

    public function certificates() {
        $user_id = (int)$this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth/login');
        }

        $this->db->select('course_certificates.*, courses.title as course_title, courses.description as course_desc');
        $this->db->from('course_certificates');
        $this->db->join('courses', 'courses.id = course_certificates.course_id', 'left');
        $this->db->where('course_certificates.user_id', $user_id);
        $this->db->where('course_certificates.status', 'granted');
        $this->db->order_by('course_certificates.issue_date', 'DESC');
        $certificates = $this->db->get()->result();

        $data['certificates'] = $certificates;

        $this->load->view('student/includes/header', array('title' => 'Your Certificates | AlphaMindz'));
        $this->load->view('student/certificates', $data);
        $this->load->view('student/includes/footer');
    }

        public function assessment() {
        $this->db->where('status', 'active');
        $active_assessments = $this->db->get('assessments')->result();
        
        $data['active_assessments'] = $active_assessments;
        $user_id = $this->session->userdata('user_id');

        // Check test authorization status per test
        $perms = $this->db->get_where('user_test_permissions', array('user_id' => $user_id))->result();
        $permissions_map = array();
        foreach ($perms as $p) {
            $permissions_map[$p->test_title] = strtolower($p->status);
        }
        $data['permissions_map'] = $permissions_map;

        // Get past attempts
        $this->db->where('user_id', $user_id);
        $this->db->order_by('completed_at', 'DESC');
        $data['attempts'] = $this->db->get('test_attempts')->result();

        $this->load->view('student/includes/header', array('title' => 'My Assessments | AlphaMindz'));
        $this->load->view('student/assessment', $data);
        $this->load->view('student/includes/footer');
    }

    public function certificate($credential_id) {
        $user_id = $this->session->userdata('user_id');

        $cert = $this->db->get_where('course_certificates', array(
            'credential_id' => $credential_id,
            'status' => 'granted'
        ))->row();

        if (!$cert) {
            $this->session->set_flashdata('error', 'Certificate not found or not granted.');
            redirect('student');
        }

        // Verify ownership
        if ($cert->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Unauthorized access to certificate.');
            redirect('student');
        }

        $user = $this->db->get_where('users', array('id' => $cert->user_id))->row();
        $course = $this->db->get_where('courses', array('id' => $cert->course_id))->row();

        $verify_url = site_url('verify/' . $cert->credential_id);
        $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($verify_url);

        $data['certificate'] = $cert;
        $data['user'] = $user;
        $data['course'] = $course;
        $data['verify_url'] = $verify_url;
        $data['qr_url'] = $qr_url;

        $this->load->view('student/certificate_pdf', $data);
    }

    public function course($course_id) {
        $user_id = (int)$this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth/login');
            return;
        }

        $user_profile = $this->db->get_where('users', array('id' => $user_id))->row();
        if (!$user_profile) {
            $this->session->sess_destroy();
            redirect('auth/login');
            return;
        }

        $this->_ensure_enrollment_tables();

        // Verify student enrollment
        $this->db->where('user_id', $user_id);
        $this->db->where('entity_id', $course_id);
        $this->db->where('LOWER(TRIM(entity_type))', 'course');
        $enrollment = $this->db->get('user_enrollments')->row();

        if (!$enrollment) {
            $this->session->set_flashdata('error', 'You are not enrolled in this course.');
            redirect('student');
        }

        $course = $this->db->get_where('courses', array('id' => $course_id))->row();
        if (!$course) {
            show_404();
        }

        $tier_key = strtolower($enrollment->tier_key ? $enrollment->tier_key : 'basic');
        $tier_info = $this->db->get_where('course_tiers', array('course_id' => $course_id, 'tier_key' => $tier_key))->row();

        // Determine accessible module tiers based on Additive Rules:
        // Basic: Tier 1 (Basic)
        // Standard: Tier 1 (Basic) + Tier 2 (Standard)
        // Advanced: Tier 1 (Basic) + Tier 2 (Standard) + Tier 3 (Advanced)
        // Premium: All
        $allowed_tiers = array('basic');
        if (in_array($tier_key, array('standard', 'advanced', 'premium'))) {
            $allowed_tiers[] = 'standard';
        }
        if (in_array($tier_key, array('advanced', 'premium'))) {
            $allowed_tiers[] = 'advanced';
        }
        if ($tier_key === 'premium') {
            $allowed_tiers[] = 'premium';
        }

        $this->db->where('course_id', $course_id);
        $this->db->where_in('module_tier', $allowed_tiers);
        $this->db->order_by('sort_order', 'ASC');
        $modules = $this->db->get('course_modules')->result();

        // If no modules exist yet in database, create sample structured modules for demo/initialization
        if (empty($modules)) {
            $sample_modules = array(
                array(
                    'course_id' => $course_id,
                    'module_tier' => 'basic',
                    'title' => 'Tier 1 Module: Fundamental PDF Notes & Core Reading',
                    'content_type' => 'pdf',
                    'description' => 'Strictly View-Only PDF content. Direct downloading, text selection, scraping and right-click are disabled.',
                    'sort_order' => 1
                ),
                array(
                    'course_id' => $course_id,
                    'module_tier' => 'standard',
                    'title' => 'Tier 2 Module: Interactive Video Lectures & Standard Case Studies',
                    'content_type' => 'video',
                    'description' => 'Session-authenticated video streaming via secure signed URLs.',
                    'sort_order' => 2
                ),
                array(
                    'course_id' => $course_id,
                    'module_tier' => 'advanced',
                    'title' => 'Tier 3 Module: Advanced Problem Solving & Token Streamed Masterclasses',
                    'content_type' => 'stream',
                    'description' => 'Cryptographically signed temporary streaming tokens.',
                    'sort_order' => 3
                )
            );

            foreach ($sample_modules as $sm) {
                if (in_array($sm['module_tier'], $allowed_tiers)) {
                    $this->db->insert('course_modules', $sm);
                }
            }

            $this->db->where('course_id', $course_id);
            $this->db->where_in('module_tier', $allowed_tiers);
            $this->db->order_by('sort_order', 'ASC');
            $modules = $this->db->get('course_modules')->result();
        }

        $data['course'] = $course;
        $data['enrollment'] = $enrollment;
        $data['tier_info'] = $tier_info;
        $data['tier_key'] = $tier_key;
        $data['modules'] = $modules;
        $data['allowed_tiers'] = $allowed_tiers;

        $this->load->view('student/includes/header', array('title' => $course->title . ' | Student Panel'));
        $this->load->view('student/course_view', $data);
        $this->load->view('student/includes/footer');
    }

    public function course_progress($course_id) {
        $user_id = (int)$this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth/login');
        }

        $this->_ensure_enrollment_tables();

        $course_id = (int)$course_id;

        // Check enrollment
        $enrollment = $this->db->get_where('user_enrollments', array(
            'user_id' => $user_id,
            'entity_id' => $course_id,
            'entity_type' => 'course'
        ))->row();

        if (!$enrollment) {
            $this->session->set_flashdata('error', 'You are not enrolled in this course.');
            redirect('student/courses');
            return;
        }

        $course = $this->db->get_where('courses', array('id' => $course_id))->row();
        if (!$course) {
            show_404();
            return;
        }

        // Tier total hours
        $tier = $this->db->get_where('course_tiers', array(
            'course_id' => $course_id,
            'tier_key' => $enrollment->tier_key
        ))->row();
        $total_hours = ($tier && !empty($tier->delivery_policy)) ? (int)$tier->delivery_policy : 0;

        // Logged hours
        $this->db->where('user_id', $user_id);
        $this->db->where('course_id', $course_id);
        $this->db->order_by('session_date', 'DESC');
        $this->db->order_by('id', 'DESC');
        $progress_logs = $this->db->get('student_course_progress')->result();

        $completed_hours = 0.0;
        foreach ($progress_logs as $log) {
            $completed_hours += (float)$log->hours_completed;
        }

        $data['course'] = $course;
        $data['enrollment'] = $enrollment;
        $data['tier'] = $tier;
        $data['total_hours'] = $total_hours;
        $data['completed_hours'] = $completed_hours;
        $data['progress_logs'] = $progress_logs;

        $this->load->view('student/includes/header', array('title' => 'Course Progress: ' . $course->title . ' | AlphaMindz'));
        $this->load->view('student/progress', $data);
        $this->load->view('student/includes/footer');
    }

    public function notifications() {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth/login');
            return;
        }
        $this->load->database();

        $this->db->select('n.*, c.title as course_title');
        $this->db->from('notifications n');
        $this->db->join('courses c', 'c.id = n.course_id', 'left');
        $this->db->where('n.user_id', (int)$user_id);
        $this->db->order_by('n.created_at', 'DESC');
        $data['notifications'] = $this->db->get()->result();

        // Mark all as read when student opens the notifications page
        $this->db->where('user_id', (int)$user_id);
        $this->db->where('is_read', 0);
        $this->db->update('notifications', array('is_read' => 1));

        $this->load->view('student/includes/header', array('title' => 'Notifications | AlphaMindz'));
        $this->load->view('student/notifications', $data);
        $this->load->view('student/includes/footer');
    }
}



