<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "fa6_dog_information";

function connectServer()
{
    global $host, $user, $password;
    return new mysqli($host, $user, $password);
}

function connectDatabase()
{
    global $host, $user, $password, $database;
    return new mysqli($host, $user, $password, $database);
}

function setupDatabase()
{
    global $database;

    $server = connectServer();
    if ($server->connect_error) {
        die("Connection failed: " . $server->connect_error);
    }

    $server->query("CREATE DATABASE IF NOT EXISTS `$database`");
    $server->close();

    $conn = connectDatabase();
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    $conn->query(
        "CREATE TABLE IF NOT EXISTS dogs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            breed VARCHAR(100) NOT NULL,
            age VARCHAR(50) NOT NULL,
            address VARCHAR(150) NOT NULL,
            color VARCHAR(50) NOT NULL,
            height VARCHAR(50) NOT NULL,
            weight VARCHAR(50) NOT NULL
        )"
    );

    return $conn;
}

$conn = setupDatabase();
$dogs = $conn->query("SELECT * FROM dogs ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dog Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="view-page">
    <main>
        <div class="topbar">
            <h1>Dog Information Records</h1>
            <a href="DogRegister.php">Add dog</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Breed</th>
                        <th>Age</th>
                        <th>Address</th>
                        <th>Color</th>
                        <th>Height</th>
                        <th>Weight</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($dogs && $dogs->num_rows > 0): ?>
                        <?php while ($dog = $dogs->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($dog["id"]); ?></td>
                                <td><?php echo htmlspecialchars($dog["name"]); ?></td>
                                <td><?php echo htmlspecialchars($dog["breed"]); ?></td>
                                <td><?php echo htmlspecialchars($dog["age"]); ?></td>
                                <td><?php echo htmlspecialchars($dog["address"]); ?></td>
                                <td><?php echo htmlspecialchars($dog["color"]); ?></td>
                                <td><?php echo htmlspecialchars($dog["height"]); ?></td>
                                <td><?php echo htmlspecialchars($dog["weight"]); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">No dog records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>
<?php $conn->close(); ?>
