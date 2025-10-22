// Sélectionner les éléments
const filterOpen = document.querySelector('#filters-open');
const filterClose = document.querySelector('#filters-close');
const filtersContainer = document.querySelector('.filters-container');

// Ouvrir au clic sur le bouton d'ouverture
if (filterOpen && filtersContainer) {
  filterOpen.addEventListener('click', function(e) {
    e.preventDefault();
    filtersContainer.classList.add('filters-container--open');
  });
}

// Fermer au clic sur le bouton de fermeture
if (filterClose && filtersContainer) {
  filterClose.addEventListener('click', function(e) {
    e.preventDefault();
    filtersContainer.classList.remove('filters-container--open');
  });
}