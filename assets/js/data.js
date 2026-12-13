// assets/js/data.js

document.addEventListener('DOMContentLoaded', () => {
    const themeBtn = document.getElementById('themeToggleBtn');
    const themeIcon = document.getElementById('themeIcon');
    const htmlNode = document.documentElement;
    
    if (themeBtn && themeIcon) {
        const updateBtnVisual = (isLight) => { 
            if (isLight) { 
                themeIcon.className = 'bi bi-moon-fill';
                htmlNode.style.setProperty('--close-filter', 'none'); 
            } else { 
                themeIcon.className = 'bi bi-sun-fill'; 
                htmlNode.style.setProperty('--close-filter', 'invert(1) grayscale(100%) brightness(200%)');
            } 
        };
        
        const currentTheme = localStorage.getItem('spk_theme');
        updateBtnVisual(currentTheme === 'light');
        
        themeBtn.addEventListener('click', () => {
            const isCurrentlyLight = htmlNode.getAttribute('data-theme') === 'light';
            if (isCurrentlyLight) { 
                htmlNode.removeAttribute('data-theme'); 
                localStorage.setItem('spk_theme', 'dark'); 
                updateBtnVisual(false); 
            } else { 
                htmlNode.setAttribute('data-theme', 'light'); 
                localStorage.setItem('spk_theme', 'light'); 
                updateBtnVisual(true); 
            }
        });
    }
});

function confirmDelete(id, namaLokasi) {
    document.getElementById('deleteLocationName').innerText = namaLokasi;
    document.getElementById('btnConfirmDelete').href = 'data.php?delete=' + id;
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    deleteModal.show();
}