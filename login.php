<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (login($username, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Google Accounts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white h-screen flex justify-center items-center font-sans">

    <div class="w-full max-w-md p-8 border border-gray-300 rounded-lg">
        <div class="text-center mb-8">
            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" alt="Google" class="h-8 mx-auto mb-4">
            <h2 class="text-2xl font-medium text-gray-800">Sign in</h2>
            <p class="text-gray-600 mt-2">to continue to Play Store</p>
        </div>

        <?php if ($error): ?>
            <div class="text-red-600 text-sm mb-4 text-center">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-6">
                <input class="w-full border border-gray-300 rounded p-3 text-gray-700 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" id="username" name="username" type="text" placeholder="Username" required>
            </div>
             <div class="mb-6">
                <input class="w-full border border-gray-300 rounded p-3 text-gray-700 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" id="password" name="password" type="password" placeholder="Password" required>
            </div>

            <div class="flex justify-between items-center mb-8">
                <a href="register.php" class="text-blue-600 font-medium text-sm">Create account</a>
                <button class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded transition" type="submit">
                    Next
                </button>
            </div>
        </form>
    </div>

</body>
</html>
