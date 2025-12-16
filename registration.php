<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm_password"] ?? "";

$errors = [];

if ($name === "") $errors[] = "Name is required";

if ($email === "") {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if ($password === "") {
    $errors[] = "Password is required";
} elseif (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters";
} elseif (!preg_match("/[@$!%*#?&]/", $password)) {
    $errors[] = "Password must contain a special character";
}

if ($password !== $confirm) {
    $errors[] = "Passwords do not match";
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red'>$error</p>";
    }
    echo "<a href='index.html'>Go Back</a>";
    exit;
}

$file = "users.json";
$data = file_get_contents($file);

if ($data === false) {
    die("Failed to read user file");
}

$users = json_decode($data, true) ?? [];

$users[] = [
    "name" => $name,
    "email" => $email,
    "password" => password_hash($password, PASSWORD_DEFAULT)
];

if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
    die("Failed to write user file");
}

echo "<p style='color:green'>Registration successful</p>";
echo "<a href='index.html'>Register another user</a>";
