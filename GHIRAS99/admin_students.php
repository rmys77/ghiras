<?php
require "admin_auth.php";

$course_id = intval($_GET['course_id'] ?? 0);
$program_id = intval($_GET['program_id'] ?? 0);
$class_id = intval($_GET['class_id'] ?? 0);

// Add student
if(isset($_POST['add_student'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO students (name,email,phone) VALUES (?,?,?)");
    $stmt->bind_param("sss",$name,$email,$phone);
    $stmt->execute();

    $student_id = $stmt->insert_id;

    $stmt = $conn->prepare("INSERT INTO enrollments (student_id,course_id) VALUES (?,?)");
    $stmt->bind_param("ii",$student_id,$course_id);
    $stmt->execute();

    // Update current_students count
    $conn->query("UPDATE courses SET current_students = current_students + 1 WHERE id = $course_id");
}

// Remove student
if(isset($_GET['remove'])){
    $enroll_id = intval($_GET['remove']);

    // Get student_id before deletion
    $res = $conn->query("SELECT student_id FROM enrollments WHERE id = $enroll_id LIMIT 1");
    if($res && $row = $res->fetch_assoc()){
        $student_id = $row['student_id'];

        // Remove enrollment
        $conn->query("DELETE FROM enrollments WHERE id = $enroll_id");

        // Remove student
        $conn->query("DELETE FROM students WHERE id = $student_id");

        // Update current_students count
        $conn->query("UPDATE courses SET current_students = current_students - 1 WHERE id = $course_id");
    }
}

// Fetch students
$students = $conn->query("
SELECT e.id as enroll_id,s.*
FROM enrollments e
JOIN students s ON e.student_id=s.id
WHERE e.course_id=$course_id
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Students</title>

<link rel="stylesheet" href="admin_style.css">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">

<style>
/* Container */
.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.12);
}

/* Topbar */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

/* Student Cards */
.student-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #faf7f1;
    border: 1px solid #e7dfd0;
    border-radius: 12px;
    padding: 15px 20px;
    margin-bottom: 12px;
    transition: all 0.2s ease;
    flex-wrap: wrap;
}

.student-card:hover {
    background: #f2eadb;
    transform: translateY(-2px);
}

.student-info {
    flex: 1 1 200px;
    margin-bottom: 5px;
}

.student-info p {
    margin: 3px 0;
    font-size: 15px;
}

.actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-remove {
    background: #c0392b;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-remove:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

/* Add student form */
form.add-student {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}

form.add-student input {
    flex: 1 1 200px;
    padding: 8px 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

form.add-student button {
    background: linear-gradient(135deg,#2f5d50,#3d7a6b);
    color: white;
    padding: 8px 18px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
}

form.add-student button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}
</style>

<script>
// Confirm before adding a student
function confirmAdd() {
    return confirm("Are you sure you want to add this student?");
}

// Confirm before removing a student
function confirmRemove() {
    return confirm("Are you sure you want to remove this student? This will delete their enrollment and information.");
}
</script>

</head>
<body>

<div class="container">

    <div class="topbar">
        <h2>Students</h2>
        <a class="btn" href="admin_courses.php?program_id=<?php echo $program_id; ?>&class_id=<?php echo $class_id; ?>">⬅ Back</a>
    </div>

    <!-- Student Cards -->
    <?php while($stu = $students->fetch_assoc()){ ?>
    <div class="student-card">
        <div class="student-info">
            <p><strong>Name:</strong> <?php echo $stu['name']; ?></p>
            <p><strong>Email:</strong> <?php echo $stu['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $stu['phone']; ?></p>
        </div>
        <div class="actions">
            <a class="btn-remove"
               href="?course_id=<?php echo $course_id; ?>&program_id=<?php echo $program_id; ?>&class_id=<?php echo $class_id; ?>&remove=<?php echo $stu['enroll_id']; ?>"
               onclick="return confirmRemove();">
               Remove
            </a>
        </div>
    </div>
    <?php } ?>

    <!-- Add Student Form -->
    <h3>Add Student</h3>
    <form method="POST" class="add-student" onsubmit="return confirmAdd();">
        <input name="name" placeholder="Name" required>
        <input name="email" placeholder="Email">
        <input name="phone" placeholder="Phone">
        <button name="add_student">Add</button>
    </form>

</div>
</body>
</html>