<!DOCTYPE html>
<html>
<head>
    <title>POST Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Submitted Data (Using POST)</h2>

<?php

if(empty($_POST['first_name'])){
    header("Location: register_student.php");
    exit();
}
echo "First Name: " . $_POST['first_name'] . "<br>";
echo "Last Name: " . $_POST['last_name'] . "<br>";
echo "Gender: " . $_POST['gender'] . "<br>";
echo "Roll Number: " . $_POST['roll'] . "<br>";
echo "Phone Number: " . $_POST['phone'] . "<br>";
echo "Course: " . $_POST['course'] . "<br>";
?>

</body>
</html>
