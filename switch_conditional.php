<?php 
	$day = "Monday";

	switch ($day) {
		case 'Moday':
			$offer = 'Buy 4 Chocolate Cookies Get 1 more for FREE!';
			break;
		case 'Moday':
			$offer = 'Buy 4 Chocolate Brownies Get 1 more for FREE!';
			break;
		default: 
			$offer = "Buy 2 Chocolate Milk Get 1 half liter for FREE";
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/styles.css">
	<title>Switch</title>
</head>
<body>
	<?php include 'header.php'; ?>
	<h2>OFFERS ON <?= $day ?></h2>
	<p><?= $offer ?></p>

	<?php include 'footer.php'; ?>
</body>
</html>