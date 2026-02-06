import './styles/app.css'

// Basic frontend JS for UI interactions
document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('[data-sidebar-toggle]');
  const sidebar = document.querySelector('.sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('hidden'));
  }
});
