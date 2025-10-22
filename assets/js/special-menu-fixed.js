document.addEventListener('DOMContentLoaded', () => {
  
  // Cible le premier <wp-block-template-part>
  const tplPart = document.querySelector('.wp-site-blocks>.wp-block-template-part');

  if (!tplPart) return;

  // Applique la classe dès le chargement
  tplPart.classList.add('fixed');

  // Gestion du scroll
  let lastKnown = window.scrollY;
  
  const toggleFixed = () => {
    // Calcul de 81vh - 50px
    const limit = (window.innerHeight * 0.81) - 100;
    const current = window.scrollY;

    // On ne fait un changement que si on a franchi la limite
    if (lastKnown <= limit && current > limit) {
      tplPart.classList.remove('fixed');
    } else if (lastKnown > limit && current <= limit) {
      tplPart.classList.add('fixed');
    }
    lastKnown = current;
  };

  window.addEventListener('scroll', toggleFixed, { passive: true });
});


/**
 * Remplace l’espace insécable (&nbsp;) AVANT tout signe de ponctuation
 * dans les blocs .wp-block-heading
 */
function protectPunctuationSpaces() {
  const punctuations = /[;:!?»]/;          // adapte la liste à ton besoin
  document.querySelectorAll('.wp-block-heading').forEach(h => {
    // on travaille sur le texte brut pour ne pas casser les balises internes
    h.innerHTML = h.innerHTML.replace(
      // espace suivi d’un des caractères de ponctuation
      new RegExp(`\\s(?=${punctuations.source})`, 'g'),
      '&nbsp;'
    );
  });
}

/* ----- Exécution ----- */
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', protectPunctuationSpaces);
} else {
  protectPunctuationSpaces();
}