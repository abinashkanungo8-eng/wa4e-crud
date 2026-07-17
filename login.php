<?php
session_start();
require_once "pdo.php";



if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}
$salt = 'XyZzy12*_';

if (isset($_POST['email']) && isset($_POST['pass'])) {
    
   

    if (strlen($_POST['email']) < 1 || strlen($_POST['pass']) < 1) {
        $_SESSION['error'] = "Email and password are required";
        header("Location: login.php");
        return;
    }

   if (strpos($_POST['email'], '@') === false) {
    $_SESSION['error'] = "Email must have an at-sign (@)";
    header("Location: login.php");
    return;
    }

    $check = hash('md5', $salt . $_POST['pass']);

    $stmt = $pdo->prepare('SELECT user_id, name FROM users
        WHERE email = :em AND password = :pw');

    $stmt->execute(array(
        ':em' => $_POST['email'],
        ':pw' => $check
    ));

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row !== false) {
        $_SESSION['name'] = $row['name'];
        $_SESSION['user_id'] = $row['user_id'];
        header("Location: index.php");
        return;
    } else {
        $_SESSION['error'] = "Incorrect password";
        header("Location: login.php");
        return;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ak - Resume Registry Login</title>
</head>

<body>

<h1>Please Log In</h1>
<?php
if (isset($_SESSION['error'])) {
    echo('<p style="color:red;">'.htmlentities($_SESSION['error'])."</p>\n");
    unset($_SESSION['error']);
}
?>
<form method="post" action="login.php">
<p>Email:
<input type="text" name="email" id="email"></p>

<p>Password:
<input type="password" name="pass" id="pass"></p>

<p>
<input type="submit" value="Log In">
<input type="submit" name="cancel" value="Cancel">
</p>

</form>

</body>
</html>