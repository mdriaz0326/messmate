<?php 
require_once '../../../includes/init.php'; 

// মেস লগইন চেক
require_mess_login();

$mess_id = $_SESSION['mess_id'];

// বর্তমান ম্যানেজারকে খুঁজে বের করা
$stmt = $conn->prepare("SELECT id, name, phone_no FROM members WHERE mess_id = ? AND role = 'manager' LIMIT 1");
$stmt->bind_param("i", $mess_id);
$stmt->execute();
$manager = $stmt->get_result()->fetch_assoc();

if (!$manager) {
    set_flash_message('danger', 'No manager assigned. Please add members first.');
    header("Location: " . BASE_URL . "modules/members/add_members.php");
    exit();
}

include_once INCLUDES_PATH . 'header.php'; 
?>

<div class="bg-gray-50 min-h-screen pt-32 pb-20 flex items-center justify-center">
    <div class="container mx-auto px-6">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-10">
                <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-600 rounded-full text-xs font-bold tracking-widest uppercase mb-4">Step 03: Manager Activation</span>
                <h2 class="text-3xl font-black text-gray-900 leading-tight">Complete Profile for <span class="text-indigo-600"><?= h($manager['name']); ?></span></h2>
                <p class="text-gray-500 mt-2">This password will be used to access the Manager Dashboard.</p>
            </div>

            <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-indigo-500/5 border border-gray-50">
                <form action="<?= BASE_URL ?>modules/auth/manager/process_manager_setup.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="member_id" value="<?= h($manager['id']); ?>">

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 ml-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="manager@example.com" 
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                        <span class="error-msg text-[10px] text-rose-500 font-bold ml-1 mt-1 hidden"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 ml-1">Primary Phone *</label>
                        <input type="text" name="primary_phone" value="<?= h($manager['phone_no']); ?>" required
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                        <span class="error-msg text-[10px] text-rose-500 font-bold ml-1 mt-1 hidden"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 ml-1">Emergency Phone (Optional)</label>
                        <input type="text" name="alt_phone" placeholder="Another phone no" 
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                        <span class="error-msg text-[10px] text-rose-500 font-bold ml-1 mt-1 hidden"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 ml-1">Login Password *</label>
                        <input type="password" name="password" id="password" required minlength="8" placeholder="Password"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                        <span class="error-msg text-[10px] text-rose-500 font-bold ml-1 mt-1 hidden"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 ml-1">Confirm Password *</label>
                        <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirm password"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                        <span class="error-msg text-[10px] text-rose-500 font-bold ml-1 mt-1 hidden"></span>
                    </div>

                    <div class="md:col-span-2 pt-4">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition duration-300">
                            Save Manager Profile & Finish
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // এরর দেখানোর ফাংশন
    function showError(element, message) {
        const container = $(element).closest('div');
        container.find('.error-msg').text(message).removeClass('hidden');
        $(element).addClass('border-rose-500').removeClass('border-gray-100');
    }

    // এরর সরানোর ফাংশন
    function hideError(element) {
        const container = $(element).closest('div');
        container.find('.error-msg').addClass('hidden');
        $(element).removeClass('border-rose-500').addClass('border-gray-100');
    }

    // ১. ইমেইল ভ্যালিডেশন (Real-time)
    $('input[name="email"]').on('input blur', function() {
        const email = $(this).val().trim();
        const emailReg = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === "") {
            showError(this, "Email is required");
        } else if (!emailReg.test(email)) {
            showError(this, "Enter a valid email address");
        } else {
            hideError(this);
        }
    });

    // ২. ফোন নম্বর ভ্যালিডেশন
    $('input[name="primary_phone"]').on('input blur', function() {
        if ($(this).val().trim().length < 11) {
            showError(this, "Phone number must be at least 11 digits");
        } else {
            hideError(this);
        }
    });

    // ৩. পাসওয়ার্ড ভ্যালিডেশন
    $('#password').on('input blur', function() {
        if ($(this).val().length < 8) {
            showError(this, "Password must be at least 8 characters");
        } else {
            hideError(this);
        }
    });

    // ৪. পাসওয়ার্ড ম্যাচ ভ্যালিডেশন
    $('#confirm_password').on('input blur', function() {
        const pass = $('#password').val();
        const conf = $(this).val();
        if (conf !== pass) {
            showError(this, "Passwords do not match!");
        } else {
            hideError(this);
        }
    });

    // ৫. ফাইনাল সাবমিট চেক
    $('form').on('submit', function(e) {
        $('input[required]').trigger('blur');
        if ($('.error-msg:not(.hidden)').length > 0) {
            e.preventDefault();
            // প্রথম এরর ফিল্ডে স্ক্রল করবে
            $('html, body').animate({
                scrollTop: ($('.border-rose-500').first().offset().top - 100)
            }, 500);
        }
    });
});
</script>

<?php include_once INCLUDES_PATH . 'footer.php'; ?>
