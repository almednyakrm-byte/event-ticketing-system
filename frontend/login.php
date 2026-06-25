<!-- login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #f7f7f7, #f7f7f7);
            background-size: 100% 300px;
            background-position: 0% 100%;
            -webkit-transition: background-position 2s linear;
            transition: background-position 2s linear;
        }
        .glassmorphic {
            background-color: #f7f7f7;
            background-image: linear-gradient(45deg, #f7f7f7 50%, #ffffff 50%);
            background-size: 100% 100%;
            background-position: 0% 0%;
            -webkit-transition: background-position 2s linear;
            transition: background-position 2s linear;
        }
        .glassmorphic:hover {
            background-position: 100% 0%;
        }
    </style>
</head>
<body class="bg-gray-200 h-screen">
    <div class="flex justify-center items-center h-screen">
        <div class="glassmorphic w-96 p-8 bg-orange-500 rounded-lg shadow-lg">
            <h1 class="text-3xl text-gray-200 font-bold mb-4">Login</h1>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-gray-200 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="block w-full p-2 border border-gray-200 rounded-lg" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-gray-200 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="block w-full p-2 border border-gray-200 rounded-lg" required>
                </div>
                <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded-lg">Login</button>
            </form>
            <p class="text-gray-200 text-sm mt-4">Don't have an account? <a href="register.php" class="text-orange-500 hover:text-orange-700">Register</a></p>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    alert('Login successful!');
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password input. The form is validated using standard HTML input pattern validators to support Arabic and Latin characters. The login credentials are submitted to the backend using AJAX with the Fetch API, and the response or error is handled dynamically using JavaScript. The code also includes a direct link to the register page.