<?php
session_start();
require_once "pdo.php";
require_once "util.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Abinash Kanungo 3a452edf CRUD</title></head>
<body>

<h1>Resume Registry</h1>
<?php flashMessages(); ?>
<?php
if (!isset($_SESSION['name'])) {
    echo('<p><a href="login.php">Please log in</a></p>');
} else {
    echo('<p><a href="logout.php">Logout</a></p>');
    echo('<p><a href="add.php">Add New Entry</a></p>');
}
?>
<?php
$stmt = $pdo->query("SELECT profile_id, first_name, last_name, headline FROM profile");

if ($stmt->rowCount() == 0) {
    echo "<p>No rows found</p>";
} else {

    echo '<table border="1">';
if (isset($_SESSION['name'])) {
    echo '<tr><th>Name</th><th>Headline</th><th>Action</th></tr>';
} else {
    echo '<tr><th>Name</th><th>Headline</th></tr>';
}while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr><td>";
    echo '<a href="view.php?profile_id='.$row['profile_id'].'">';
    echo htmlentities($row['first_name']." ".$row['last_name']);
    echo '</a>';  echo "</td><td>";
echo htmlentities($row['headline']);
echo "</td>";

if (isset($_SESSION['name'])) {
    echo "<td>";
    echo '<a href="edit.php?profile_id='.$row['profile_id'].'">Edit</a> / ';
    echo '<a href="delete.php?profile_id='.$row['profile_id'].'">Delete</a>';
    echo "</td>";
}

echo "</tr>";
}

echo '</table>';
}
?>
</body>
</html>
