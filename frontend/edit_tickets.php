<?php
// edit_tickets.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_tickets.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-gray-200 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-orange-500 mb-4">Edit Ticket</h2>
        <form id="edit-ticket-form">
            <div class="mb-4">
                <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                <input type="text" id="title" name="title" class="block w-full p-2 bg-gray-200 border border-gray-200 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 bg-gray-200 border border-gray-200 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500"></textarea>
            </div>
            <button type="submit" class="w-full p-2 bg-orange-500 text-white rounded-lg hover:bg-orange-700 focus:outline-none focus:ring-orange-500 focus:border-orange-500">Update Ticket</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            const id = <?= $id ?>;
            $.ajax({
                type: 'GET',
                url: '../backend/tickets.php?id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#title').val(data.title);
                    $('#description').val(data.description);
                }
            });

            $('#edit-ticket-form').submit(function(e) {
                e.preventDefault();
                const title = $('#title').val();
                const description = $('#description').val();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/tickets.php',
                    data: { id: id, title: title, description: description },
                    success: function() {
                        window.location.href = 'list_tickets.php';
                    }
                });
            });
        });
    </script>
</body>
</html>