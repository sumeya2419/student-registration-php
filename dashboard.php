<?php
include "db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

$search = "";
if (isset($_GET["search"])) {
    $search = mysqli_real_escape_string($conn, $_GET["search"]);
}

$query = "SELECT * FROM students 
          WHERE full_name LIKE '%$search%' 
          OR email LIKE '%$search%' 
          OR department LIKE '%$search%'
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Student Dashboard</h2>

    <p>
        Welcome, <b><?php echo $_SESSION["admin"]; ?></b> |
        <a href="logout.php">Logout</a>
    </p>

    <a href="add_student.php"><button>Add Student</button></a>

    <form method="GET" style="margin-top:15px;">
        <input type="text" name="search" placeholder="Search name, email, department..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row["id"]; ?></td>
            <td><?php echo $row["full_name"]; ?></td>
            <td><?php echo $row["email"]; ?></td>
            <td><?php echo $row["phone"]; ?></td>
            <td><?php echo $row["department"]; ?></td>
            <td>
                <a href="edit_student.php?id=<?php echo $row["id"]; ?>">Edit</a> |
                <a href="delete_student.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>
</body>
</html>
