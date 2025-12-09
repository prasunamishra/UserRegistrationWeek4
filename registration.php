<?php
$name = $email = $password = $confirmPassword = "";
$successMessage = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirmPassword = trim($_POST["confirm_password"]);

    if (empty($name)) {
        $errors["name"] = "Name is required";
    }

    if (empty($email)) {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    if ($password !== $confirmPassword) {
        $errors["confirm"] = "Passwords do not match";
    }

    if (empty($errors)) {
        $jsonData = file_get_contents("users.json");
        $users = json_decode($jsonData, true);
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT)
        ];

        $users[] = $newUser;
        file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));

        $successMessage = "Registration successful!";
        $name = $email = $password = $confirmPassword = "";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        .error { color: red; font-size: 14px; }
        .success { color: green; font-size: 16px; margin-bottom: 10px; }
        form { max-width: 350px; margin: auto; }
        input { width: 100%; padding: 8px; margin: 6px 0; }
    </style>
</head>
<body>

<h2 style="text-align:center;">User Registration</h2>

<div class="success"><?php echo $successMessage; ?></div>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <div class="error"><?php echo $errors["name"] ?? ""; ?></div>

    <label>Email:</label>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <div class="error"><?php echo $errors["email"] ?? ""; ?></div>

    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?php echo $errors["password"] ?? ""; ?></div>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?php echo $errors["confirm"] ?? ""; ?></div>

    <button type="submit" style="padding:10px; margin-top:10px;">Register</button>
</form>

</body>
</html>

