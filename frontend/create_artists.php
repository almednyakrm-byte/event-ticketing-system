**create_artists.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include navigation
include 'navigation.php';

// Include form
include 'create_artists_form.php';

// Include footer
include 'footer.php';
?>


**create_artists_form.php**

<!-- Create Artists Form -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-8 xl:p-12 2xl:p-16">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12 2xl:p-16">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Create Artist</h2>
        <form id="create-artists-form" method="POST" action="../backend/artists.php">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                    <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div class="mb-4">
                    <label for="genre" class="block text-sm font-bold text-gray-700 mb-2">Genre</label>
                    <input type="text" id="genre" name="genre" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div class="mb-4">
                    <label for="nationality" class="block text-sm font-bold text-gray-700 mb-2">Nationality</label>
                    <input type="text" id="nationality" name="nationality" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div class="mb-4">
                    <label for="birth_date" class="block text-sm font-bold text-gray-700 mb-2">Birth Date</label>
                    <input type="date" id="birth_date" name="birth_date" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div class="mb-4">
                    <label for="death_date" class="block text-sm font-bold text-gray-700 mb-2">Death Date</label>
                    <input type="date" id="death_date" name="death_date" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                </div>
                <div class="mb-4">
                    <label for="biography" class="block text-sm font-bold text-gray-700 mb-2">Biography</label>
                    <textarea id="biography" name="biography" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required></textarea>
                </div>
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded-lg">Create Artist</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-artists-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/artists.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_artists.php';
                    } else {
                        alert('Error creating artist');
                    }
                }
            });
        });
    });
</script>


**artists.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $genre = filter_var($_POST['genre'], FILTER_SANITIZE_STRING);
    $nationality = filter_var($_POST['nationality'], FILTER_SANITIZE_STRING);
    $birth_date = filter_var($_POST['birth_date'], FILTER_SANITIZE_STRING);
    $death_date = filter_var($_POST['death_date'], FILTER_SANITIZE_STRING);
    $biography = filter_var($_POST['biography'], FILTER_SANITIZE_STRING);

    // Insert data into database
    $query = "INSERT INTO artists (name, genre, nationality, birth_date, death_date, biography) VALUES ('$name', '$genre', '$nationality', '$birth_date', '$death_date', '$biography')";
    $result = mysqli_query($conn, $query);

    // Check if data is inserted successfully
    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating artist';
    }
}
?>