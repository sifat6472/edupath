<?php
namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;

class AdminController extends Controller
{
    private Database $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    public function dashboard(): string
    {
        $stats = [
            'total_students' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM users WHERE role = 'student'")['c'] ?? 0),
            'total_professors' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM professors")['c'] ?? 0),
            'total_universities' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM universities")['c'] ?? 0),
            'total_programs' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM programs")['c'] ?? 0),
            'total_scholarships' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM scholarships")['c'] ?? 0),
            'total_applications' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM applications")['c'] ?? 0),
            'pending_applications' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM applications WHERE status IN ('submitted','reviewing')")['c'] ?? 0),
            'accepted_applications' => (int)($this->db->fetchOne("SELECT COUNT(*) AS c FROM applications WHERE status = 'accepted'")['c'] ?? 0),
        ];

        // Applications by status
        $byStatus = $this->db->fetchAll("SELECT status, COUNT(*) AS count FROM applications GROUP BY status");

        // Applications by university (program apps only)
        $byUniversity = $this->db->fetchAll("
            SELECT u.name AS university, COUNT(*) AS count
            FROM applications a
            JOIN programs p ON p.id = a.program_id
            JOIN universities u ON u.id = p.university_id
            WHERE a.type = 'program'
            GROUP BY u.id, u.name
            ORDER BY count DESC
            LIMIT 5
        ");

        // Most popular scholarships
        $popularScholarships = $this->db->fetchAll("
            SELECT s.name, s.provider, COUNT(*) AS apps
            FROM applications a
            JOIN scholarships s ON s.id = a.scholarship_id
            WHERE a.type = 'scholarship'
            GROUP BY s.id, s.name, s.provider
            ORDER BY apps DESC
            LIMIT 5
        ");

        // Recent applications
        $recent = $this->db->fetchAll("
            SELECT a.*, u.name AS student_name, p.title AS program_title, uni.name AS university_name, s.name AS scholarship_name
            FROM applications a
            JOIN users u ON u.id = a.user_id
            LEFT JOIN programs p ON p.id = a.program_id
            LEFT JOIN universities uni ON uni.id = p.university_id
            LEFT JOIN scholarships s ON s.id = a.scholarship_id
            ORDER BY a.created_at DESC
            LIMIT 10
        ");

        return $this->view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'byStatus' => $byStatus,
            'byUniversity' => $byUniversity,
            'popularScholarships' => $popularScholarships,
            'recent' => $recent,
        ]);
    }

    public function students(): string
    {
        $q = trim(Request::input('q', ''));
        $sql = "
            SELECT u.*,
                (SELECT COUNT(*) FROM applications WHERE user_id = u.id) AS app_count,
                (SELECT COUNT(*) FROM applications WHERE user_id = u.id AND status = 'accepted') AS accepted_count
            FROM users u
            WHERE u.role = 'student'
        ";
        $params = [];
        if ($q !== '') {
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ?)";
            $params[] = "%$q%";
            $params[] = "%$q%";
        }
        $sql .= " ORDER BY u.created_at DESC";

        $students = $this->db->fetchAll($sql, $params);

        return $this->view('admin.students', [
            'title' => 'All Students',
            'students' => $students,
            'q' => $q,
        ]);
    }

    public function studentDetails(string $id): string
    {
        $student = $this->db->fetchOne("SELECT * FROM users WHERE id = ? AND role = 'student'", [(int)$id]);
        if (!$student) {
            http_response_code(404);
            return $this->view('errors.404');
        }

        $applications = $this->db->fetchAll("
            SELECT a.*, p.title AS program_title, uni.name AS university_name, s.name AS scholarship_name, prof.name AS professor_name
            FROM applications a
            LEFT JOIN programs p ON p.id = a.program_id
            LEFT JOIN universities uni ON uni.id = p.university_id
            LEFT JOIN scholarships s ON s.id = a.scholarship_id
            LEFT JOIN professors prof ON prof.id = a.professor_id
            WHERE a.user_id = ?
            ORDER BY a.created_at DESC
        ", [(int)$id]);

        return $this->view('admin.student_details', [
            'title' => 'Student: ' . $student['name'],
            'student' => $student,
            'applications' => $applications,
        ]);
    }

    public function applications(): string
    {
        $status = Request::input('status', '');
        $type = Request::input('type', '');

        $sql = "
            SELECT a.*, u.name AS student_name, u.email AS student_email,
                   p.title AS program_title, uni.name AS university_name,
                   s.name AS scholarship_name, prof.name AS professor_name
            FROM applications a
            JOIN users u ON u.id = a.user_id
            LEFT JOIN programs p ON p.id = a.program_id
            LEFT JOIN universities uni ON uni.id = p.university_id
            LEFT JOIN scholarships s ON s.id = a.scholarship_id
            LEFT JOIN professors prof ON prof.id = a.professor_id
            WHERE 1=1
        ";
        $params = [];
        if ($status) { $sql .= " AND a.status = ?"; $params[] = $status; }
        if ($type)   { $sql .= " AND a.type = ?";   $params[] = $type; }
        $sql .= " ORDER BY a.created_at DESC";

        $applications = $this->db->fetchAll($sql, $params);

        return $this->view('admin.applications', [
            'title' => 'All Applications',
            'applications' => $applications,
            'status' => $status,
            'type' => $type,
        ]);
    }

    public function universities(): string
    {
        $universities = $this->db->fetchAll("
            SELECT u.*, (SELECT COUNT(*) FROM programs WHERE university_id = u.id) AS program_count,
                        (SELECT COUNT(*) FROM professors WHERE university_id = u.id) AS professor_count
            FROM universities u
            ORDER BY u.ranking ASC
        ");
        return $this->view('admin.universities', [
            'title' => 'Universities',
            'universities' => $universities,
        ]);
    }

    public function professors(): string
    {
        $professors = $this->db->fetchAll("
            SELECT p.*, u.name AS university_name
            FROM professors p
            JOIN universities u ON u.id = p.university_id
            ORDER BY p.publications DESC
        ");
        return $this->view('admin.professors', [
            'title' => 'Professors',
            'professors' => $professors,
        ]);
    }
}