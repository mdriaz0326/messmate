<?php 
require_once '../../../../includes/init.php'; 

if (empty($_SESSION['mess_logged_in']) || empty($_SESSION['manager_logged_in'])) {
    set_flash_message('danger', 'Access denied.');
    header("Location: " . BASE_URL . "modules/auth/manager/login.php");
    exit();
}

// আমরা এখানে মেইন header.php ইনক্লুড করছি না যাতে মেইন নেভবার না আসে।
// এর বদলে শুধু HTML Head সেকশনটি রাখছি।
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard | MessMate</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC]">

<div class="lg:hidden bg-white border-b border-gray-100 px-6 py-4 flex justify-between items-center sticky top-0 z-[60]">
    <div class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-black text-xs italic">M</div>
        <span class="font-black text-gray-900 tracking-tighter uppercase text-sm">Manager Panel</span>
    </div>
    <button id="mobileMenuBtn" class="w-10 h-10 bg-gray-50 text-gray-600 rounded-xl flex items-center justify-center">
        <i class="fi fi-rr-menu-burger mt-1"></i>
    </button>
</div>

<div class="flex min-h-screen relative">
    
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-[70] w-72 bg-white border-r border-gray-100 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-in-out flex flex-col h-screen">
        <div class="p-8 hidden lg:block text-center">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-black text-xl italic mx-auto mb-3 shadow-lg shadow-indigo-200">M</div>
            <h2 class="text-xs font-black text-gray-400 tracking-[0.2em] uppercase">Manager Suite</h2>
        </div>
        
        <nav class="flex-1 px-6 space-y-1.5 overflow-y-auto">
            <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest ml-2 mt-4 mb-2">Main Menu</p>
            
            <a href="#" class="flex items-center space-x-3 px-4 py-3.5 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 transition">
                <i class="fi fi-rr-grid mt-1"></i> <span class="text-sm">Summary</span>
            </a>
            
            <a href="daily-meal.php" class="flex items-center space-x-3 px-4 py-3.5 text-gray-500 hover:bg-gray-50 hover:text-indigo-600 rounded-2xl font-semibold transition">
                <i class="fi fi-rr-calendar-check mt-1"></i> <span class="text-sm">Insert Daily Meal</span>
            </a>

            <a href="insert-bazar.php" class="flex items-center space-x-3 px-4 py-3.5 text-gray-500 hover:bg-gray-50 hover:text-indigo-600 rounded-2xl font-semibold transition">
                <i class="fi fi-rr-shopping-bag mt-1"></i> <span class="text-sm">Bazar Cost</span>
            </a>

            <a href="cash-deposit.php" class="flex items-center space-x-3 px-4 py-3.5 text-gray-500 hover:bg-gray-50 hover:text-indigo-600 rounded-2xl font-semibold transition">
                <i class="fi fi-rr-wallet mt-1"></i> <span class="text-sm">Cash Deposit</span>
            </a>

            <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest ml-2 mt-8 mb-2">Management</p>

            <a href="add-members.php" class="flex items-center space-x-3 px-4 py-3.5 text-gray-500 hover:bg-gray-50 hover:text-indigo-600 rounded-2xl font-semibold transition">
                <i class="fi fi-rr-users mt-1"></i> <span class="text-sm">Member List</span>
            </a>

            <a href="mess-rules.php" class="flex items-center space-x-3 px-4 py-3.5 text-gray-500 hover:bg-gray-50 hover:text-indigo-600 rounded-2xl font-semibold transition">
                <i class="fi fi-rr-document-info mt-1"></i> <span class="text-sm">Mess Rules</span>
            </a>
        </nav>

        <div class="p-6 border-t border-gray-50">
            <a href="<?= BASE_URL ?>modules/dashboard/index.php" class="flex items-center justify-center space-x-2 w-full py-4 bg-gray-900 text-white rounded-2xl text-xs font-bold hover:bg-black transition">
                <i class="fi fi-rr-arrow-left mt-0.5"></i>
                <span>Exit Manager Panel</span>
            </a>
        </div>
    </aside>

    <div id="overlay" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-[65] hidden lg:hidden transition-opacity"></div>

    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="bg-white border-b border-gray-100 px-6 lg:px-12 py-6 flex justify-between items-center shrink-0">
            <div>
                <h1 class="text-xl lg:text-2xl font-extrabold text-gray-900 tracking-tight italic">Hello, <?= h(explode(' ', $_SESSION['manager_name'] ?? 'Manager')[0]); ?>! 👋</h1>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-0.5"><?= date('l, d F Y'); ?></p>
            </div>
            <div class="flex items-center space-x-4">
                <button class="w-10 h-10 bg-gray-50 text-gray-500 rounded-full flex items-center justify-center hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <i class="fi fi-rr-bell mt-1"></i>
                </button>
                <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold">
                    <?= h(substr($_SESSION['manager_name'] ?? 'M', 0, 1)); ?>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 lg:p-12 pb-20">
            
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-8 mb-10">
                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-50 flex flex-col items-center text-center">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-3">
                        <i class="fi fi-rr-bank"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Deposit</span>
                    <h3 class="text-xl font-black text-gray-900">৳ 12k</h3>
                </div>

                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-50 flex flex-col items-center text-center">
                    <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center mb-3">
                        <i class="fi fi-rr-receipt"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Cost</span>
                    <h3 class="text-xl font-black text-gray-900">৳ 8k</h3>
                </div>

                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-50 flex flex-col items-center text-center">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-3">
                        <i class="fi fi-rr-wallet"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Cash</span>
                    <h3 class="text-xl font-black text-blue-600">৳ 4k</h3>
                </div>

                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-50 flex flex-col items-center text-center">
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-3">
                        <i class="fi fi-rr-restaurant"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Meal Rate</span>
                    <h3 class="text-xl font-black text-gray-900">৳ 45</h3>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] p-8 lg:p-10 shadow-sm border border-gray-50">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-lg font-black text-gray-900">Latest Cost Entry</h3>
                    <a href="#" class="text-xs font-bold text-indigo-600 hover:underline">View All</a>
                </div>
                
                <div class="space-y-4">
                    <?php for($i=1; $i<=3; $i++): ?>
                    <div class="flex items-center justify-between p-5 bg-gray-50 rounded-[2rem] border border-transparent hover:border-indigo-100 transition">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm">
                                <i class="fi fi-rr-shopping-cart text-indigo-600"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-gray-800">Daily Bazar (Chicken/Egg)</h4>
                                <p class="text-[10px] font-semibold text-gray-400">MAY 11, 2026 • BY MANAGER</p>
                            </div>
                        </div>
                        <div class="text-right font-black text-gray-900">৳ 1,240</div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const btn = document.getElementById('mobileMenuBtn');

    btn.onclick = () => {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }
    overlay.onclick = () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }
</script>

</body>
</html>
