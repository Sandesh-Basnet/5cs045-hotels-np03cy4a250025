
<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

// Check if hotel exists
$stmt = $pdo->prepare(
    'SELECT * FROM exam_hotels WHERE hotel_id = ?'
);
$stmt->execute([$id]);

$hotel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hotel) {
    exit('Hotel not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $stmt = $pdo->prepare(
            'DELETE FROM exam_hotels WHERE hotel_id = ?'
        );

        $stmt->execute([$id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        $error = 'This hotel cannot be deleted.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Hotel</title>
</head>

<body>

    <h1>Delete Hotel</h1>

    <?php if ($error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong>
            <?= htmlspecialchars($hotel['hotel_name']) ?>
        </strong>?
    </p>

    <form method="post">

        <button type="submit">Yes, delete</button>

        <a href="index.php">Cancel</a>

    </form>

</body>
</html>
