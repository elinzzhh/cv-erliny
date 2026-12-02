/* =================================================
   1. Variabel dan DOM Selection
================================================= */
const darkModeToggle = document.getElementById('darkModeToggle');
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');
const contactForm = document.getElementById('contactForm');
const formStatus = document.getElementById('formStatus');
const accordionHeaders = document.querySelectorAll('.accordion-header');
const skillBoxes = document.querySelectorAll('.skill-box');

/* =================================================
   2. Function Buatan Sendiri
================================================= */
function setFormMessage(text, isSuccess) {
    if (!formStatus) return;
    formStatus.textContent = text;
    if (isSuccess) {
        formStatus.style.color = '#A5D6A7';
    } else {
        formStatus.style.color = '#FF8A80';
    }
}

/* =================================================
   3. Event Listener
================================================= */

// A. EVENT 1: 'click' untuk Toggle Dark Mode
if (darkModeToggle) {
    darkModeToggle.addEventListener('click', function() {
        document.body.classList.toggle('dark-mode');

        if (document.body.classList.contains('dark-mode')) {
            darkModeToggle.textContent = '☀️ Light Mode';
        } else {
            darkModeToggle.textContent = '🌙 Dark Mode';
        }
    });
}

// B. EVENT 2: 'click' untuk Hamburger Menu Responsif
if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', function() {
        navLinks.classList.toggle('active');
    });

    navLinks.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
            navLinks.classList.remove('active');
        });
    });
}

// C. EVENT 3: 'click' untuk Accordion (Sembunyikan/Tampilkan Pengalaman & Pendidikan)
accordionHeaders.forEach(function(header) {
    header.addEventListener('click', function() {
        const content = this.nextElementSibling;
        if (!content) return;
        content.classList.toggle('show');

        const icon = this.querySelector('.icon-toggle');
        if (icon) {
            if (content.classList.contains('show')) {
                icon.style.transform = 'rotate(180deg)';
            } else {
                icon.style.transform = 'rotate(0deg)';
            }
        }
    });
});

// D. EVENT 4: 'click' untuk Buka/Tutup Detail Skill & Highlight
skillBoxes.forEach(function(box) {
    box.addEventListener('click', function() {
        this.classList.toggle('active');

        const icon = this.querySelector('.icon-toggle');
        if (icon) {
            if (this.classList.contains('active')) {
                icon.style.transform = 'rotate(180deg)';
            } else {
                icon.style.transform = 'rotate(0deg)';
            }
        }
    });
});

// E. EVENT 5: 'submit' untuk Form Validasi
if (contactForm) {
    contactForm.addEventListener('submit', function(event) {
        const nameInput = document.getElementById('name') || document.getElementById('nama');
        const emailInput = document.getElementById('email');
        const subjekInput = document.getElementById('subjek');
        const messageInput = document.getElementById('message') || document.getElementById('pesan');

        const nameValue = nameInput ? nameInput.value.trim() : '';
        const emailValue = emailInput ? emailInput.value.trim() : '';
        const subjekValue = subjekInput ? subjekInput.value.trim() : '';
        const messageValue = messageInput ? messageInput.value.trim() : '';

        // Validasi 1: Field wajib tidak boleh kosong
        if (nameValue === '' || emailValue === '' || subjekValue === '' || messageValue === '') {
            event.preventDefault();
            setFormMessage('Gagal: Semua kolom (Nama, Email, Subjek, Pesan) wajib diisi!', false);
            return;
        }

        // Validasi 2: Format email harus mengandung '@'
        if (!emailValue.includes('@')) {
            event.preventDefault();
            setFormMessage('Gagal: Penulisan email tidak valid (harus mengandung karakter @).', false);
            return;
        }

        if (contactForm.getAttribute('data-mode') !== 'php') {
            event.preventDefault();
            setFormMessage('Berhasil: Pesan Anda berhasil dikirim!', true);
            contactForm.reset();
        }
    });
}