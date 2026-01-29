<?php
session_start();
// Include helper functions
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';


// If user is not logged in, redirect to login page
require_login();

// Get recipe ID from URL
$recipeId = $_GET['id'] ?? null;

if (!$recipeId || !is_numeric($recipeId)) {
    // No recipe ID provided, redirect to dashboard with error
    set_flash_message('error', 'Invalid recipe ID');
    redirect('index.php');
}

// Define upload directory
define('UPLOAD_DIR', __DIR__ . '/../uploads/recipes/');
define('UPLOAD_URL', '/uploads/recipes/');


// FETCH RECIPE FROM DATABASE
try {
    //fetch recipe and verify ownership
    $stmt = $pdo->prepare("
        SELECT * FROM recipes 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$recipeId, $_SESSION['user_id']]);
    $recipe = $stmt->fetch();

    // If recipe not found or does not belong to user
    if (!$recipe) {
        set_flash_message('error', 'Recipe not found or access denied');
        redirect('index.php');
    }
} catch (PDOException $e) {
    // Database error
    set_flash_message('error', 'Database error: ' . $e->getMessage());
    redirect('index.php');
}


// Initialize form data with existing recipe values
$form_data = [
    "name" => $recipe['name'],
    "category" => $recipe['category'],
    "difficulty" => $recipe['difficulty'],
    "prep_time" => $recipe['prep_time'],
    "cook_time" => $recipe['cook_time'],
    "servings" => $recipe['servings'],
    "ingredients" => $recipe['ingredients'],
    "instructions" => $recipe['instructions'],
    "rating" => $recipe['rating'],
    "photo_filename" => $recipe['photo_filename']
];


// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === 'POST') {

    // Sanitize inputs
    $name = sanitize_input($_POST['name'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $difficulty = sanitize_input($_POST['difficulty'] ?? '');
    $prep_time = (int)$_POST['prep_time'] ?? 0;
    $cook_time = (int)$_POST['cook_time'] ?? 0;
    $servings = (int)$_POST['servings'] ?? 0;
    $ingredients = sanitize_input($_POST['ingredients'] ?? '');
    $instructions = sanitize_input($_POST['instructions'] ?? '');
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : null;
    $is_favorite = isset($_POST['favorite']) ? 1 : 0;
    $photo_filename = null;

    // Preserve form data, for repopulating form in case of errors
    $form_data = [
        'name' => $name,
        'category' => $category,
        'difficulty' => $difficulty,
        'prep_time' => $prep_time,
        'cook_time' => $cook_time,
        'servings' => $servings,
        'ingredients' => $ingredients,
        'instructions' => $instructions,
    ];


    // VALIDATION

    // validate name
    if (empty($name)) {
        $errors['name'] = "Recipe name is required.";
    } else if (strlen($name) < 3) {
        $errors['name'] = "Recipe name must be 3 characters or more.";
    }

    // validate category
    $valid_categories = ["Breakfast", "Lunch", "Dinner", "Dessert", "Snacks", "Drinks"];
    if (empty($category)) {
        $errors['category'] = "Category is required.";
    } else if (!in_array($category, $valid_categories)) {
        $errors['category'] = "Invalid category.";
    }

    // validate difficulty
    $valid_difficulties = ["Easy", "Medium", "Hard"];
    if (empty($difficulty)) {
        $errors['difficulty'] = "Difficulty level is required.";
    } else if (!in_array($difficulty, $valid_difficulties)) {
        $errors['difficulty'] = "Invalid difficulty level.";
    }

    // validate prep time
    if ($prep_time <= 0) {
        $errors['prep_time'] = "Prep time must be a positive number.";
    }

    // validate cook time
    if ($cook_time <= 0) {
        $errors['cook_time'] = "Cook time must be a positive number.";
    }

    // validate servings
    if ($servings <= 0) {
        $errors['servings'] = "Servings must be one or more.";
    }

    // validate ingredients
    if (empty($ingredients)) {
        $errors['ingredients'] = "Ingredients are required.";
    }

    // validate instructions
    if (empty($instructions)) {
        $errors['instructions'] = "Cooking instructions are required.";
    }


    // validate and handle photo upload if a new photo is provided
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

        // Validate photo (same code as add.php)
        $file = $_FILES['photo'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_error = $file['error'];

        // Get file extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Allowed extensions
        $allowed_extensions = ['jpg', 'png',];

        // Validate file extension
        if (!in_array($file_ext, $allowed_extensions)) {
            $errors['photo'] = 'Invalid file type. Only JPG, and PNG are allowed.';
        }

        // Validate file size (2MB max)
        if ($file_size > 2 * 1024 * 1024) {
            $errors['photo'] = 'File size must be less than 2MB.';
        }



        // Delete old photo if exists
        if (!empty($form_data['photo_filename'])) {
            $old_photo = __DIR__ . '/../' . $form_data['photo_filename'];
            if (file_exists($old_photo)) {
                unlink($old_photo);
            }
        }

        // Upload new photo (same code as add.php)

        // If no errors, process upload
        if (empty($errors)) {

            // Generate unique filename
            $unique_name = uniqid('recipe_', true) . '.' . $file_ext;
            $upload_path = UPLOAD_DIR . $unique_name;

            // Move uploaded file
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $photo_filename = UPLOAD_URL . $unique_name;
            } else {
                $errors['photo'] = 'Failed to upload photo. Please try again.';
            }
        }
    }

    // If no validation errors, proceed to update recipe
    if (empty($errors)) {
        try {
            // prepare update statement 
            $stmt = $pdo->prepare("
                    UPDATE recipes
                    SET name = ?, category = ?, difficulty = ?, prep_time = ?, cook_time = ?, servings = ?, ingredients = ?, instructions = ?, rating = ?, is_favorite = ?, photo_filename = ?
                    WHERE id = ? AND user_id = ?    
            ");
            // execute update
            $stmt->execute([
                $name,
                $category,
                $difficulty,
                $prep_time,
                $cook_time,
                $servings,
                $ingredients,
                $instructions,
                $rating,
                $is_favorite,
                $photo_filename ?? $form_data['photo_filename'], // use new photo if uploaded, else keep old
                $recipeId,
                $_SESSION['user_id']
            ]);

            // Set success message and redirect to view recipe
            set_flash_message('success', 'Recipe updated successfully!');
            redirect("view.php?id=$recipeId");
        } catch (PDOException $e) {
            // Database error
            set_flash_message('error', 'Database error: ' . $e->getMessage());
            redirect("edit.php?id=$recipeId");
        }
    }
}



// Set page title, Include header and side navigation
$title = 'Edit recipe - Recipe Book';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/side-nav.php';
?>

<!-- Main Content -->
<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Top Bar -->
    <div class="bg-white border-b px-4 md:px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <button class="lg:hidden text-gray-700" onclick="toggleSidebar()">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-900">Edit Recipe</h1>
                <p class="text-sm text-gray-600 mt-0.5">Update your recipe</p>
            </div>
        </div>

        <!-- Progress indicator -->
        <div class="hidden md:flex items-center gap-2 text-sm">
            <span class="text-gray-500">Step 1 of 1</span>
            <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-primary to-secondary w-full"></div>
            </div>
        </div>
    </div>

    <!-- Scrollable Content -->
    <div class="flex-1 overflow-y-auto bg-gray-50">
        <div class="max-w-5xl mx-auto px-4 md:px-6 py-6 md:py-8">

            <form method="POST" enctype="multipart/form-data" novalidate class="space-y-6">

                <!-- SUCCESS/ERROR ALERTS -->
                <div id="alertContainer" class="hidden"></div>

                <!-- SECTION 1: Recipe Basics -->
                <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary/5 to-secondary/5 px-6 py-4 border-b">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center text-white">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Recipe Basics</h2>
                                <p class="text-sm text-gray-600">Name, category, and photo</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                            <!-- Left Column -->
                            <div class="lg:col-span-2 space-y-5">

                                <!-- Recipe Name -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Recipe Name <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="text"
                                            name="name"
                                            required
                                            value="<?= esc($form_data["name"]) ?>"
                                            class="w-full pl-11 pr-4 py-3.5 rounded-xl border-2 <?= isset($errors['name']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-base"
                                            placeholder="e.g. Classic Chocolate Chip Cookies">
                                        <i class="fas fa-pencil-alt absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    </div>
                                    <?php if (isset($errors['name'])): ?>
                                        <span class="text-red-500 text-xs mt-1"><?= esc($errors['name']) ?></span>
                                    <?php endif; ?>
                                    <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1">
                                        <i class="fas fa-lightbulb text-yellow-500"></i>
                                        <span>Give your recipe a clear, descriptive name</span>
                                    </p>
                                </div>

                                <!-- Category & Difficulty -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                    <!-- Category -->
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Category <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <select
                                                name="category"
                                                required
                                                value="<?= esc($form_data["category"]) ?>"
                                                class="w-full pl-11 pr-4 py-3.5 rounded-xl border-2 <?= isset($errors['category']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none text-base">
                                                <option value="">Select category</option>
                                                <option value="Breakfast" <?= $form_data["category"] == "Breakfast" ? "selected" : "" ?>>🍳 Breakfast</option>
                                                <option value="Lunch" <?= $form_data["category"] == "Lunch" ? "selected" : "" ?>>🍱 Lunch</option>
                                                <option value="Dinner" <?= $form_data["category"] == "Dinner" ? "selected" : "" ?>>🍽️ Dinner</option>
                                                <option value="Dessert" <?= $form_data["category"] == "Dessert" ? "selected" : "" ?>>🍰 Dessert</option>
                                                <option value="Snacks" <?= $form_data["category"] == "Snacks" ? "selected" : "" ?>>🍿 Snacks</option>
                                                <option value="Drinks" <?= $form_data["category"] == "Drinks" ? "selected" : "" ?>>🥤 Drinks</option>

                                            </select>
                                            <i class="fas fa-folder-open absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                                        </div>
                                        <?php if (isset($errors['category'])): ?>
                                            <span class="text-red-500 text-xs mt-1"><?= esc($errors['category']) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Difficulty -->
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Difficulty <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <select
                                                name="difficulty"
                                                required
                                                class="w-full pl-11 pr-4 py-3.5 rounded-xl border-2 <?= isset($errors['difficulty']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none text-base">
                                                <option value="">Select difficulty</option>
                                                <option value="Easy" <?= $form_data["difficulty"] == "Easy" ? "selected" : "" ?>>🟢 Easy</option>
                                                <option value="Medium" <?= $form_data["difficulty"] == "Medium" ? "selected" : "" ?>>🟡 Medium</option>
                                                <option value="Hard" <?= $form_data["difficulty"] == "Hard" ? "selected" : "" ?>>🔴 Hard</option>
                                            </select>
                                            <i class="fas fa-signal absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                                        </div>
                                        <?php if (isset($errors['difficulty'])): ?>
                                            <span class="text-red-500 text-xs mt-1"><?= esc($errors['difficulty']) ?></span>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>

                            <!-- Photo Upload -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Recipe Photo
                                </label>
                                <div class="relative">
                                    <input type="file" name="photo" class="hidden" id="photoInput" accept="image/*" onchange="previewImage(event)">
                                    <label for="photoInput" class="block cursor-pointer">
                                        <div id="photoPreview" class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-primary hover:bg-primary/5 transition-all h-48 flex flex-col items-center justify-center">
                                            <!--repopulate photo preview -->
                                            <?php if (isset($form_data['photo_filename'])): ?>
                                                <div class="relative h-full">
                                                    <img src="../<?= $form_data["photo_filename"] ?>" class="w-full h-full object-cover rounded-lg">
                                                    <div class="absolute inset-0 bg-black/40 rounded-lg flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                                                        <p class="text-white text-sm font-medium">Click to change</p>
                                                    </div>
                                                    <div>
                                                    <?php else: ?>
                                                        <i class="fas fa-camera text-4xl text-gray-400 mb-3"></i>
                                                        <p class="text-sm font-medium text-gray-700">Click to upload</p>
                                                        <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 2MB</p>

                                                    <?php endif; ?>

                                                    </div>
                                    </label>
                                </div>
                                <?php if (isset($errors['photo'])): ?>
                                    <span class="text-red-500 text-xs mt-1"><?= esc($errors['photo']) ?></span>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </section>

                <!-- SECTION 2: Timing & Servings -->
                <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary/5 to-secondary/5 px-6 py-4 border-b">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Timing & Servings</h2>
                                <p class="text-sm text-gray-600">How long does it take?</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                            <!-- Prep Time -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Prep Time <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        type="number"
                                        name="prep_time"
                                        value="<?= esc($form_data["prep_time"]) ?>"
                                        min="0"
                                        required
                                        class="w-full pl-11 pr-16 py-3.5 rounded-xl border-2 <?= isset($errors['prep_time']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-base"
                                        placeholder="15">
                                    <i class="fas fa-hourglass-start absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-500">min</span>
                                </div>
                                <?php if (isset($errors['prep_time'])): ?>
                                    <span class="text-red-500 text-xs mt-1"><?= esc($errors['prep_time']) ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Cook Time -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Cook Time <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        type="number"
                                        name="cook_time"
                                        value="<?= esc($form_data["cook_time"]) ?>"
                                        min="0"
                                        required
                                        class="w-full pl-11 pr-16 py-3.5 rounded-xl border-2 <?= isset($errors['cook_time']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-base"
                                        placeholder="30">
                                    <i class="fas fa-fire absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-500">min</span>
                                </div>
                                <?php if (isset($errors['cook_time'])): ?>
                                    <span class="text-red-500 text-xs mt-1"><?= esc($errors['cook_time']) ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Servings -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Servings <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        type="number"
                                        name="servings"
                                        value="<?= esc($form_data["servings"]) ?>"
                                        min="1"
                                        required
                                        class="w-full pl-11 pr-4 py-3.5 rounded-xl border-2 <?= isset($errors['servings']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-base"
                                        placeholder="4">
                                    <i class="fas fa-users absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                </div>
                                <?php if (isset($errors['servings'])): ?>
                                    <span class="text-red-500 text-xs mt-1"><?= esc($errors['servings']) ?></span>
                                <?php endif; ?>
                            </div>

                        </div>

                        <!-- Total Time Display -->
                        <div class="mt-5 p-4 bg-blue-50 rounded-xl border border-blue-100">
                            <div class="flex items-center gap-2 text-sm">
                                <i class="fas fa-info-circle text-blue-500"></i>
                                <span class="text-gray-700">
                                    <strong>Total Time:</strong>
                                    <span id="totalTime" class="font-semibold text-primary">0 minutes</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 3: Ingredients -->
                <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary/5 to-secondary/5 px-6 py-4 border-b">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center text-white">
                                <i class="fas fa-list"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Ingredients</h2>
                                <p class="text-sm text-gray-600">List all ingredients needed</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <textarea
                            name="ingredients"
                            rows="8"
                            value="banaba"
                            required
                            class="w-full px-4 py-4 rounded-xl border-2 <?= isset($errors['ingredients']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-mono text-sm resize-none"
                            placeholder="Enter one ingredient per line:&#10;&#10;2 cups all-purpose flour&#10;1 tsp baking powder&#10;1/2 cup sugar&#10;2 large eggs&#10;1 cup milk"><?= esc($form_data["ingredients"]) ?></textarea>

                        <?php if (isset($errors['ingredients'])): ?>
                            <span class="text-red-500 text-xs mt-1"><?= esc($errors['ingredients']) ?></span>
                        <?php endif; ?>
                        <div class="mt-3 flex items-start gap-2 text-sm text-gray-600 bg-amber-50 p-3 rounded-lg border border-amber-100">
                            <i class="fas fa-lightbulb text-amber-500 mt-0.5"></i>
                            <div>
                                <p class="font-medium text-amber-800">Pro Tips:</p>
                                <ul class="mt-1 space-y-0.5 text-xs text-amber-700">
                                    <li>• Use precise measurements (cups, tbsp, tsp, grams)</li>
                                    <li>• List ingredients in order of use</li>
                                    <li>• One ingredient per line for clarity</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 4: Instructions -->
                <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary/5 to-secondary/5 px-6 py-4 border-b">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center text-white">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Cooking Instructions</h2>
                                <p class="text-sm text-gray-600">Step-by-step directions</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <textarea
                            name="instructions"
                            rows="10"
                            required
                            value=""
                            class="w-full px-4 py-4 rounded-xl border-2 <?= isset($errors['instructions']) ? 'border-red-300' : 'border-gray-200' ?> focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm resize-none"
                            placeholder="Write clear, numbered steps:&#10;&#10;1. Preheat oven to 350°F (175°C)&#10;2. In a large bowl, mix flour, baking powder, and sugar&#10;3. In another bowl, whisk together eggs and milk&#10;4. Combine wet and dry ingredients until just mixed&#10;5. Pour batter into greased pan&#10;6. Bake for 25-30 minutes until golden brown"><?= esc($form_data["instructions"]) ?></textarea>

                        <?php if (isset($errors['instructions'])): ?>
                            <span class="text-red-500 text-xs mt-1"><?= esc($errors['instructions']) ?></span>
                        <?php endif; ?>

                        <div class="mt-3 flex items-start gap-2 text-sm text-gray-600 bg-green-50 p-3 rounded-lg border border-green-100">
                            <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                            <div>
                                <p class="font-medium text-green-800">Best Practices:</p>
                                <ul class="mt-1 space-y-0.5 text-xs text-green-700">
                                    <li>• Number each step clearly (1, 2, 3...)</li>
                                    <li>• Be specific about temperatures and times</li>
                                    <li>• Include visual cues (e.g., "until golden brown")</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 5: Advanced Options -->
                <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <details class="group">
                        <summary class="cursor-pointer px-6 py-4 bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-sliders-h text-gray-600"></i>
                                <span class="font-semibold text-gray-700">Advanced Options</span>
                                <span class="text-xs text-gray-500">(Optional)</span>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 group-open:rotate-180 transition-transform"></i>
                        </summary>

                        <div class="p-6 border-t">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                                <!-- Rating -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Your Rating
                                    </label>
                                    <div class="flex items-center gap-3">
                                        <input
                                            type="number"
                                            name="rating"
                                            min="1"
                                            max="5"
                                            value="<?= esc($form_data['rating']) ?>"
                                            class="w-24 px-4 py-3 rounded-xl border-2 border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-base"
                                            placeholder="5">
                                        <div class="flex gap-1">
                                            <i class="fas fa-star text-yellow-400 text-xl"></i>
                                            <i class="fas fa-star text-yellow-400 text-xl"></i>
                                            <i class="fas fa-star text-yellow-400 text-xl"></i>
                                            <i class="fas fa-star text-yellow-400 text-xl"></i>
                                            <i class="fas fa-star text-yellow-400 text-xl"></i>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">Rate from 1 (okay) to 5 (amazing)</p>
                                </div>

                                <!-- Favorite -->
                                <div class="flex items-center justify-center sm:justify-start">
                                    <label class="flex items-center gap-3 cursor-pointer p-4 rounded-xl hover:bg-red-50 transition-colors group">
                                        <input
                                            type="checkbox"
                                            name="favorite"
                                            value="1"
                                            checked="<?= $recipe['is_favorite'] ? 'checked' : '' ?>"
                                            class="w-5 h-5 rounded border-gray-300 text-red-500 focus:ring-red-500">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-heart text-red-500 text-xl group-hover:scale-110 transition-transform"></i>
                                            <span class="font-medium text-gray-700">Mark as Favorite</span>
                                        </div>
                                    </label>
                                </div>

                            </div>
                        </div>
                    </details>
                </section>

                <!-- ACTION BUTTONS -->
                <div class="sticky bottom-0 bg-white border-t shadow-lg rounded-t-2xl p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-gray-600">
                        <span class="text-red-500">*</span> Required fields
                    </p>

                    <div class="flex gap-3 w-full sm:w-auto">
                        <a href="index.php"
                            class="flex-1 sm:flex-none px-6 py-3.5 rounded-xl border-2 border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition-all text-center">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>

                        <button type="submit"
                            class="flex-1 sm:flex-none px-8 py-3.5 rounded-xl bg-gradient-to-r from-primary to-secondary text-white font-semibold hover:shadow-lg hover:scale-105 transition-all">
                            <i class="fas fa-save mr-2"></i>Update Recipe
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>
</main>


<script>
    // Image Preview
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('photoPreview');
                preview.innerHTML = `
        <div class="relative h-full">
          <img src="${e.target.result}" class="w-full h-full object-cover rounded-lg">
          <div class="absolute inset-0 bg-black/40 rounded-lg flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
            <p class="text-white text-sm font-medium">Click to change</p>
          </div>
        </div>
      `;
            };
            reader.readAsDataURL(file);
        }
    }

    // Calculate Total Time
    const prepInput = document.querySelector('input[name="prep_time"]');
    const cookInput = document.querySelector('input[name="cook_time"]');
    const totalTimeSpan = document.getElementById('totalTime');

    function updateTotalTime() {
        const prepTime = parseInt(prepInput.value) || 0;
        const cookTime = parseInt(cookInput.value) || 0;
        const totalTime = prepTime + cookTime;
        totalTimeSpan.textContent = `${totalTime} minutes`;
    }
    prepInput.addEventListener('input', updateTotalTime);
    cookInput.addEventListener('input', updateTotalTime);
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>