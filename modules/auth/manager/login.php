<?php
require_once '../../../includes/init.php';

require_mess_login();

if (!empty($_SESSION['manager_logged_in']) && $_SESSION['manager_logged_in'] === true) {
    redirect_to(BASE_URL . 'modules/auth/manager/dashboard/index.php');
}

include_once INCLUDES_PATH . 'header.php';
?>

<div class="bg-gray-50 min-h-screen pt-32 pb-20 flex items-center justify-center">
    <div class="container mx-auto px-6">
        <div class="max-w-md mx-auto">
            <div class="text-center mb-10">
                <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-600 rounded-full text-xs font-bold tracking-widest uppercase mb-4">Manager Access</span>
                <h2 class="text-4xl font-black text-gray-900 leading-tight">Manager Login</h2>
                <p class="text-gray-500 mt-2">Access your mess management tools</p>
            </div>

            <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-indigo-500/10 border border-gray-50">
                <form action="<?= BASE_URL ?>modules/auth/manager/process_manager_login.php" method="POST" class="space-y-6" id="managerLoginForm">
                    <?= csrf_field(); ?>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 ml-1">Manager Email</label>
                        <input type="email" name="email" id="email" required placeholder="manager@example.com"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                        <span class="error-msg text-[10px] text-rose-500 font-bold ml-1 mt-1 hidden"></span>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-400">Password</label>
                            <a href="#" class="text-[10px] font-bold text-indigo-600 hover:underline">Forgot?</a>
                        </div>
                        <input type="password" name="password" id="password" required placeholder="Password"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                        <span class="error-msg text-[10px] text-rose-500 font-bold ml-1 mt-1 hidden"></span>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition duration-300">
                        Login as Manager
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-500">
                        Not a Manager?
                        <a href="<?= BASE_URL ?>modules/auth/login.php" class="text-indigo-600 font-bold hover:underline">Mess Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function showError(el, msg) {
        $(el).addClass('border-rose-500').siblings('.error-msg').text(msg).removeClass('hidden');
    }
    function hideError(el) {
        $(el).removeClass('border-rose-500').siblings('.error-msg').addClass('hidden');
    }

    $('#email').on('input blur', function() {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regex.test($(this).val())) showError(this, "Valid email is required");
        else hideError(this);
    });

    $('#password').on('input blur', function() {
        if ($(this).val().length < 1) showError(this, "Password cannot be empty");
        else hideError(this);
    });

    $('#managerLoginForm').on('submit', function(e) {
        $('#email, #password').trigger('blur');
        if ($('.border-rose-500').length > 0) {
            e.preventDefault();
        }
    });
});
</script>

<?php include_once INCLUDES_PATH . 'footer.php'; ?>
