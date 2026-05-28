<!DOCTYPE html>
<html>
<head>
<title>test</title>
</head>
<body>


<form action="phptest.php" method="post">
<input type="text" name="id">
<input type="submit">
</form>


</body>
</html>

<?php
$text = fopen("test.txt", "a");
fwrite($text, $_POST['id'] . " ");
echo readfile('test.txt');
?>