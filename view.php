<?php
session_start();
require_once "pdo.php";

if (!isset($_GET['profile_id'])) {
    die("Missing profile_id");
}

$stmt = $pdo->prepare("SELECT * FROM profile WHERE profile_id = :pid");
$stmt->execute(array(':pid' => $_GET['profile_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row === false) {
    die("Profile not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Profile</title>
</head>
<body>

<h1>Profile Information</h1>

<p>First Name:
<?php echo htmlentities($row['first_name']); ?></p>

<p>Last Name:
<?php echo htmlentities($row['last_name']); ?></p>

<p>Email:
<?php echo htmlentities($row['email']); ?></p>

<p>Headline:
<?php echo htmlentities($row['headline']); ?></p>

<p>Summary:</p>

<p>
<?php echo nl2br(htmlentities($row['summary'])); ?>
</p>

<p>
<a href="index.php">Done</a>
</p>

</body>
</html>