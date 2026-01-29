<?php
// Start session
session_start();

// Include helper functions
require_once __DIR__ . '/includes/functions.php';

// If user is logged in, redirect to dashboard
if (is_logged_in()) {
  redirect('recipes/index.php');
}

// Set page title
$title = "Recipe Book Manager - Your Personal Recipe Collection";
require_once __DIR__ . '/includes/nav.php';
?>

  <!-- Hero Section -->
  <section class="pt-28 pb-20 px-6 bg-gradient-to-b from-amber-50 to-orange-50">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
      <div>
        <h1 class="text-5xl md:text-6xl font-bold text-dark leading-tight">
          Your Personal<br><span class="text-primary">Digital Cookbook</span>
        </h1>
        <p class="mt-6 text-xl text-gray-700">
          Save family recipes, organize by category, rate your favorites, and search instantly. Never lose a treasured recipe again — <strong>100% free forever</strong>.
        </p>
        <div class="mt-10 flex flex-wrap gap-4">
          <a href="auth/register.php" class="px-8 py-4 bg-primary text-white font-bold text-lg rounded-full hover:bg-secondary shadow-lg transform hover:scale-105 transition duration-300">
            Get Started Free
          </a>
          <a href="#features" class="px-8 py-4 bg-white text-primary font-semibold text-lg rounded-full border-2 border-primary hover:bg-primary hover:text-white transition">
            See How It Works
          </a>
        </div>

        <div class="mt-12 flex gap-10 text-gray-700">
          <div>
            <div class="text-3xl font-bold text-primary">Easy</div>
            <div class="text-sm">To Use</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-primary">Safe</div>
            <div class="text-sm">& Secure</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-primary">100%</div>
            <div class="text-sm">Free Forever</div>
          </div>
        </div>
      </div>

      <div class="flex justify-center">
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80" alt="Delicious homemade food" class="rounded-3xl shadow-2xl max-w-full h-auto"/>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto text-center">
      <h2 class="text-4xl font-bold text-dark">Everything You Need in One Place</h2>
      <p class="mt-4 text-xl text-gray-600">Simple, powerful, and completely yours</p>

      <div class="mt-16 grid md:grid-cols-3 gap-10">
        <!-- Add Recipes -->
        <div class="bg-amber-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition cursor-pointer duration-300">
          <div class="w-16 h-16 bg-primary/20 rounded-2xl flex items-center justify-center text-3xl text-primary mx-auto mb-6">
            <i class="fas fa-plus-circle"></i>
          </div>
          <h3 class="text-2xl font-semibold text-dark">Add Recipes Easily</h3>
          <p class="mt-3 text-gray-600">Save recipes with ingredients, instructions, cooking times, and beautiful photos</p>
        </div>

        <!-- Organize -->
        <div class="bg-orange-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300">
          <div class="w-16 h-16 bg-secondary/20 rounded-2xl flex items-center justify-center text-3xl text-secondary mx-auto mb-6">
            <i class="fas fa-folder-open"></i>
          </div>
          <h3 class="text-2xl font-semibold text-dark">Organize by Category</h3>
          <p class="mt-3 text-gray-600">Breakfast, Lunch, Dinner, Dessert, Snacks, and Drinks — everything in its place</p>
        </div>

        <!-- Rate & Favorite -->
        <div class="bg-teal-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300">
          <div class="w-16 h-16 bg-accent/20 rounded-2xl flex items-center justify-center text-3xl text-accent mx-auto mb-6">
            <i class="fas fa-star"></i>
          </div>
          <h3 class="text-2xl font-semibold text-dark">Rate & Mark Favorites</h3>
          <p class="mt-3 text-gray-600">Give recipes 1-5 stars and mark your best dishes for instant access</p>
        </div>

        <!-- Search -->
        <div class="bg-rose-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300">
          <div class="w-16 h-16 bg-rose-500/20 rounded-2xl flex items-center justify-center text-3xl text-rose-500 mx-auto mb-6">
            <i class="fas fa-search"></i>
          </div>
          <h3 class="text-2xl font-semibold text-dark">Smart Search & Filter</h3>
          <p class="mt-3 text-gray-600">Find recipes by name, ingredient, category, or difficulty in seconds</p>
        </div>

        <!-- Track Time -->
        <div class="bg-emerald-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300">
          <div class="w-16 h-16 bg-emerald-500/20 rounded-2xl flex items-center justify-center text-3xl text-emerald-500 mx-auto mb-6">
            <i class="fas fa-clock"></i>
          </div>
          <h3 class="text-2xl font-semibold text-dark">Track Cooking Times</h3>
          <p class="mt-3 text-gray-600">See prep time, cook time, and servings at a glance for perfect planning</p>
        </div>

        <!-- Personal Collection -->
        <div class="bg-indigo-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300">
          <div class="w-16 h-16 bg-indigo-500/20 rounded-2xl flex items-center justify-center text-3xl text-indigo-500 mx-auto mb-6">
            <i class="fas fa-heart"></i>
          </div>
          <h3 class="text-2xl font-semibold text-dark">Your Private Collection</h3>
          <p class="mt-3 text-gray-600">Keep family recipes safe and accessible only to you — never lose them again</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section class="py-20 px-6 bg-gradient-to-r from-primary/5 to-secondary/10">
    <div class="max-w-5xl mx-auto text-center">
      <h2 class="text-4xl font-bold text-dark">Get Started in 3 Simple Steps</h2>
      <div class="mt-16 grid md:grid-cols-3 gap-12">
        <div>
          <div class="text-7xl font-bold text-primary/20">1</div>
          <h3 class="mt-6 text-2xl font-semibold">Create Your Account</h3>
          <p class="mt-4 text-gray-700">Sign up free in under 30 seconds — no credit card needed</p>
        </div>
        <div>
          <div class="text-7xl font-bold text-primary/20">2</div>
          <h3 class="mt-6 text-2xl font-semibold">Add Your Recipes</h3>
          <p class="mt-4 text-gray-700">Save recipes with ingredients, instructions, times, and photos</p>
        </div>
        <div>
          <div class="text-7xl font-bold text-primary/20">3</div>
          <h3 class="mt-6 text-2xl font-semibold">Cook & Enjoy!</h3>
          <p class="mt-4 text-gray-700">Search, filter, rate, and enjoy your personal digital cookbook</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories Preview -->
  <section class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto text-center">
      <h2 class="text-4xl md:text-5xl font-bold text-dark">Browse by Category</h2>
      <p class="mt-4 text-xl text-gray-600">All your recipes, perfectly organized</p>

      <div class="mt-16 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8">
        <!-- Breakfast -->
        <div class="group relative overflow-hidden rounded-3xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1533084697245-0fdfde5786c2?w=600&q=80" 
               alt="Breakfast" 
               class="w-full h-64 object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <p class="text-lg font-semibold">Breakfast</p>
          </div>
        </div>

        <!-- Lunch -->
        <div class="group relative overflow-hidden rounded-3xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80" 
               alt="Lunch" 
               class="w-full h-64 object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <p class="text-lg font-semibold">Lunch</p>
          </div>
        </div>

        <!-- Dinner -->
        <div class="group relative overflow-hidden rounded-3xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&q=80" 
               alt="Dinner" 
               class="w-full h-64 object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <p class="text-lg font-semibold">Dinner</p>
          </div>
        </div>

        <!-- Dessert -->
        <div class="group relative overflow-hidden rounded-3xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?w=600&q=80" 
               alt="Dessert" 
               class="w-full h-64 object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <p class="text-lg font-semibold">Dessert</p>
          </div>
        </div>

        <!-- Snacks -->
        <div class="group relative overflow-hidden rounded-3xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1621939514649-280e2ee25f60?w=600&q=80" 
               alt="Snacks" 
               class="w-full h-64 object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <p class="text-lg font-semibold">Snacks</p>
          </div>
        </div>

        <!-- Drinks -->
        <div class="group relative overflow-hidden rounded-3xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer">
          <img src="https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=600&q=80" 
               alt="Drinks" 
               class="w-full h-64 object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <p class="text-lg font-semibold">Drinks</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="py-20 px-6 bg-gradient-to-r from-primary to-secondary text-white text-center">
    <div class="max-w-4xl mx-auto">
      <h2 class="text-5xl font-bold">Ready to Organize Your Recipes?</h2>
      <p class="mt-6 text-xl opacity-90">Join home cooks who never lose a recipe again. Start building your digital cookbook today.</p>
      <a href="auth/register.php" class="mt-10 inline-block px-10 py-5 bg-white text-primary font-bold text-xl rounded-full hover:bg-gray-100 transform hover:scale-110 transition duration-300 shadow-2xl">
        Start For Free — No Credit Card Needed
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white py-16 px-6">
    <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-10">
      <div>
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fas fa-book-open text-xl"></i>
          </div>
          <span class="text-2xl font-bold">Recipe Book</span>
        </div>
        <p class="mt-4 text-gray-300">Your recipes. Organized. Forever.</p>
      </div>

      <div>
        <h4 class="font-semibold text-lg mb-4">Quick Links</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#" class="hover:text-white transition">About</a></li>
          <li><a href="#features" class="hover:text-white transition">Features</a></li>
          <li><a href="auth/login.php" class="hover:text-white transition">Login</a></li>
          <li><a href="auth/register.php" class="hover:text-white transition">Sign Up</a></li>
        </ul>
      </div>

      <div>
        <h4 class="font-semibold text-lg mb-4">Legal</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
          <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
        </ul>
      </div>

      <div>
        <h4 class="font-semibold text-lg mb-4">Follow Us</h4>
        <div class="flex space-x-4 text-2xl">
          <a href="#" class="hover:text-primary transition"><i class="fab fa-facebook"></i></a>
          <a href="#" class="hover:text-primary transition"><i class="fab fa-instagram"></i></a>
          <a href="#" class="hover:text-primary transition"><i class="fab fa-pinterest"></i></a>
          <a href="#" class="hover:text-primary transition"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
    </div>

    <div class="mt-12 text-center text-gray-400 border-t border-gray-700 pt-8">
      © 2024 Recipe Book Manager. Made with <span class="text-red-500">♥</span> for home cooks everywhere.
    </div>
  </footer>

</body>
</html>