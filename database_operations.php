<?php

$servername = "sql12.freesqldatabase.com";
$username = "sql12808156";
$password = "vmXYLUINDM";
$dbname = "sql12808156";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ------------------- CREATE TABLES -------------------
$sql_students = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    course VARCHAR(50)
)";
$conn->query($sql_students);

$sql_marks = "CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    marks INT,
    FOREIGN KEY(student_id) REFERENCES students(id)
)";
$conn->query($sql_marks);

$message = "";

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $course = $_POST['course'];

    $conn->query("INSERT INTO students (name, course) VALUES ('$name', '$course')");
    $last_id = $conn->insert_id;
    $conn->query("INSERT INTO marks (student_id, marks) VALUES ($last_id, 95)");

    $message = "The record is added in the database!";
}

if (isset($_POST['delete'])) {

    $student_name = $_POST['del_student'];

    $result = $conn->query("SELECT id FROM students WHERE name = '$student_name'");

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();
        $student_id = $row['id'];

        $conn->query("DELETE FROM marks WHERE student_id = $student_id");

        $conn->query("DELETE FROM students WHERE id = $student_id");

        $message = "A record is deleted from the database!";
    }
    else {
        $message = "Student not found!";
    }
}


?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Operations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>PHP MySQL Database Operations</h2>

<?php if ($message != ""): ?>
    <div style="padding:10px; background:lightgreen; width:300px;">
        <?php echo $message; ?>
    </div><br>
<?php endif; ?>

<form method="post">
    
    <label>Name:</label><br>
    <input type="text" name="name"><br><br>
    
    <label>Course:</label><br>
    <input type="text" name="course"><br><br>
    
    <button name="add">Add Data</button><br><br>
    
    <label>Student To Delete:</label><br>
    <input type="text" name="del_student"><br><br>

    <button name="delete">Delete Data</button>
    <button name="display">Display Data</button>
</form>

<hr>

<?php
if (isset($_POST['display'])) {

    echo "<h3>Student Records</h3>";

    $sql = "
        SELECT students.name, students.course, marks.marks
        FROM students 
        JOIN marks ON students.id = marks.student_id
        ORDER BY marks.marks DESC
    ";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Marks</th>
                </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['name']."</td>
                    <td>".$row['course']."</td>
                    <td>".$row['marks']."</td>
                  </tr>";
        }

        echo "</table>";

        echo "<h3>Students Count by Course (GROUP BY)</h3>";

        $group_sql = "SELECT course, COUNT(*) AS total FROM students GROUP BY course";
        $group_result = $conn->query($group_sql);

        while ($g = $group_result->fetch_assoc()) {
            echo $g['course'] . ": " . $g['total'] . "<br>";
        }

    } else {
        echo "No records found!";
    }
}

$conn->close();
?>

</body>
</html>
