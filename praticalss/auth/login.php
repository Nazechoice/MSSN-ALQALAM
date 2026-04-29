<?php
session_start();
include("../config/db.php");

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(!$conn){
        die("Database connection failed!");
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");

    if(!$stmt){
        die("SQL Prepare Error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

      if($user){
        if(password_verify($password, $user['password'])){
          // STORE SESSION
          $_SESSION['user'] = [
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email'],
            "role" => $user['role']
          ];

          // REDIRECT (IMPORTANT)
          if($user['role'] === 'admin'){
            header("Location: ../admin/dashboard.php");
            exit();
          } else {
            header("Location: ../user/dashboard.php");
            exit();
          }
        } else {
          $error = "Wrong password!";
        }
      } else {
        $error = "User not found!";
      }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - MSSN System</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<?php if(isset($_GET['registered'])): ?>
  <div class="bg-green-100 text-green-700 p-2 rounded mb-3 text-center">
    Registration successful! Please log in.
  </div>
<?php endif; ?>

<div class="min-h-screen flex items-center justify-center px-4">

  <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">

    <!-- Logo / Title -->
    <div class="text-center mb-6">
      <h1 class="text-3xl font-bold text-green-700">MSSN Portal</h1>
      <p class="text-gray-500 text-sm">Al-Qalam University Katsina</p>
    </div>

    <!-- Form -->
    <form action="" method="POST" class="space-y-4">

      <div>
        <label class="block text-sm font-medium">Email</label>
        <input type="email" name="email" required
          class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-sm font-medium">Password</label>
        <input type="password" name="password" required
          class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <button type="submit" name="login"
        class="w-full bg-green-700 text-white py-2 rounded-lg hover:bg-green-800 transition">
        Login
      </button>

    </form>

    <!-- Link -->
    <p class="text-center text-sm mt-4">
      Don’t have an account?
      <a href="register.php" class="text-green-700 font-semibold">Register</a>
    </p>

  </div>

</div>

</body>
</html>