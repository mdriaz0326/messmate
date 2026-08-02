<?php 
require_once 'includes/init.php'; 
include_once INCLUDES_PATH . 'header.php'; 
?>

<!-- Custom CSS for Premium Look -->
<style>
    /* লোগোর রঙের সাথে মিল রেখে সফট মেশ গ্রেডিয়েন্ট */
    .guideline-bg {
        background-color: #ffffff;
        background-image: 
            radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.03) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(79, 70, 229, 0.03) 0px, transparent 50%);
    }

    /* গ্লাস ইফেক্ট কার্ড */
    .step-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .step-card:hover {
        background: #ffffff;
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -15px rgba(37, 99, 235, 0.1);
        border-color: rgba(37, 99, 235, 0.2);
    }

    /* গ্রেডিয়েন্ট আইকন বক্স */
    .icon-box {
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
    }

    /* টেক্সট গ্রেডিয়েন্ট */
   .text-gradient {
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: #2563eb; /* ফলব্যাক কালার: যদি গ্রেডিয়েন্ট কাজ না করে তবে এই রঙ দেখাবে */
}

/* আধুনিক ব্রাউজারের জন্য ফিল কালার ট্রান্সপারেন্ট করা */
@supports (-webkit-background-clip: text) {
    .text-gradient {
        -webkit-text-fill-color: transparent;
    }
}
</style>

<div class="guideline-bg min-h-screen">
    <!-- Hero Section -->
    <section class="pt-40 pb-16">
        <div class="container mx-auto px-6 text-center">
            <span class="inline-block px-4 py-1.5 mb-4 text-xs font-bold tracking-widest text-blue-600 uppercase bg-blue-50 rounded-full">
                Setup Guide
            </span>
            <h1 class="text-5xl md:text-6xl font-black text-gray-900 mb-6 tracking-tight">
                How to Maintain Your <span class="text-gradient">Mess</span>
            </h1>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg leading-relaxed">
                সঠিকভাবে মেস পরিচালনা করার জন্য আমাদের এই গাইডলাইনটি অনুসরণ করুন। এটি আপনার মেসের হিসাবকে স্বচ্ছ এবং ঝামেলামুক্ত রাখবে।
            </p>
        </div>
    </section>

    <!-- Step Section -->
    <section class="pb-24">
        <div class="container mx-auto px-6 max-w-5xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Step 1 -->
                <div class="step-card p-8 rounded-[2.5rem] relative group">
                    <div class="icon-box w-14 h-14 text-white rounded-2xl flex items-center justify-center font-bold text-2xl shadow-lg mb-6 group-hover:scale-110 transition" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);">1</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Create a Universe Mess Profile</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">শুরুতেই আপনার মেসের জন্য একটি নাম এবং লোকেশন দিয়ে একটি প্রোফাইল তৈরি করুন। এই প্রোফাইলটি হবে মেসের মূল পরিচয় যা সব মেম্বাররা দেখতে পাবেন।</p>
                </div>

                <!-- Step 2 -->
                <div class="step-card p-8 rounded-[2.5rem] relative group">
                    <div class="icon-box w-14 h-14 text-white rounded-2xl flex items-center justify-center font-bold text-2xl shadow-lg mb-6 group-hover:scale-110 transition" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">2</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Add Members & Set Rules</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">মেসের সকল সদস্যকে সিস্টেমে অ্যাড করুন। এরপর "Rules & Regulations" সেকশনে মেসের নিয়মাবলী লিখে রাখুন যা সবাই মেনে চলবে।</p>
                </div>

                <!-- Step 3 -->
                <div class="step-card p-8 rounded-[2.5rem] relative group border-indigo-100">
                    <div class="icon-box w-14 h-14 text-white rounded-2xl flex items-center justify-center font-bold text-2xl shadow-lg mb-6 group-hover:scale-110 transition" style="background: linear-gradient(135deg, #7eb910 0%, #309605 100%);">3</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Manager Appointment</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">সদস্যদের মধ্য থেকে একজনকে ম্যানেজার নির্বাচন করুন। ম্যানেজার তার একাউন্ট থেকে একটি প্রাইভেট সিকিউর ড্যাশবোর্ড পাবেন।</p>
                </div>

                <!-- Step 4 -->
                <div class="step-card p-8 rounded-[2.5rem] relative group border-green-100">
                    <div class="icon-box w-14 h-14 text-white rounded-2xl flex items-center justify-center font-bold text-2xl shadow-lg mb-6 group-hover:scale-110 transition" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">4</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Manage Meals & Bazaar</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">ম্যানেজার প্রতিদিনের মিল ইনপুট দিবেন এবং বাজারের খরচ আপডেট করবেন। সিস্টেম অটোমেটিক মিল রেট ক্যালকুলেট করবে।</p>
                </div>

                <!-- Step 5 -->
                <div class="step-card p-8 rounded-[2.5rem] relative group border-yellow-100">
                    <div class="icon-box w-14 h-14 text-white rounded-2xl flex items-center justify-center font-bold text-2xl shadow-lg mb-6 group-hover:scale-110 transition" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">5</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Real-time Dashboard</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">মেম্বাররা মেসের সার্বিক অবস্থা (খরচ, জমা টাকা, বাজার তালিকা) রিয়েল-টাইমে দেখতে পাবেন। এতে স্বচ্ছতা বজায় থাকে।</p>
                </div>

                <!-- Step 6 -->
                <div class="step-card p-8 rounded-[2.5rem] relative group border-red-100">
                    <div class="icon-box w-14 h-14 text-white rounded-2xl flex items-center justify-center font-bold text-2xl shadow-lg mb-6 group-hover:scale-110 transition" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">6</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Manager Resign & PDF</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">দায়িত্ব হস্তান্তরের সময় সিস্টেম অটোমেটিক পুরো মাসের তথ্য একটি PDF Report হিসেবে সেভ করে রাখবে।</p>
                </div>

            </div>

            <!-- Call to Action -->
            <div class="mt-20 p-12 bg-white rounded-[3rem] text-center border border-gray-100 shadow-xl shadow-blue-500/5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1.5 icon-box"></div>
                <h4 class="text-3xl font-black text-gray-900 mb-4">Ready to Setup Your Mess?</h4>
                <p class="text-gray-500 mb-8">আজই আপনার মেসের ডিজিটাল যাত্রা শুরু করুন।</p>
                <a href="modules/auth/register.php" class="inline-block icon-box text-white px-12 py-4 rounded-2xl font-bold hover:shadow-2xl hover:scale-105 transition transform duration-300">
                    Create Mess Profile Now
                </a>
            </div>
        </div>
    </section>
</div>

<?php include_once INCLUDES_PATH . 'footer.php'; ?>