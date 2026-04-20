<?php
// Joshua Ciffer
// This file is insecure against injection attacks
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
        $sql = "SELECT * FROM Student WHERE Name = '$name'";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $_SESSION['name'] = $name;
			header("Location: assignment13vulnerable.php");
            exit();
        } else {
            echo "<script>alert('Student not found');</script>";
        }
    }
    echo '
    <h2>Vulnerable Login</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Enter Student Name" required>
        <input type="submit" value="Login">
    </form>';
    exit();
}
$name = $_SESSION['name'];
$sql = "SELECT ID, Name, Major
        FROM Student
        WHERE Name = '$name'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable</title>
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
		header("Location: assignment13vulnerable.php");
	}
	?>
</body>
</html>