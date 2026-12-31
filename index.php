
<?php
require 'connect.php';

$stmt = $pdo->query(
    '
    SELECT 
        exam_hotels.hotel_id,
        exam_hotels.hotel_name,
        exam_hotels.price,
        exam_cities.city_id
    FROM exam_hotels
    INNER JOIN exam_cities 
        ON exam_hotels.city_id = exam_cities.city_id
    '
);

$exam_hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">

        <h1>Hotels</h1>

        <p><a href="add.php">Add Hotels</a></p>

        <?php if (!$exam_hotels): ?>
            <p>No Hotels found.</p>
        <?php else: ?>

        <table>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>City ID</th>
                <th>Action</th>
            </tr>

            <?php foreach ($exam_hotels as $row): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($row['hotel_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['price']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['city_id']) ?>
                    </td>

                    <td>
                        <a href="edit.php?id=<?= (int) $row['hotel_id'] ?>">Edit</a>

                        <a href="delete.php?id=<?= (int) $row['hotel_id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

        <?php endif; ?>

    </div>
</body>
</html>
