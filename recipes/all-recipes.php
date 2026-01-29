<?php
session_start();
// Include helper functions
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

// If user is not logged in, redirect to login page
if (!is_logged_in()) {
  redirect('../auth/login.php');
}

// Get sorting and filtering parameters
$sort = $_GET['sort'] ?? 'newest';
$filter = $_GET['filter'] ?? '';

// Build SQL query based on filters
$sql = "SELECT * FROM recipes WHERE user_id = ?";

// Apply category and difficulty filters
switch ($filter) {
  case 'breakfast':
  case 'lunch':
  case 'dinner':
  case 'dessert':
  case 'snacks':
  case 'drinks':
    $sql .= " AND category = '" . ucfirst($filter) . "'";
    break;
  case 'easy':
  case 'medium':
  case 'hard':
    $sql .= " AND difficulty = '" . ucfirst($filter) . "'";
    break;
  default:
    // No filter applied
    break;
}

// Apply sorting
switch ($sort) {
  case 'newest':
    $sql .= " ORDER BY created_at DESC";
    break;
  case 'oldest':
    $sql .= " ORDER BY created_at ASC";
    break;
  case 'highest_rated':
    $sql .= " ORDER BY rating DESC";
    break;
  case 'a_z':
    $sql .= " ORDER BY name ASC";
    break;
  case 'z_a':
    $sql .= " ORDER BY name DESC";
    break;
  case 'quickest':
    $sql .= " ORDER BY (prep_time + cook_time) ASC";
    break;
  default:
    $sql .= " ORDER BY created_at DESC";
    break;
}

try {
  // Fetch recipes for the logged-in user applying filters and sorting
  $userId = $_SESSION['user_id'];
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$userId]);
  $recipes = $stmt->fetchAll();
} catch (PDOException $e) {
  // Handle database errors
  echo ("Error adding recipe: " . $e->getMessage());
  $recipes = [];
}


try {
  // Fetch all recipes for the logged-in user
  $userId = $_SESSION['user_id'];
  $stmt = $pdo->prepare("SELECT * FROM recipes WHERE user_id = ?");
  $stmt->execute([$userId]);
  $all_recipes = $stmt->fetchAll();
} catch (PDOException $e) {
  // Handle database errors
  echo ("Error adding recipe: " . $e->getMessage());
  $all_recipes = [];
}
$total_recipes = count($all_recipes);


// Include helper functions
// Set page title, include header and side navigation
$title = "All Recipes - Recipe Book";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/side-nav.php';
?>

<!-- Main Content -->
<main class="flex-1 flex flex-col overflow-hidden">

  <!-- Top Bar -->
  <div class="bg-white border-b px-4 md:px-6 py-4">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <button class="lg:hidden text-gray-700" onclick="toggleSidebar()">
          <i class="fas fa-bars text-xl"></i>
        </button>
        <div>
          <h1 class="text-xl md:text-2xl font-bold text-gray-900">All Recipes</h1>
          <p class="text-sm text-gray-600 mt-0.5">
            <span class="font-semibold text-primary"><?= $total_recipes; ?></span> recipes in your collection
          </p>
        </div>
      </div>

      <!-- Add Recipe Button -->
      <a href="add.php" class="hidden sm:flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-primary to-secondary text-white rounded-xl font-medium hover:shadow-lg hover:scale-105 transition-all">
        <i class="fas fa-plus"></i>
        <span>Add Recipe</span>
      </a>

      <!-- Mobile Add Button -->
      <a href="add.php" class="sm:hidden w-10 h-10 bg-gradient-to-r from-primary to-secondary text-white rounded-xl flex items-center justify-center hover:shadow-lg transition-all">
        <i class="fas fa-plus"></i>
      </a>
    </div>
  </div>

  <!-- Scrollable Content -->
  <div class="flex-1 overflow-y-auto bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-6 space-y-6">

      <!-- Filters & Search Bar -->
      <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">

          <!-- Search -->
          <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-gray-700 mb-2">Search Recipes</label>
            <div class="relative">
              <input
                type="text"
                placeholder="Search by name or ingredients..."
                class="w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
              <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            </div>
          </div>

          <!-- Category Filter -->
          <div>
            <label for="category-filter" class="block text-xs font-semibold text-gray-700 mb-2">Category</label>
            <div class="relative">
              <select id="category-filter" onchange="window.location.href='?filter='+this.value+'&sort=<?= esc($sort) ?>'" class="w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none text-sm">
                <option value="">All Categories</option>
                <option value="breakfast" <?= $filter === 'breakfast' ? 'selected' : '' ?>>🍳 Breakfast</option>
                <option value="lunch" <?= $filter === 'lunch' ? 'selected' : '' ?>>🍱 Lunch</option>
                <option value="dinner" <?= $filter === 'dinner' ? 'selected' : '' ?>>🍽️ Dinner</option>
                <option value="dessert" <?= $filter === 'dessert' ? 'selected' : '' ?>>🍰 Dessert</option>
                <option value="snacks" <?= $filter === 'snacks' ? 'selected' : '' ?>>🍿 Snacks</option>
                <option value="drinks" <?= $filter === 'drinks' ? 'selected' : '' ?>>🥤 Drinks</option>
              </select>
              <i class="fas fa-filter absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
              <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
            </div>
          </div>

          <!-- Difficulty Filter -->
          <div>
            <label for="difficulty-filter" class="block text-xs font-semibold text-gray-700 mb-2">Difficulty</label>
            <div class="relative">
              <select id="difficulty-filter" onchange="window.location.href='?filter='+this.value+'&sort=<?= esc($sort) ?>'" class="w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none text-sm">
                <option value="">All Levels</option>
                <option value="easy" <?= $filter === 'easy' ? 'selected' : '' ?>>🟢 Easy</option>
                <option value="medium" <?= $filter === 'medium' ? 'selected' : '' ?>>🟡 Medium</option>
                <option value="hard" <?= $filter === 'hard' ? 'selected' : '' ?>>🔴 Hard</option>
              </select>
              <i class="fas fa-signal absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
              <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
            </div>
          </div>

          <!-- Sort By -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-2">Sort By</label>
            <div class="relative">
              <select onchange="window.location.href='?filter=<?= esc($filter) ?>&sort=' + this.value" class="w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none text-sm">
                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                <option value="highest_rated" <?= $sort === 'highest_rated' ? 'selected' : '' ?>>Highest Rated</option>
                <option value="a_z" <?= $sort === 'a_z' ? 'selected' : '' ?>>A-Z</option>
                <option value="z_a" <?= $sort === 'z_a' ? 'selected' : '' ?>>Z-A</option>
                <option value="quickest" <?= $sort === 'quickest' ? 'selected' : '' ?>>Quickest</option>
              </select>
              <i class="fas fa-sort absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
              <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
            </div>
          </div>

        </div>

        <!-- Quick Filters -->
        <div class="mt-4 flex flex-wrap gap-2">
          <button class="px-4 py-2 bg-primary/10 text-primary rounded-lg text-sm font-medium hover:bg-primary/20 transition-colors">
            <i class="fas fa-th-large mr-1.5"></i>All Recipes
          </button>
          <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
            <i class="fas fa-heart text-red-500 mr-1.5"></i>Favorites Only
          </button>
        </div>
      </section>

      <!-- View Toggle -->
      <div class="flex items-center justify-start">
        <p class="text-sm text-gray-600">
          Showing <span class="font-semibold"><?= count($recipes); ?></span> recipe(s)
        </p>

      </div>

      <!-- Recipes Grid -->
      <?php if (count($recipes) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

          <?php foreach ($recipes as $recipe): ?>
            <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">

              <!-- Recipe Image -->
              <div class="relative h-48 bg-gradient-to-br from-primary/20 to-secondary/20 overflow-hidden">
                <!-- If image exists, show it, else show gradient placeholder -->
                <?php if (!empty($recipe['photo_filename'])): ?>
                  <img src="<?= esc($recipe['photo_filename']) ?>" alt="<?= esc($recipe['name']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="absolute inset-0 flex items-center justify-center">
                    <i class="fas fa-utensils text-8xl text-gray-300 opacity-50"></i>
                  </div>
                <?php endif; ?>

                <!-- Favorite Badge -->
                <button class="absolute top-3 right-3 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:scale-110 transition-transform shadow-lg">
                  <i class="fas fa-heart <?= $recipe['is_favorite'] ? 'text-red-500' : 'text-gray-400'; ?> text-lg"></i>
                </button>

                <!-- Category Badge -->
                <div class="absolute top-3 left-3">
                  <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm rounded-full text-xs font-semibold text-gray-700 shadow-lg">
                    <?= $recipe['category']; ?>
                  </span>
                </div>
              </div>

              <!-- Recipe Content -->
              <div class="p-5">

                <!-- Recipe Name -->
                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-primary transition-colors">
                  <?= esc($recipe['name']); ?>
                </h3>

                <!-- Badges Row -->
                <div class="flex items-center gap-2 mb-3">
                  <!-- Difficulty -->
                  <span class="px-2.5 py-1 rounded-lg text-xs font-semibold
                    <?php
                    if ($recipe['difficulty'] === 'Easy') echo 'bg-green-100 text-green-700';
                    elseif ($recipe['difficulty'] === 'Medium') echo 'bg-yellow-100 text-yellow-700';
                    else echo 'bg-red-100 text-red-700';
                    ?>">
                    <?= $recipe['difficulty']; ?>
                  </span>

                  <!-- Rating -->
                  <div class="flex items-center gap-1">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <i class="fas fa-star text-xs <?= $i <= $recipe['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?>"></i>
                    <?php endfor; ?>
                    <span class="text-xs text-gray-600 ml-1">(<?= $recipe['rating']; ?>)</span>
                  </div>
                </div>

                <!-- Recipe Meta -->
                <div class="flex items-center gap-4 text-sm text-gray-600 mb-4 pb-4 border-b border-gray-100">
                  <div class="flex items-center gap-1.5">
                    <i class="fas fa-clock text-primary"></i>
                    <span><?= $recipe['prep_time'] + $recipe['cook_time']; ?>m</span>
                  </div>
                  <div class="flex items-center gap-1.5">
                    <i class="fas fa-fire text-orange-500"></i>
                    <span><?= $recipe['cook_time']; ?>m</span>
                  </div>
                  <div class="flex items-center gap-1.5">
                    <i class="fas fa-users text-blue-500"></i>
                    <span><?= $recipe['servings']; ?></span>
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-3 gap-2">
                  <a href="view.php?id=<?= $recipe['id']; ?>"
                    class="col-span-3 sm:col-span-1 px-4 py-2.5 bg-primary text-white rounded-xl text-sm font-medium hover:bg-primary/90 transition-colors text-center flex items-center justify-center gap-2">
                    <i class="fas fa-eye"></i>
                    <span class="hidden sm:inline">View</span>
                  </a>

                  <a href="edit.php?id=<?= $recipe['id']; ?>"
                    class="col-span-3 sm:col-span-1 px-4 py-2.5 bg-blue-100 text-blue-700 rounded-xl text-sm font-medium hover:bg-blue-200 transition-colors text-center flex items-center justify-center gap-2">
                    <i class="fas fa-edit"></i>
                    <span class="hidden sm:inline">Edit</span>
                  </a>

                  <button onclick="confirmDelete(<?= $recipe['id'] ?>)"
                    class="col-span-3 sm:col-span-1 px-4 py-2.5 bg-red-100 text-red-700 rounded-xl text-sm font-medium hover:bg-red-200 transition-colors text-center flex items-center justify-center gap-2">
                    <i class="fas fa-trash"></i>
                    <span class="hidden sm:inline">Delete</span>
                  </button>
                </div>

              </div>
            </article>
          <?php endforeach; ?>

        </div>


      <?php else: ?>

        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
          <div class="max-w-md mx-auto">
            <div class="w-24 h-24 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-utensils text-4xl text-gray-400"></i>
            </div>

            <h3 class="text-2xl font-bold text-gray-900 mb-3">No Recipes Yet</h3>

            <?php if ($total_recipes == 0): ?>
              <a href="add.php" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-primary to-secondary text-white rounded-xl font-semibold hover:shadow-lg hover:scale-105 transition-all">
                <i class="fas fa-plus"></i>
                <span>Add Your First Recipe</span>
              </a>
            <?php endif ?>

          </div>
        </div>

      <?php endif; ?>

    </div>
  </div>
</main>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform transition-all" onclick="event.stopPropagation()">
    <div class="text-center">
      <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-trash text-red-600 text-2xl"></i>
      </div>
      
      <h3 class="text-xl font-bold text-gray-900 mb-2">Delete Recipe?</h3>
      <p class="text-gray-600 mb-6">
        Are you sure you want to delete this recipe? This action cannot be undone.
      </p>

      <div class="flex gap-3">
        <button onclick="closeDeleteModal()" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-colors">
          Cancel
        </button>
        
        <!-- Form to submit deletion -->
        <form method="POST" action="delete.php" class="flex-1" id="deleteForm">
          <input type="hidden" name="id" id="deleteRecipeId" value="<?= $recipe['id'] ?>">
          <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-colors">
            Delete
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
let recipeToDelete = null;

function confirmDelete(recipeId) {
  recipeToDelete = recipeId;
  
  
  // Show modal
  document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
  document.getElementById('deleteModal').classList.add('hidden');
  recipeToDelete = null;
}


  // Close modal when clicking outside
  document.getElementById('deleteModal').addEventListener('click', closeDeleteModal);
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>