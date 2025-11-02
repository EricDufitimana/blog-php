<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Art of Storytelling - Blog Stories</title>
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
                    <a href="login.php" class="text-gray-700 hover:text-gray-900">Login</a>
                    <a href="register.php" class="text-gray-700 hover:text-gray-900">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Stories
            </a>
        </div>

        <!-- Story Content -->
        <article class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-8">
                <!-- Story Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-lg">JD</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 text-lg">John Doe</p>
                                <p class="text-sm text-gray-500">2 hours ago</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button class="text-gray-400 hover:text-red-500 p-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                            <button class="text-gray-400 hover:text-blue-500 p-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">The Art of Storytelling</h1>
                </div>

                <!-- Story Body -->
                <div class="prose prose-lg max-w-none text-gray-700">
                    <p class="text-lg leading-relaxed mb-6">
                        Storytelling has been a fundamental part of human culture for thousands of years. 
                        It allows us to share experiences, pass down knowledge, and connect with others on an emotional level. 
                        In today's digital age, the power of storytelling remains as strong as ever, perhaps even more so.
                    </p>
                    
                    <p class="text-lg leading-relaxed mb-6">
                        From ancient cave paintings to modern social media posts, humans have always found ways to tell their stories. 
                        These narratives help us understand the world around us, make sense of our experiences, and build connections 
                        with people we may never meet in person.
                    </p>
                    
                    <p class="text-lg leading-relaxed mb-6">
                        The best stories are those that resonate with universal themes - love, loss, triumph, struggle, hope, and redemption. 
                        They remind us of our shared humanity and help us see the world through someone else's eyes. 
                        This is the magic of storytelling: it creates empathy and understanding across boundaries of time, space, and experience.
                    </p>
                    
                    <p class="text-lg leading-relaxed mb-6">
                        As we continue to evolve as a society, the methods of storytelling may change, but the fundamental human need 
                        to share and receive stories remains constant. Whether through written words, spoken tales, visual art, 
                        or digital media, stories will always be our way of making sense of the world and connecting with one another.
                    </p>
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        <div class="mt-8 bg-white rounded-lg shadow-md">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-900">Comments (3)</h2>
            </div>
            
            <!-- Comment Form -->
            <div class="p-6 border-b">
                <form class="space-y-4">
                    <div>
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Add a comment</label>
                        <textarea id="comment" rows="4" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Share your thoughts..."></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Post Comment
                        </button>
                    </div>
                </form>
            </div>

            <!-- Comments List -->
            <div class="divide-y divide-gray-200">
                <!-- Comment 1 -->
                <div class="p-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">A</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <p class="font-medium text-gray-900">Admin</p>
                                <p class="text-sm text-gray-500">1 hour ago</p>
                            </div>
                            <p class="text-gray-700">
                                I completely agree with your perspective on storytelling. It is truly powerful how stories can 
                                bridge gaps between people and create understanding. Thank you for sharing this thoughtful piece!
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Comment 2 -->
                <div class="p-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">S</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <p class="font-medium text-gray-900">Sarah</p>
                                <p class="text-sm text-gray-500">2 hours ago</p>
                            </div>
                            <p class="text-gray-700">
                                This really resonates with me. I've always believed that stories are the foundation of human connection. 
                                Even in our digital age, the essence of storytelling remains unchanged.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Comment 3 -->
                <div class="p-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">M</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <p class="font-medium text-gray-900">Mike</p>
                                <p class="text-sm text-gray-500">3 hours ago</p>
                            </div>
                            <p class="text-gray-700">
                                Great article! I especially love the part about universal themes. It's amazing how a well-told story 
                                can make us feel connected to people from completely different backgrounds and experiences.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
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
