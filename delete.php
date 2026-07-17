<?php
session_start();
require_once "pdo.php";

if (!isset($_SESSION['name'])) {
    die("Not logged in");
}

if (!isset($_GET['profile_id'])) {
    die("Missing profile_id");
}

if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}

if (isset($_POST['delete'])) {

    $stmt = $pdo->prepare("DELETE FROM profile WHERE profile_id = :pid");
    $stmt->execute(array(
        ':pid' => $_GET['profile_id']
    ));

    $_SESSION['success'] = "Profile deleted";
    header("Location: index.php");
    return;
}

$stmt = $pdo->prepare("SELECT first_name, last_name FROM profile WHERE profile_id = :pid");
$stmt->execute(array(':pid' => $_GET['profile_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row === false) {
    die("Profile not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Profile</title>
</head>
<body>

<h1>Deleting Profile</h1>

<p>
Are you sure you want to delete
<strong><?= htmlentities($row['first_name']." ".$row['last_name']) ?></strong>?
</p>

<form method="post">
<input type="submit" name="delete" value="Delete">
<input type="submit" name="cancel" value="Cancel">
</form>

</body>
</html>