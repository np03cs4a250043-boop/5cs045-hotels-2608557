<?php

require "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
    $sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (:hotel_name, :price, :city_id)";
    // Prepare the SQL query template
    $stmt = $pdo->prepare($sql);
    // Bind parameters
    $stmt->execute([
          "hotel_name" => trim($_POST["hotelName"]),
          "price" => $_POST["price"],
          "city_id" => $_POST["cityId"]
      ]);
    header("Location: index.php");
    exit;
  } catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
}

  try {
  $join = "SELECT hotel_name, price, city_name FROM exam_hotels INNER JOIN exam_cities ON exam_hotels.city_id = exam_cities.city_id;";
  // Execute the SQL query
  $result = $pdo->query($join);
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}


?>


<!DOCTYPE html>
<html>
<head>
<title>ADD</title>
</head>
<body>

<h1>Add the values here</h1>
  <form method="post">
  <label for="hotelName">Hotel name:</label><br>
  <input type="text" id="hotelName" name="hotelName"><br>
  <label for="price">Price:</label><br>
  <input type="number" id="price" name="price"><br>
  <label for="cityId">City Id:</label><br>
  <input type="number" id="cityId" name="cityId"><br><br>
  <input type="submit" value="Submit">
</form>
<h1>Hotels</h1>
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
</html>



