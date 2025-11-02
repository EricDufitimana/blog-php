<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Blog Stories</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<?php
include 'conn.php';

session_start(); 

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $query = "SELECT * FROM users WHERE email='$email'";
  $res = mysqli_query($conn, $query);

  if (mysqli_num_rows($res) == 1) {
    $user = mysqli_fetch_assoc($res);

    if (password_verify($password, $user['password'])) {
      $_SESSION['id'] = $user['id'];
      $_SESSION['email'] = $user['email'];
      header("Location: index.php");
      exit;
    } else {
      header("Location: login.php?message=Incorrect Password");
      exit;
    }
  } else {
    header("Location: login.php?message=User Doesn't Exist");
    exit;
  }
}
?>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="max-w-md w-full space-y-8">

    <!-- Header -->
    <div class="text-center">
      <h1 class="text-3xl font-bold text-gray-900 mb-2">Blog Stories</h1>
      <h2 class="text-2xl font-semibold text-gray-700">Welcome Back</h2>
      <p class="text-gray-600 mt-2">Sign in to your account to continue</p>
    </div>

    <!-- Login Form -->
    <div class="bg-white p-8 rounded-lg shadow-md">
      <?php
      $message = '';
      if (isset($_GET['message'])) {
        $message = $_GET['message'];
      }
      ?>

      <form class="space-y-6" action="login.php" method="POST">
        <?php if ($message): ?>
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <?php echo $message; ?>
          </div>
        <?php endif; ?>

        <!-- Email Field -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            Email Address
          </label>
          <input type="email" id="email" name="email" required
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            placeholder="Enter your email">
        </div>

        <!-- Password Field -->
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
            Password
          </label>
          <input type="password" id="password" name="password" required
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            placeholder="Enter your password">
        </div>

        <!-- Login Button -->
        <button type="submit" name="login"
          class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
          Sign In
        </button>
      </form>
    </div>

    <!-- Register Link -->
    <div class="text-center">
      <p class="text-sm text-gray-600">
        Don't have an account?
        <a href="register.php" class="text-blue-600 hover:text-blue-500 font-medium">Create one here</a>
      </p>
    </div>

    <!-- Back to Home -->
    <div class="text-center">
      <a href="index.php" class="text-gray-500 hover:text-gray-700 text-sm">
        ← Back to Stories
      </a>
    </div>
  </div>
</body>
</html>
