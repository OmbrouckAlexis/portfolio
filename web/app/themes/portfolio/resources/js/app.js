import.meta.glob([
  '../images/**',
  '../fonts/**',
]);

// Gérer l'ouverture/fermeture du menu dropdown mobile
document.addEventListener('DOMContentLoaded', function() {
  // Menu mobile toggle
  const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
  const mobileMenuDropdown = document.querySelector('.mobile-menu-dropdown');
  
  if (mobileMenuToggle && mobileMenuDropdown) {
    mobileMenuToggle.addEventListener('click', function() {
      mobileMenuDropdown.classList.toggle('hidden');
    });
    
    // Fermer le menu quand on clique en dehors
    document.addEventListener('click', function(event) {
      if (!mobileMenuToggle.contains(event.target) && !mobileMenuDropdown.contains(event.target)) {
        mobileMenuDropdown.classList.add('hidden');
      }
    });
  }
});