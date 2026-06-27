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
$message = "";
$messageClass = "";
$values = [
    "name" => "",
    "breed" => "",
    "age" => "",
    "address" => "",
    "color" => "",
    "height" => "",
    "weight" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? "");
    }

    if (in_array("", $values, true)) {
        $message = "Please complete all dog information fields.";
        $messageClass = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO dogs (name, breed, age, address, color, height, weight)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssssss",
            $values["name"],
            $values["breed"],
            $values["age"],
            $values["address"],
            $values["color"],
            $values["height"],
            $values["weight"]
        );

        if ($stmt->execute()) {
            $message = "Dog information saved successfully.";
            $messageClass = "success";
            foreach ($values as $key => $value) {
                $values[$key] = "";
            }
        } else {
            $message = "Unable to save dog information.";
            $messageClass = "error";
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dog Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="register-page">
    <main>
        <h1>Dog Information</h1>

        <?php if ($message !== ""): ?>
            <div class="message <?php echo $messageClass; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="DogRegister.php" method="POST">
            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($values["name"]); ?>" required>
            </div>

            <div class="field">
                <label for="breed">Breed</label>
                <input type="text" id="breed" name="breed" value="<?php echo htmlspecialchars($values["breed"]); ?>" required>
            </div>

            <div class="field">
                <label for="age">Age</label>
                <input type="text" id="age" name="age" value="<?php echo htmlspecialchars($values["age"]); ?>" required>
            </div>

            <div class="field">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($values["address"]); ?>" required>
            </div>

            <div class="field">
                <label for="color">Color</label>
                <input type="text" id="color" name="color" value="<?php echo htmlspecialchars($values["color"]); ?>" required>
            </div>

            <div class="field">
                <label for="height">Height</label>
                <input type="text" id="height" name="height" value="<?php echo htmlspecialchars($values["height"]); ?>" required>
            </div>

            <div class="field">
                <label for="weight">Weight</label>
                <input type="text" id="weight" name="weight" value="<?php echo htmlspecialchars($values["weight"]); ?>" required>
            </div>

            <button type="submit">save</button>
        </form>

        <div class="actions">
            <span>After clicking save, information will save to the database.</span>
            <a href="DogView.php">View records</a>
        </div>

    </main>
</body>
</html>
