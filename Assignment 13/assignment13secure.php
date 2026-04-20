<?php
session_start();

$servername = "sql1.njit.edu"; 
$username = "jac287";  
$password = "IT202database.";  
$dbname = "jac287";        

$conn = new mysqli($servername, $username, $password, $dbname);

/*
------------------------------------
LOGIN (SECURE)
------------------------------------
*/
if (!isset($_SESSION['student_name'])) {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $student_name = $_POST['student_name'];

        // ✅ Secure prepared statement
        $stmt = $conn->prepare("SELECT * FROM Student WHERE Name = ?");
        $stmt->bind_param("s", $student_name);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $_SESSION['student_name'] = $student_name;
        } else {
            echo "<script>alert('Student not found');</script>";
        }
    }

    echo '
    <h2>Secure Login</h2>
    <form method="post">
        <input type="text" name="student_name" placeholder="Enter Student Name" required>
        <input type="submit" value="Login">
    </form>
    ';
    exit();
}

/*
------------------------------------
DISPLAY (SECURE)
------------------------------------
*/

$student_name = $_SESSION['student_name'];

$stmt = $conn->prepare("
    SELECT ID, Name, Major
    FROM Student
    WHERE Name = ?
");

$stmt->bind_param("s", $student_name);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Student Info</title>
</head>
<body>

<h2>Student Info (Secure)</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Major</th>
</tr>

<?php
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['ID']}</td>
            <td>{$row['Name']}</td>
            <td>{$row['Major']}</td>
          </tr>";
}
?>

</table>

<br>
<a href="?logout=1">Logout</a>

<?php
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: assignment13_secure.php");
}
?>

</body>
</html>