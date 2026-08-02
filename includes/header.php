<?php
require_once __DIR__ . DIRECTORY_SEPARATOR . 'init.php';
// Check if a session is already active; if not, start one.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check user login status
$isLoggedIn = isset($_SESSION['mess_logged_in']) && $_SESSION['mess_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MessMate - Smart Management</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-gray-50">

    <header id="main-header" class="fixed w-full z-50 transition-all duration-300 py-4">
        <div class="container mx-auto px-4 md:px-6">
            <nav class="flex items-center justify-between bg-white/80 backdrop-blur-md shadow-lg rounded-2xl px-6 py-3 border border-white/20">
                <!-- Logo Area -->
                <div class="flex items-center space-x-2">
                    <a href="<?php echo BASE_URL; ?>index.php" class="flex items-center space-x-2">
                        <!-- Using your logo from web-assets folder -->
                        <img src="<?php echo BASE_URL; ?>web-assets/messmate.png" alt="MessMate Logo" class="w-10 h-10 object-contain">
                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                            MessMate
                        </span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <ul class="hidden md:flex items-center space-x-8 font-medium text-gray-700">
                    <li><a href="<?php echo BASE_URL; ?>index.php" class="hover:text-blue-600 transition">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>modules/meals/index.php" class="hover:text-blue-600 transition">Meals</a></li>
                    <li><a href="<?php echo BASE_URL; ?>modules/cost/index.php" class="hover:text-blue-600 transition">Costs</a></li>
                    <li><a href="<?php echo BASE_URL; ?>modules/members/index.php" class="hover:text-blue-600 transition">Members</a></li>
                    <li><a href="<?php echo BASE_URL; ?>guideline.php" class="hover:text-blue-600 transition">Guidelines</a></li>
                </ul>

                <!-- Action Button: Conditional Rendering -->
                <div class="hidden md:block">
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= BASE_URL; ?>modules/auth/logout.php"
                            class="flex items-center space-x-2 text-rose-600 font-bold hover:bg-rose-50 px-4 py-2 rounded-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Logout</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>modules/auth/login.php" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-xl font-semibold hover:shadow-blue-500/30 hover:shadow-lg transition duration-300">
                            Sign In
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Toggle -->
                <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </nav>

            <!-- Header ends -->
            <?php include_once INCLUDES_PATH . 'message_panel.php'; ?>
            <!-- Main Content starts -->

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-2 bg-white rounded-2xl shadow-xl border border-gray-100 p-4 transition-all duration-300">
                <ul class="space-y-4 text-gray-700 font-medium">
                    <li><a href="<?php echo BASE_URL; ?>index.php" class="block py-2 hover:text-blue-600">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>modules/meals/index.php" class="block py-2 hover:text-blue-600">Meals</a></li>
                    <li><a href="<?php echo BASE_URL; ?>modules/cost/index.php" class="block py-2 hover:text-blue-600">Costs</a></li>
                    <li><a href="<?php echo BASE_URL; ?>modules/members/index.php" class="block py-2 hover:text-blue-600">Members</a></li>
                    <li><a href="<?php echo BASE_URL; ?>guideline.php" class="block py-2 hover:text-blue-600">Guidelines</a></li>
                    <hr>
                    <li>
                        <?php if ($isLoggedIn): ?>
                            <a href="<?php echo BASE_URL; ?>modules/auth/logout.php" class="block py-2 text-red-500">Logout</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>modules/auth/login.php" class="block py-2 text-blue-600">Sign In</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </header>


    <script src="<?php echo BASE_URL; ?>assets/js/header.js"></script>
