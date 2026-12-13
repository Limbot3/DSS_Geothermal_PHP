// assets/js/index.js

const navbar = document.getElementById('mainNav');
const navIcon = document.getElementById('navIcon');

window.addEventListener('scroll', function() { 
    if (window.scrollY > 50) { 
        navbar.classList.add('scrolled'); navIcon.style.color = '#2563eb';
    } else { 
        navbar.classList.remove('scrolled'); navIcon.style.color = '#60a5fa';
    } 
});

function togglePassword() {
    const passwordInput = document.getElementById('password'); const toggleIcon = document.getElementById('toggleIcon');
    if (passwordInput.disabled) return;
    if (passwordInput.type === 'password') { passwordInput.type = 'text'; toggleIcon.classList.remove('bi-eye-slash-fill'); toggleIcon.classList.add('bi-eye-fill'); toggleIcon.style.color = '#2563eb'; } 
    else { passwordInput.type = 'password'; toggleIcon.classList.remove('bi-eye-fill'); toggleIcon.classList.add('bi-eye-slash-fill'); toggleIcon.style.color = '#64748b'; }
}

const loginForm = document.getElementById('loginForm');
if(loginForm) {
    loginForm.addEventListener('submit', function() {
        const btn = document.getElementById('loginBtn'); 
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memverifikasi...'; 
        btn.style.pointerEvents = 'none';
    });
}

// LOGIKA LIMBOT CHATBOT
const chatWidget = document.getElementById('chatWidget');
const chatBody = document.getElementById('chatBody');
const typingIndicator = document.getElementById('typingIndicator');
const chatToggleBtn = document.getElementById('chatToggleBtn');

const chatData = {
    'hibrida': {
        user: "Limbot, tolong jelaskan secara teknis tentang Metode Hibrida Terpadu.",
        bot: "Tentu saja! Pendekatan hibrida ini dirancang untuk menghilangkan bias subjektif sekaligus menjaga akurasi matematis:<br><br><b>1. AHP (Analytic Hierarchy Process)</b><br>Menangani perhitungan preferensi pakar (subyektif). AHP menguji <b>Rasio Konsistensi (CR < 0.1)</b> untuk memastikan penilaian analis logis dan tidak asal-asalan.<br><br><b>2. SAW (Simple Additive Weighting)</b><br>Menangani sisi komputasi (obyektif). Data lapangan (seperti Suhu dan Luas) dinormalisasi untuk mencari skor <b>Preferensi Akhir (V)</b>.<br><br>Kombinasi keduanya membuat keputusan pelelangan WKP menjadi mutlak dan akurat."
    },
    'veto': {
        user: "Bagaimana mekanisme Sistem Veto Hukum bekerja?",
        bot: "Sistem Veto adalah pelindung regulasi tata ruang kita yang didasarkan pada <b>UU No. 21 Tahun 2014</b> tentang Panas Bumi.<br><br><b>Algoritma Boolean:</b><br>Jika titik koordinat prospek menabrak garis poligon <b>Kawasan Cagar Alam</b>, Limbot akan menginterupsi komputasi dan menjatuhkan pengali <span class='text-danger fw-bold'>0.00</span>. Wilayah tersebut otomatis dieliminasi dari perankingan berapapun besar potensi megawatt-nya.<br><br>Untuk kawasan bersyarat seperti Taman Wisata Alam (TWA), sistem akan merender warna peringatan <i>(amber/orange)</i> di atas WebGIS."
    },
    'geospasial': {
        user: "Apa saja parameter Kalibrasi Geospasial yang dievaluasi?",
        bot: "Limbot mengekstrak 4 Kriteria Fundamental yang sifatnya <i>Benefit</i> (semakin besar nilainya, semakin baik):<br><br><b>C1: Cadangan (MWe)</b> - Kapasitas listrik terduga.<br><b>C2: Suhu Permukaan (°C)</b> - Deteksi termal dari manifestasi (mata air/fumarol).<br><b>C3: Suhu Reservoir (°C)</b> - Estimasi suhu sub-surface (bawah tanah).<br><b>C4: Luas Prospek (km²)</b> - Delineasi untuk kelayakan komersial.<br><br>Hasil kalibrasi ini akan dirender secara interaktif menggunakan <b>Poligon GeoJSON</b> di panel eksekutif."
    }
};

function toggleChat() {
    chatWidget.classList.toggle('active');
    if (chatWidget.classList.contains('active')) {
        chatToggleBtn.innerHTML = '<i class="bi bi-x-lg"></i>';
    } else {
        chatToggleBtn.innerHTML = '<i class="bi bi-robot"></i>';
    }
}

function triggerChat(key) {
    if (!chatWidget.classList.contains('active')) {
        toggleChat();
    }

    appendMessage('user', chatData[key].user);

    chatBody.appendChild(typingIndicator);
    typingIndicator.style.display = 'flex';
    scrollToBottom();

    setTimeout(() => {
        typingIndicator.style.display = 'none';
        appendMessage('bot', chatData[key].bot);
    }, 1200); 
}

function appendMessage(sender, text) {
    const wrapperDiv = document.createElement('div');
    wrapperDiv.className = `chat-bubble-wrapper wrapper-${sender}`;
    
    let innerHTML = '';
    if (sender === 'bot') {
        innerHTML = `
            <div class="chat-bot-icon"><i class="bi bi-robot"></i></div>
            <div class="chat-bubble bubble-bot">${text}</div>
        `;
    } else {
        innerHTML = `<div class="chat-bubble bubble-user">${text}</div>`;
    }
    
    wrapperDiv.innerHTML = innerHTML;
    chatBody.insertBefore(wrapperDiv, typingIndicator);
    scrollToBottom();
}

function scrollToBottom() {
    chatBody.scrollTop = chatBody.scrollHeight;
}