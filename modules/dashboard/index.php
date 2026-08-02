<?php
require_once '../../includes/init.php';

// লগইন করা না থাকলে লগইন পেজে পাঠিয়ে দেওয়া
require_mess_login();

$mess_id = $_SESSION['mess_id'];

// ১. মেস মেম্বারদের ডাটা নিয়ে আসা (Overview Table এর জন্য)
$member_query = "SELECT * FROM members WHERE mess_id = ? ORDER BY role DESC, name ASC";
$stmt = $conn->prepare($member_query);
$stmt->bind_param("i", $mess_id);
$stmt->execute();
$members_result = $stmt->get_result();

// ২. 'managers' এবং 'members' টেবিল থেকে জয়েন করে ম্যানেজারের ডিটেইলস বের করা
$manager_query = "SELECT m.name, mgr.primary_phone, mgr.email 
                  FROM managers mgr
                  JOIN members m ON mgr.member_id = m.id 
                  WHERE mgr.mess_id = ? AND m.role = 'manager' 
                  LIMIT 1";

$stmt_m = $conn->prepare($manager_query);
$stmt_m->bind_param("i", $mess_id);
$stmt_m->execute();
$manager = $stmt_m->get_result()->fetch_assoc();

include_once INCLUDES_PATH . 'header.php';
?>

<div class="bg-gray-50 min-h-screen pt-24 pb-10">
    <div class="container mx-auto px-4 md:px-6">

        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-black text-gray-900">Hello, <?= h($_SESSION['mess_name'] ?? ''); ?>! 👋</h1>
                <p class="text-gray-500 text-sm">
                    Manager: <span class="font-bold text-blue-600"><?= h($manager['name'] ?? 'Not Assigned'); ?></span>
                    (<?= h($manager['primary_phone'] ?? 'N/A'); ?>)
                </p>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-3">
                <?php if (!isset($_SESSION['manager_logged_in'])): ?>
                    <a href="<?= BASE_URL ?>modules/auth/manager/login.php"
                        class="bg-indigo-600 px-6 py-2.5 rounded-xl shadow-lg shadow-indigo-200 text-sm font-bold text-white hover:bg-indigo-700 hover:-translate-y-0.5 transition flex items-center">
                        Manager Login
                    </a>

                <?php else: ?>
                
                    <a href="<?= BASE_URL ?>modules/auth/manager/dashboard/index.php"
                        class="bg-blue-600 px-4 py-2 rounded-xl shadow-lg shadow-blue-200 text-sm font-bold text-white hover:-translate-y-0.5 transition">
                        Manager Dashboard
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-50">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Total Deposit</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">৳ 0.00</h3>
                <p class="text-gray-400 text-xs mt-2 italic">Initial State</p>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-50">
                <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Total Cost</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">৳ 0.00</h3>
                <p class="text-rose-500 text-xs mt-2 font-bold">Balance: ৳ 0</p>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-50">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Meal Rate</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">৳ 0.00</h3>
                <p class="text-gray-400 text-xs mt-2 italic">Calculating...</p>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-50">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Total Meals</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1">0.0</h3>
                <p class="text-indigo-500 text-xs mt-2 font-bold">Current Month</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 overflow-hidden border border-gray-50">
                <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                    <h3 class="font-black text-gray-900">Member's Overview</h3>
                    <a href="../members/list.php" class="text-blue-600 text-xs font-bold hover:underline">Manage Members</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-gray-400">Member</th>
                                <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-gray-400">Role</th>
                                <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-gray-400">Phone</th>
                                <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-gray-400">Balance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php if ($members_result->num_rows > 0): ?>
                                <?php while ($row = $members_result->fetch_assoc()): ?>
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                                    <?= h(strtoupper(substr($row['name'], 0, 2))); ?>
                                                </div>
                                                <span class="text-sm font-bold text-gray-800"><?= h($row['name']); ?></span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="text-[10px] font-black uppercase px-2 py-1 rounded-md <?= $row['role'] == 'manager' ? 'bg-amber-100 text-amber-600' : 'bg-gray-100 text-gray-500'; ?>">
                                                <?= h($row['role']); ?>
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-600 font-medium">
                                            <?= h($row['phone_no'] ?: 'N/A'); ?>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="px-3 py-1 bg-gray-100 text-gray-400 rounded-full text-[10px] font-black uppercase">৳ 0.00</span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-8 py-10 text-center text-gray-400 italic">No members added yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-gradient-to-br from-indigo-600 to-blue-700 p-8 rounded-[2.5rem] shadow-xl shadow-blue-200 text-white">
                    <h3 class="font-black text-lg mb-2">Mess Rules</h3>
                    <p class="text-white/70 text-xs mb-6">Last updated: May 2026</p>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start space-x-2">
                            <span>•</span>
                            <span>Meal off time before 8:00 AM.</span>
                        </li>
                    </ul>
                    <button class="w-full mt-8 bg-white/20 hover:bg-white/30 py-3 rounded-xl font-bold text-xs transition">View Full Policy</button>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-50">
                    <h3 class="font-black text-gray-900 mb-6">Recent Activity</h3>
                    <p class="text-gray-400 text-xs italic">No recent transactions recorded.</p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include_once INCLUDES_PATH . 'footer.php'; ?>
