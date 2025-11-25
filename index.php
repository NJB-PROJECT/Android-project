<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Get current user if logged in
$currentUser = getCurrentUser();

// Handle Search
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

// Fetch Apps
$sql = "SELECT apps.*, categories.name as category_name FROM apps LEFT JOIN categories ON apps.category_id = categories.id";
$params = [];

if ($searchQuery) {
    $sql .= " WHERE apps.title LIKE ? OR apps.developer LIKE ?";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

$sql .= " ORDER BY apps.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll();

// Fetch Categories for navigation
$catStmt = $pdo->query("SELECT * FROM categories LIMIT 5");
$categories = $catStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Google Play Store Green */
        .text-play-green { color: #01875f; }
        .bg-play-green { background-color: #01875f; }
        .hover-play-green:hover { background-color: #016e4d; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Header -->
    <header class="bg-white shadow fixed w-full top-0 z-50">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <!-- Logo & Menu -->
            <div class="flex items-center">
                <button class="mr-4 text-gray-600 md:hidden">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <a href="index.php" class="flex items-center">
                   <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/1024px-Google_Play_Store_badge_EN.svg.png" alt="Logo" class="h-8 mr-2 hidden sm:block">
                   <span class="text-xl font-medium text-gray-600 sm:hidden">Google Play</span>
                </a>
            </div>

            <!-- Search Bar -->
            <div class="flex-1 max-w-2xl mx-4 hidden md:block">
                <form action="index.php" method="GET" class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i class="fas fa-search text-gray-500"></i>
                    </span>
                    <input type="text" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Search for apps & games" class="w-full bg-gray-100 text-gray-700 border-none rounded-lg py-3 pl-10 pr-4 focus:ring-2 focus:ring-green-500 outline-none shadow-sm">
                </form>
            </div>

            <!-- Profile / Login -->
            <div class="flex items-center space-x-4">
                <button class="md:hidden text-gray-600"><i class="fas fa-search text-xl"></i></button>

                <?php if ($currentUser): ?>
                    <div class="relative group">
                        <button class="flex items-center focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-play-green text-white flex items-center justify-center font-bold">
                                <?php echo strtoupper(substr($currentUser['username'], 0, 1)); ?>
                            </div>
                        </button>
                        <!-- Dropdown -->
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 hidden group-hover:block border">
                            <?php if($currentUser['role'] === 'admin'): ?>
                                <a href="admin/dashboard.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Admin Dashboard</a>
                            <?php endif; ?>
                            <a href="logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="bg-play-green text-white px-4 py-2 rounded text-sm font-medium hover:bg-green-700">Sign In</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Navigation Tabs (Categories) -->
        <div class="border-b bg-white hidden md:block">
            <div class="container mx-auto px-4 flex space-x-8 text-sm font-medium text-gray-600">
                <a href="index.php" class="py-3 border-b-2 border-play-green text-play-green">For You</a>
                <a href="#" class="py-3 border-b-2 border-transparent hover:text-black">Top Charts</a>
                <a href="#" class="py-3 border-b-2 border-transparent hover:text-black">Children</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="#" class="py-3 border-b-2 border-transparent hover:text-black"><?php echo htmlspecialchars($cat['name']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 pt-20 md:pt-32 pb-10">

        <?php if ($searchQuery): ?>
            <h2 class="text-lg font-medium mb-4">Search results for "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
        <?php else: ?>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-medium text-gray-800">Recommended for you</h2>
                <a href="#" class="text-play-green text-sm hover:underline">See all</a>
            </div>
        <?php endif; ?>

        <!-- Apps Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <?php foreach ($apps as $app): ?>
                <?php
                    $rating = getAppRating($app['id']);
                ?>
                <a href="app.php?id=<?php echo $app['id']; ?>" class="group block hover:bg-gray-100 p-2 rounded-lg transition duration-200">
                    <div class="relative">
                        <img src="<?php echo htmlspecialchars($app['icon_url']); ?>" alt="<?php echo htmlspecialchars($app['title']); ?>" class="w-full h-auto rounded-2xl shadow-sm mb-3 group-hover:shadow-md transition">
                    </div>
                    <div class="text-sm font-medium text-gray-800 truncate"><?php echo htmlspecialchars($app['title']); ?></div>
                    <div class="text-xs text-gray-500 mb-1 truncate"><?php echo htmlspecialchars($app['category_name']); ?></div>
                    <div class="flex items-center text-xs text-gray-500 space-x-1">
                        <span><?php echo $rating['average']; ?></span>
                        <i class="fas fa-star text-xs text-gray-500"></i>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if (empty($apps)): ?>
                <div class="col-span-full text-center py-10 text-gray-500">
                    No apps found.
                </div>
            <?php endif; ?>
        </div>

    </main>

</body>
</html>
