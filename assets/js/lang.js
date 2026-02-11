const buttons = document.querySelectorAll("[data-lang]");
const nodes = Array.from(document.querySelectorAll("[data-en]"));

function applyLang(lang) {
  nodes.forEach(el => {
    // Determine the next text.
    // If the data attribute for the selected language is present, use it.
    // Otherwise fallback to the English text (data-en).
    let next = el.dataset[lang];
    if (!next) {
        // Fallback to English if translation is missing
        next = el.dataset.en; 
    }
    
    if (typeof next === "string") {
        // If element is an input or textarea, set placeholder
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            el.placeholder = next;
        } else {
            // Otherwise set textContent
            el.textContent = next;
        }
    }
  });

  // Update HTML lang attribute
  document.documentElement.lang = lang;

  // Update active button state
  buttons.forEach(btn => {
      if (btn.dataset.lang === lang) {
          btn.classList.add("active");
      } else {
          btn.classList.remove("active");
      }
  });
}

function switchLang(lang) {
  // 1) OUT: animate out
  nodes.forEach(el => {
    el.classList.add("lang-out");
    el.classList.remove("lang-in");
  });

  // 2) Change text halfway through animation
  window.setTimeout(() => {
    applyLang(lang);

    // Save preference
    localStorage.setItem('language', lang);

    // 3) IN: animate in
    nodes.forEach(el => {
      el.classList.remove("lang-out");
      el.classList.add("lang-in");
    });
  }, 160);
}

// Event Listeners for buttons
buttons.forEach(btn => {
  btn.addEventListener("click", () => {
    const selectedLang = btn.dataset.lang;
    switchLang(selectedLang);
  });
});

// Initialization Logic
// 1. Check LocalStorage.
// 2. If nothing in LocalStorage, default to "en".
const savedLang = localStorage.getItem('language') || 'en';

// Apply the language immediately (without animation for initial load)
applyLang(savedLang);

// Add initial animation class
nodes.forEach(el => el.classList.add("lang-in"));
