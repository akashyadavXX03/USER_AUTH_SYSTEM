<?php
session_start();
include 'config.php';

$identifier = $password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];

    if (empty($identifier) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Retrieve user
        $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Incorrect username/email or password.";
            }
        } else {
            $error = "User does not exist.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="text" name="identifier" placeholder="Username or Email" value="<?php echo htmlspecialchars($identifier); ?>">
            <input type="password" name="password" placeholder="Password">
            <button type="submit">Login</button>
            <p class="error"><?php echo $error; ?></p>
            <p>Don't have an account? <a href="signup.php">Signup here</a>.</p>
        </form>
    </div>
</body>
</html>
