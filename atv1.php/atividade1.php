<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Exercício 1</title>
</head>

<body>

<form action="" method="post">
Digite seu nome:
<input type="text" name="nome">
<input type="submit" value="Enviar">
</form>

<?php
if (isset($_POST["nome"])) {
$nome = $_POST["nome"];
echo "Olá, " . $nome . "!";
}
?>

</body>
</html>
