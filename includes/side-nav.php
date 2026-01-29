<?php

// Include helper functions
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

// If user is not logged in, redirect to login page
if (!is_logged_in()) {
    redirect('../auth/login.php');
}

// Get username from session
$username = $_SESSION['username'];

// Determine current page for active link highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

?>

<div class="flex h-screen overflow-hidden">

  <!-- ================= SIDEBAR ================= -->
  <aside 
    id="sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:relative"
  >
    <div class="h-full flex flex-col">

      <!-- Logo -->
      <div class="p-6 border-b flex items-center justify-between">
        <a href="<?= is_logged_in() ? '../recipes/index.php' : '../auth/login.php' ?>" class="flex items-center gap-3">
          <div class="w-11 h-11 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center text-white text-xl">
            <i class="fas fa-book-open"></i>
          </div>
          <span class="text-xl font-bold text-dark">Recipe Book</span>
        </a>
        
        <!-- Close button for mobile -->
        <button 
          class="lg:hidden text-gray-600 hover:text-gray-800"
          onclick="toggleSidebar()"
        >
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>


      <!-- Nav -->
      <nav class="flex-1 mt-4 px-4 overflow-y-auto">
        <ul class="space-y-2">
          <li>
            <a href="../recipes/index.php" class="flex items-center gap-3 px-4 py-3 <?= ($currentPage == 'index.php') ? 'bg-primary/10 text-primary' : 'text-gray-700 hover:bg-gray-100' ?> rounded-xl font-medium transition-colors">
              <i class="fas fa-home w-5"></i>
              Dashboard
            </a>
          </li>
          <li>
            <a href="all-recipes.php" class="flex items-center gap-3 px-4 py-3 <?= ($currentPage == 'all-recipes.php') ? 'bg-primary/10 text-primary' : 'text-gray-700 hover:bg-gray-100' ?> rounded-xl transition-colors">
              <i class="fas fa-utensils w-5"></i>
              All Recipes
            </a>
          </li>
          <li>
            <a href="favorites.php" class="flex items-center gap-3 px-4 py-3 <?= ($currentPage == 'favorites.php') ? 'bg-primary/10 text-primary' : 'text-gray-700 hover:bg-gray-100' ?> rounded-xl transition-colors">
              <i class="fas fa-heart w-5"></i>
              Favorites
            </a>
          </li>
          <li>
            <a href="add.php" class="flex items-center gap-3 px-4 py-3 <?= ($currentPage == 'add.php') ? 'bg-primary/10 text-primary' : 'text-gray-700 hover:bg-gray-100' ?> rounded-xl transition-colors">
              <i class="fas fa-plus w-5"></i>
              Add Recipe
            </a>
          </li>
        </ul>
      </nav>

      <!-- Logout -->
      <div class="p-4 border-t">
        <a href="../auth/logout.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-xl transition-colors">
          <i class="fas fa-sign-out-alt w-5"></i>
          Logout
        </a>
      </div>

    </div>
  </aside>

  <!-- Overlay for mobile -->
  <div 
    id="overlay" 
    class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden"
    onclick="toggleSidebar()"
  ></div>
