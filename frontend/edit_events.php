**edit_events.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get event ID from URL
$id = $_GET['id'];

// Fetch event details via AJAX
$eventDetails = json_decode(file_get_contents('../backend/events.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-200">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-orange-500 mb-4">Edit Event</h2>
        <form id="edit-event-form">
            <div class="mb-4">
                <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                <input type="text" id="title" name="title" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" value="<?php echo $eventDetails['title']; ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"><?php echo $eventDetails['description']; ?></textarea>
            </div>
            <div class="mb-4">
                <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                <input type="date" id="date" name="date" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" value="<?php echo $eventDetails['date']; ?>">
            </div>
            <div class="mb-4">
                <label for="time" class="block text-gray-700 text-sm font-bold mb-2">Time</label>
                <input type="time" id="time" name="time" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" value="<?php echo $eventDetails['time']; ?>">
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Update Event</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-event-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/events.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_events.php';
                        } else {
                            alert('Error updating event');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**events.php (backend)**

<?php
// Check if event ID is provided
if (isset($_GET['id'])) {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');
    
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    // Get event details
    $id = $_GET['id'];
    $query = "SELECT * FROM events WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    
    // Check if event exists
    if (mysqli_num_rows($result) > 0) {
        // Fetch event details
        $event = mysqli_fetch_assoc($result);
        
        // Return event details as JSON
        echo json_encode($event);
    } else {
        echo json_encode(array('error' => 'Event not found'));
    }
    
    // Close database connection
    mysqli_close($conn);
} else {
    echo json_encode(array('error' => 'Event ID not provided'));
}
?>


**update_event.php (backend)**

<?php
// Check if event ID and data are provided
if (isset($_GET['id']) && isset($_POST['title']) && isset($_POST['description']) && isset($_POST['date']) && isset($_POST['time'])) {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');
    
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    // Get event ID and data
    $id = $_GET['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    
    // Update event
    $query = "UPDATE events SET title = '$title', description = '$description', date = '$date', time = '$time' WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    
    // Check if update was successful
    if ($result) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('error' => 'Error updating event'));
    }
    
    // Close database connection
    mysqli_close($conn);
} else {
    echo json_encode(array('error' => 'Event ID or data not provided'));
}
?>