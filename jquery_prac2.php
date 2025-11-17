<!DOCTYPE html>
<html>
<head>
    <title>jQuery Selectors</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h3 id="titleID">Selected by ID</h3>
<p class="message">Selected by Class</p>
<p>Selected by Element Name</p>
<input type="text" name="username" placeholder="Selected by Attribute">

<script>
    $("#titleID").css("color", "blue");

    $(".message").css("font-size", "20px");

    $("p").css("background", "#f0f0f0");

    $("input[name='username']").css("border", "2px solid green");
</script>

</body>
</html>
