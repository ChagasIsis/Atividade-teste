
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Soma</title>
</head>

<body>

<form method="post">
Digite o primeiro número:
<input type="number" name="num1"><br><br>

Digite o segundo número:
<input type="number" name="num2"><br><br>

<input type="submit" value="Calcular">
</form>

<?php
if (isset($_POST["num1"]) && isset($_POST["num2"])) {

$num1 = $_POST["num1"];
$num2 = $_POST["num2"];

$soma = $num1 + $num2;

echo "A soma é: " . $soma;

}
?>

</body>
</html>
