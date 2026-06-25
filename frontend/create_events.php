**create_events.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'nav.php';

// Include form script
include 'form_script.php';

?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <h2 class="text-lg font-bold text-orange-500 mb-4">Create Event</h2>
        <form id="create-event-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-gray-200 text-sm font-bold mb-2">Title</label>
                    <input type="text" id="title" name="title" class="block w-full p-2 text-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div>
                    <label for="date" class="block text-gray-200 text-sm font-bold mb-2">Date</label>
                    <input type="date" id="date" name="date" class="block w-full p-2 text-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="time" class="block text-gray-200 text-sm font-bold mb-2">Time</label>
                    <input type="time" id="time" name="time" class="block w-full p-2 text-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div>
                    <label for="location" class="block text-gray-200 text-sm font-bold mb-2">Location</label>
                    <input type="text" id="location" name="location" class="block w-full p-2 text-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded-lg">Create Event</button>
        </form>
    </div>
</div>

<?php
// Include footer
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-event-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/events.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_events.php';
                    } else {
                        alert('Error creating event');
                    }
                }
            });
        });
    });
</script>


**form_script.php**

<?php
// Include form script
?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation-unobtrusive@3.2.12/dist/jquery.validate.unobtrusive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js"></script>


**header.php**

<?php
// Include header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-orange-500 text-white p-4">
        <nav class="container mx-auto flex justify-between items-center">
            <h1 class="text-lg font-bold">Events</h1>
            <ul class="flex items-center space-x-4">
                <li><a href="#" class="text-gray-200 hover:text-orange-500">Home</a></li>
                <li><a href="#" class="text-gray-200 hover:text-orange-500">About</a></li>
                <li><a href="#" class="text-gray-200 hover:text-orange-500">Contact</a></li>
            </ul>
        </nav>
    </header>


**footer.php**

<?php
// Include footer
?>
<footer class="bg-gray-200 text-gray-600 p-4">
    <div class="container mx-auto text-center">
        &copy; 2023 Events
    </div>
</footer>


**nav.php**

<?php
// Include navigation
?>
<nav class="bg-gray-200 text-gray-600 p-4">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-lg font-bold">Events</h1>
        <ul class="flex items-center space-x-4">
            <li><a href="#" class="text-gray-200 hover:text-orange-500">Home</a></li>
            <li><a href="#" class="text-gray-200 hover:text-orange-500">About</a></li>
            <li><a href="#" class="text-gray-200 hover:text-orange-500">Contact</a></li>
        </ul>
    </div>
</nav>