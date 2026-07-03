<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة المحتوى في وسائل الإعلام الاجتماعية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex flex-col h-screen">
        <header class="bg-emerald-600 text-white py-4">
            <div class="container mx-auto px-4 flex justify-between items-center">
                <h1 class="text-3xl font-bold">منصة إدارة المحتوى في وسائل الإعلام الاجتماعية</h1>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </header>
        <main class="container mx-auto p-4">
            <div class="flex flex-col md:flex-row justify-between items-start">
                <div class="glassmorphism-card w-full md:w-1/2 p-4">
                    <h2 class="text-2xl font-bold mb-4">مرحباً</h2>
                    <p class="text-lg">إدارة المحتوى في وسائل الإعلام الاجتماعية</p>
                </div>
                <div class="glassmorphism-card w-full md:w-1/2 p-4">
                    <h2 class="text-2xl font-bold mb-4">إحصائيات</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white rounded-lg shadow-md p-4">
                            <h3 class="text-lg font-bold mb-2">المحتوى</h3>
                            <p class="text-lg" id="content-count"></p>
                        </div>
                        <div class="bg-white rounded-lg shadow-md p-4">
                            <h3 class="text-lg font-bold mb-2">المتابعين</h3>
                            <p class="text-lg" id="followers-count"></p>
                        </div>
                        <div class="bg-white rounded-lg shadow-md p-4">
                            <h3 class="text-lg font-bold mb-2">الإحصائيات</h3>
                            <p class="text-lg" id="stats-count"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="glassmorphism-card w-full p-4 mt-4">
                <h2 class="text-2xl font-bold mb-4">الروابط السريعة</h2>
                <ul class="list-none p-0">
                    <li class="mb-4">
                        <a href="content.php" class="text-lg font-bold hover:text-teal-500">المحتوى</a>
                    </li>
                    <li class="mb-4">
                        <a href="followers.php" class="text-lg font-bold hover:text-teal-500">المتابعين</a>
                    </li>
                    <li class="mb-4">
                        <a href="stats.php" class="text-lg font-bold hover:text-teal-500">الإحصائيات</a>
                    </li>
                </ul>
            </div>
        </main>
        <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
        <script>
            axios.get('/api/content-count')
                .then(response => {
                    document.getElementById('content-count').textContent = response.data;
                })
                .catch(error => {
                    console.error(error);
                });

            axios.get('/api/followers-count')
                .then(response => {
                    document.getElementById('followers-count').textContent = response.data;
                })
                .catch(error => {
                    console.error(error);
                });

            axios.get('/api/stats-count')
                .then(response => {
                    document.getElementById('stats-count').textContent = response.data;
                })
                .catch(error => {
                    console.error(error);
                });
        </script>
    </div>
</body>
</html>


This code assumes you have a backend API set up to handle the AJAX requests. You'll need to replace the `/api/content-count`, `/api/followers-count`, and `/api/stats-count` URLs with the actual URLs of your API endpoints.

You'll also need to create a `logout.php` file to handle the logout functionality.

Remember to adjust the CSS and JavaScript code to fit your specific design requirements.