<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// Fetch apps
$stmt = $pdo->query("SELECT apps.*, categories.name as category_name FROM apps LEFT JOIN categories ON apps.category_id = categories.id ORDER BY created_at DESC");
$apps = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="bg-gray-800 text-white w-64 flex-shrink-0">
            <div class="p-4 text-2xl font-bold bg-gray-900">Admin Panel</div>
            <nav class="mt-4">
                <a href="dashboard.php" class="block py-3 px-4 bg-gray-700 border-l-4 border-green-500">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>
                <a href="add_app.php" class="block py-3 px-4 hover:bg-gray-700 hover:border-l-4 hover:border-green-500 transition">
                    <i class="fas fa-plus mr-2"></i> Add App
                </a>
                <a href="../index.php" target="_blank" class="block py-3 px-4 hover:bg-gray-700 transition">
                    <i class="fas fa-external-link-alt mr-2"></i> View Store
                </a>
                <a href="../logout.php" class="block py-3 px-4 hover:bg-red-600 transition mt-10">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">My Apps</h2>
                <div class="text-gray-600">Welcome, <?php echo $_SESSION['username']; ?></div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-200 p-6">
                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-bold">All Applications</h3>
                    <a href="add_app.php" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-plus"></i> Add New App
                    </a>
                </div>

                <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
                    <table class="min-w-full table-auto">
                        <thead>
                            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">ID</th>
                                <th class="py-3 px-6 text-left">Icon</th>
                                <th class="py-3 px-6 text-left">Name</th>
                                <th class="py-3 px-6 text-left">Category</th>
                                <th class="py-3 px-6 text-center">Downloads</th>
                                <th class="py-3 px-6 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php foreach ($apps as $app): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left whitespace-nowrap">
                                    <span class="font-medium"><?php echo $app['id']; ?></span>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        <div class="mr-2">
                                            <img class="w-10 h-10 rounded-lg shadow" src="<?php echo htmlspecialchars($app['icon_url']); ?>" alt="icon"/>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    <span class="font-bold text-gray-700"><?php echo htmlspecialchars($app['title']); ?></span>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    <span class="bg-blue-200 text-blue-600 py-1 px-3 rounded-full text-xs"><?php echo htmlspecialchars($app['category_name']); ?></span>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <?php echo $app['total_downloads']; ?>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <div class="flex item-center justify-center">
                                        <a href="edit_app.php?id=<?php echo $app['id']; ?>" class="w-4 mr-2 transform hover:text-purple-500 hover:scale-110">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete_app.php?id=<?php echo $app['id']; ?>" class="w-4 mr-2 transform hover:text-red-500 hover:scale-110" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

</body>
</html>
