<?php
if (!isset($_SESSION['flash_message'])) {
    return;
}

$msg = $_SESSION['flash_message'];
unset($_SESSION['flash_message']);

$type = strtolower((string) ($msg['type'] ?? 'info'));
$text = (string) ($msg['text'] ?? '');

$styles = [
    'success' => 'bg-emerald-500',
    'danger' => 'bg-rose-500',
    'info' => 'bg-blue-500',
    'warning' => 'bg-amber-500',
];

$labels = [
    'success' => 'Success',
    'danger' => 'Error',
    'info' => 'Info',
    'warning' => 'Warning',
];

$bgColor = $styles[$type] ?? $styles['info'];
$label = $labels[$type] ?? $labels['info'];
?>

<div id="flash-message" class="fixed top-24 right-5 z-[9999] transform transition-all duration-500 translate-x-0 opacity-100">
    <div class="<?= h($bgColor); ?> text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-4 min-w-[300px] max-w-md">
        <div class="bg-white/20 p-2 rounded-full">
            <?php if ($type === 'success'): ?>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <?php else: ?>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <?php endif; ?>
        </div>

        <div class="flex-1">
            <p class="font-bold text-sm uppercase tracking-wider"><?= h($label); ?></p>
            <p class="text-white/90 text-sm"><?= h($text); ?></p>
        </div>

        <button type="button" onclick="closeFlash()" class="hover:bg-white/10 p-1 rounded-lg transition" aria-label="Close message">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
</div>

<script>
    function closeFlash() {
        const el = document.getElementById('flash-message');
        if (!el) return;
        el.style.transform = 'translateX(100%)';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    }

    setTimeout(closeFlash, 5000);
</script>
