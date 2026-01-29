<?php

// Start session
session_start();

// Include files
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
require_logout();

// Initialize variables
$errors = [];
$email = '';
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // STEP 1: SANITIZE INPUT
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; // Don't sanitize password


    // STEP 2: VALIDATE INPUT
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!is_valid_email($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }


    // STEP 3: AUTHENTICATE USER
    if (empty($errors)) {
        try {
            // Fetch user by email
            $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Check if user exists and password is correct
            if ($user && password_verify($password, $user['password'])) {


                // STEP 4: CREATE SESSION

                // Regenerate session ID to prevent session fixation attacks
                session_regenerate_id(true);

                // Store user information in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];

                // Set login time for session timeout (optional)
                $_SESSION['last_activity'] = time();

                // Set success message and redirect to dashboard
                set_flash_message('success', 'Welcome back, ' . $user['username'] . '!');
                redirect('../recipes/index.php');
            } else {

                $errors['general'] = 'Invalid email or password';
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $errors['general'] = 'An error occurred. Please try again.';
        }
    }
}

// Template variables
$title = "Login - Recipe App";
require_once __DIR__ . '/../includes/header.php';
?>

<main class="bg-gray-50 min-h-screen flex items-center justify-center px-4">

    <!-- Main Container -->
    <div class="w-full max-w-md my-auto py-5">

        <!-- Login Card -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <!-- Top Gradient Header (same as landing page hero/buttons) -->
            <div class="bg-gradient-to-r from-primary to-secondary p-8 text-center text-white">
                <a href="index.php" class="inline-flex items-center space-x-3 group">
                    <div
                        class="w-12 h-12 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <span class="text-2xl font-bold">Recipe Book</span>
                </a>
                <h1 class="text-4xl font-bold mt-6">Welcome Back!</h1>
                <p class="mt-2 text-lg opacity-90">Your recipes are waiting</p>
            </div>

            <!-- Form -->
            <form action="login.php" novalidate method="POST" class="p-8 space-y-6">

                <!-- General error message -->
                <?php if (isset($errors['general'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center justify-between">
                        <span><?= esc($errors['general']) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" required autofocus placeholder="you@example.com"
                        class="w-full p-4 bg-white border <?= isset($errors["email"]) ? 'border-red-300' : 'border-gray-300' ?> rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/30 focus:border-primary transition duration-300 text-lg" />
                    <!-- Email error message -->
                    <?php if (isset($errors['email'])): ?>
                        <p class="text-red-600 text-sm mt-2"><?= esc($errors['email']) ?></p>
                    <?php endif; ?>
                </div>

                <!-- Password + Toggle -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                            class="w-full p-4 bg-white border <?= isset($errors["password"]) ? 'border-red-300' : 'border-gray-300' ?> rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/30 focus:border-primary transition duration-300 text-lg" />
                        <button type="button" id="togglePassword"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-primary transition">
                            Show
                        </button>
                        <!-- Password error message -->
                        <?php if (isset($errors['password'])): ?>
                            <p class="text-red-600 text-sm mt-2"><?= esc($errors['password']) ?></p>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- Sign In Button - EXACT same style as landing page CTAs -->
                <button type="submit"
                    class="w-full bg-primary text-white font-bold text-xl py-5 rounded-full hover:bg-secondary shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300">
                    Sign In
                </button>
            </form>

            <!-- Sign Up Prompt -->
            <div class="px-8 pb-10 text-center">
                <p class="text-gray-600">
                    Don't have an account?
                    <a href="register.php" class="font-bold text-primary hover:underline">
                        Sign up free
                    </a>
                </p>
            </div>

            <!-- Bottom bar -->
            <div class="bg-gray-50 border-t px-8 py-5 text-center text-sm text-gray-600">
                Your recipes are safe & private • 100% free forever
            </div>
        </div>

        <!-- Back link -->
        <div class="text-center mt-8">
            <a href="../index.php"
                class="text-gray-600 hover:text-primary flex items-center justify-center gap-2 transition">
                ← Back to Home
            </a>
        </div>
    </div>

    <!-- Only password toggle script -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const field = document.getElementById('password');
            const type = field.type === 'password' ? 'text' : 'password';
            field.type = type;
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });
    </script>
</main>
</body>

</html>