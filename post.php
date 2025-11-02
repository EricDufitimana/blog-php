<?php
session_start();
include 'conn.php';

$post_id = $_GET['id'] ?? 0;

$post_query = "SELECT p.*, u.first_name, u.last_name 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.id = $post_id";
$post_result = mysqli_query($conn, $post_query);
$post = mysqli_fetch_assoc($post_result);

if (!$post) {
    die("Post not found");
}

if (isset($_POST['add_comment']) && isset($_SESSION['id'])) {
    $comment_text = mysqli_real_escape_string($conn, $_POST['comment']);
    $commentor_id = $_SESSION['id'];
    
    $insert_comment = "INSERT INTO comments (post_id, commentor_id, content, created_at) 
                       VALUES ('$post_id', '$commentor_id', '$comment_text', NOW())";
    
    if (mysqli_query($conn, $insert_comment)) {
        header("Location: post.php?id=$post_id");
        exit();
    } else {
        $comment_error = "Error posting comment: " . mysqli_error($conn);
    }
}

$comments_query = "SELECT c.*, u.first_name, u.last_name 
                   FROM comments c 
                   LEFT JOIN users u ON c.commentor_id = u.id 
                   WHERE c.post_id = $post_id 
                   ORDER BY c.created_at DESC";
$comments_result = mysqli_query($conn, $comments_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - Blog Stories</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.php" class="text-xl font-bold text-gray-900">Blog Stories</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="create-story.php" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                        Write Story
                    </a>
                    <?php if(isset($_SESSION['id'])): ?>
                        <span class="text-gray-700">Hello, User</span>
                        <a href="logout.php" class="text-gray-700 hover:text-gray-900">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-gray-900">Login</a>
                        <a href="register.php" class="text-gray-700 hover:text-gray-900">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Stories
        </a>

        <!-- Post Content -->
        <article class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4"><?php echo htmlspecialchars($post['title']); ?></h1>
            
            <div class="flex items-center space-x-4 mb-6 text-gray-600">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-semibold">
                            <?php echo strtoupper(substr($post['first_name'], 0, 1)); ?>
                        </span>
                    </div>
                    <span><?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?></span>
                </div>
                <span>•</span>
                <span><?php echo date("F j, Y", strtotime($post['created_at'])); ?></span>
            </div>

            <div class="prose max-w-none text-gray-700 leading-relaxed">
                <?php echo nl2br(htmlspecialchars($post['description'])); ?>
            </div>
        </article>

        <!-- Comments Section -->
        <section class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Comments</h2>
            
            <?php if(isset($_SESSION['id'])): ?>
            <form method="POST" class="mb-8">
                <?php if(isset($comment_error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo $comment_error; ?>
                    </div>
                <?php endif; ?>
                
                <div class="mb-4">
                    <textarea name="comment" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Share your thoughts..." required></textarea>
                </div>
                <button type="submit" name="add_comment"
                        class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Post Comment
                </button>
            </form>
            <?php else: ?>
            <div class="bg-gray-100 p-4 rounded-md mb-6">
                <p class="text-gray-700">
                    <a href="login.php" class="text-blue-600 hover:text-blue-800">Login</a> to post a comment.
                </p>
            </div>
            <?php endif; ?>

            <div class="space-y-6">
                <?php if(mysqli_num_rows($comments_result) > 0): ?>
                    <?php while($comment = mysqli_fetch_assoc($comments_result)): ?>
                    <div class="border-b border-gray-200 pb-6 last:border-b-0">
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-semibold">
                                    <?php echo strtoupper(substr($comment['first_name'], 0, 1)); ?>
                                </span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900"><?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo date("F j, Y g:i A", strtotime($comment['created_at'])); ?></p>
                            </div>
                        </div>
                        <p class="text-gray-700"><?php echo htmlspecialchars($comment['content'] ?? ''); ?></p>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No comments yet. Be the first to comment!</p>
                <?php endif; ?>
            </div>
        </section>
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