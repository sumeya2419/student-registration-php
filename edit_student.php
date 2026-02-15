<?php
include "db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

$id = $_GET["id"];
$query = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$student = mysqli_fetch_assoc($query);

if (!$student) {
    die("Student not found!");
}

if (isset($_POST["update"])) {
    $full_name = mysqli_real_escape_string($conn, $_POST["full_name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $department = mysqli_real_escape_string($conn, $_POST["department"]);

    mysqli_query($conn, "UPDATE students SET 
        full_name='$full_name',
        email='$email',
        phone='$phone',
        department='$department'
        WHERE id=$id
    ");

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Student</h2>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo $student["full_name"]; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $student["email"]; ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo $student["phone"]; ?>" required>

        <label>Department</label>
        <input type="text" name="department" value="<?php echo $student["department"]; ?>" required>

        <button type="submit" name="update">Update Student</button>
    </form>

    <p><a href="dashboard.php">⬅ Back to Dashboard</a></p>
</div>
</body>
</html>
