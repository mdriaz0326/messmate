<?php
// Include the database connection and header
require_once 'includes/init.php';
include_once INCLUDES_PATH . 'header.php';
?>

<!-- Hero Section with Premium Gradient -->
<section class="pt-32 pb-20 bg-gradient-to-b from-blue-50 to-white">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 mb-6 leading-tight">
            Manage Your Mess Life <br>
            <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">With Zero Effort</span>
        </h1>
        <p class="text-lg text-gray-600 mb-10 max-w-2xl mx-auto">
            MessMate is the ultimate solution for meal tracking, expense management, and member coordination. Accurate, transparent, and modern.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="<?php echo BASE_URL; ?>guideline.php" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-xl shadow-blue-200">Get Started</a>
            <a href="#features" class="bg-white text-gray-700 border border-gray-200 px-8 py-4 rounded-2xl font-bold hover:bg-gray-50 transition">View Facilities</a>
        </div>
    </div>
</section>

<!-- Quick Stats Section (Dashboard Overview) -->
<section class="py-12">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Stat Card 1 -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <p class="text-sm text-gray-500 font-medium mb-1">Total Meal Rate</p>
                <h3 class="text-3xl font-bold text-gray-800">৳ <span class="stat-number" data-target="45.50">0</span></h3>
                <div class="mt-2 text-green-500 text-xs font-bold">↑ Updated today</div>
            </div>
            <!-- Stat Card 2 -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <p class="text-sm text-gray-500 font-medium mb-1">Total Deposit</p>
                <h3 class="text-3xl font-bold text-blue-600">৳ <span class="stat-number" data-target="12400">0</span></h3>
            </div>
            <!-- Stat Card 3 -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <p class="text-sm text-gray-500 font-medium mb-1">Total Expenses</p>
                <h3 class="text-3xl font-bold text-red-500">৳ <span class="stat-number" data-target="8200">0</span></h3>
            </div>
            <!-- Stat Card 4 -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <p class="text-sm text-gray-500 font-medium mb-1">Active Members</p>
                <h3 class="text-3xl font-bold text-gray-800"><span class="stat-number" data-target="12">0</span></h3>
            </div>
        </div>
    </div>
</section>

<!-- Facilities / Features Section -->
<section id="features" class="py-20 bg-white">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-12">System Facilities</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <!-- Facility 1 -->
            <div class="group">
                <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold mb-3">Instant Meal Count</h4>
                <p class="text-gray-500">Easily update daily meals for every member with a clean interface.</p>
            </div>
            <!-- Facility 2 -->
            <div class="group">
                <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold mb-3">Expense Tracking</h4>
                <p class="text-gray-500">Track every bazaar cost and utility bill with automated calculations.</p>
            </div>
            <!-- Facility 3 -->
            <div class="group">
                <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-purple-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 005.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold mb-3">Member Transparency</h4>
                <p class="text-gray-500">Every member can see the mess balance and meal rates in real-time.</p>
            </div>
        </div>
    </div>
</section>


<script>
    /*
     * Numerical Counter Animation
     * Animates numbers from 0 to target value when in viewport
     */
    const animateCounters = () => {
        const counters = document.querySelectorAll('.stat-number');
        const speed = 200; // The lower the speed, the faster the animation

        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;

                // Calculate increment step
                const inc = target / speed;

                if (count < target) {
                    // Add increment and recall the function
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 1);
                } else {
                    // Ensure the final number is exact (especially for decimals)
                    counter.innerText = target.toLocaleString();
                }
            };
            updateCount();
        });
    };

    // Intersection Observer to trigger animation when section is visible
    const observerOptions = {
        threshold: 0.5 // Trigger when 50% of the section is visible
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target); // Run only once
            }
        });
    }, observerOptions);

    // Observe the stats container
    const statsSection = document.querySelector('.grid-cols-1');
    if (statsSection) observer.observe(statsSection);
</script>

<?php
include_once INCLUDES_PATH . 'footer.php';
?>