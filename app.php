<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$app_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT apps.*, categories.name as category_name FROM apps LEFT JOIN categories ON apps.category_id = categories.id WHERE apps.id = ?");
$stmt->execute([$app_id]);
$app = $stmt->fetch();

if (!$app) {
    die("App not found.");
}

// Fetch Screenshots
$ssStmt = $pdo->prepare("SELECT image_url FROM screenshots WHERE app_id = ?");
$ssStmt->execute([$app_id]);
$screenshots = $ssStmt->fetchAll();

// Fetch Reviews
$revStmt = $pdo->prepare("SELECT reviews.*, users.username FROM reviews JOIN users ON reviews.user_id = users.id WHERE app_id = ? ORDER BY created_at DESC");
$revStmt->execute([$app_id]);
$reviews = $revStmt->fetchAll();

// Calculate Ratings
$ratingData = getAppRating($app_id);
$avgRating = $ratingData['average'];
$totalReviews = $ratingData['count'];

// Handle Review Submission
$reviewError = '';
$reviewSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);
    $user_id = $_SESSION['user_id'];

    if ($rating < 1 || $rating > 5) {
        $reviewError = "Please select a star rating.";
    } else {
        // Check if already reviewed
        $checkStmt = $pdo->prepare("SELECT id FROM reviews WHERE app_id = ? AND user_id = ?");
        $checkStmt->execute([$app_id, $user_id]);
        if ($checkStmt->rowCount() > 0) {
             // Update existing
             $updStmt = $pdo->prepare("UPDATE reviews SET rating = ?, comment = ?, created_at = NOW() WHERE app_id = ? AND user_id = ?");
             $updStmt->execute([$rating, $comment, $app_id, $user_id]);
             $reviewSuccess = "Review updated!";
        } else {
             // Insert new
             $insStmt = $pdo->prepare("INSERT INTO reviews (app_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
             $insStmt->execute([$app_id, $user_id, $rating, $comment]);
             $reviewSuccess = "Review posted!";
        }
        // Refresh page to show new review
        header("Location: app.php?id=" . $app_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($app['title']); ?> - Google Play</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .text-play-green { color: #01875f; }
        .bg-play-green { background-color: #01875f; }
        .hover-play-green:hover { background-color: #016e4d; }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-white text-gray-800 font-sans pb-20">

    <!-- Header (Mobile style but responsive) -->
    <header class="bg-white sticky top-0 z-50 shadow-sm md:shadow-none">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <a href="index.php" class="text-gray-600 hover:bg-gray-100 p-2 rounded-full">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div class="flex-1 text-right md:text-left md:ml-4">
                <i class="fas fa-search text-gray-600 text-xl md:hidden"></i>
                 <!-- Search Bar Desktop -->
                <div class="hidden md:block max-w-xl">
                    <form action="index.php" method="GET" class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-search text-gray-500"></i>
                        </span>
                        <input type="text" name="q" placeholder="Search" class="w-full bg-gray-100 text-gray-700 border-none rounded-lg py-2 pl-10 pr-4 focus:ring-2 focus:ring-green-500 outline-none">
                    </form>
                </div>
            </div>
             <div class="ml-4">
                 <i class="fas fa-ellipsis-v text-gray-600 text-xl"></i>
             </div>
        </div>
    </header>

    <main class="container mx-auto max-w-4xl px-4 md:pt-6">

        <!-- App Header Info -->
        <div class="flex flex-col md:flex-row mb-6">
            <img src="<?php echo htmlspecialchars($app['icon_url']); ?>" alt="Icon" class="w-24 h-24 rounded-2xl shadow-md mr-6 mb-4 md:mb-0 self-start">

            <div class="flex-1">
                <h1 class="text-3xl font-medium text-gray-900 mb-1"><?php echo htmlspecialchars($app['title']); ?></h1>
                <div class="text-green-700 font-medium mb-2"><?php echo htmlspecialchars($app['developer']); ?></div>
                <div class="text-xs text-gray-500 mb-4">Contains ads · In-app purchases</div>

                <!-- Metrics -->
                <div class="flex items-center space-x-6 mb-6 text-sm text-gray-600">
                    <div class="flex flex-col items-center border-r pr-6">
                        <div class="font-bold flex items-center text-gray-800">
                            <?php echo $avgRating; ?> <i class="fas fa-star text-xs ml-1"></i>
                        </div>
                        <div class="text-xs text-gray-500"><?php echo $totalReviews; ?> reviews</div>
                    </div>
                    <div class="flex flex-col items-center border-r pr-6">
                        <div class="font-bold text-gray-800"><?php echo htmlspecialchars($app['file_size']); ?></div>
                        <div class="text-xs text-gray-500">Size</div>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="font-bold text-gray-800">1M+</div>
                        <div class="text-xs text-gray-500">Downloads</div>
                    </div>
                </div>

                <!-- Install Button -->
                <a href="<?php echo htmlspecialchars($app['download_link']); ?>" target="_blank" class="block w-full md:w-auto text-center bg-play-green hover:bg-green-700 text-white font-medium py-2 px-8 rounded-lg shadow transition">
                    Install
                </a>
            </div>
        </div>

        <!-- Screenshots -->
        <div class="mb-8 overflow-x-auto no-scrollbar flex space-x-4 py-2">
            <?php foreach ($screenshots as $ss): ?>
                <img src="<?php echo htmlspecialchars($ss['image_url']); ?>" class="h-64 md:h-80 rounded-lg shadow-sm flex-shrink-0" alt="Screenshot">
            <?php endforeach; ?>
        </div>

        <!-- About this app -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-bold text-gray-800">About this app</h2>
                <i class="fas fa-arrow-right text-gray-600"></i>
            </div>
            <div class="text-gray-600 text-sm leading-relaxed">
                <?php echo nl2br(htmlspecialchars($app['description'])); ?>
            </div>
             <!-- Badges -->
             <div class="flex space-x-2 mt-4 overflow-x-auto">
                 <span class="border rounded-full px-3 py-1 text-xs text-gray-600 whitespace-nowrap">#1 top free in <?php echo htmlspecialchars($app['category_name']); ?></span>
                 <span class="border rounded-full px-3 py-1 text-xs text-gray-600 whitespace-nowrap">Simulation</span>
             </div>
        </div>

        <!-- Ratings & Reviews -->
        <div class="mb-8">
             <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold text-gray-800">Ratings and reviews</h2>
                <i class="fas fa-arrow-right text-gray-600"></i>
            </div>

            <div class="flex items-center mb-6">
                 <div class="text-5xl font-bold text-gray-800 mr-4"><?php echo $avgRating; ?></div>
                 <div class="flex-1">
                     <!-- Simple visual bars for rating distribution could go here -->
                     <div class="flex items-center text-gray-500 text-sm">
                         <i class="fas fa-star text-play-green mr-1"></i>
                         <i class="fas fa-star text-play-green mr-1"></i>
                         <i class="fas fa-star text-play-green mr-1"></i>
                         <i class="fas fa-star text-play-green mr-1"></i>
                         <i class="fas fa-star text-gray-300"></i>
                     </div>
                     <div class="text-sm text-gray-500 mt-1"><?php echo $totalReviews; ?> ratings</div>
                 </div>
            </div>

            <!-- Write a review -->
            <?php if (isLoggedIn()): ?>
                <div class="mb-6 bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-medium mb-2">Write a review</h3>
                    <form method="POST">
                        <div class="mb-2">
                             <select name="rating" class="border rounded p-1 w-full bg-white">
                                 <option value="5">5 Stars - Excellent</option>
                                 <option value="4">4 Stars - Good</option>
                                 <option value="3">3 Stars - Average</option>
                                 <option value="2">2 Stars - Poor</option>
                                 <option value="1">1 Star - Terrible</option>
                             </select>
                        </div>
                        <textarea name="comment" rows="3" placeholder="Describe your experience (optional)" class="w-full border rounded p-2 mb-2"></textarea>
                        <button type="submit" class="text-play-green font-medium hover:underline">Post</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="mb-6">
                    <a href="login.php" class="text-play-green hover:underline">Sign in to write a review</a>
                </div>
            <?php endif; ?>

            <!-- Review List -->
            <div class="space-y-6">
                <?php foreach ($reviews as $review): ?>
                    <div class="flex flex-col">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 rounded-full bg-purple-500 text-white flex items-center justify-center font-bold mr-3 text-sm">
                                <?php echo strtoupper(substr($review['username'], 0, 1)); ?>
                            </div>
                            <span class="font-medium text-sm text-gray-800"><?php echo htmlspecialchars($review['username']); ?></span>
                            <div class="ml-auto text-xs text-gray-500">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                        </div>
                        <div class="flex items-center mb-2">
                             <div class="flex text-xs text-play-green mr-2">
                                 <?php for($i=0; $i<$review['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                                 <?php for($i=$review['rating']; $i<5; $i++) echo '<i class="far fa-star text-gray-300"></i>'; ?>
                             </div>
                             <span class="text-xs text-gray-500"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                        </div>
                        <div class="text-sm text-gray-600">
                            <?php echo htmlspecialchars($review['comment']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </main>

</body>
</html>
