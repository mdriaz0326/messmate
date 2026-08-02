<?php
/**
 * Logout Script for Double-Layer Auth System
 */
require_once '../../includes/init.php';

// ১. সেশন ডাটা ক্লিয়ার করা
$_SESSION = array();

// ২. সেশন কুকি মুছে ফেলা
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// ৩. সেশন পুরোপুরি ধ্বংস করা
session_destroy();

/** * ৪. রিডাইরেক্ট এবং মেসেজ হ্যান্ডলিং
 * সেশন ধ্বংস হয়ে গেলে সেশন-ভিত্তিক ফ্ল্যাশ মেসেজ কাজ করবে না।
 * তাই আমরা লগইন পেজে রিডাইরেক্ট করার সময় একটি সাকসেস মেসেজ প্যারামিটার পাঠিয়ে দেব।
 */
header("Location: " . BASE_URL . "modules/auth/login.php?logout=success");
exit();