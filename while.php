<?php
	$pieces = 7;
	$prices = 120;
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/styles.css">
	<title>WhileLoop</title>
</head>
<body>
	<?php include 'header.php'; ?>
	<h2>Price for Multiple Piece/s</h2>

	<?php
	do {
		echo $pieces;
		echo ' piece/s cost Php';
		echo $prices * $pieces;
		echo '<br>';
		$pieces--;
	} while ($pieces >0);
	?>

	<?php include 'footer.php'; ?>
	
</body>
</html>