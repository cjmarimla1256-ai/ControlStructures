<?php
	$prices = 120;
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/styles.css">
	<title>ForLoop</title>
</head>
<body>
	<?php include 'header.php'; ?>
	<h2>Price for Multiple Piece/s</h2>

	<?php
	for ($piece = 1; $piece <= 10; $piece = $piece + 1) {
		echo $piece;
		echo ' piece/s of cookies cost Php $piece';
		echo $prices * $piece;
		echo '<br>';
	}
	?>
	
	<?php include 'footer.php'; ?>
</body>
</html>