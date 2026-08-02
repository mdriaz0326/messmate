<?php
require_once '../../includes/init.php';

if (!empty($_SESSION['mess_logged_in']) && $_SESSION['mess_logged_in'] === true) {
    redirect_to(BASE_URL . 'modules/dashboard/index.php');
}

$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

include_once INCLUDES_PATH . 'header.php';
?>

<style>
    .register-shell {
        background:
            linear-gradient(135deg, rgba(37, 99, 235, 0.08), transparent 36%),
            linear-gradient(315deg, rgba(16, 185, 129, 0.08), transparent 34%),
            #f8fafc;
    }

    .register-card {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
    }

    .field-label {
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .form-input {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        background: #f8fafc;
        padding: 0.95rem 1rem;
        color: #0f172a;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .form-input:focus {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        outline: none;
    }

    label.error {
        color: #e11d48;
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        margin-top: 0.35rem;
    }

    input.error {
        background-color: #fff1f2 !important;
        border-color: #fb7185 !important;
    }
</style>

<main class="register-shell min-h-screen pt-32 pb-20">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-10 items-center">
            <section class="space-y-8">
                <div>
                    <span class="inline-flex items-center px-4 py-2 bg-white text-blue-700 rounded-full text-xs font-black tracking-widest uppercase border border-blue-100 shadow-sm">
                        Secure Setup
                    </span>
                    <h1 class="mt-6 text-4xl md:text-5xl font-black text-slate-950 leading-tight">
                        Create your mess workspace with confidence.
                    </h1>
                    <p class="mt-5 text-slate-600 text-lg leading-relaxed max-w-xl">
                        Set up a private MessMate profile for members, meal records, deposits, expenses, and manager access.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
                        <p class="text-2xl font-black text-blue-600">01</p>
                        <p class="mt-2 text-sm font-bold text-slate-800">Create profile</p>
                        <p class="mt-1 text-xs text-slate-500">Name and secure login for your mess.</p>
                    </div>
                    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
                        <p class="text-2xl font-black text-emerald-600">02</p>
                        <p class="mt-2 text-sm font-bold text-slate-800">Add members</p>
                        <p class="mt-1 text-xs text-slate-500">Build the member list and assign roles.</p>
                    </div>
                    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
                        <p class="text-2xl font-black text-indigo-600">03</p>
                        <p class="mt-2 text-sm font-bold text-slate-800">Activate manager</p>
                        <p class="mt-1 text-xs text-slate-500">Protect manager tools with separate access.</p>
                    </div>
                </div>
            </section>

            <section class="register-card rounded-[2rem] p-6 md:p-10">
                <div class="mb-8">
                    <p class="text-sm font-black text-blue-600 uppercase tracking-widest">Step 1 of 3</p>
                    <h2 class="mt-2 text-2xl md:text-3xl font-black text-slate-950">Mess Profile</h2>
                    <p class="mt-2 text-sm text-slate-500">Use accurate details. You can manage members after this step.</p>
                </div>

                <form action="process_register.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5" id="registerForm" novalidate>
                    <?= csrf_field(); ?>

                    <div class="md:col-span-2">
                        <label class="field-label block mb-2 ml-1">Mess Name</label>
                        <input class="form-input" type="text" name="mess_name" required minlength="3" placeholder="e.g. Dream Haven" value="<?= h($old['mess_name'] ?? ''); ?>">
                    </div>

                    <div>
                        <label class="field-label block mb-2 ml-1">Username</label>
                        <input class="form-input" type="text" name="mess_username" required minlength="4" placeholder="e.g. dream_haven" value="<?= h($old['mess_username'] ?? ''); ?>">
                    </div>

                    <div>
                        <label class="field-label block mb-2 ml-1">Email Address</label>
                        <input class="form-input" type="email" name="email" required placeholder="name@example.com" value="<?= h($old['email'] ?? ''); ?>">
                    </div>

                    <div class="md:col-span-2">
                        <label class="field-label block mb-2 ml-1">Mess Address</label>
                        <input class="form-input" type="text" name="address" required minlength="5" placeholder="e.g. Badda, Dhaka" value="<?= h($old['address'] ?? ''); ?>">
                    </div>

                    <div>
                        <label class="field-label block mb-2 ml-1">Password</label>
                        <input class="form-input" type="password" name="password" required minlength="8" placeholder="Minimum 8 characters">
                    </div>

                    <div>
                        <label class="field-label block mb-2 ml-1">Confirm Password</label>
                        <input class="form-input" type="password" name="confirm_password" required placeholder="Repeat password">
                    </div>

                    <div class="md:col-span-2 pt-2">
                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition duration-200">
                            Create Profile
                        </button>
                    </div>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500">
                    Already registered?
                    <a href="login.php" class="text-blue-600 font-black hover:underline">Sign in</a>
                </p>
            </section>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        $.validator.addMethod("usernameCheck", function(value, element) {
            return this.optional(element) || /^[a-zA-Z0-9_]+$/.test(value);
        }, "Use only letters, numbers, and underscores.");

        $("#registerForm").validate({
            rules: {
                mess_name: {
                    required: true,
                    minlength: 3
                },
                mess_username: {
                    required: true,
                    minlength: 4,
                    usernameCheck: true
                },
                email: {
                    required: true,
                    email: true
                },
                address: {
                    required: true,
                    minlength: 5
                },
                password: {
                    required: true,
                    minlength: 8
                },
                confirm_password: {
                    required: true,
                    equalTo: "[name='password']"
                }
            },
            messages: {
                mess_name: {
                    required: "Please enter your mess name.",
                    minlength: "Mess name must be at least 3 characters."
                },
                mess_username: {
                    required: "Choose a username.",
                    minlength: "Username must be at least 4 characters."
                },
                email: {
                    required: "Email is required.",
                    email: "Enter a valid email address."
                },
                address: {
                    required: "Please enter the mess address.",
                    minlength: "Address must be at least 5 characters."
                },
                password: {
                    required: "Set a password.",
                    minlength: "Password must be at least 8 characters."
                },
                confirm_password: {
                    required: "Confirm your password.",
                    equalTo: "Passwords do not match."
                }
            },
            errorElement: "label",
            onkeyup: function(element) {
                $(element).valid();
            },
            onfocusout: function(element) {
                $(element).valid();
            }
        });
    });
</script>

<?php include_once INCLUDES_PATH . 'footer.php'; ?>
