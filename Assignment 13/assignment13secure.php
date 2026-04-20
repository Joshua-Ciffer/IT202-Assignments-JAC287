<?php
// Joshua Ciffer assignment 13
// This file is secure against injection attacks
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
$servername = "sql1.njit.edu"; 
$username = "jac287";  
$password = "IT202database.";  
$dbname = "jac287";        
$conn = new mysqli($servername, $username, $password, $dbname);
if (!isset($_SESSION['name'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $stmt = $conn->prepare("SELECT * FROM Student WHERE Name = ?");
        $stmt->bind_param("s", $name);
		$stmt->execute();
		$stmt->store_result();
        if ($stmt->num_rows > 0) {
            $_SESSION['name'] = $name;
			header("Location: assignment13secure.php");
            exit();
        } else {
            echo "<script>alert('Student not found');</script>";
        }
    }
    echo '
    <h2>Secure Login</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Enter Student Name" required>
        <input type="submit" value="Login">
    </form>';
    exit();
}
$name = $_SESSION['name'];
$stmt = $conn->prepare("
    SELECT ID, Name, Major
    FROM Student
    WHERE Name = ?
");
$stmt->bind_param("s", $name);
$stmt->execute();
$stmt->bind_result($id, $name, $major);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Secure</title>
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
		while ($stmt->fetch()) {
			echo "<tr>
            <td>{$id}</td>
            <td>{$name}</td>
            <td>{$major}</td>
			</tr>";
		}	
		?>
	</table>
	<br>
	<a href="?logout=1">Logout</a>
	<?php
	if (isset($_GET['logout'])) {
		session_destroy();
		header("Location: assignment13secure.php");
	}
	?>
</body>
</html>