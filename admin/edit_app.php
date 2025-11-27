<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$success = '';
$error = '';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$app_id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM apps WHERE id = ?");
$stmt->execute([$app_id]);
$app = $stmt->fetch();

if (!$app) {
    die("App not found.");
}

// Fetch categories
$catStmt = $pdo->query("SELECT * FROM categories");
$categories = $catStmt->fetchAll();

// Fetch screenshots (simple string representation for now)
$ssStmt = $pdo->prepare("SELECT image_url FROM screenshots WHERE app_id = ?");
$ssStmt->execute([$app_id]);
$current_screenshots = $ssStmt->fetchAll(PDO::FETCH_COLUMN);
$screenshots_text = implode("\n", $current_screenshots);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $developer = trim($_POST['developer']);
    $category_id = $_POST['category_id'];
    $icon_url = trim($_POST['icon_url']);
    $download_link = trim($_POST['download_link']);
    $short_description = trim($_POST['short_description']);
    $description = trim($_POST['description']);
    $version = trim($_POST['version']);
    $file_size = trim($_POST['file_size']);

    // Update basic info
    if (empty($title) || empty($download_link)) {
        $error = "Title and Download Link are required.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE apps SET title=?, developer=?, category_id=?, icon_url=?, download_link=?, short_description=?, description=?, version=?, file_size=? WHERE id=?");
            $stmt->execute([$title, $developer, $category_id, $icon_url, $download_link, $short_description, $description, $version, $file_size, $app_id]);

            // Handle Screenshots (Delete all and re-insert for simplicity)
            $screenshots_input = trim($_POST['screenshots']);

            // Delete old
            $delSs = $pdo->prepare("DELETE FROM screenshots WHERE app_id = ?");
            $delSs->execute([$app_id]);

            if (!empty($screenshots_input)) {
                $lines = explode("\n", $screenshots_input);
                $ssStmt = $pdo->prepare("INSERT INTO screenshots (app_id, image_url) VALUES (?, ?)");
                foreach ($lines as $line) {
                    $url = trim($line);
                    if (!empty($url)) {
                        $ssStmt->execute([$app_id, $url]);
                    }
                }
            }

            $success = "App updated successfully!";

            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM apps WHERE id = ?");
            $stmt->execute([$app_id]);
            $app = $stmt->fetch();

            $ssStmt = $pdo->prepare("SELECT image_url FROM screenshots WHERE app_id = ?");
            $ssStmt->execute([$app_id]);
            $current_screenshots = $ssStmt->fetchAll(PDO::FETCH_COLUMN);
            $screenshots_text = implode("\n", $current_screenshots);

        } catch (PDOException $e) {
            $error = "Error updating app: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit App - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="bg-gray-800 text-white w-64 flex-shrink-0">
            <div class="p-4 text-2xl font-bold bg-gray-900">Admin Panel</div>
            <nav class="mt-4">
                <a href="dashboard.php" class="block py-3 px-4 hover:bg-gray-700 hover:border-l-4 hover:border-green-500 transition">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>
                <a href="add_app.php" class="block py-3 px-4 hover:bg-gray-700 hover:border-l-4 hover:border-green-500 transition">
                    <i class="fas fa-plus mr-2"></i> Add App
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow p-4">
                <h2 class="text-xl font-semibold text-gray-800">Edit Application</h2>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-200 p-6">

                <?php if ($success): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo $success; ?> <a href="dashboard.php" class="underline">Back to Dashboard</a>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">App Title</label>
                            <input name="title" value="<?php echo htmlspecialchars($app['title']); ?>" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Developer Name</label>
                            <input name="developer" value="<?php echo htmlspecialchars($app['developer']); ?>" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                        <select name="category_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php if($cat['id'] == $app['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Icon URL</label>
                            <input name="icon_url" value="<?php echo htmlspecialchars($app['icon_url']); ?>" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                         <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Download Link</label>
                            <input name="download_link" value="<?php echo htmlspecialchars($app['download_link']); ?>" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                    </div>

                     <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Version</label>
                            <input name="version" value="<?php echo htmlspecialchars($app['version']); ?>" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                         <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">File Size</label>
                            <input name="file_size" value="<?php echo htmlspecialchars($app['file_size']); ?>" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Short Description</label>
                        <input name="short_description" value="<?php echo htmlspecialchars($app['short_description']); ?>" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Full Description</label>
                        <textarea name="description" rows="5" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?php echo htmlspecialchars($app['description']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Screenshot URLs (One per line)</label>
                        <textarea name="screenshots" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?php echo htmlspecialchars($screenshots_text); ?></textarea>
                    </div>

                    <div class="flex items-center justify-between">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                            Update Application
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>

</body>
</html>
