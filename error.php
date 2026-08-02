<?php
include_once 'includes/init.php';

// Define error message and code if not set
$error_code = $error_code ?? 'Error';
$error_message = $error_message ?? 'Something went wrong on our end.';
$error_details = $error_details ?? 'No additional technical details available.';

// Include Header
include_once INCLUDES_PATH . 'header.php'; 
?>

<!-- Main Content Area -->
<section class="min-h-screen pt-32 pb-20 flex items-center justify-center bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-xl shadow-gray-200/50 p-10 text-center border border-gray-100">
            
            <!-- Error Icon -->
            <div class="mb-6 flex justify-center">
                <div class="w-20 h-20 bg-red-50 rounded-2xl flex items-center justify-center text-red-500 animate-pulse">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>

            <!-- Error Status -->
            <span class="px-4 py-1 bg-red-100 text-red-600 rounded-full text-xs font-bold uppercase tracking-widest mb-4 inline-block">
                Code: <?php echo $error_code; ?>
            </span>
            
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4"><?php echo $error_message; ?></h1>
            
            <!-- Technical Details (Debugging Box) -->
            <div class="bg-gray-900 rounded-2xl p-6 text-left mb-8 overflow-hidden relative">
                <div class="flex items-center space-x-2 mb-3">
                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <span class="text-xs text-gray-500 font-mono ml-2">Debug Console</span>
                </div>
                <p class="text-sm text-green-400 font-mono break-words leading-relaxed">
                    <span class="text-gray-500">>>></span> <?php echo htmlspecialchars($error_details); ?>
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-3 sm:space-y-0 sm:space-x-4">
                <a href="javascript:history.back()" class="w-full sm:w-auto bg-gray-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-black transition shadow-lg">
                    Go Back
                </a>
                <a href="<?php echo BASE_URL; ?>index.php" class="w-full sm:w-auto bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    Dashboard
                </a>
            </div>
        </div>
    </div>
</section>

<?php 
// Include Footer
include_once INCLUDES_PATH . 'footer.php'; 
?>