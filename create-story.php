<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Story - Blog Stories</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<?php
include 'conn.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission
if (isset($_POST['publish'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['content']);
    $author_id = $_SESSION['id'];
    
    // Insert into database
    $query = "INSERT INTO posts (title, description, author_id, created_at) 
              VALUES ('$title', '$description', '$author_id', NOW())";
    
    if (mysqli_query($conn, $query)) {
        $success_message = "Your story has been published successfully!";
        // Clear form fields
        $title = $description = '';

        header('Location:index.php');
    } else {
        $error_message = "Error: " . mysqli_error($conn);
    }
}
?>

<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.php" class="text-xl font-bold text-gray-900">Blog Stories</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, User</span>
                    <a href="index.php" class="text-gray-700 hover:text-gray-900">View Stories</a>
                    <a href="logout.php" class="text-gray-700 hover:text-gray-900">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Write Your Story</h1>
            <p class="text-gray-600">Share your thoughts and experiences with our community</p>
        </div>

        <!-- Story Creation Form -->
        <div class="bg-white rounded-lg shadow-md">
            <form class="p-8" method="POST" action="create-story.php">
                <!-- Success Message -->
                <?php if (isset($success_message)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <!-- Error Message -->
                <?php if (isset($error_message)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <!-- Title Field -->
                <div class="mb-6">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Story Title *
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           required 
                           value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter a compelling title for your story">
                </div>

                <!-- Content Field -->
                <div class="mb-6">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Your Story *
                    </label>
                    <textarea id="content" 
                              name="content" 
                              rows="15" 
                              required 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Share your story here... Be creative, be authentic, and most importantly, be yourself."><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                    <p class="mt-1 text-sm text-gray-500">Minimum 100 characters</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-6 border-t">
                    <div class="flex space-x-4">
                        <a href="index.php" 
                           class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Cancel
                        </a>
                    </div>
                    <div class="flex space-x-4">
                        <button type="submit" 
                                name="publish"
                                class="px-8 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Publish Story
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Writing Tips -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-medium text-blue-900 mb-4">Writing Tips</h3>
            <ul class="space-y-2 text-sm text-blue-800">
                <li class="flex items-start">
                    <svg class="w-4 h-4 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Start with a compelling hook to grab readers' attention
                </li>
                <li class="flex items-start">
                    <svg class="w-4 h-4 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Use clear, concise language that's easy to follow
                </li>
                <li class="flex items-start">
                    <svg class="w-4 h-4 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Break up long paragraphs for better readability
                </li>
                <li class="flex items-start">
                    <svg class="w-4 h-4 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Be authentic and share your unique perspective
                </li>
            </ul>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-16">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="text-center text-gray-500">
                <p>&copy; 2024 Blog Stories. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>