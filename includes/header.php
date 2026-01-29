<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Include helper functions
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $title ?></title>
  <meta name="description" content="Save, organize, rate, and cherish your favorite recipes forever — completely free." />

  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
          },
          colors: {
            primary: '#E76F51',    // Warm coral (food-friendly)
            secondary: '#F4A261',  // Soft orange
            accent: '#2A9D8F',     // Teal accent
            dark: '#264653',
          }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>


<body class="bg-gray-50 text-gray-800">

<!-- Toast Container -->
<div id="toastContainer" class="fixed top-4 right-4 z-[60] space-y-3 pointer-events-none">
  <!-- Toasts will be inserted here -->
</div>
<script>
// Toast configuration
const TOAST_CONFIG = {
  duration: 5000,
  maxToasts: 3,
};

const TOAST_TYPES = {
  success: { bgColor: 'bg-green-500', icon: 'fa-check-circle', iconBg: 'bg-green-600' },
  error: { bgColor: 'bg-red-500', icon: 'fa-times-circle', iconBg: 'bg-red-600' },
  warning: { bgColor: 'bg-yellow-500', icon: 'fa-exclamation-triangle', iconBg: 'bg-yellow-600' },
  info: { bgColor: 'bg-blue-500', icon: 'fa-info-circle', iconBg: 'bg-blue-600' },
};

function showToast(message, type = 'info', duration = TOAST_CONFIG.duration) {
  const container = document.getElementById('toastContainer');
  
  const existingToasts = container.querySelectorAll('.toast');
  if (existingToasts.length >= TOAST_CONFIG.maxToasts) {
    existingToasts[0].remove();
  }
  
  const config = TOAST_TYPES[type] || TOAST_TYPES.info;
  const toast = document.createElement('div');
  toast.className = `toast ${config.bgColor} text-white rounded-xl shadow-2xl overflow-hidden transform transition-all duration-300`;
  toast.style.minWidth = '320px';
  toast.style.maxWidth = '420px';
  toast.style.animation = 'slideInRight 0.3s ease-out';
  
  toast.innerHTML = `
    <div class="flex items-start p-4 gap-3">
      <div class="flex-shrink-0">
        <div class="w-10 h-10 ${config.iconBg} rounded-lg flex items-center justify-center">
          <i class="fas ${config.icon} text-xl"></i>
        </div>
      </div>
      <div class="flex-1 pt-1">
        <p class="font-medium leading-relaxed">${escapeHtml(message)}</p>
      </div>
      <button onclick="dismissToast(this)" class="flex-shrink-0 ml-2 p-1 hover:bg-white/20 rounded-lg transition-colors" style="pointer-events: auto;">
        <i class="fas fa-times text-lg"></i>
      </button>
    </div>
    <div class="h-1 bg-white/30">
      <div class="h-full bg-white" style="animation: progressBar ${duration}ms linear forwards;"></div>
    </div>
  `;
  
  toast.style.pointerEvents = 'auto';
  container.appendChild(toast);
  
  const timeoutId = setTimeout(() => dismissToast(toast), duration);
  toast.dataset.timeoutId = timeoutId;
  
  toast.addEventListener('click', (e) => {
    if (!e.target.closest('button')) {
      dismissToast(toast);
    }
  });
}

function dismissToast(toastOrButton) {
  const toast = toastOrButton.closest ? toastOrButton.closest('.toast') : toastOrButton;
  if (!toast) return;
  
  if (toast.dataset.timeoutId) {
    clearTimeout(parseInt(toast.dataset.timeoutId));
  }
  
  toast.style.animation = 'slideOutRight 0.3s ease-in';
  setTimeout(() => toast.remove(), 300);
}

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Display PHP flash messages
document.addEventListener('DOMContentLoaded', function() {
  <?php if (isset($_SESSION['flash_messages']) && !empty($_SESSION['flash_messages'])): ?>
    <?php foreach ($_SESSION['flash_messages'] as $flash): ?>
      showToast(<?= json_encode($flash['message']) ?>, <?= json_encode($flash['type']) ?>);
    <?php endforeach; ?>
    <?php unset($_SESSION['flash_messages']); ?>
  <?php endif; ?>
});
</script>

<!-- Toast Animations -->
<style>
  @keyframes slideInRight {
    from { transform: translateX(400px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
  
  @keyframes slideOutRight {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(400px); opacity: 0; }
  }
  
  @keyframes progressBar {
    from { width: 100%; }
    to { width: 0%; }
  }

  @media (max-width: 640px) {
    #toastContainer {
      left: 1rem;
      right: 1rem;
      top: 1rem;
    }
  }
</style>
<!--  -->


