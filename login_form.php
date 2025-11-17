<?php
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Basic validation
    if ($username == "" || $password == "") {
        $error = "Both fields are required!";
    } 
    // Sample login
    else if ($username != "ritik_rg" || $password != "ritik@2023") {
        $error = "Invalid username or password!";
    }
    else {
        // Redirect to welcome page
        header("Location: welcome.php?user=$username");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Login Form</h2>

<!-- Error Message -->
<?php if ($error != ""): ?>
    <div style="color: white; background: red; padding: 10px; width: 250px;">
        <?php echo $error; ?>
    </div>
    <br>
<?php endif; ?>

<form method="post">
    <label>Username:</label><br>
    <input type="text" name="username"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
