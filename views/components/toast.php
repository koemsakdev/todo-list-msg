<?php
function createToast($type, $title, $message) {
    // Define color and icon based on toast type
    $bgColor = 'bg-emerald-100';
    $textColor = 'text-emerald-500';
    $iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 ' . $textColor . '"><polyline points="20 6 9 17 4 12"></polyline></svg>';

    if ($type === 'error') {
        $bgColor = 'bg-rose-100';
        $textColor = 'text-rose-500';
        $iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 ' . $textColor . '"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
    }
    return '
    <div id="toast-' . uniqid() . '" class="toast-container fixed bottom-4 right-4 z-50 max-w-sm w-full" data-type="' . $type . '">
        <div class="bg-white p-4 rounded-xl shadow-2xl flex items-start space-x-4">
            <!-- Icon -->
            <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-full ' . $bgColor . '">
                ' . $iconSvg . '
            </div>
            <!-- Content -->
            <div class="flex-1">
                <h4 class="text-sm font-semibold text-gray-900">' . htmlspecialchars($title) . '</h4>
                <p class="mt-1 text-sm text-gray-500">' . htmlspecialchars($message) . '</p>
            </div>
            <!-- Close button -->
            <button class="text-gray-400 hover:text-gray-600 transition-colors duration-200" onclick="hideToast(this.closest(\'.toast-container\'))">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>';
}
?>