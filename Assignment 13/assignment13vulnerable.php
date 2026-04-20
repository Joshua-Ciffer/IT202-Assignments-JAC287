<?php
session_start();

$servername = "sql1.njit.edu"; 
$username = "jac287";  
$password = "IT202database.";  
$dbname = "jac287";        

$conn = new mysqli($servername, $username, $password, $dbname);

/*
------------------------------------
LOGIN (VULNERABLE)
------------------------------------
*/
if (!isset($_SESSION['student_name'])) {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $student_name = $_POST['student_name'];

        // ❌ SQL Injection vulnerable
        $sql = "SELECT * FROM Student WHERE Name = '$student_name'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $_SESSION['student_name'] = $student_name;
        } else {
            echo "<script>alert('Student not found');</script>";
        }
    }

    echo '
    <h2>Vulnerable Login</h2>
    <form method="post">
        <input type="text" name="student_name" placeholder="Enter Student Name" required>
        <input type="submit" value="Login">
    </form>
    ';
    exit();
}

/*
------------------------------------
DISPLAY (VULNERABLE)
------------------------------------
*/

$student_name = $_SESSION['student_name'];

$sql = "SELECT ID, Name, Major
        FROM Student
        WHERE Name = '$student_name'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Student Info</title>
</head>
<body>

<h2>Student Info (Vulnerable)</h2>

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
    header("Location: assignment13_vulnerable.php");
}
?>

</body>
</html>