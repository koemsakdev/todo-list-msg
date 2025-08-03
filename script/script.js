function hideToast(toast) {
  toast.style.opacity = "0";
  toast.style.transform = "translateX(100%)";
  setTimeout(() => toast.remove(), 300);
}

// Optionally auto-hide toast after 4 seconds
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".toast-container").forEach((toast) => {
    setTimeout(() => {
      hideToast(toast);
    }, 4000);
  });
});
