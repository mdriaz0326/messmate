<?php 
require_once '../../includes/init.php'; 

// মেস লগইন চেক
require_mess_login();

include_once INCLUDES_PATH . 'header.php'; 
?>

<div class="bg-gray-50 min-h-screen pt-32 pb-20">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            
            <div class="text-center mb-10">
                <span class="inline-block px-4 py-1.5 bg-blue-100 text-blue-600 rounded-full text-xs font-bold tracking-widest uppercase mb-4">Step 02: Members</span>
                <h2 class="text-3xl font-black text-gray-900">
                    Manage Members for <span class="text-blue-600"><?= h($_SESSION['mess_name'] ?? ''); ?></span>
                </h2>
                <p class="text-gray-500 mt-2 italic">Note: Only one Manager can be assigned.</p>
            </div>

            <div id="memberCountSection" class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-gray-100 mb-6">
                <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-4">
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">How many members data to add?</label>
                        <input type="number" id="memberCount" min="1" max="50" placeholder="e.g. 5" 
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition font-bold">
                    </div>
                    <button type="button" onclick="generateFields()" class="w-full md:w-auto bg-blue-600 text-white px-10 py-4 rounded-2xl font-bold shadow-lg hover:bg-blue-700 transition">
                        Generate Fields
                    </button>
                </div>
            </div>

            <form action="process_add_members.php" method="POST" id="memberForm" class="hidden space-y-4">
                <?= csrf_field(); ?>
                <div id="fieldsContainer" class="space-y-4">
                    </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-5 rounded-2xl font-bold shadow-xl hover:-translate-y-1 transition duration-300">
                        Save Members & Proceed
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
function generateFields() {
    const count = document.getElementById('memberCount').value;
    const container = document.getElementById('fieldsContainer');
    const form = document.getElementById('memberForm');
    
    if (count < 1) {
        alert("Enter a valid number.");
        return;
    }

    container.innerHTML = ''; 
    
    for (let i = 1; i <= count; i++) {
        const fieldHTML = `
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4 relative member-card">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1 ml-1">Full Name *</label>
                    <input type="text" name="members[${i}][name]" required minlength="3" placeholder="Full Name (Min 3 chars)" 
                    class="member-name w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1 ml-1">Role *</label>
                    <select name="members[${i}][role]" required onchange="validateManager(this)"
                    class="role-select w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-blue-500 transition">
                        <option value="member">Member</option>
                        <option value="manager">Manager</option>
                        <option value="co-manager">Co-Manager</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1 ml-1">Phone Number</label>
                    <input type="text" name="members[${i}][phone]" placeholder="01XXXXXXXXX" 
                    class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-blue-500 transition">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', fieldHTML);
    }

    form.classList.remove('hidden');
}

// সাবমিট করার আগে নাম এবং ম্যানেজার চেক করা
document.getElementById('memberForm').onsubmit = function(e) {
    const names = document.querySelectorAll('.member-name');
    const roles = document.querySelectorAll('.role-select');
    let managerFound = false;

    // ১. নাম চেক (Min 3 Chars)
    for (let input of names) {
        if (input.value.trim().length < 3) {
            alert("Each member name must be at least 3 characters long!");
            input.focus();
            return false; 
        }
    }

    // ২. ম্যানেজার চেক (পুরো লিস্টে একজন ম্যানেজার থাকা নিশ্চিত করা)
    roles.forEach(s => {
        if (s.value === 'manager') managerFound = true;
    });

    if (!managerFound) {
        alert("Please assign at least one Manager from the list!");
        return false;
    }

    return true; 
};

// রোল ভ্যালিডেশন (আগের মতো)
function validateManager(selectElement) {
    if (selectElement.value === 'manager') {
        const allSelects = document.querySelectorAll('.role-select');
        let managerCount = 0;
        allSelects.forEach(s => { if (s.value === 'manager') managerCount++; });
        if (managerCount > 1) {
            alert("Only one Manager can be assigned per mess!");
            selectElement.value = 'member';
        }
    }
}
</script>

<?php include_once INCLUDES_PATH . 'footer.php'; ?>
