<!DOCTYPE html>
<html>
<head>
    <title>jQuery Text Change</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 id="text">Original Text</h2>

<button id="changeColor">Change Text Color</button>
<button id="changeText">Change Text Content</button>

<script>
    $("#changeColor").click(function() {
        $("#text").css("color", "red");
    });

    $("#changeText").click(function() {
        $("#text").text("New text updated with jQuery!");
    });
</script>

</body>
</html>
