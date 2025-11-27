<?php 
	$day = "Monday";

	$offers = match($day) {
		'Monday', 'Wednesday', 'Friday' => '1 FREE Chocolate Chip Cookie for every purchase worth 500 Php and above!',
		'Saturday',  'Sunday' 			  => '1 FREE Chocolate Brownie for every purchase worth 500 Php and above!',
		default 						  => '1 FREE sweet from the selection for every purchase worth 500 Php and above!',
	};
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/styles.css">
	<title>Match</title>
</head>
<body>
	<?php include 'header.php'; ?>
	<h2>OFFERS ON <?= $day ?></h2>
	<p><?= $offers ?></p>

	<?php include 'footer.php'; ?>
</body>
</html>