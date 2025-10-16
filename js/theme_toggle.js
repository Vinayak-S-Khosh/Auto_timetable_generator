/*.addEventListener('DOMContentLoaded', () => {
    const theme = localStorage.getItem('theme');
    if (theme === 'grey') {
        document.body.classList.add('grey-theme');
        const icon = document.querySelector('.fa-moon');
        if (icon) icon.classList.replace('fa-moon', 'fa-sun');
        const checkbox = document.getElementById('themeToggleCheckbox');
        if (checkbox) checkbox.checked = true;
    }
});

function toggleTheme() {
    document.body.classList.toggle('grey-theme');
    const icon = document.querySelector('.top-nav a:nth-child(3) i'); // icon in navbar
    const checkbox = document.getElementById('themeToggleCheckbox');   // switch on index

    if (document.body.classList.contains('grey-theme')) {
        localStorage.setItem('theme', 'grey');
        if (icon) icon.classList.replace('fa-moon', 'fa-sun');
        if (checkbox) checkbox.checked = true;
    } else {
        localStorage.setItem('theme', 'light');
        if (icon) icon.classList.replace('fa-sun', 'fa-moon');
        if (checkbox) checkbox.checked = false;
    }
}
