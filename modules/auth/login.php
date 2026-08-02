<?php 
require_once '../../includes/init.php'; 
include_once INCLUDES_PATH . 'header.php'; 
?>

<!-- Custom Style for Login Page -->
<style>
    .auth-bg {
        background-color: #ffffff;
        background-image: 
            radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.05) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(79, 70, 229, 0.05) 0px, transparent 50%);
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    label.error {
        color: #ef4444;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 0.25rem;
        display: block;
    }
</style>

<div class="auth-bg min-h-screen pt-32 pb-20 flex items-center justify-center">
    <div class="container mx-auto px-6">
        <div class="max-w-md mx-auto">
            
            <!-- Branding -->
            <div class="text-center mb-10">
                <h2 class="text-3xl font-black text-gray-900 leading-tight">
                    Welcome Back to <br>
                    <span class="text-blue-600">MessMate</span>
                </h2>
                <p class="text-gray-500 mt-2 text-sm">Access your mess dashboard and costs</p>
            </div>

            <!-- Login Card -->
            <div class="glass-card p-10 rounded-[2.5rem] shadow-2xl shadow-blue-500/10">
                <form id="loginForm" action="process_login.php" method="POST" class="space-y-6">
                    <?= csrf_field(); ?>
                    
                    <!-- Username or Email -->
                    <div class="input-group">
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 ml-1">Username or Email</label>
                        <input type="text" name="login_identity" required placeholder="Enter your identity" 
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                    </div>

                    <!-- Password -->
                    <div class="input-group">
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-400">Password</label>
                            <a href="forgot_password.php" class="text-[10px] font-bold text-blue-600 hover:underline uppercase tracking-tighter">Forgot?</a>
                        </div>
                        <input type="password" name="password" required placeholder="••••••••" 
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition">
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center space-x-2 ml-1">
                        <input type="checkbox" id="remember" class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500">
                        <label for="remember" class="text-sm text-gray-500 cursor-pointer">Remember this session</label>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-blue-200 hover:shadow-blue-500/30 hover:-translate-y-1 transition transform duration-300">
                        Sign In
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-500">
                        Don't have a mess profile? 
                        <a href="register.php" class="text-blue-600 font-bold hover:underline">Create Universe Profile</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery Validation -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script>
$(document).ready(function() {
    $("#loginForm").validate({
        rules: {
            login_identity: {
                required: true,
                minlength: 3
            },
            password: {
                required: true
            }
        },
        messages: {
            login_identity: "Please enter your username or email",
            password: "Password is required"
        },
        errorElement: 'label',
        onkeyup: function(element) { $(element).valid(); }
    });
});
</script>

<?php include_once INCLUDES_PATH . 'footer.php'; ?>
