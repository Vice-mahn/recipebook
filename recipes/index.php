<?php
session_start();
// Include helper functions
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

// If user is not logged in, redirect to login page
require_login();

// Fetch user id from session
$userId = $_SESSION['user_id'];

try {
    // Total Recipes
    $totalRecipesStmt = $pdo->prepare("SELECT COUNT(*) FROM recipes WHERE user_id = ?");
    $totalRecipesStmt->execute([$userId]);
    $totalRecipes = $totalRecipesStmt->fetchColumn();

    // Number Of Favorites 
    $totalFavoriteStmt = $pdo->prepare("
        SELECT COUNT(*) FROM recipes 
        WHERE user_id = ? AND is_favorite = 1;
    ");
    $totalFavoriteStmt->execute([$userId]);
    $totalFavorites = $totalFavoriteStmt->fetchColumn();

    // Avg Rating 
    $avgRatingStmt = $pdo->prepare("
        SELECT AVG(rating) FROM recipes 
        WHERE user_id = ? AND rating IS NOT NULL;
    ");
    $avgRatingStmt->execute([$userId]);
    $avgRating = round($avgRatingStmt->fetchColumn() ?? 0.0, 1);

    // Total Categories
    $totalCategoriesStmt = $pdo->prepare("
        SELECT COUNT(DISTINCT category) FROM recipes WHERE user_id = ?
    ");
    $totalCategoriesStmt->execute([$userId]);
    $totalCategories = $totalCategoriesStmt->fetchColumn();

    // Fetch recent recipes (limit 6)
    $recentRecipesStmt = $pdo->prepare("
        SELECT id, name, category, difficulty, rating, updated_at
        FROM recipes WHERE user_id = ?  
        ORDER BY updated_at DESC
        LIMIT 6
    ");
    $recentRecipesStmt->execute([$userId]);
    $recentRecipes = $recentRecipesStmt->fetchAll();

    // Fetch favorite recipes (limit 6)
    $favoriteRecipesStmt = $pdo->prepare("  
        SELECT id, name, rating
        FROM recipes 
        WHERE user_id = ? AND is_favorite = 1
        ORDER BY rating DESC
        LIMIT 6
    ");
    $favoriteRecipesStmt->execute([$userId]);
    $favoriteRecipes = $favoriteRecipesStmt->fetchAll();

    // Get category breakdown
    $categoryStatsStmt = $pdo->prepare("
        SELECT category, COUNT(*) as count
        FROM recipes 
        WHERE user_id = ?
        GROUP BY category
        ORDER BY count DESC
        LIMIT 6
    ");
    $categoryStatsStmt->execute([$userId]);
    $categoryStats = $categoryStatsStmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching recipes: " . $e->getMessage());
    set_flash_message('error', 'Failed to load Dashboard');
    // Set default values on error
    $totalRecipes = 0;
    $totalFavorites = 0;
    $avgRating = 0.0;
    $totalCategories = 0;
    $recentRecipes = [];
    $favoriteRecipes = [];
    $categoryStats = [];
}

// Set page title, Include header and side navigation
$title = 'Dashboard - Recipe Book';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/side-nav.php';

?>

<!-- Main Content -->
<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Top Bar -->
    <header class="h-16 bg-white border-b flex items-center justify-between px-4 md:px-6 flex-shrink-0 sticky top-0 z-30">
        <div class="flex items-center gap-4">
            <button class="lg:hidden text-gray-700 hover:text-gray-900 text-xl" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <div>
                <h1 class="text-lg md:text-xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-xs text-gray-500 hidden sm:block">Welcome back, <?= esc($username) ?>! 👋</p>
            </div>
        </div>

        <div class="flex items-center gap-3 md:gap-4">
            <!-- Quick Add Button (Mobile) -->
            <a href="add.php" class="sm:hidden w-9 h-9 bg-gradient-to-r from-primary to-secondary text-white rounded-xl flex items-center justify-center hover:shadow-lg transition-all">
                <i class="fas fa-plus"></i>
            </a>


            <!-- User Avatar -->
            <div class="w-9 h-9 bg-gradient-to-br from-primary to-secondary text-white rounded-full flex items-center justify-center font-semibold text-sm cursor-pointer ring-2 ring-primary/20 hover:ring-primary/40 transition-all">
                <?= strtoupper(substr($username, 0, 2)) ?>
            </div>

        </div>
    </header>

    <!-- Scrollable Content -->
    <section class="flex-1 overflow-y-auto bg-gray-50">
        <div class="max-w-7xl mx-auto p-4 md:p-6 space-y-6">

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-primary via-primary to-secondary text-white rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>

                <div class="relative z-10">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h2 class="text-2xl md:text-3xl font-bold mb-2">
                                Welcome back, <?= esc($username) ?>! 👨‍🍳
                            </h2>
                            <p class="text-white/90 text-sm md:text-base mb-6">
                                <?php if ($totalRecipes > 0): ?>
                                    You have <strong><?= $totalRecipes ?></strong> delicious recipes in your collection. Keep cooking! 🔥
                                <?php else: ?>
                                    Ready to start your culinary journey? Add your first recipe today! 🌟
                                <?php endif; ?>
                            </p>
                            <a href="add.php" class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-xl font-semibold hover:shadow-lg hover:scale-105 transition-all">
                                <i class="fas fa-plus"></i>
                                <span>Add New Recipe</span>
                            </a>
                        </div>
                        <div class="hidden lg:block">
                            <div class="text-6xl opacity-20">🍳</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">

                <!-- Total Recipes -->
                <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-md transition-all group border border-gray-100">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-book text-blue-600 text-xl"></i>
                        </div>
                        <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Total</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Total Recipes</p>
                    <h2 class="text-3xl font-bold text-gray-900"><?= $totalRecipes ?></h2>
                    <p class="text-xs text-gray-500 mt-2">
                        <?php if ($totalRecipes > 0): ?>
                            <i class="fas fa-arrow-up text-green-500"></i> Keep adding more!
                        <?php else: ?>
                            Start your collection
                        <?php endif; ?>
                    </p>
                </div>

                <!-- Favorites -->
                <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-md transition-all group border border-gray-100">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-heart text-red-600 text-xl"></i>
                        </div>
                        <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded-full">Loved</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Favorites</p>
                    <h2 class="text-3xl font-bold text-gray-900"><?= $totalFavorites ?></h2>
                    <p class="text-xs text-gray-500 mt-2">
                        <?= $totalRecipes > 0 ? round(($totalFavorites / $totalRecipes) * 100) : 0 ?>% of collection
                    </p>
                </div>

                <!-- Average Rating -->
                <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-md transition-all group border border-gray-100">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-star text-yellow-600 text-xl"></i>
                        </div>
                        <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">Quality</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Avg Rating</p>
                    <h2 class="text-3xl font-bold text-gray-900"><?= $avgRating ?></h2>
                    <div class="flex items-center gap-1 mt-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star text-xs <?= $i <= $avgRating ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm hover:shadow-md transition-all group border border-gray-100">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-folder text-purple-600 text-xl"></i>
                        </div>
                        <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-full">Types</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Categories</p>
                    <h2 class="text-3xl font-bold text-gray-900"><?= $totalCategories ?></h2>
                    <p class="text-xs text-gray-500 mt-2">Different meal types</p>
                </div>

            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Recent Recipes -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b bg-gradient-to-r from-gray-50 to-white">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-clock text-primary"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">Recent Recipes</h3>
                                    <p class="text-xs text-gray-500">Latest additions to your collection</p>
                                </div>
                            </div>
                            <a href="all-recipes.php" class="text-sm font-medium text-primary hover:underline flex items-center gap-1">
                                View all <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="p-5">
                        <?php if (count($recentRecipes) > 0): ?>
                            <ul class="space-y-2">
                                <?php foreach ($recentRecipes as $recipe): ?>
                                    <li class="group">
                                        <a href="view.php?id=<?= $recipe['id'] ?>"
                                            class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-all">
                                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                                <div class="w-10 h-10 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <i class="fas fa-utensils text-primary text-sm"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="font-medium text-gray-900 group-hover:text-primary transition-colors truncate">
                                                        <?= esc($recipe['name']) ?>
                                                    </p>
                                                    <div class="flex items-center gap-2 mt-1">
                                                        <span class="text-xs px-2 py-0.5 bg-gray-100 rounded-full text-gray-600">
                                                            <?= esc($recipe['category']) ?>
                                                        </span>
                                                        <?php if ($recipe['rating']): ?>
                                                            <div class="flex items-center gap-1">
                                                                <i class="fas fa-star text-yellow-400 text-xs"></i>
                                                                <span class="text-xs text-gray-600"><?= $recipe['rating'] ?></span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="text-xs text-gray-500 ml-2 flex-shrink-0">
                                                <?= timeAgo($recipe['updated_at']) ?>
                                            </span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-utensils text-gray-400 text-2xl"></i>
                                </div>
                                <p class="text-gray-500 mb-4">No recipes yet</p>
                                <a href="add.php" class="inline-flex items-center gap-2 text-sm text-primary hover:underline font-medium">
                                    <i class="fas fa-plus"></i>Add your first recipe
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="">

                    <!-- Favorites -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-5 border-b bg-gradient-to-r from-red-50 to-white">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-heart text-red-500"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">Favorites</h3>
                                    <p class="text-xs text-gray-500">Your top-rated recipes</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-5">
                            <?php if (count($favoriteRecipes) > 0): ?>
                                <ul class="space-y-3">
                                    <?php foreach ($favoriteRecipes as $favorite): ?>
                                        <li>
                                            <a href="view.php?id=<?= $favorite['id'] ?>"
                                                class="flex items-start gap-3 p-2 rounded-lg hover:bg-red-50 transition-colors group">
                                                <i class="fas fa-heart text-red-500 mt-1 group-hover:scale-110 transition-transform"></i>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 group-hover:text-red-600 transition-colors truncate">
                                                        <?= esc($favorite['name']) ?>
                                                    </p>
                                                    <?php if ($favorite['rating']): ?>
                                                        <div class="flex items-center gap-1 mt-1">
                                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                <i class="fas fa-star text-xs <?= $i <= $favorite['rating'] ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                                                            <?php endfor; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <div class="text-center py-8">
                                    <i class="fas fa-heart text-gray-300 text-3xl mb-3"></i>
                                    <p class="text-sm text-gray-500">No favorites yet</p>
                                    <p class="text-xs text-gray-400 mt-1">Mark recipes with ❤️ to see them here</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Category Breakdown -->
                    <?php if (count($categoryStats) > 0): ?>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-5 border-b bg-gradient-to-r from-purple-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-chart-pie text-purple-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Categories</h3>
                                        <p class="text-xs text-gray-500">Recipe distribution</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-5">
                                <div class="space-y-3">
                                    <?php foreach ($categoryStats as $stat): ?>
                                        <div>
                                            <div class="flex items-center justify-between mb-1.5">
                                                <span class="text-sm font-medium text-gray-700"><?= esc($stat['category']) ?></span>
                                                <span class="text-sm font-semibold text-gray-900"><?= $stat['count'] ?></span>
                                            </div>
                                            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-gradient-to-r from-primary to-secondary rounded-full transition-all"
                                                    style="width: <?= ($stat['count'] / $totalRecipes) * 100 ?>%"></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Quick Actions -->
                    <div class="bg-gradient-to-br from-primary to-secondary text-white rounded-2xl p-6 shadow-lg">
                        <h3 class="font-bold text-lg mb-2">Quick Actions</h3>
                        <p class="text-white/80 text-sm mb-4">Manage your recipes</p>
                        <div class="space-y-2">
                            <a href="add.php" class="flex items-center gap-3 p-3 bg-white/20 rounded-xl hover:bg-white/30 transition-colors backdrop-blur-sm">
                                <i class="fas fa-plus"></i>
                                <span class="font-medium">Add Recipe</span>
                            </a>
                            <a href="all-recipes.php" class="flex items-center gap-3 p-3 bg-white/20 rounded-xl hover:bg-white/30 transition-colors backdrop-blur-sm">
                                <i class="fas fa-list"></i>
                                <span class="font-medium">Browse All</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>
</main>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isMenuButton = event.target.closest('[onclick="toggleSidebar()"]');

        if (!isClickInsideSidebar && !isMenuButton && !sidebar.classList.contains('-translate-x-full')) {
            if (window.innerWidth < 1024) {
                toggleSidebar();
            }
        }
    });
</script>

</body>

</html>