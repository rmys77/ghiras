<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "ghiras_db";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) die("Database connection failed: " . $conn->connect_error);

// Get form values
$fullName = $_POST['fullName'];
$lastName = $_POST['lastName'];
$name = $fullName . ' ' . $lastName;
$email = $_POST['email'];
$phone = $_POST['phone'];
$course_id = intval($_POST['preferredDay']);
$price = floatval($_POST['price']);

// Start transaction to keep DB consistent
$conn->begin_transaction();

try {
    // 1️⃣ Insert student
    $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);
    $stmt->execute();
    $student_id = $stmt->insert_id;
    $stmt->close();

    // 2️⃣ Insert enrollment
    $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $student_id, $course_id);
    $stmt->execute();
    $stmt->close();

    // 3️⃣ Increment current_students and update availability
    $conn->query("
        UPDATE courses 
        SET 
            current_students = current_students + 1,
            is_available = IF(current_students + 1 >= max_students, 0, 1)
        WHERE id = $course_id
    ");

    // Commit transaction
    $conn->commit();

    // Get course info for WhatsApp link and day
    $courseResult = $conn->query("SELECT day, whatsapp_group_link FROM courses WHERE id = $course_id LIMIT 1");
    $courseRow = $courseResult->fetch_assoc();
    $day = $courseRow['day'];
    $whatsappLink = $courseRow['whatsapp_group_link'];

    // Redirect to success
    header("Location: success.php?name=" . urlencode($name) . "&day=" . urlencode($day) . "&whatsapp=" . urlencode($whatsappLink) . "&price=$price");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    echo "Error saving enrollment: " . $e->getMessage();
}
















$host = "localhost";
$user = "root";
$password = "";
$database = "ghiras_db";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) die("Database connection failed: " . $conn->connect_error);

// Get form values
$fullName = $_POST['fullName'];
$lastName = $_POST['lastName'];
$name = $fullName . ' ' . $lastName;
$email = $_POST['email'];
$phone = $_POST['phone'];
$course_id = intval($_POST['preferredDay']);
$price = floatval($_POST['price']);

// Start transaction to keep DB consistent
$conn->begin_transaction();

try {
    // 1️⃣ Insert student
    $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);
    $stmt->execute();
    $student_id = $stmt->insert_id;
    $stmt->close();

    // 2️⃣ Insert enrollment
    $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $student_id, $course_id);
    $stmt->execute();
    $stmt->close();

    // 3️⃣ Increment current_students and update availability
    $conn->query("
        UPDATE courses 
        SET 
            current_students = current_students + 1,
            is_available = IF(current_students + 1 >= max_students, 0, 1)
        WHERE id = $course_id
    ");

    // Commit transaction
    $conn->commit();

    // Get course info for WhatsApp link and day
    $courseResult = $conn->query("SELECT day, whatsapp_group_link FROM courses WHERE id = $course_id LIMIT 1");
    $courseRow = $courseResult->fetch_assoc();
    $day = $courseRow['day'];
    $whatsappLink = $courseRow['whatsapp_group_link'];

    // Redirect to success
    header("Location: success.php?name=" . urlencode($name) . "&day=" . urlencode($day) . "&whatsapp=" . urlencode($whatsappLink) . "&price=$price");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    echo "Error saving enrollment: " . $e->getMessage();
}

$conn = new mysqli("localhost", "root", "", "ghiras_db");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection failed"]));
}

/* ─── FILE UPLOAD ─── */
$uploadDir = "uploads/"; // folder to store images

// Create folder if not exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (isset($_FILES['paymentProof']) && $_FILES['paymentProof']['error'] === 0) {

    $fileTmp  = $_FILES['paymentProof']['tmp_name'];
    $fileName = time() . "_" . basename($_FILES['paymentProof']['name']);
    $filePath = $uploadDir . $fileName;

    // Optional: validate file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!in_array($_FILES['paymentProof']['type'], $allowedTypes)) {
        echo json_encode(["status" => "error", "message" => "Invalid file type"]);
        exit;
    }

    // Move file to server
    if (!move_uploaded_file($fileTmp, $filePath)) {
        echo json_encode(["status" => "error", "message" => "Upload failed"]);
        exit;
    }

} else {
    echo json_encode(["status" => "error", "message" => "No file uploaded"]);
    exit;
}

$conn->close();


$conn->close();
