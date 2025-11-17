<!DOCTYPE html>
<html>
<head>
    <title>jQuery Click Event</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<button id="btn1">Click Me</button>
<button class="btn2">Another Button</button>

<script>
    $("#btn1").click(function() {
        alert("Button with ID clicked!");
    });

    $(".btn2").click(function() {
        alert("Button with class clicked!");
    });
</script>

</body>
</html>
