<?php
session_start();
include 'conn.php';

$current_user = null;
if(isset($_SESSION['id'])) {
    $user_query = "SELECT first_name FROM users WHERE id = " . $_SESSION['id'];
    $user_result = mysqli_query($conn, $user_query);
    $current_user = mysqli_fetch_assoc($user_result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Stories - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900">Blog Stories</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="create-story.php" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                        Write Story
                    </a>
                    <?php if(isset($_SESSION['id'])): ?>
                        <span class="text-gray-700">Hello, <?php echo htmlspecialchars($current_user['first_name']); ?></span>
                        <a href="logout.php" class="text-gray-700 hover:text-gray-900">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-gray-900">Login</a>
                        <a href="register.php" class="text-gray-700 hover:text-gray-900">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Latest Stories</h2>
            <p class="text-gray-600">Discover amazing stories from our community</p>
        </div>

        <div class="space-y-6">
            <?php
            $query = "SELECT p.*, u.first_name, u.last_name 
                      FROM posts p 
                      LEFT JOIN users u ON p.author_id = u.id 
                      ORDER BY p.created_at DESC";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                while ($post = mysqli_fetch_assoc($result)) {
                    $comment_query = "SELECT COUNT(*) as comment_count FROM comments WHERE post_id = " . $post['id'];
                    $comment_result = mysqli_query($conn, $comment_query);
                    $comment_count = 0;
                    if ($comment_result) {
                        $comment_count = mysqli_fetch_assoc($comment_result)['comment_count'];
                    }
                    
                    $formatted_date = date("F j, Y", strtotime($post['created_at']));
                    
                    $display_name = $post['first_name'] . ' ' . $post['last_name'];
                    
                    $avatar_letter = strtoupper(substr($post['first_name'], 0, 1));
                    
                    $preview_content = strlen($post['description']) > 200 
                        ? substr($post['description'], 0, 200) . '...' 
                        : $post['description'];
                    ?>
                    
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                                        <span class="text-white font-semibold"><?php echo $avatar_letter; ?></span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($display_name); ?></p>
                                        <p class="text-sm text-gray-500"><?php echo $formatted_date; ?></p>
                                    </div>
                                </div>
                                <span class="text-sm text-gray-500"><?php echo $comment_count; ?> comments</span>
                            </div>
                            
                            <h3 class="text-xl font-semibold text-gray-900 mb-3"><?php echo htmlspecialchars($post['title']); ?></h3>
                            <p class="text-gray-700 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars($preview_content); ?>
                            </p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex space-x-4">
                                    <a href="post.php?id=<?php echo $post['id']; ?>" class="text-blue-600 hover:text-blue-800 font-medium">
                                        Read More
                                    </a>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="text-gray-400 hover:text-red-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    </button>
                                    <button class="text-gray-400 hover:text-blue-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                    
                    <?php
                }
            } else {
                echo '<div class="text-center py-8">
                        <p class="text-gray-500 text-lg">No stories yet. Be the first to <a href="create-story.php" class="text-blue-600 hover:text-blue-800">write a story</a>!</p>
                      </div>';
            }
            ?>
        </div>
    </main>

    <footer class="bg-white border-t mt-16">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="text-center text-gray-500">
                <p>&copy; 2024 Blog Stories. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>