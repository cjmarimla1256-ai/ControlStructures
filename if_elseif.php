<?php
	$membership = 'Gold Card';

	if ($membership = 'Gold Card') {
		$message = "A discount of 10% is applied.";
	} elseif ($membership = 'Silver Card') {
		$message = "A discount of 5% is applied";
	} else {
		$message = 'NO discount applied.';
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/styles.css">
	<title>IfElseIf</title>
</head>
<body>
	<?php include 'header.php'; ?>

	<h2>MEMBERSHIP DISCOUNT</h2>
	<p><?= $message ?></p>

<?php include 'footer.php'; ?>
</body>
</html>