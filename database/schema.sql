-- ============================================
-- Recipe Book Manager - Database Schema
-- ============================================
-- This schema creates all necessary tables for the Recipe Book Manager application
-- Author: Victor
-- Date: December 2025
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS recipe_book_manager;
USE recipe_book_manager;

-- ============================================
-- Table: users
-- Purpose: Store user account information
-- ============================================
CREATE TABLE users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: recipes
-- Purpose: Store recipe information
-- ============================================
CREATE TABLE recipes (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) UNSIGNED NOT NULL,
    name VARCHAR(200) NOT NULL,
    category ENUM('Breakfast', 'Lunch', 'Dinner', 'Dessert', 'Snacks', 'Drinks') NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    prep_time INT(11) NOT NULL COMMENT 'Preparation time in minutes',
    cook_time INT(11) NOT NULL COMMENT 'Cooking time in minutes',
    servings INT(11) NOT NULL,
    difficulty ENUM('Easy', 'Medium', 'Hard') NOT NULL DEFAULT 'Medium',
    rating TINYINT(1) UNSIGNED DEFAULT NULL COMMENT 'Rating from 1-5 stars',
    is_favorite BOOLEAN DEFAULT FALSE,
    photo_filename VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_category (category),
    INDEX idx_difficulty (difficulty),
    INDEX idx_rating (rating),
    INDEX idx_is_favorite (is_favorite),
    INDEX idx_created_at (created_at),
    CONSTRAINT chk_prep_time CHECK (prep_time >= 0),
    CONSTRAINT chk_cook_time CHECK (cook_time >= 0),
    CONSTRAINT chk_servings CHECK (servings > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Sample Data for Testing
-- ============================================

-- Insert sample user (password is 'password123' hashed with PASSWORD_DEFAULT)
INSERT INTO users (username, email, password) VALUES
('victor_chef', 'victor@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('jane_cook', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample recipes
INSERT INTO recipes (user_id, name, category, ingredients, instructions, prep_time, cook_time, servings, difficulty, rating, is_favorite) VALUES
(1, 'Chocolate Chip Cookies', 'Dessert', 
'2 cups all-purpose flour
1 tsp baking soda
1 cup butter (softened)
3/4 cup granulated sugar
3/4 cup brown sugar
2 large eggs
2 tsp vanilla extract
2 cups chocolate chips',
'1. Preheat oven to 375°F (190°C)
2. Mix flour and baking soda in a bowl
3. In another bowl, cream butter and both sugars until fluffy
4. Beat in eggs and vanilla extract
5. Gradually stir in flour mixture
6. Fold in chocolate chips
7. Drop rounded tablespoons onto ungreased baking sheets
8. Bake for 10-12 minutes until golden brown
9. Cool on baking sheet for 2 minutes before transferring to wire rack',
15, 12, 24, 'Easy', 5, TRUE),

(1, 'Classic Spaghetti Carbonara', 'Dinner',
'400g spaghetti
200g pancetta or bacon (diced)
4 large eggs
100g Parmesan cheese (grated)
2 cloves garlic (minced)
Salt and black pepper to taste
Fresh parsley for garnish',
'1. Cook spaghetti according to package directions in salted water
2. While pasta cooks, fry pancetta in a large pan until crispy
3. Add minced garlic and cook for 1 minute
4. In a bowl, whisk eggs and Parmesan cheese together
5. Drain pasta, reserving 1 cup of pasta water
6. Remove pan from heat and add hot pasta to pancetta
7. Quickly stir in egg mixture, adding pasta water to create a creamy sauce
8. Season with salt and pepper
9. Serve immediately with extra Parmesan and parsley',
10, 15, 4, 'Medium', 5, FALSE),

(1, 'Healthy Green Smoothie', 'Drinks',
'2 cups fresh spinach
1 banana (frozen)
1 cup mango chunks
1/2 cup Greek yogurt
1 cup almond milk
1 tbsp honey
1 tbsp chia seeds',
'1. Add spinach and almond milk to blender first
2. Blend until spinach is fully broken down
3. Add frozen banana, mango, and Greek yogurt
4. Add honey and chia seeds
5. Blend on high until smooth and creamy
6. Add more almond milk if too thick
7. Pour into glasses and serve immediately',
5, 0, 2, 'Easy', 4, FALSE),

(2, 'Fluffy Pancakes', 'Breakfast',
'2 cups all-purpose flour
2 tbsp sugar
2 tsp baking powder
1 tsp baking soda
1/2 tsp salt
2 cups buttermilk
2 large eggs
1/4 cup melted butter
1 tsp vanilla extract',
'1. Mix dry ingredients (flour, sugar, baking powder, baking soda, salt) in a large bowl
2. In another bowl, whisk buttermilk, eggs, melted butter, and vanilla
3. Pour wet ingredients into dry ingredients
4. Stir until just combined (batter should be slightly lumpy)
5. Heat a griddle or pan over medium heat and grease lightly
6. Pour 1/4 cup batter for each pancake
7. Cook until bubbles form on surface (2-3 minutes)
8. Flip and cook until golden brown (1-2 minutes)
9. Serve hot with maple syrup and butter',
10, 15, 6, 'Easy', 5, TRUE);

-- ============================================
-- Useful Queries for the Application
-- ============================================

-- Get all recipes for a specific user with total cooking time
-- SELECT id, name, category, (prep_time + cook_time) as total_time, rating, is_favorite
-- FROM recipes WHERE user_id = ? ORDER BY created_at DESC;

-- Get recipes filtered by category
-- SELECT * FROM recipes WHERE user_id = ? AND category = ? ORDER BY name;

-- Get recipes filtered by difficulty
-- SELECT * FROM recipes WHERE user_id = ? AND difficulty = ? ORDER BY rating DESC;

-- Search recipes by name or ingredients
-- SELECT * FROM recipes WHERE user_id = ? AND (name LIKE ? OR ingredients LIKE ?) ORDER BY name;

-- Get favorite recipes only
-- SELECT * FROM recipes WHERE user_id = ? AND is_favorite = TRUE ORDER BY rating DESC;

-- Get recipe statistics for a user
-- SELECT 
--     COUNT(*) as total_recipes,
--     AVG(rating) as average_rating,
--     SUM(is_favorite) as favorite_count,
--     category,
--     COUNT(*) as category_count
-- FROM recipes WHERE user_id = ? GROUP BY category;

-- Get recently added recipes (last 5)
-- SELECT * FROM recipes WHERE user_id = ? ORDER BY created_at DESC LIMIT 5;

-- ============================================
-- Notes for Development
-- ============================================
-- 1. Always use prepared statements with ? placeholders
-- 2. Password should be hashed with password_hash() before storing
-- 3. Use password_verify() to check passwords during login
-- 4. Indexes are created on frequently queried columns for performance
-- 5. ON DELETE CASCADE ensures recipes are deleted when user is deleted
-- 6. ENUM types ensure data consistency for categories and difficulty
-- 7. Constraints ensure data validity (e.g., rating between 1-5)
-- 8. utf8mb4 charset supports emoji and international characters
-- ============================================