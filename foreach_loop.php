<?php
	$products = [
		'Chocolate Chip Cookie' 		=> '150 Php',
		'Chocolate Chip Brownie'		=> '70 Php',
		'Chocolate Milk (1 liter)'		=> '200 Php',
	];
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/styles.css">
	<title>ForEachLoop</title>
</head>
<body>
	<?php include 'header.php'; ?>
	<h2>Price List</h2>
	<table>
		<tr>
			<th>Item</th>
			<th>Price</th>
		</tr>
		<?php foreach ($products as $item => $price) { ?>
			<tr>
				<td><?= $item?></td>
				<td><?= $price ?></td>
			</tr>
		<?php }?>
	</table>

	<?php include 'footer.php'; ?>
</body>
</html>