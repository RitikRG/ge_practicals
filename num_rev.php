<html>
<head>
    <title>Reverse Number</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">
    <label>Enter a Number:</label>
    <input type="number" name="number" required>
    <button type="submit">Reverse</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST["number"];

    $reversed = strrev((string)$num);

    echo "<h3>Original Number: $num</h3>";
    echo "<h3>Reversed Number: $reversed</h3>";
}
?>

</body>
</html>
