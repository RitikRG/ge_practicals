<!DOCTYPE html>
<html>
<head>
    <title>Student Registration (POST)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Student Registration Form - POST Method</h2>

<form method="post" action="display_student.php">

    <label>First Name:</label><br>
    <input type="text" name="first_name" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="last_name" required><br><br>

    <label>Gender:</label><br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    <label>Roll Number:</label><br>
    <input type="number" name="roll" required><br><br>

    <label>Phone Number:</label><br>
    <input type="text" name="phone" required><br><br>

    <label>Course:</label><br>
    <select name="course" required>
        <option value="BVoc">BVoc</option>
        <option value="B.Sc">B.Sc</option>
        <option value="BA">BA</option>
        <option value="B.Com">B.Com</option>
    </select>
    <br><br>

    <button type="submit">Submit</button>

</form>

</body>
</html>
