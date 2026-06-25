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
    <title>نظام إدارة eventos و حجز تذاكر</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-200 h-screen">
    <div class="flex justify-between items-center p-4 bg-orange-500 text-white">
        <h1 class="text-3xl font-bold">نظام إدارة eventos و حجز تذاكر</h1>
        <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h1 class="text-2xl font-bold text-gray-200">مرحباً بكم في نظام إدارة eventos و حجز تذاكر</h1>
            <div class="flex justify-between items-center p-4">
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='events.php'">إدارة الحفلات</button>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='artists.php'">إدارة الفنانين</button>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='tickets.php'">إدارة التذاكر</button>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='venues.php'">إدارة الملاعب</button>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h1 class="text-2xl font-bold text-gray-200">إحصائيات النظام</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
                <div class="bg-gray-200 rounded-lg p-4">
                    <h2 class="text-lg font-bold text-gray-600">عدد الحفلات</h2>
                    <p id="events-count" class="text-3xl font-bold text-gray-800"></p>
                </div>
                <div class="bg-gray-200 rounded-lg p-4">
                    <h2 class="text-lg font-bold text-gray-600">عدد الفنانين</h2>
                    <p id="artists-count" class="text-3xl font-bold text-gray-800"></p>
                </div>
                <div class="bg-gray-200 rounded-lg p-4">
                    <h2 class="text-lg font-bold text-gray-600">عدد التذاكر</h2>
                    <p id="tickets-count" class="text-3xl font-bold text-gray-800"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('events-count').innerText = data.eventsCount;
                document.getElementById('artists-count').innerText = data.artistsCount;
                document.getElementById('tickets-count').innerText = data.ticketsCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats data in JSON format. The API endpoint is assumed to be `/api/stats`. You will need to replace this with your actual API endpoint.

The code uses Tailwind CSS for styling and Glassmorphism effect. The color palette is set to orange-500 and gray-200 as per your requirements.

The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules: Events, Artists, Tickets, Venues.

The stats data is fetched dynamically via a JavaScript API call from the backend files.