<?php
require_once '/var/www/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");

    if ($name !== "") {
        $stmt = $conn->prepare("INSERT INTO visitors (name) VALUES (?)");
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            $message = "Welcome to CloudNova, " . htmlspecialchars($name) . "!";
        }

        $stmt->close();
    }
}

$result = $conn->query("SELECT name, created_at FROM visitors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>CloudNova</title>
</head>
<body>
    <h1>Welcome to CloudNova</h1>
    <h3>AWS Cloud Application</h3>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter your name" required>
        <button type="submit">Submit</button>
    </form>

    <h3><?php echo $message; ?></h3>

    <h2>Registered Visitors</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <p>
            <?php echo htmlspecialchars($row["name"]); ?>
            - <?php echo htmlspecialchars($row["created_at"]); ?>
        </p>
    <?php endwhile; ?>

    <p>Backend: PHP on AWS EC2</p>
    <p>Database: MariaDB</p>
    <p>Server Status: Active</p>
</body>
</html>
