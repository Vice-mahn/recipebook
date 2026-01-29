
<?php
session_start();
// Include helper functions
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

// If user is not logged in, redirect to login page
require_login();

// Get recipe ID from URL
$recipeId = $_GET['id'] ?? null;

if (!$recipeId) {
    set_flash_message('error', 'Recipe not found');
    redirect('index.php');
    exit;
}


try {
    // Fetch recipe details
    $stmt = $pdo->prepare("
        SELECT * FROM recipes 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$recipeId, $_SESSION['user_id']]);
    $recipe = $stmt->fetch();

    if (!$recipe) {
        set_flash_message('error', 'Recipe not found');
        redirect('index.php');
        exit;
    }

} catch (PDOException $e) {
    error_log("Error fetching recipe: " . $e->getMessage());
    set_flash_message('error', 'Failed to load recipe');
    redirect('index.php');
    exit;
}


// Set page title, Include header and side navigation
$title = $recipe['name'] . " - Recipe Book";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/side-nav.php';

?>

<!-- Main Content -->
<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Top Bar -->
    <header class="h-16 bg-white border-b flex items-center justify-between px-4 md:px-6 flex-shrink-0">
        <div class="flex items-center gap-4">
            
            <a href="all-recipes.php" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                <i class="fas fa-arrow-left"></i>
                <span class="hidden sm:inline">Back to Recipes</span>
            </a>
        </div>

        <div class="flex items-center gap-2">
            <!-- Edit Button -->
            <a href="edit.php?id=<?= $recipe['id'] ?>" 
               class="hidden sm:flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-colors font-medium">
                <i class="fas fa-edit"></i>
                <span>Edit</span>
            </a>

            <!-- Delete Button -->
            <button onclick="confirmDelete(<?= $recipe['id'] ?>)" 
                    class="hidden sm:flex items-center gap-2 px-4 py-2 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-colors font-medium">
                <i class="fas fa-trash"></i>
                <span>Delete</span>
            </button>

        </div>
    </header>

    <!-- Scrollable Content -->
    <section class="flex-1 overflow-y-auto bg-gray-50">
        <div class="max-w-5xl mx-auto p-4 md:p-6 space-y-6">

            <!-- Recipe Header -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <!-- Recipe Image/Hero -->
                <div class="relative h-64 md:h-80 bg-gradient-to-br from-primary/20 to-secondary/20">
                    <!-- If image exists, show it -->
                    <?php if (!empty($recipe['photo_filename'])): ?>
                        <img src="<?= esc($recipe['photo_filename']) ?>" alt="<?= esc($recipe['name']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-utensils text-8xl text-gray-300 opacity-50"></i>
                        </div>
                    <?php endif; ?>

                    <!-- Overlay badges -->
                    <div class="absolute top-4 left-4">
                        <span class="px-4 py-2 bg-white/90 backdrop-blur-sm rounded-full text-sm font-semibold text-gray-700 shadow-lg">
                            <?= esc($recipe['category']) ?>
                        </span>
                    </div>

                    <div class="absolute top-4 right-4">
                        <span class="px-4 py-2 rounded-full text-sm font-semibold shadow-lg
                            <?php 
                                if ($recipe['difficulty'] === 'Easy') echo 'bg-green-100 text-green-700';
                                elseif ($recipe['difficulty'] === 'Medium') echo 'bg-yellow-100 text-yellow-700';
                                else echo 'bg-red-100 text-red-700';
                            ?>">
                            <?= esc($recipe['difficulty']) ?>
                        </span>
                    </div>
                </div>

                <!-- Recipe Info -->
                <div class="p-6 md:p-8">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                                <?= esc($recipe['name']) ?>
                            </h1>
                            
                            <!-- Rating -->
                            <?php if ($recipe['rating']): ?>
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="flex items-center gap-1">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star text-xl <?= $i <= $recipe['rating'] ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="text-lg font-semibold text-gray-700"><?= $recipe['rating'] ?>/5</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Favorite Badge -->
                        <?php if ($recipe['is_favorite']): ?>
                            <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-xl">
                                <i class="fas fa-heart"></i>
                                <span class="font-medium">Favorite</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Meta Info Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-6 bg-gray-50 rounded-xl">
                        <?php if ($recipe['prep_time']): ?>
                            <div class="text-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-clock text-blue-600 text-xl"></i>
                                </div>
                                <p class="text-xs text-gray-500 mb-1">Prep Time</p>
                                <p class="text-lg font-bold text-gray-900"><?= $recipe['prep_time'] ?>m</p>
                            </div>
                        <?php endif; ?>

                        <?php if ($recipe['cook_time']): ?>
                            <div class="text-center">
                                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-fire text-orange-600 text-xl"></i>
                                </div>
                                <p class="text-xs text-gray-500 mb-1">Cook Time</p>
                                <p class="text-lg font-bold text-gray-900"><?= $recipe['cook_time'] ?>m</p>
                            </div>
                        <?php endif; ?>

                        <?php if ($recipe['prep_time'] && $recipe['cook_time']): ?>
                            <div class="text-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-hourglass text-purple-600 text-xl"></i>
                                </div>
                                <p class="text-xs text-gray-500 mb-1">Total Time</p>
                                <p class="text-lg font-bold text-gray-900"><?= $recipe['prep_time'] + $recipe['cook_time'] ?>m</p>
                            </div>
                        <?php endif; ?>

                        <?php if ($recipe['servings']): ?>
                            <div class="text-center">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-users text-green-600 text-xl"></i>
                                </div>
                                <p class="text-xs text-gray-500 mb-1">Servings</p>
                                <p class="text-lg font-bold text-gray-900"><?= $recipe['servings'] ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Recipe Dates -->
                    <div class="mt-6 pt-6 border-t flex flex-wrap gap-4 text-sm text-gray-500">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-plus text-primary"></i>
                            <span>Created <?= timeAgo($recipe['created_at']) ?></span>
                        </div>
                        <?php if ($recipe['updated_at'] !== $recipe['created_at']): ?>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-edit text-blue-500"></i>
                                <span>Updated <?= timeAgo($recipe['updated_at']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Ingredients -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b bg-gradient-to-r from-orange-50 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-list text-orange-600"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Ingredients</h2>
                                <p class="text-xs text-gray-500">Everything you need</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <?php if (!empty($recipe['ingredients'])): ?>
                            <ul class="space-y-3">
                                <?php foreach (explode("\n", $recipe['ingredients']) as $ingredient): ?>
                                    <?php if (trim($ingredient)): ?>
                                        <li class="flex items-start gap-3 group">
                                            <div class="w-6 h-6 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5 group-hover:bg-orange-200 transition-colors">
                                                <i class="fas fa-check text-orange-600 text-xs"></i>
                                            </div>
                                            <span class="text-gray-700 leading-relaxed"><?= esc($ingredient) ?></span>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-gray-500 text-center py-8">No ingredients listed</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b bg-gradient-to-r from-blue-50 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-tasks text-blue-600"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Instructions</h2>
                                <p class="text-xs text-gray-500">Step-by-step guide</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <?php if (!empty($recipe['instructions'])): ?>
                            <ol class="space-y-4">
                                <?php 
                                $step = 1;
                                foreach (explode("\n", $recipe['instructions']) as $instruction): 
                                    if (trim($instruction)):
                                ?>
                                    <li class="flex gap-4 group">
                                        <div class="w-8 h-8 bg-gradient-to-br from-primary to-secondary text-white rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm shadow-md group-hover:scale-110 transition-transform">
                                            <?= $step++ ?>
                                        </div>
                                        <p class="text-gray-700 leading-relaxed pt-0.5"><?= esc($instruction) ?></p>
                                    </li>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </ol>
                        <?php else: ?>
                            <p class="text-gray-500 text-center py-8">No instructions provided</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Action Buttons (Mobile) -->
            <div class="sm:hidden grid grid-cols-2 gap-3">
                <a href="edit.php?id=<?= $recipe['id'] ?>" 
                   class="flex items-center justify-center gap-2 px-4 py-3 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-colors font-medium">
                    <i class="fas fa-edit"></i>
                    <span>Edit Recipe</span>
                </a>
                <button onclick="confirmDelete(<?= $recipe['id'] ?>)" 
                        class="flex items-center justify-center gap-2 px-4 py-3 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-colors font-medium">
                    <i class="fas fa-trash"></i>
                    <span>Delete</span>
                </button>
            </div>

            <!-- Additional Info Card -->
            <div class="bg-gradient-to-br from-primary to-secondary text-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-2">Love this recipe?</h3>
                        <p class="text-white/90 text-sm mb-4">Share it with friends or save it to your favorites!</p>
                        <div class="flex gap-3">
                            <button onclick="shareRecipe()" class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-xl hover:bg-white/30 transition-colors font-medium">
                                <i class="fas fa-share-alt mr-2"></i>Share
                            </button>
                            <button onclick="printRecipe()" class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-xl hover:bg-white/30 transition-colors font-medium">
                                <i class="fas fa-print mr-2"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="text-5xl opacity-20 hidden sm:block">
                        👨‍🍳
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>
</div>

<!-- Overlay for mobile -->
<div id="overlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform transition-all" onclick="event.stopPropagation()">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trash text-red-600 text-2xl"></i>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 mb-2">Delete Recipe?</h3>
            <p class="text-gray-600 mb-6">
                Are you sure you want to delete "<strong><?= esc($recipe['name']) ?></strong>"? This action cannot be undone.
            </p>

            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                    Cancel
                </button>
                <form method="POST" action="delete.php" class="flex-1">
                    <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                    <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

// Delete Modal
function confirmDelete(recipeId) {
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('deleteModal').addEventListener('click', closeDeleteModal);

// Share Recipe
function shareRecipe() {
    if (navigator.share) {
        navigator.share({
            title: '<?= addslashes($recipe['name']) ?>',
            text: 'Check out this amazing recipe!',
            url: window.location.href
        }).catch(err => console.log('Error sharing:', err));
    } else {
        // Fallback: Copy to clipboard
        navigator.clipboard.writeText(window.location.href);
        alert('Recipe link copied to clipboard!');
    }
}

// Print Recipe
function printRecipe() {
    window.print();
}
</script>

<?php
// Include footer   
require_once __DIR__ . '/../includes/footer.php';
?>

