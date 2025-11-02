<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Blog Stories</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<?php
    include "conn.php";
    if(isset($_POST['submit'])){
        $first_name = $_POST['fname'];
        $last_name = $_POST['lname'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users(email, password, first_name, last_name) VALUES ('$email', '$hash', '$first_name', '$last_name')";
        if(mysqli_query($conn, $query)){
            header('location:index.php');
        }
        else{
            echo "failed to register";
        }
    }
?>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Blog Stories</h1>
            <h2 class="text-2xl font-semibold text-gray-700">Join Our Community</h2>
            <p class="text-gray-600 mt-2">Create your account to start sharing stories</p>
        </div>

        <!-- Registration Form -->
        <div class="bg-white p-8 rounded-lg shadow-md">
            <form class="space-y-6" action="#" METHOD="POST">
                <!-- Error Message (hidden by default) -->
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded hidden" id="error-message">
                    Username or email already exists
                </div>

                <!-- Success Message (hidden by default) -->
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded hidden" id="success-message">
                    Registration successful! You can now login.
                </div>

                <!-- Username Field -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        First Name
                    </label>
                    <input type="text" 
                           id="fname" 
                           name="fname" 
                           required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter First Name">
                </div>
                  <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Last Name
                    </label>
                    <input type="text" 
                           id="lname" 
                           name="lname" 
                           required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter Last Name">
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter your email">
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Create a password">
                    <p class="mt-1 text-sm text-gray-500">Must be at least 6 characters long</p>
                </div>

                <!-- Confirm Password Field -->
                <div>
                    <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirm Password
                    </label>
                    <input type="password" 
                           id="confirm-password" 
                           name="confirm-password" 
                           required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Confirm your password">
                </div>

                <!-- Terms and Conditions -->
            

                <!-- Register Button -->
                <button type="submit" name='submit'
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    Create Account
                </button>
            </form>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-sm text-gray-600">
                Already have an account? 
                <a href="login.php" class="text-blue-600 hover:text-blue-500 font-medium">
                    Sign in here
                </a>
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