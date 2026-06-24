// ===== ACCOUNT DROPDOWN =====
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.querySelector('.gebruiker-btn');
    const dropdown = document.getElementById('gebruikerDropdown');

    if (btn && dropdown) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = dropdown.classList.toggle('open');
            btn.setAttribute('aria-expanded', isOpen);
        });

        // Sluit bij klik buiten het menu
        document.addEventListener('click', () => {
            dropdown.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        });

        // Sluit niet bij klik binnen het dropdown
        dropdown.addEventListener('click', (e) => e.stopPropagation());
    }
});

// ===== WACHTWOORD TONEN/VERBERGEN =====
function toggleWachtwoord(veldId) {
    const veld = document.getElementById(veldId);
    if (!veld) return;
    veld.type = veld.type === 'password' ? 'text' : 'password';
}

// ===== FLASH MELDINGEN =====
document.addEventListener('DOMContentLoaded', () => {
    // Auto-hide success meldingen na 5 seconden
    document.querySelectorAll('.melding-succes').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });

    // Betaal optie highlight
    document.querySelectorAll('.betaal-optie input[type=radio]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.betaal-optie').forEach(opt => {
                opt.style.borderColor = 'var(--rand)';
                opt.style.background = '';
            });
            if (radio.checked) {
                radio.closest('.betaal-optie').style.borderColor = 'var(--oranje)';
                radio.closest('.betaal-optie').style.background = 'var(--crème)';
            }
        });
    });

    // Winkelwagen teller live bijwerken
    const aantalSpan = document.getElementById('winkelwagenAantal');
    if (aantalSpan) {
        const wagen = JSON.parse(sessionStorage.getItem('ww_preview') || '[]');
    }

    // Zoekbalk: Enter snel zoeken
    const zoekInput = document.querySelector('.zoek-balk input');
    if (zoekInput) {
        zoekInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                zoekInput.closest('form').submit();
            }
        });
    }
});

// ===== FILTER CHIPS ANIMATION =====
document.querySelectorAll('.filter-chip').forEach(chip => {
    chip.addEventListener('click', function(e) {
        // Voeg visuele feedback toe vóór de pagina laadt
        document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('actief'));
        this.classList.add('actief');
    });
});

// ===== BOEK KAART HOVER =====
document.querySelectorAll('.boek-kaart').forEach(kaart => {
    kaart.addEventListener('mouseenter', function() {
        this.style.willChange = 'transform';
    });
    kaart.addEventListener('mouseleave', function() {
        this.style.willChange = 'auto';
    });
});

// ===== SMOOTH SCROLL =====
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const doel = document.querySelector(a.getAttribute('href'));
        if (doel) {
            e.preventDefault();
            doel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
