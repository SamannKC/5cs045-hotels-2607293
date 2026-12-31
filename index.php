<?php 

require 'connect.php';

$name = '';
$price = '';
$city_id = '';
$error = '';

$stmt = $pdo->query("SELECT exam_cities.city_name, exam_hotels.hotel_name, exam_hotels.price FROM exam_cities INNER JOIN exam_hotels ON exam_cities.city_id = exam_hotels.city_id ;");
$hotels = $stmt->fetchALL();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$name = trim($_POST['name'] ?? '');
	$price = trim($_POST['price'] ?? '');
	$city_id = trim($_POST['city_id'] ?? '');

	if ($name === '') {
		$error = 'Name must be specified.';
	} elseif ($price < 0 || !is_numeric($price)) {
		$error = 'Enter a valid number.';
	} elseif ($city_id < 0 || !is_numeric($city_id)) {
		$error = 'Enter a valid city id.';
	} else {

		$stmt = $pdo->prepare("INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES(?,?,?)");
		$stmt->execute([$name, $price, $city_id]);

		header('Location: index.php');

	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>index</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

	<div class="container">
		<p>
			<h1>Hotels</h1>
		</p>

		<form method="post">
			<label for="name">Hotel Name</label>
			<input type="text" name="name" id="name">
			<br>

			<label for="price">Price</label>
			<input type="number" name="price" id="price">
			<br>

			<label for="city_id">City ID</label>
			<input type="number" name="city_id" id="city_id">
			<br>

			<button onclick="submit">Submit</button>
		</form>

		<br>

		<table>
			<tr>
				<th>Hotel Name</th>
				<th>Price</th>
				<th>City Name</th>
			</tr>

			<?php foreach ($hotels as $hotel ): ?>
			<tr>
				<td><?= htmlspecialchars($hotel['hotel_name']) ?></td>
				<td><?= htmlspecialchars($hotel['price']) ?></td>
				<td><?= htmlspecialchars($hotel['city_name']) ?></td>
			</tr>
			<?php endforeach; ?>
		</table>

	</div>

</body>
</html>
