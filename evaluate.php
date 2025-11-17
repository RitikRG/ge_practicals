<html>
<head>
    <title>Sum Evaluator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Sum of Two Numbers</h2>

<form onsubmit="return false;">
    <label>Enter First Number:</label>
    <input type="number" id="num1" required><br><br>

    <label>Enter Second Number:</label>
    <input type="number" id="num2" required><br><br>

    <button onclick="evaluateSum()">Evaluate</button>
</form>

<h3 id="result"></h3>

<script>
function evaluateSum() {
    let a = Number(document.getElementById("num1").value);
    let b = Number(document.getElementById("num2").value);

    let sum = a + b;

    document.getElementById("result").innerHTML = "Sum = " + sum;
}
</script>

</body>
</html>
