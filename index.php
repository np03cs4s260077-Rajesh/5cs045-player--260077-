<?php
require 'connect.php';

if (isset($_POST['i'])) {

    $player_name = $_POST['player_name'];
    $age = $_POST['age'];
    $city_id = $_POST['city_id'];

    // Prepared statement
    $stmt = $pdo->prepare("INSERT INTO exam_players (player_name, age, city_id) VALUES (?, ?, ?)");

    $stmt->bind_param("sii", $player_name, $age, $city_id);

    $stmt->execute();

    header("Location: index.php");
    exit();
}
$sql = "SELECT exam_players.player_name, exam_players.age, exam_cities.city_name
        FROM exam_players
        JOIN exam_cities
        ON exam_players.city_id = exam_cities.city_id";

$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Players</h1>

    <form method="POST" action="index.php">

        <label>Player Name:</label>
        <input type="text" name="player_name" required>
        <br><br>

        <label>Age:</label>
        <input type="number" name="age" required>
        <br><br>

        <label>City ID:</label>
        <input type="number" name="city_id" required>
        <br><br>

        <button type="submit" name="i">Insert</button>

    </form>

    <h2>All Players</h2>

    <table>

        <tr>
            <th>Player Name</th>
            <th>Age</th>
            <th>City Name</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row['player_name']); ?></td>
            <td><?php echo htmlspecialchars($row['age']); ?></td>
            <td><?php echo htmlspecialchars($row['city_name']); ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>





