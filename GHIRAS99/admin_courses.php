<?php
require "admin_auth.php";

$program_id = intval($_GET['program_id']);
$class_id = intval($_GET['class_id']); // for back button

if (isset($_POST['update_course'])) {
    $id = intval($_POST['course_id']);
    $max_students = intval($_POST['max_students']);
    $is_available = intval($_POST['is_available']);
    $link = $_POST['whatsapp_group_link'];

    $stmt = $conn->prepare("
        UPDATE courses 
        SET max_students=?, is_available=?, whatsapp_group_link=? 
        WHERE id=?");
    $stmt->bind_param("iisi", $max_students, $is_available, $link, $id);
    $stmt->execute();
}

$stmt = $conn->prepare("SELECT * FROM courses WHERE program_id=?");
$stmt->bind_param("i", $program_id);
$stmt->execute();
$courses = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Courses</title>

    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* Container & topbar already handled by admin_style.css */

        /* Modern table */
        .courses-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 15px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .courses-table th {
            background: #2f5d50;
            color: #fff;
            padding: 12px;
            text-align: left;
        }

        .courses-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .courses-table tr:hover {
            background: #faf7f1;
        }

        input,
        select {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            width: 100%;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #3d7a6b;
        }

        button {
            background: linear-gradient(135deg, #2f5d50, #3d7a6b);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        /* Inline form */
        form.inline {
            display: flex;
            gap: 6px;
            align-items: center;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="topbar">
            <h2>Courses</h2>
            <a class="btn" href="admin_programs.php?class_id=<?php echo $class_id ?>">⬅ Back</a>
        </div>

        <table class="courses-table">
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Max Students</th>
                <th>Current Students</th>
                <th>Availability</th>
                <th>WhatsApp</th>
                <th>Students</th>
                <th>Update</th>
            </tr>

            <?php while ($course = $courses->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $course['day']; ?></td>
                    <td><?php echo $course['time']; ?></td>
                    <td>
                        <form method="POST" class="inline">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <input type="number" name="max_students" value="<?php echo $course['max_students']; ?>" required>
                    </td>
                    <td><?php echo $course['current_students']; ?></td>
                    <td>
                        <select name="is_available">
                            <option value="1" <?php echo $course['is_available'] ? 'selected' : ''; ?>>Available</option>
                            <option value="0" <?php echo !$course['is_available'] ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="whatsapp_group_link" value="<?php echo $course['whatsapp_group_link']; ?>">
                    </td>
                    <td>
                        <!-- When linking to students page, include course_id, program_id, and class_id -->
                        <a href="admin_students.php?course_id=<?php echo $course['id']; ?>&program_id=<?php echo $program_id; ?>&class_id=<?php echo $class_id; ?>">View</a>
                    </td>
                    <td>
                        <button name="update_course">Update</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>

    </div>
</body>

</html>