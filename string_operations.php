<html>
<head>
    <title>String Operations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>String Operations using built in function</h2>

<form method='post'>
    <label>Enter String:</label>
    <input type="text" name="str" required><br><br>

    <label>Enter Start Index:</label>
    <input type="number" name="start" required><br><br>

    <label>Enter End Index:</label>
    <input type="number" name="end" required><br><br>

    <label>Enter Caracter to be Replaced:</label>
    <input type="text" name="org_chr" required><br><br>

    <label>Enter Caracter to be Replaced By:</label>
    <input type="text" name="new_chr" required><br><br>

    <button type='submit'>Perform Operations</button>
</form>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $str = $_POST["str"];
    $start = $_POST["start"];
    $end = $_POST["end"];
    $org_chr = $_POST["org_chr"];
    $new_chr = $_POST["new_chr"];
    
    $len = strlen($str);
    $sub_str = substr($str,$start, $end);
    $new_str = str_replace($org_chr, $new_chr, $str);
    $trimmed = trim($str);
    $is_string = is_string($str);
    $upper = ucwords($str);

    echo "<h3>Original String: $str</h3>";
    echo "<h3>Sub String: $sub_str</h3>";
    echo "<h3>Replaced String: $new_str</h3>";
    echo "<h3>Trimmed String: $trimmed</h3>";
    echo "<h3>Is String: $is_string</h3>";
    echo "<h3>Upper Case Words String: $upper</h3>";
}
?>

</body>
</html>
