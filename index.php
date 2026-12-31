<?php require "connect.php";

try {
  // $sql = "SELECT * FROM `exam_hotels`";
	$sql = "SELECT hotel_name, price, city_name FROM exam_hotels INNER JOIN exam_cities ON exam_hotels.city_id = exam_cities.city_id;";
  // Execute the SQL query
  $result = $pdo->query($sql);
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Mid Term Exam</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Hotels</h1>
<a href="add.php">Add hotels </a>
<table style="width:100%" class="Table">
<tr>
	<th>Hotel Name</th>
	<th>Price</th>
	<th>city_name</th>

</tr>

  <?php foreach ($result as $row): ?>
        <tr>
	        <td><?= htmlspecialchars($row['hotel_name'] ?? 'N/A') ?></td>
	        <td><?= htmlspecialchars($row['price']) ?></td>
	        <td><?= htmlspecialchars($row['city_name']) ?></td>
        </tr>
                            <?php endforeach; ?>
 </table>
</body>
</html



