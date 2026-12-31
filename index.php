<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bus_name = htmlspecialchars(trim($_POST['bus_name']));
    $seats = intval($_POST['seats']);
    $city_id = intval($_POST['city_id']);

    if (!empty($bus_name) && is_int($seats) && is_int($city_id)) {
        $stmt = $pdo->prepare('INSERT INTO exam_buses (bus_name, seats, city_id) VALUES (?, ?, ?)');
        $stmt->execute([$bus_name, $seats, $city_id]);

        header('Location: index.php');
        exit();
    } else {
        echo '<p>Please fill in all fields correctly.</p>';
    }
}

$stmt = $pdo->prepare('SELECT eb.bus_name, eb.seats, ec.city_name
                            FROM exam_buses eb
                            JOIN exam_cities ec ON eb.city_id = ec.city_id');
$stmt->execute();
$buses = $stmt->fetchAll();

ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Buses</h1>

    <form action="index.php" method="post">
        <label for="bus_name">Bus Name:</label>
        <input type="text" id="bus_name" name="bus_name" required>

        <label for="seats">Seats:</label>
        <input type="number" id="seats" name="seats" required>

        <label for="city_id">City ID:</label>
        <input type="number" id="city_id" name="city_id" required>

        <button type="submit">Add Bus</button>
    </form>

    <?php if (!empty($buses)) { ?>
        <table class="tables" border="1" cellpadding="10" cellspacing="0">
            <tr><th>Bus Name</th><th>Seats</th><th>City Name</th></tr>

            <?php foreach ($buses as $bus) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($bus['bus_name']); ?></td>
                    <td><?php echo htmlspecialchars($bus['seats']); ?></td>
                    <td><?php echo htmlspecialchars($bus['city_name']); ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p>No buses found.</p>
    <?php } ?>

</body>
</html>

<?php
ob_end_flush();
?>