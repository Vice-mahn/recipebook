<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Check if user is logged in
require_login();

// Check if request method is POST and ID is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    
    $recipeId = intval($_POST['id']);
    $userId = $_SESSION['user_id'];

    echo $recipeId,"<br>", $userId;
    
    try {
        // First, get the recipe to check ownership and get photo path
        $stmt = $pdo->prepare("
            SELECT id, photo_filename FROM recipes 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$recipeId, $userId]);
        $recipe = $stmt->fetch();
        
        if ($recipe) {
            // Delete photo file if exists
            if (!empty($recipe['photo_filename'])) {
                $photo_path = __DIR__ . '/../' . $recipe['photo_filename'];
                if (file_exists($photo_path)) {
                    unlink($photo_path);
                }
            }
            
            // Delete recipe from database
            $deleteStmt = $pdo->prepare("
                DELETE FROM recipes 
                WHERE id = ? AND user_id = ?
            ");
            $deleteStmt->execute([$recipeId, $userId]);
            
            set_flash_message('success', 'Recipe deleted successfully!');
        } else {
            set_flash_message('error', 'Recipe not found or you do not have permission to delete it');
        }
        
    } catch (PDOException $e) {
        error_log("Error deleting recipe: " . $e->getMessage());
        set_flash_message('error', 'Failed to delete recipe. Please try again.');
    }
    
} else {
    set_flash_message('error', 'Invalid request');
    echo 'Invalid request';
}

// Redirect back to recipes page
redirect('/recipes/all-recipes.php');
exit;
?>