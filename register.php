<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) ||  empty($password)) {
        $message = "Please fill in all fields.";

    } else {

        // Check if email already exists
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already exists.";

        } else {

            // Secure password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $sql = $conn->prepare(
                "INSERT INTO users (name, email, password, role)
                 VALUES (?, ?, ?, 'customer')"
            );

            $sql->bind_param(
                "sss",
                $name,
                $email,
                $hashedPassword
            );

            if ($sql->execute()) {
                $message = "Account created successfully!";
            } else {
                $message = "Registration failed.";
            }

            $sql->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - Glow Beauty</title>
</head>

<body>

    <h1>Create Your Account</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>