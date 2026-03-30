<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: assignment10_login.php");
    exit();
}
$servername = "sql1.njit.edu";  
$username = "jac287";       
$password = "IT202database."; 
$dbname = "jac287";   
$conn = new mysqli($servername, $username, $password, $dbname);
$student_id = $_SESSION['student_id'];
$sql = "SELECT s.ID, s.Name, s.Major, t.Course, t.Grade
        FROM Student s
        INNER JOIN Transcript t ON s.ID = t.ID
        WHERE s.ID = '$student_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Info</title>
</head>
<body>
    <h2>Student Information</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Major</th>
            <th>Course</th>
            <th>Grade</th>
        </tr>
        <?php
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['ID']}</td>
                        <td>{$row['Name']}</td>
                        <td>{$row['Major']}</td>
                        <td>{$row['Course']}</td>
                        <td>{$row['Grade']}</td>
                      </tr>";
            }
        ?>
    </table>
    <br>
    <a href="assignment10_login.php">GO BACK</a>
</body>
</html>