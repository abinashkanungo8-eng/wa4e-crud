<?php
session_start();
require_once "pdo.php";
require_once "util.php";
if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}
if (!isset($_SESSION['name'])) {
    die("Not logged in");
}

if (isset($_POST['add'])) {
    

  $msg = validateProfile();

if ($msg !== true) {
    $_SESSION['error'] = $msg;
    header("Location: add.php");
    return;
}

    
    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: add.php");
        return;
    }

$stmt = $pdo->prepare('INSERT INTO profile
    (user_id, first_name, last_name, email, headline, summary)
    VALUES (:uid, :fn, :ln, :em, :he, :su)');

$stmt->execute(array(
    ':uid' => $_SESSION['user_id'],
    ':fn' => $_POST['first_name'],
    ':ln' => $_POST['last_name'],
    ':em' => $_POST['email'],
    ':he' => $_POST['headline'],
    ':su' => $_POST['summary']
));

$_SESSION['success'] = "Profile added";
header("Location: index.php");
return;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Profile</title>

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

<h1>Adding Profile for <?php echo htmlentities($_SESSION['name']); ?></h1>
<?php flashMessages(); ?>
<form method="post" onsubmit="return validate();">

<p>First Name:
<input type="text" name="first_name" id="fn">

<p>Last Name:
<input type="text" name="last_name" id="ln">

<p>Email:
<input type="text" name="email" id="em">

<p>Headline:
<input type="text" name="headline" id="he">

<p>Summary:</p>

<p>
<textarea name="summary" id="su" rows="8" cols="80"></textarea>
</p>

<p>
<input type="submit" name="add" value="Add">
<input type="submit" name="cancel" value="Cancel">
</p>

</form>

</body>
</html>