// -------------------------------------
// State
// -------------------------------------
let currentPage = null;
const SCROLL_OFFSET = 88; // ارتفاع نوار بالایی + فاصله


// -------------------------------------
// Scroll To Hash
// -------------------------------------
function scrollToHash(smooth = true) {
    if (!location.hash) {
        window.scrollTo({ top: 0, behavior: 'instant' });
        return;
    }

    const target = document.getElementById(decodeURIComponent(location.hash.slice(1)));

    if (!target) return;

    window.scrollTo({
        top: target.getBoundingClientRect().top + window.scrollY - SCROLL_OFFSET,
        behavior: smooth ? 'smooth' : 'instant'
    });
}


// -------------------------------------
// Load Page
// -------------------------------------
async function loadPage(page, updateHistory = true, hash = '') {
    const content = document.getElementById('page-content');

    try {
        const response = await fetch(`pages/${page}.html`);

        if (!response.ok) throw new Error('Page not found');

        const html = await response.text();
        content.innerHTML = html;
        currentPage = page;

        const title = content.querySelector('[data-title]')?.dataset.title || 'مستندات';

        document.getElementById('page-title').textContent = title;
        document.title = `${title} | Laravel AuthKit`;

        if (updateHistory) {
            history.pushState({ page }, '', `?page=${page}${hash}`);
        }

        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.classList.toggle('active', link.dataset.page === page);
        });

        requestAnimationFrame(() => scrollToHash(false));

    } catch {
        content.innerHTML = `
            <div class="alert alert-danger">
                صفحه موردنظر پیدا نشد.
            </div>
        `;
    }
}


// -------------------------------------
// Page Navigation
// -------------------------------------
document.addEventListener('click', event => {
    const link = event.target.closest('a[data-page]');

    if (!link) return;

    event.preventDefault();

    if (link.dataset.page === currentPage && !link.hash) {
        window.scrollTo({ top: 0, behavior: 'instant' });
    } else {
        loadPage(link.dataset.page, true, link.hash);
    }

    closeSidebar();
});


// -------------------------------------
// Browser History
// -------------------------------------
window.addEventListener('popstate', () => {
    const page = new URLSearchParams(location.search).get('page') || 'introduction';

    // جابه‌جایی بین بخش‌های همان صفحه (لینک‌های #) نیازی به بارگذاری مجدد ندارد
    if (page === currentPage) {
        scrollToHash();
        return;
    }

    loadPage(page, false);
});


// -------------------------------------
// Sidebar
// -------------------------------------
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');

function openSidebar() {
    sidebar?.classList.add('show');
    overlay?.classList.add('show');
}

function closeSidebar() {
    sidebar?.classList.remove('show');
    overlay?.classList.remove('show');
}

function initSidebar() {
    document.getElementById('menuToggle')?.addEventListener('click', openSidebar);
    overlay?.addEventListener('click', closeSidebar);
}


// -------------------------------------
// Theme
// -------------------------------------
function initTheme() {
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    const moonIcon = document.getElementById('moonIcon');
    const sunIcon = document.getElementById('sunIcon');

    let savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem('authkit-docs-theme') || 'light';
    } catch { }

    function setTheme(theme) {
        html.setAttribute('data-bs-theme', theme);

        moonIcon?.classList.toggle('d-none', theme === 'dark');
        sunIcon?.classList.toggle('d-none', theme === 'light');

        try {
            localStorage.setItem('authkit-docs-theme', theme);
        } catch { }
    }

    themeToggle?.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-bs-theme');

        setTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    setTheme(savedTheme);
}


// -------------------------------------
// Initialize
// -------------------------------------
const initialPage = new URLSearchParams(location.search).get('page') || 'introduction';

loadPage(initialPage, false);

initSidebar();
initTheme();
