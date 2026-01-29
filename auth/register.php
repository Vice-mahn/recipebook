<?php

/**
 * Includes form validation, password hashing, and duplicate checking
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

// Redirect if already logged in
require_logout();

// Initialize variables
$errors = [];
$formData = [
    'username' => '',
    'email' => '',
];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // STEP 1: SANITIZE INPUT

    $username = sanitize_input($_POST['username'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Store form data to repopulate form if there are errors
    $formData['username'] = $username;
    $formData['email'] = $email;


    // STEP 2: VALIDATE INPUT

    // Validate username
    if (empty($username)) {
        $errors['username'] = 'Username is required';
    } elseif (strlen($username) < 3) {
        $errors['username'] = 'Username must be at least 3 characters';
    } elseif (strlen($username) > 50) {
        $errors['username'] = 'Username must not exceed 50 characters';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors['username'] = 'Username can only contain letters, numbers, and underscores';
    }

    // Validate email
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!is_valid_email($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    // Validate password
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } else {
        $passwordValidation = validate_password($password);
        if (!$passwordValidation['valid']) {
            $errors['password'] = $passwordValidation['message'];
        }
    }

    // Validate password confirmation
    if (empty($confirmPassword)) {
        $errors['confirm_password'] = 'Please confirm your password';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match';
    }


    // STEP 3: CHECK FOR DUPLICATES
    if (empty($errors)) {
        try {
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $errors['username'] = 'Username is already taken';
            }

            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'Email is already registered';
            }
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $errors['general'] = 'An error occurred. Please try again.';
        }
    }


    // STEP 4: CREATE USER ACCOUNT
    if (empty($errors)) {
        try {

            // PASSWORD_DEFAULT uses the strongest algorithm available
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user into database
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$username, $email, $hashedPassword]);



            // Set success message and redirect to login
            set_flash_message('success', 'Account created successfully! Please login.');
            redirect('login.php');
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $errors['general'] = 'Failed to create account. Please try again.';
        }
    }
}



// Page title
$title = "Sign Up - Recipe App";
require_once __DIR__ . '/../includes/header.php';

?>


<main class="bg-amber-50 min-h-screen flex items-center justify-center px-4 py-12">

    <div class="w-full max-w-md">
        <!-- Register Card -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <!-- Gradient Header -->
            <div class="bg-gradient-to-r from-primary to-secondary p-8 text-center text-white">
                <a href="index.php" class="inline-flex items-center space-x-3 group">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <span class="text-2xl font-bold">Recipe Book</span>
                </a>
                <h1 class="text-4xl font-bold mt-6">Create Your Account</h1>
                <p class="mt-2 text-lg opacity-90">Start saving your recipes today — completely free!</p>
            </div>

            <!-- Form -->
            <form action="register.php" method="POST" novalidate class="p-8 space-y-6">

                <!-- General error message -->
                <?php if (isset($errors['general'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <p class="text-sm"><?= esc($errors['general']) ?></p>
                    </div>
                <?php endif; ?>

                <!-- User Name -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        required
                        autofocus
                        placeholder="Jamie123"
                        value="<?= esc($formData['username']) ?>"
                        class="w-full p-4 text-lg border <?= isset($errors["username"]) ? 'border-red-300' : 'border-gray-300' ?> rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/30 focus:border-primary transition duration-300" />
                    <!-- Username error message -->
                    <?php if (isset($errors["username"])): ?>
                        <p class="mt-2 text-xs text-red-500"><?= esc($errors["username"]) ?></p>
                    <?php endif ?>

                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="you@example.com"
                        value="<?= esc($formData['email']) ?>"
                        class="w-full p-4 text-lg border <?= isset($errors["email"]) ? 'border-red-300' : 'border-gray-300' ?> rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/30 focus:border-primary transition duration-300" />
                    <!-- Email error message -->
                    <?php if (isset($errors["email"])): ?>
                        <p class="mt-2 text-xs text-red-500"><?= esc($errors["email"]) ?></p>
                    <?php endif ?>

                </div>


                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full p-4 text-lg border <?= isset($errors["password"]) ? 'border-red-300' : 'border-gray-300' ?> rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/30 focus:border-primary transition duration-300" />
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-primary transition">
                            Show
                        </button>
                    </div>
                    <!-- Password error message -->
                    <?php if (isset($errors["password"])): ?>
                        <p class="mt-2 text-xs text-red-500"><?= esc($errors["password"]) ?></p>
                    <?php endif ?>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            required
                            placeholder="••••••••"
                            class="w-full p-4 text-lg border <?= isset($errors["confirm_password"]) ? 'border-red-300' : 'border-gray-300' ?> rounded-xl focus:outline-none focus:ring-4 focus:ring-primary/30 focus:border-primary transition duration-300" />
                        <button type="button" id="toggleConfirm" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-primary transition">
                            Show
                        </button>
                    </div>
                    <!-- Confirm Password error message -->
                    <?php if (isset($errors["confirm_password"])): ?>
                        <p class="mt-2 text-xs text-red-500"><?= esc($errors["confirm_password"]) ?></p>
                    <?php endif ?>

                </div>

                <!-- Terms Checkbox -->
                <label class="flex items-start text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="terms" required class="w-4 h-4 text-primary rounded focus:ring-primary mt-0.5">
                    <span class="ml-3">
                        I agree to the <a href="#" class="text-primary hover:underline">Terms</a> and <a href="#" class="text-primary hover:underline">Privacy Policy</a>
                    </span>
                </label>

                <!-- Sign Up Button – same style as landing page & login -->
                <button type="submit"
                    class="w-full bg-primary text-white font-bold text-xl py-5 rounded-full hover:bg-secondary shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300">
                    Create Free Account
                </button>
            </form>

            <!-- Login Prompt -->
            <div class="px-8 pb-10 text-center">
                <p class="text-gray-600">
                    Already have an account?
                    <a href="login.php" class="font-bold text-primary hover:underline">
                        Log in here
                    </a>
                </p>
            </div>

            <!-- Bottom bar -->
            <div class="bg-gray-50 border-t px-8 py-5 text-center text-sm text-gray-600">
                100% free forever • No credit card required
            </div>
        </div>

        <!-- Back to home -->
        <div class="text-center mt-8">
            <a href="index.php" class="text-gray-600 hover:text-primary flex items-center justify-center gap-2 transition">
                Back Arrow ← Back to Home
            </a>
        </div>
    </div>

    <!-- Tiny password toggle scripts -->
    <script>
        // Password field
        document.getElementById('togglePassword').addEventListener('click', function() {
            const field = document.getElementById('password');
            const type = field.type === 'password' ? 'text' : 'password';
            field.type = type;
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });

        // Confirm password field
        document.getElementById('toggleConfirm').addEventListener('click', function() {
            const field = document.getElementById('confirm_password');
            const type = field.type === 'password' ? 'text' : 'password';
            field.type = type;
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });
    </script>
</main>
</body>
</html>