<?php
session_start();
$servername = "sql1.njit.edu"; 
$username = "jac287";  
$password = "IT202database.";  
$dbname = "jac287";        
$conn = new mysqli($servername, $username, $password, $dbname);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $student_id = $conn->real_escape_string($student_id);
    $sql = "SELECT * FROM Student WHERE ID = '$student_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $_SESSION['student_id'] = $student_id;
        header("Location: assignment10_info.php");
        exit();
    } else {
        echo "<script>alert('Student ID not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
</head>
<body>
    <h2>Enter Student ID:</h2>
    <form method="post">
        <input type="text" name="student_id" required placeholder="Enter Student ID">
        <input type="submit" value="Submit">
    </form>
</body>
</html>