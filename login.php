<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user == "admin" && $pass == "1234") {
        $_SESSION['user'] = $user;
        header("Location: index.php");
    } else {
        $error = "Invalid login";
    }
}
?>

<link rel="stylesheet" href="style.css">

<h2>Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>

<?php if (isset($error)) echo "<p>$error</p>"; ?>
