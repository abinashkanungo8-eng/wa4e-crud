<?php
session_start();
require_once "pdo.php";
require_once "util.php";
if (!isset($_SESSION['name'])) {
    die("Not logged in");
}

if (!isset($_GET['profile_id'])) {
    die("Missing profile_id");
}

$stmt = $pdo->prepare("SELECT * FROM profile WHERE profile_id = :pid");
$stmt->execute(array(':pid' => $_GET['profile_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row === false) {
    die("profile not found");
}

if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}

if (isset($_POST['save'])) {

   $msg = validateProfile();

if ($msg !== true) {
    $_SESSION['error'] = $msg;
    header("Location: edit.php?profile_id=".$_GET['profile_id']);
    return;
}

 

    $stmt = $pdo->prepare('UPDATE profile SET
        first_name=:fn,
        last_name=:ln,
        email=:em,
        headline=:he,
        summary=:su
        WHERE profile_id=:pid');

    $stmt->execute(array(
        ':fn' => $_POST['first_name'],
        ':ln' => $_POST['last_name'],
        ':em' => $_POST['email'],
        ':he' => $_POST['headline'],
        ':su' => $_POST['summary'],
        ':pid' => $_GET['profile_id']
    ));

    $_SESSION['success'] = "profile updated";
    header("Location: index.php");
    return;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

    <script>
    function validate() {
        try {
            first = document.getElementById('fn').value;
            last = document.getElementById('ln').value;
            em = document.getElementById('em').value;
            head = document.getElementById('he').value;
            sum = document.getElementById('su').value;

            if (first == "" || last == "" || em == "" || head == "" || sum == "") {
                alert("All fields are required");
                return false;
            }

            if (em.indexOf('@') == -1) {
                alert("Email address must contain @");
                return false;
            }

            return true;
        } catch(e) {
            return false;
        }
    }
    </script>

</head>
<body>

<h1>Edit Profile</h1>

<?php flashMessages(); ?>

<form method="post" onsubmit="return validate();">

<p>First Name:
<input type="text" name="first_name" id="fn"
value="<?= htmlentities($row['first_name']) ?>"></p>

<p>Last Name:
<input type="text" name="last_name" id="ln"
value="<?= htmlentities($row['last_name']) ?>"></p>

<p>Email:
<input type="text" name="email" id="em"
value="<?= htmlentities($row['email']) ?>"></p>

<p>Headline:
<input type="text" name="headline" id="he"
value="<?= htmlentities($row['headline']) ?>"></p>

<p>Summary:</p>

<p>
<textarea name="summary" id="su" rows="8" cols="80"><?= htmlentities($row['summary']) ?></textarea>
</p>

<p>
<input type="submit" name="save" value="Save">
<input type="submit" name="cancel" value="Cancel">
</p>

</form>

</body>
</html>