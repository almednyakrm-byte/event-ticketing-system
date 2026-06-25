**list_events.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .orange-500 {
            color: #ff9900;
        }
        .gray-200 {
            color: #e5e7eb;
        }
    </style>
</head>
<body class="bg-gray-200">
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-orange-500 hover:text-orange-700">Back to Index</a>
                <div class="flex items-center">
                    <p class="text-gray-700 mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                    <a href="logout.php" class="text-orange-500 hover:text-orange-700">Logout</a>
                </div>
            </nav>
        </header>
        <div class="bg-white shadow-md p-4 mb-4">
            <h2 class="text-orange-500 font-bold mb-2">Events</h2>
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_events.php'">Add New Item</button>
            <div class="flex justify-between mb-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-orange-500 focus:border-orange-500" placeholder="Search...">
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="searchEvents()">Search</button>
            </div>
            <table class="w-full border-collapse border border-gray-200">
                <thead>
                    <tr>
                        <th class="border border-gray-200 p-2">ID</th>
                        <th class="border border-gray-200 p-2">Name</th>
                        <th class="border border-gray-200 p-2">Date</th>
                        <th class="border border-gray-200 p-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="events-table">
                    <?php
                    // Fetch events from backend
                    $events = fetchEvents();
                    foreach ($events as $event) {
                        ?>
                        <tr>
                            <td class="border border-gray-200 p-2"><?= $event['id'] ?></td>
                            <td class="border border-gray-200 p-2"><?= $event['name'] ?></td>
                            <td class="border border-gray-200 p-2"><?= $event['date'] ?></td>
                            <td class="border border-gray-200 p-2">
                                <a href="edit_events.php?id=<?= $event['id'] ?>" class="text-orange-500 hover:text-orange-700">Edit</a>
                                <button class="text-orange-500 hover:text-orange-700" onclick="deleteEvent(<?= $event['id'] ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Fetch events from backend
        async function fetchEvents() {
            const response = await fetch('../backend/events.php');
            const data = await response.json();
            return data.events;
        }

        // Search events
        function searchEvents() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetchEvents().then(events => {
                    const tableBody = document.getElementById('events-table');
                    tableBody.innerHTML = '';
                    events.forEach(event => {
                        if (event.name.toLowerCase().includes(searchQuery.toLowerCase())) {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-200 p-2">${event.id}</td>
                                <td class="border border-gray-200 p-2">${event.name}</td>
                                <td class="border border-gray-200 p-2">${event.date}</td>
                                <td class="border border-gray-200 p-2">
                                    <a href="edit_events.php?id=${event.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                    <button class="text-orange-500 hover:text-orange-700" onclick="deleteEvent(${event.id})">Delete</button>
                                </td>
                            `;
                            tableBody.appendChild(row);
                        }
                    });
                });
            } else {
                fetchEvents().then(events => {
                    const tableBody = document.getElementById('events-table');
                    tableBody.innerHTML = '';
                    events.forEach(event => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-200 p-2">${event.id}</td>
                            <td class="border border-gray-200 p-2">${event.name}</td>
                            <td class="border border-gray-200 p-2">${event.date}</td>
                            <td class="border border-gray-200 p-2">
                                <a href="edit_events.php?id=${event.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                <button class="text-orange-500 hover:text-orange-700" onclick="deleteEvent(${event.id})">Delete</button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                });
            }
        }

        // Delete event
        async function deleteEvent(id) {
            const response = await fetch('../backend/events.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            });
            if (response.ok) {
                fetchEvents().then(events => {
                    const tableBody = document.getElementById('events-table');
                    tableBody.innerHTML = '';
                    events.forEach(event => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-200 p-2">${event.id}</td>
                            <td class="border border-gray-200 p-2">${event.name}</td>
                            <td class="border border-gray-200 p-2">${event.date}</td>
                            <td class="border border-gray-200 p-2">
                                <a href="edit_events.php?id=${event.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                <button class="text-orange-500 hover:text-orange-700" onclick="deleteEvent(${event.id})">Delete</button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                });
            } else {
                alert('Error deleting event');
            }
        }
    </script>
</body>
</html>


**events.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch events
$query = "SELECT * FROM events";
$result = $conn->query($query);

$events = array();
while ($row = $result->fetch_assoc()) {
    $events[] = array(
        'id' => $row['id'],
        'name' => $row['name'],
        'date' => $row['date']
    );
}

// Output events
header('Content-Type: application/json');
echo json_encode(array('events' => $events));

// Close connection
$conn->close();
?>


**delete_event.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete event
$id = $_POST['id'];
$query = "DELETE FROM events WHERE id = '$id'";
$conn->query($query);

// Close connection
$conn->close();
?>