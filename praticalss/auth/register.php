<?php
session_start();
include("../config/db.php");

$error = "";
$success = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($name) || empty($email) || empty($password)){
      $error = "All fields are required!";
    } elseif(strlen($password) < 6) {
      $error = "Password must be at least 6 characters!";
    } else {
      // CHECK EMAIL
      $check = $conn->prepare("SELECT id FROM users WHERE email=?");
      if(!$check){
        die("SQL Error (Check): " . $conn->error);
      }
      $check->bind_param("s", $email);
      $check->execute();
      $check->store_result();
      if($check->num_rows > 0){
        $error = "This email is already in use!";
      } else {
        // Hash the password before storing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        if(!$stmt){
          die("SQL Error (Insert): " . $conn->error);
        }
        // DEFAULT ROLE = USER
        $role = "user";
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
        if($stmt->execute()){
          // Redirect to login page after successful registration
          header("Location: login.php?registered=1");
          exit();
        } else {
          $error = "Something went wrong!";
        }
      }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center px-4">

  <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">

    <!-- Messages -->
    <?php if($error): ?>
      <div class="bg-red-100 text-red-700 p-2 rounded mb-3 text-center">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <?php if($success): ?>
      <div class="bg-green-100 text-green-700 p-2 rounded mb-3 text-center">
        <?= $success ?>
      </div>
    <?php endif; ?>

    <div class="text-center mb-6">
      <h1 class="text-3xl font-bold text-green-700">Create Account</h1>
    </div>

    <form method="POST" class="space-y-4">

      <input type="text" name="name" placeholder="Full Name" required
        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">

      <input type="email" name="email" placeholder="Email" required
        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">

      <input type="password" name="password" placeholder="Password" required
        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">

      <button name="register"
        class="w-full bg-green-700 text-white py-2 rounded-lg hover:bg-green-800">
        Register
      </button>

    </form>

  </div>

</div>

</body>
</html>