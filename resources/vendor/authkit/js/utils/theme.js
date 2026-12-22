// -------------------------------------
// Change Theme
// -------------------------------------
const htmlEl = document.documentElement;
const moonIcon = document.getElementById('moon-icon');
const sunIcon = document.getElementById('sun-icon');

function changeAuthkitTheme() {
    const newTheme = htmlEl.dataset.bsTheme === 'dark' ? 'light' : 'dark';

    htmlEl.dataset.bsTheme = newTheme;
    localStorage.setItem('authkit-theme', newTheme);

    updateThemeIcon(newTheme);
}


// -------------------------------------
// Update Icon
// -------------------------------------
function updateThemeIcon(theme) {
    moonIcon.classList.toggle('d-none', theme === 'dark');
    sunIcon.classList.toggle('d-none', theme === 'light');
}


// -------------------------------------
// Init Theme
// -------------------------------------
const currentTheme = localStorage.getItem('authkit-theme') || 'light';
htmlEl.dataset.bsTheme = currentTheme;
updateThemeIcon(currentTheme);



window.changeAuthkitTheme = changeAuthkitTheme;