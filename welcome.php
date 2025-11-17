<?php
$user = $_GET["user"] ?? "Guest";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Welcome <?php echo htmlspecialchars($user); ?>!</h2>

</body>
</html>
