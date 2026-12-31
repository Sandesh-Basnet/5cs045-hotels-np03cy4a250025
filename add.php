
<?php
require 'connect.php';

$name = '';
$price = '';
$city_id = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $city_id = trim($_POST['city_id'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif ($price === '' || !is_numeric($price) || $price < 0) {
        $error = 'Enter a valid price.';
    } elseif ($city_id === '' || !ctype_digit($city_id)) {
        $error = 'Enter a valid City ID.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO exam_hotels (hotel_name, price, city_id)
             VALUES (?, ?, ?)'
        );

        $stmt->execute([$name, $price, $city_id]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Hotel</title>
</head>

<body>

    <h1>Add Hotel</h1>

    <?php if ($error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <p>
            Hotel Name:
            <input
                type="text"
                name="name"
                maxlength="100"
                value="<?= htmlspecialchars($name) ?>"
                required
            >
        </p>

        <p>
            Price:
            <input
                type="number"
                name="price"
                step="0.01"
                min="0"
                value="<?= htmlspecialchars($price) ?>"
                required
            >
        </p>

        <p>
            City ID:
            <input
                type="number"
                name="city_id"
                min="1"
                value="<?= htmlspecialchars($city_id) ?>"
                required
            >
        </p>

        <button type="submit">Add</button>

    </form>

    <p><a href="index.php">Back to Home</a></p>

</body>
</html>
