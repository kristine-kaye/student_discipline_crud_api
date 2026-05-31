<?php
require_once 'config.php';
header('Content-Type: application/json');

// Check if user is logged in for all API requests except login
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action']) || $_POST['action'] !== 'login') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
}

$conn = getDBConnection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch($action) {
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $stmt = $conn->prepare("SELECT id, email, password FROM admin_users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_email'] = $user['email'];
                echo json_encode(['success' => true, 'email' => $user['email']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            }
            break;
            
        case 'logout':
            session_destroy();
            echo json_encode(['success' => true]);
            break;
            
        case 'add_violation':
            $stmt = $conn->prepare("
                INSERT INTO violations (student_name, student_id, program, year_level, institute, 
                                      violation_date, violation_details, cleaning_area, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')
            ");
            
            $stmt->execute([
                $_POST['studentName'],
                $_POST['studentID'],
                $_POST['program'],
                $_POST['year'],
                $_POST['institute'],
                $_POST['violationDate'],
                $_POST['violationDetails'],
                $_POST['cleaningArea']
            ]);
            
            echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
            break;
            
        case 'get_violations':
            $status = $_GET['status'] ?? 'active';
            $institute = $_GET['institute'] ?? '';
            $search = $_GET['search'] ?? '';
            
            $sql = "SELECT * FROM violations WHERE status = ?";
            $params = [$status];
            
            if ($institute) {
                $sql .= " AND institute = ?";
                $params[] = $institute;
            }
            
            if ($search) {
                $sql .= " AND (student_name LIKE ? OR student_id LIKE ?)";
                $searchTerm = "%$search%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            $sql .= " ORDER BY created_at DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $violations = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'data' => $violations]);
            break;
            
        case 'update_violation':
            $stmt = $conn->prepare("
                UPDATE violations 
                SET student_name = ?, student_id = ?, program = ?, year_level = ?, 
                    institute = ?, violation_date = ?, violation_details = ?, cleaning_area = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $_POST['studentName'],
                $_POST['studentID'],
                $_POST['program'],
                $_POST['year'],
                $_POST['institute'],
                $_POST['violationDate'],
                $_POST['violationDetails'],
                $_POST['cleaningArea'],
                $_POST['id']
            ]);
            
            echo json_encode(['success' => true]);
            break;
            
        case 'delete_violation':
            $stmt = $conn->prepare("UPDATE violations SET status = 'archived' WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
            break;
            
        case 'restore_violation':
            $stmt = $conn->prepare("UPDATE violations SET status = 'active' WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
            break;
            
        case 'get_statistics':
            // Total active violations
            $stmt = $conn->query("SELECT COUNT(*) as count FROM violations WHERE status = 'active'");
            $totalViolations = $stmt->fetch()['count'];
            
            // Total unique students
            $stmt = $conn->query("SELECT COUNT(DISTINCT student_id) as count FROM violations WHERE status = 'active'");
            $totalStudents = $stmt->fetch()['count'];
            
            // Total archived
            $stmt = $conn->query("SELECT COUNT(*) as count FROM violations WHERE status = 'archived'");
            $totalArchived = $stmt->fetch()['count'];
            
            // Violations by institute
            $stmt = $conn->query("
                SELECT institute, COUNT(*) as count 
                FROM violations 
                WHERE status = 'active' 
                GROUP BY institute
            ");
            $byInstitute = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'totalViolations' => $totalViolations,
                    'totalStudents' => $totalStudents,
                    'totalArchived' => $totalArchived,
                    'byInstitute' => $byInstitute
                ]
            ]);
            break;
            
        case 'get_cleaning_assignments':
            $stmt = $conn->query("
                SELECT cleaning_area, student_name, student_id, institute, program
                FROM violations 
                WHERE status = 'active'
                ORDER BY cleaning_area, student_name
            ");
            $assignments = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'data' => $assignments]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>