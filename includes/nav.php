<?php
require_once __DIR__ . '/header.php';

?>

 <body class="bg-amber-50 text-gray-800 leading-relaxed">
    
 <!-- Navigation -->
  <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-md shadow-md z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <a href="index.php" class="flex items-center space-x-3 group">
        <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center text-white text-xl group-hover:scale-110 transition">
          <i class="fas fa-book-open"></i>
        </div>
        <span class="text-xl font-bold text-dark">Recipe Book</span>
      </a>

      <div class="flex space-x-4">
        <a href="/../auth/login.php" class="px-6 py-2.5 text-primary font-medium hover:text-primary/80 transition">
          Log In
        </a>
        <a href="/../auth/register.php" class="px-7 py-2.5 bg-primary text-white font-semibold rounded-full hover:bg-secondary hover:shadow-xl transform hover:scale-105 transition duration-300">
          Sign Up Free
        </a>
      </div>
    </div>
  </nav>

