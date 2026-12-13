// assets/js/app.js

// VARIABEL GLOBAL PETA WEBGIS
let geoMap = null;
let mapMarkers = [];

let resultChart = null; 
let propChart = null;   
let fundChart = null; 
let currentRankingData = []; 
window.globalWeights = []; 

window.switchTab = function(tabId, el) {
    document.querySelectorAll('.tab-pane').forEach(tab => tab.style.display = 'none');
    document.querySelectorAll('.yt-tab').forEach(tab => tab.classList.remove('active'));
    document.getElementById(tabId).style.display = 'block';
    el.classList.add('active');
}

document.getElementById('ahpForm').addEventListener('submit', function(e) {
    e.preventDefault(); 
    
    const btn = document.getElementById('btnProses');
    const tbody = document.querySelector('#resultTable tbody');
    let matrixData;

    try {
        matrixData = JSON.parse(document.getElementById('matrixInput').value);
    } catch (err) {
        showAlert('danger', '<i class="bi bi-exclamation-triangle-fill me-2"></i> KESALAHAN FORMAT: Sintaks Matriks JSON tidak memenuhi standar.');
        return;
    }

    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> MEMPROSES ANALISIS...';
    btn.disabled = true;

    fetch('process.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ matrix: matrixData })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'error') {
            showAlert('danger', `<i class="bi bi-x-octagon-fill me-2"></i> OPERASI DITOLAK: ${data.message}`);
            tbody.innerHTML = `<tr><td colspan="4" class="text-center text-danger fw-bold py-4">${data.message}</td></tr>`;
        } else {
            showAlert('success', `<i class="bi bi-check-circle-fill me-2"></i> OTORISASI VALID: Rasio Konsistensi (CR) = ${data.cr}.`);
            currentRankingData = data.ranking;
            window.globalWeights = data.weights; 
            renderTable(data.ranking);
            renderChartAndReport(data.ranking); 
            renderTransparencyTables(data.ranking, data.weights, data.cr);
        }
    })
    .catch(error => {
        showAlert('danger', '<i class="bi bi-wifi-off me-2"></i> GANGGUAN SERVER: Lihat Console (F12) untuk detail error.');
        console.error("Detail Error:", error);
    })
    .finally(() => {
        btn.innerHTML = '<i class="bi bi-cpu-fill me-2" style="font-size: 1.1rem;"></i> EKSEKUSI ANALISIS HIBRIDA';
        btn.disabled = false;
    });
});

function showAlert(type, message) {
    const alertContainer = document.getElementById('alert-container');
    alertContainer.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show fw-bold shadow-sm d-flex align-items-center" role="alert" style="font-size: 0.85rem; letter-spacing: 0.5px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
}

function renderTable(ranking) {
    const tbody = document.querySelector('#resultTable tbody');
    tbody.innerHTML = '';
    
    ranking.forEach((item, index) => {
        let rankVisual = `<span class="badge bg-secondary bg-opacity-25 text-secondary border border-secondary border-opacity-25 px-2 py-1">${index + 1}</span>`;
        if (index === 0) rankVisual = `<span class="badge bg-primary px-2 py-1 shadow-sm text-white">1</span>`;
        else if (index === 1) rankVisual = `<span class="badge bg-info text-dark px-2 py-1 shadow-sm">2</span>`;
        else if (index === 2) rankVisual = `<span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-50 px-2 py-1">3</span>`;

        let statusRaw = item.status_lahan || item.status_lahan_teks || 'Tidak Diketahui';
        let statusText = statusRaw.toLowerCase();
        let badgeTheme = 'bg-info text-info border-info'; 
        
        if (statusText.includes('cagar alam') || statusText.includes('risiko tertinggi')) {
            badgeTheme = 'bg-danger text-danger border-danger';
        } else if (statusText.includes('taman wisata')) {
            badgeTheme = 'bg-warning text-warning border-warning';
        } else if (statusText.includes('apl') || statusText.includes('bersinggungan')) {
            badgeTheme = 'bg-success text-success border-success';
        }

        const locationName = item.nama_lokasi || 'Anonim';
        
        const clickableHTML = `
            <a href="javascript:void(0);" onclick="updateRadarChartByIndex(${index})" class="text-decoration-none" title="Lihat Detail Analisis Fundamental">
                <span class="fw-bold text-info" style="border-bottom: 1px solid rgba(14, 165, 233, 0.5); padding-bottom: 2px;">${locationName}</span>
            </a>
        `;

        const row = `<tr>
            <td class="fw-bold h6 align-middle">${rankVisual}</td>
            <td class="align-middle text-start ps-3">${clickableHTML}</td>
            <td class="align-middle">
                <span class="badge ${badgeTheme} bg-opacity-25 border border-opacity-50 fw-normal px-2 py-1 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.65rem;">
                    ${statusRaw}
                </span>
            </td>
            <td class="text-success-custom fw-bold h6 align-middle text-end pe-4">${parseFloat(item.skor_akhir || 0).toFixed(4)}</td>
        </tr>`;
        tbody.innerHTML += row;
    });
}

function renderChartAndReport(ranking) {
    try {
        document.getElementById('executiveSummary').style.setProperty('display', 'flex', 'important');
        document.getElementById('barChartContainer').style.display = 'block';
        document.getElementById('reportSection').style.display = 'block';
        
        // 1. Tampilkan Wadah Peta
        document.getElementById('mapContainer').style.display = 'block';

        // 2. Inisiasi Leaflet Map (Fokus ke NTT)
        if (!geoMap) {
            geoMap = L.map('geothermalMap').setView([-8.6, 121.0], 7);
            // Menggunakan Google Maps Hybrid (Satelit + Label Wilayah)
            L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                attribution: '© <a href="https://www.google.com/maps">Google Maps</a>',
                maxZoom: 20
            }).addTo(geoMap);
        }

        // Hapus Marker Lama
        mapMarkers.forEach(m => geoMap.removeLayer(m));
        mapMarkers = [];

        let amanCount = 0, warningCount = 0, vetoCount = 0;
        let topLocation = null;

        ranking.forEach(item => {
            let statusRaw = item.status_lahan || item.status_lahan_teks || '';
            let statusText = statusRaw.toLowerCase();
            let isVeto = statusText.includes('cagar alam') || statusText.includes('risiko tertinggi');

            if (isVeto) {
                vetoCount++;
            } else if (statusText.includes('taman wisata')) {
                warningCount++;
            } else {
                amanCount++;
            }

            if (!topLocation && !isVeto) {
                topLocation = item;
            }

            let pinColor = isVeto ? '#dc2626' : (statusText.includes('taman wisata') ? '#f59e0b' : '#10b981');

            // 3. Tancapkan PIN Titik Peta (Berdasarkan Lat/Long)
            if (item.latitude && item.longitude) {
                let customIcon = L.divIcon({
                    className: 'custom-pin',
                    html: `<div style="background-color: ${pinColor}; width: 16px; height: 16px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 10px ${pinColor};"></div>`,
                    iconSize: [16, 16],
                    iconAnchor: [8, 8]
                });

                let marker = L.marker([parseFloat(item.latitude), parseFloat(item.longitude)], {icon: customIcon}).addTo(geoMap);
                marker.bindPopup(`
                    <strong style="color: #0f172a; font-size:14px;">${item.nama_lokasi}</strong><br>
                    <span style="font-size:11px; color:#64748b;">Status: ${statusRaw}</span><br>
                    <span style="font-size:12px; font-weight:bold; color:#0284c7;">Skor SPK: ${parseFloat(item.skor_akhir).toFixed(4)}</span>
                `);
                mapMarkers.push(marker);
            }

            // 4. Gambar Poligon GeoJSON Lanjutan (Jika Tersedia)
            if (item.geojson_data) {
                try {
                    let geoData = JSON.parse(item.geojson_data);
                    
                    let geoLayer = L.geoJSON(geoData, {
                        style: {
                            color: pinColor,
                            weight: 2,
                            opacity: 0.8,
                            fillColor: pinColor,
                            fillOpacity: 0.35
                        }
                    }).addTo(geoMap);

                    // Tambahkan Pop-up saat poligon diklik
                    geoLayer.bindPopup(`
                        <div style="text-align:center;">
                            <strong style="color:#0f172a; font-size:12px;"><i class="bi bi-pentagon-fill"></i> Batas Wilayah: ${item.nama_lokasi}</strong><br>
                            <span class="badge bg-secondary mt-1" style="font-size:9px;">${statusRaw}</span>
                        </div>
                    `);
                    
                    mapMarkers.push(geoLayer); 
                } catch (e) {
                    console.error("Format GeoJSON tidak valid untuk: " + item.nama_lokasi);
                }
            }
        });

        // Paksa Peta Melakukan Rendering Ulang
        setTimeout(() => { geoMap.invalidateSize(); }, 300);

        const totalData = ranking.length;
        if (totalData === 0) return; 

        const amanPercent = ((amanCount / totalData) * 100).toFixed(1);
        const warningPercent = ((warningCount / totalData) * 100).toFixed(1);
        const vetoPercent = ((vetoCount / totalData) * 100).toFixed(1);

        document.getElementById('sumTotal').innerText = totalData;
        document.getElementById('sumAman').innerText = amanCount;
        document.getElementById('sumVeto').innerText = vetoCount;

        const barCtx = document.getElementById('rankingChart');
        if (resultChart) resultChart.destroy(); 
        const labels = ranking.map(item => item.nama_lokasi || 'Unk');
        const data = ranking.map(item => item.skor_akhir || 0);
        const bgColors = ranking.map(item => {
            let status = (item.status_lahan || item.status_lahan_teks || '').toLowerCase();
            if (status.includes('cagar alam') || status.includes('risiko tertinggi')) return 'rgba(220, 38, 38, 0.85)'; 
            if (status.includes('taman wisata')) return 'rgba(217, 119, 6, 0.85)'; 
            return 'rgba(16, 185, 129, 0.85)'; 
        });

        resultChart = new Chart(barCtx.getContext('2d'), {
            type: 'bar',
            data: { labels: labels, datasets: [{ label: 'Skor Kelayakan', data: data, backgroundColor: bgColors, borderRadius: 4 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8' } }, x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { weight: 'bold' } } } } }
        });

        const pieCtx = document.getElementById('proportionChart');
        if (propChart) propChart.destroy();
        propChart = new Chart(pieCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Layak Eksplorasi (APL)', 'Perhatian Khusus (TWA)', 'Veto Hukum Mutlak'],
                datasets: [{ data: [amanCount, warningCount, vetoCount], backgroundColor: ['#10b981', '#f59e0b', '#dc2626'], borderWidth: 0, hoverOffset: 4 }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', font: { size: 10 } } } } }
        });

        if (topLocation) {
            updateRadarChart(topLocation);
        } else {
            document.getElementById('fundamentalSection').style.display = 'none';
        }

        const recBox = document.getElementById('recommendationText');
        let recHTML = '';

        recHTML += `<li><i class="bi bi-journal-bookmark-fill text-primary mt-1"></i> <strong>A. Tinjauan Analisis Multi-Kriteria & Validitas Model</strong><br>
        Berdasarkan pemrosesan data geospasial menggunakan model <em>Decision Support System</em> (DSS) dengan arsitektur algoritma hibrida <strong>Analytic Hierarchy Process (AHP) dan Simple Additive Weighting (SAW)</strong>, sistem telah menyelesaikan komputasi terhadap <strong>${totalData} entitas prospek panas bumi</strong>. Matriks preferensi yang diinputkan dinyatakan sah dan dapat dipertanggungjawabkan secara matematis dengan perolehan nilai Rasio Konsistensi (CR) berada di bawah ambang batas toleransi (< 0.1). Hasil agregasi data mengidentifikasi <strong>${amanCount} wilayah (${amanPercent}%)</strong> berstatus Area Penggunaan Lain (APL) yang sepenuhnya steril (<em>clear and clean</em>) dari tumpang tindih kawasan hutan lindung, sehingga sangat direkomendasikan untuk pelelangan Wilayah Kerja Panas Bumi (WKP).</li>`;

        if (topLocation) {
            recHTML += `<li><i class="bi bi-award-fill text-success mt-1"></i> <strong>B. Resolusi Penetapan Prioritas Investasi Eksekutif (Peringkat I)</strong><br>
            Melalui kalkulasi normalisasi matriks dan pembobotan sensitivitas, sistem secara definitif merekomendasikan <strong>${topLocation.nama_lokasi}</strong> sebagai aset prioritas eksploitasi teratas (<em>Top-Tier Asset</em>) dengan pencapaian Nilai Preferensi Akhir <strong>V = ${parseFloat(topLocation.skor_akhir).toFixed(4)}</strong>. Kelayakan komersial entitas ini ditopang kuat oleh proyeksi cadangan terduga yang mencapai <strong>${topLocation.c1 || 0} MWe</strong>, terakumulasi dalam batas delineasi area seluas <strong>${topLocation.c4 || 0} km²</strong>. Karakteristik termodinamika yang impresif dikonfirmasi melalui letupan anomali suhu fluida permukaan yang menyentuh angka <strong>${topLocation.c2 || 0} °C</strong>. Data empiris tersebut merepresentasikan sistem geotermal bersuhu tinggi dengan prediksi temperatur <em>reservoir</em> bawah permukaan (<em>sub-surface</em>) pada titik optimum <strong>${topLocation.c3 || 0} °C</strong>, yang memenuhi spesifikasi ketat untuk konstruksi Pembangkit Listrik Tenaga Panas Bumi (PLTP) berteknologi <em>Flash Steam</em>.</li>`;
        }

        if (vetoCount > 0 || warningCount > 0) {
            recHTML += `<li><i class="bi bi-shield-lock-fill text-danger mt-1"></i> <strong>C. Penegakan Regulasi Tata Ruang & Mitigasi Risiko Ekologi</strong><br>
            Mesin analitik ini diprogram untuk tunduk penuh pada koridor Undang-Undang Nomor 21 Tahun 2014 tentang Panas Bumi. Algoritma pendeteksi benturan geospasial telah secara absolut menggugurkan <strong>${vetoCount} wilayah prospek (${vetoPercent}%)</strong> akibat keberadaannya di dalam zona larangan mutlak (Cagar Alam / Zona Inti Pelestarian). Seluruh entitas tersebut dijatuhi sanksi <strong>Veto Hukum (Skor Preferensi: 0.000)</strong> guna mendiskualifikasi segala bentuk upaya penerbitan Izin Panas Bumi (IPB). `;
            if (warningCount > 0) recHTML += `Lebih lanjut, diidentifikasi pula eksistensi <strong>${warningCount} wilayah bersyarat (${warningPercent}%)</strong> yang terkendala status Taman Wisata Alam (TWA). Pimpinan direktorat diwajibkan secara regulatif untuk menangguhkan operasi konstruksi berat di wilayah tersebut hingga konsorsium pengembang berhasil mengantongi dokumen Izin Pinjam Pakai Kawasan Hutan (IPPKH) yang diterbitkan secara sah oleh Kementerian Lingkungan Hidup dan Kehutanan (KLHK).`;
            recHTML += `</li>`;
        }
        
        recBox.innerHTML = recHTML;

        const strategyBox = document.getElementById('strategyRoadmap');
        if (topLocation) {
            let statusAman = topLocation.status_lahan_teks || topLocation.status_lahan || 'Area Penggunaan Lain (APL)'; 
            
            strategyBox.innerHTML = `
                <div class="roadmap-item">
                    <i class="bi bi-1-circle-fill roadmap-icon"></i>
                    <h6 class="fw-bold text-white text-uppercase mb-1" style="font-size: 0.85rem;">Fase I: Penugasan WKP & Manajemen Perizinan Lingkungan</h6>
                    <p class="small text-secondary mb-0 lh-base">Eskalasi pengajuan penetapan <strong>${topLocation.nama_lokasi}</strong> kepada Menteri ESDM sebagai Wilayah Kerja Panas Bumi (WKP) definitif, menyusul verifikasi status hukum lahannya yang telah terdaftar sebagai <strong>${statusAman}</strong>. Tahapan ini wajib diiringi dengan kompilasi Kerangka Acuan Analisis Dampak Lingkungan (KA-ANDAL) dan sosialisasi publik untuk mengamankan <em>Social License to Operate</em> (SLO).</p>
                </div>
                <div class="roadmap-item">
                    <i class="bi bi-2-circle-fill roadmap-icon"></i>
                    <h6 class="fw-bold text-white text-uppercase mb-1" style="font-size: 0.85rem;">Fase II: Investigasi Geosains Holistik (Survei 3G)</h6>
                    <p class="small text-secondary mb-0 lh-base">Pelelangan kontrak jasa konsultan Survei Terpadu Geologi, Geokimia, dan Geofisika (termasuk akuisisi data pencitraan <em>Magnetotelluric</em>). Operasi ini bertujuan mendelineasi anomali hambatan jenis tanah, memetakan geometri <em>clay cap</em> (batuan penudung), dan merumuskan model tentatif hidrotermal seluas <strong>${topLocation.c4 || 0} km²</strong> guna melokalisasi titik koordinat pengeboran di episentrum zona <em>upflow</em> bersuhu <strong>${topLocation.c3 || 0} °C</strong>.</p>
                </div>
                <div class="roadmap-item">
                    <i class="bi bi-3-circle-fill roadmap-icon"></i>
                    <h6 class="fw-bold text-white text-uppercase mb-1" style="font-size: 0.85rem;">Fase III: Pekerjaan Sipil Utama & Tajak Sumur Eksplorasi Dalam</h6>
                    <p class="small text-secondary mb-0 lh-base">Inisiasi paket pekerjaan infrastruktur pendukung, meliputi pembukaan akses manuver alat berat, penyediaan logistik sumber air bor (<em>water pond</em>), dan pemadatan tanah tapak landasan rig (<em>wellpad</em>). Segera dilanjutkan dengan proses tajak sumur eksplorasi dalam (<em>deep exploration drilling</em>) guna membuktikan ketersediaan debit uap komersial konstan untuk memikul beban <em>power plant</em> <strong>${topLocation.c1 || 0} MWe</strong>.</p>
                </div>
                <div class="roadmap-item mb-0">
                    <i class="bi bi-4-circle-fill roadmap-icon"></i>
                    <h6 class="fw-bold text-white text-uppercase mb-1" style="font-size: 0.85rem;">Fase IV: Evaluasi Cadangan Terbukti & Final Investment Decision (FID)</h6>
                    <p class="small text-secondary mb-0 lh-base">Eksekusi Uji Produksi Sumur (<em>Well Discharge Testing</em>) komprehensif untuk merekam profil kinerja reservoir, termasuk kalkulasi laju alir massa dan kurva penurunan tekanan (<em>drawdown</em>). Ekstraksi data lapangan akan diformulasikan ke dalam Dokumen <em>Bankable Feasibility Study</em> (FS) sebagai prasyarat negosiasi Harga Jual Listrik (PPA) bersama PT PLN, yang berujung pada deklarasi <em>Final Investment Decision</em> (FID) proyek konstruksi PLTP.</p>
                </div>
            `;
        } else {
            strategyBox.innerHTML = `<div class="alert bg-danger bg-opacity-10 border border-danger border-opacity-25 text-danger small fw-bold mt-2 py-3"><i class="bi bi-x-octagon-fill me-2 fs-5 align-middle"></i> PENANGGUHAN OPERASIONAL: Penyusunan Peta Jalan Eksplorasi dihentikan secara permanen oleh sistem karena seluruh kandidat lokasi terdeteksi melanggar Undang-Undang Konservasi Alam (Veto Mutlak).</div>`;
        }
    } catch (error) {
        console.error("Error Render Visualisasi:", error);
    }
}

function renderTransparencyTables(ranking, weights, cr) {
    const wTbody = document.getElementById('weightsTbody');
    const labels = ['C1 (Potensi MWe)', 'C2 (Suhu Permukaan)', 'C3 (Suhu Reservoir)', 'C4 (Luas Prospek)'];
    let wHTML = '';
    
    if (weights && weights.length === 4) {
        weights.forEach((w, i) => {
            let pct = (w * 100).toFixed(2);
            wHTML += `<tr style="cursor: pointer; transition: background 0.2s;" onmouseover="this.style.backgroundColor='rgba(56, 189, 248, 0.1)'" onmouseout="this.style.backgroundColor='transparent'" onclick="showValidatorModal('${labels[i]}', ${w.toFixed(4)}, '${pct}', ${cr})" title="Klik untuk lihat Sertifikat Validasi">
                <td class="text-start ps-3 fw-bold"><i class="bi bi-shield-check text-success me-2"></i> ${labels[i]} <br><small class="text-secondary fw-normal ms-4">Benefit</small></td>
                <td class="text-info fw-bold" style="font-size: 1.1rem;">${w.toFixed(4)}</td>
                <td><span class="badge bg-success bg-opacity-10 border border-success border-opacity-25 text-success px-3 py-2" style="font-size: 0.85rem;"><i class="bi bi-patch-check-fill me-1"></i> ${pct}%</span></td>
            </tr>`;
        });
        wTbody.innerHTML = wHTML;
    }

    const crAlert = document.getElementById('crAlert');
    crAlert.style.display = 'block';
    let isKonsisten = cr <= 0.1 ? 'Konsisten' : 'Tidak Konsisten';
    crAlert.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i> <strong>Rasio Konsistensi (CR): ${cr}</strong>. Matriks pakar dinyatakan <strong class="text-uppercase">${isKonsisten}</strong> (CR ≤ 0.1). <span class="ms-2 badge bg-white text-success">Klik baris tabel di bawah untuk Detail Sertifikat</span>`;

    const normTbody = document.getElementById('normTbody');
    const eligible = ranking.filter(r => {
        let st = (r.status_lahan_teks || '').toLowerCase();
        return !st.includes('cagar alam') && !st.includes('risiko tertinggi');
    });
    
    const maxC1 = Math.max(...eligible.map(r => parseFloat(r.c1 || 0)));
    const maxC2 = Math.max(...eligible.map(r => parseFloat(r.c2 || 0)));
    const maxC3 = Math.max(...eligible.map(r => parseFloat(r.c3 || 0)));
    const maxC4 = Math.max(...eligible.map(r => parseFloat(r.c4 || 0)));

    let nHTML = '';
    ranking.forEach(r => {
        let statusText = (r.status_lahan_teks || '').toLowerCase();
        let isVeto = statusText.includes('cagar alam') || statusText.includes('risiko tertinggi');
        
        let v1 = parseFloat(r.c1 || 0); let v2 = parseFloat(r.c2 || 0); let v3 = parseFloat(r.c3 || 0); let v4 = parseFloat(r.c4 || 0);
        
        let n1 = isVeto ? '<span class="text-danger fw-bold">0.0000 (Veto)</span>' : (v1 / maxC1).toFixed(4);
        let n2 = isVeto ? '<span class="text-danger fw-bold">0.0000 (Veto)</span>' : (v2 / maxC2).toFixed(4);
        let n3 = isVeto ? '<span class="text-danger fw-bold">0.0000 (Veto)</span>' : (v3 / maxC3).toFixed(4);
        let n4 = isVeto ? '<span class="text-danger fw-bold">0.0000 (Veto)</span>' : (v4 / maxC4).toFixed(4);
        
        let rowClass = isVeto ? 'bg-danger bg-opacity-10' : '';
        let finalScore = parseFloat(r.skor_akhir).toFixed(4);

        nHTML += `<tr class="${rowClass}">
            <td class="text-start ps-3 fw-bold text-info">${r.nama_lokasi}</td>
            <td>${n1} <br><small class="text-secondary" style="font-size: 0.65rem;">Real: ${v1}</small></td>
            <td>${n2} <br><small class="text-secondary" style="font-size: 0.65rem;">Real: ${v2}</small></td>
            <td>${n3} <br><small class="text-secondary" style="font-size: 0.65rem;">Real: ${v3}</small></td>
            <td>${n4} <br><small class="text-secondary" style="font-size: 0.65rem;">Real: ${v4}</small></td>
            <td class="fw-bold text-success-custom">${finalScore}</td>
        </tr>`;
    });
    normTbody.innerHTML = nHTML;
}

window.updateRadarChartByIndex = function(index) {
    if (currentRankingData.length > index) {
        const item = currentRankingData[index];
        updateRadarChart(item);
        document.getElementById('fundamentalSection').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function updateRadarChart(item) {
    const fundSection = document.getElementById('fundamentalSection');
    if (!fundSection) return;

    fundSection.style.display = 'block';
    document.getElementById('fundTitle').innerText = `(${item.nama_lokasi})`;
    
    const radarCtx = document.getElementById('fundamentalChart');
    if (fundChart) fundChart.destroy();
    
    const rawValues = [
        parseFloat(item.c1 || 0), 
        parseFloat(item.c2 || 0), 
        parseFloat(item.c3 || 0), 
        parseFloat(item.c4 || 0)
    ];

    let totalScore = rawValues.reduce((a, b) => a + b, 0);
    let percentages = rawValues.map(val => totalScore === 0 ? 0 : ((val / totalScore) * 100).toFixed(1));
    
    let percentagesHTML = '';
    const labels = ['Potensi (MWe)', 'Suhu Perm.', 'Suhu Res.', 'Luas (km²)'];
    
    rawValues.forEach((val, i) => {
        let pct = totalScore === 0 ? 0 : ((val / totalScore) * 100).toFixed(1);
        percentagesHTML += `<span class="badge bg-secondary bg-opacity-25 border border-secondary border-opacity-25 text-light px-2 py-1 m-1" style="font-size: 0.65rem; font-weight: normal;">${labels[i]}: <b class="text-white">${val}</b> <span class="text-info">(${pct}%)</span></span>`;
    });
    
    document.getElementById('criteriaPercentages').innerHTML = percentagesHTML;

    fundChart = new Chart(radarCtx.getContext('2d'), {
        type: 'radar',
        data: {
            labels: ['Potensi (MWe)', 'Suhu Permukaan', 'Suhu Reservoir', 'Luas Prospek'],
            datasets: [{
                label: 'Proporsi Fundamental (%)',
                data: percentages, 
                backgroundColor: 'rgba(56, 189, 248, 0.2)',
                borderColor: '#38bdf8',
                pointBackgroundColor: '#0b0f19',
                pointBorderColor: '#38bdf8',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: {
                r: {
                    angleLines: { color: 'rgba(255,255,255,0.1)' },
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    pointLabels: { color: '#94a3b8', font: { size: 10, family: 'Inter', weight: 'bold' } },
                    ticks: { display: false, maxTicksLimit: 5 },
                    suggestedMin: 0
                }
            },
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ` ${context.label}: ${context.raw}% Proporsi`;
                        }
                    }
                }
            }
        }
    });
}

window.showValidatorModal = function(kriteria, bobot, pct, cr) {
    document.getElementById('valKriteria').innerText = kriteria;
    document.getElementById('valBobot').innerText = bobot;
    document.getElementById('valPct').innerText = pct + '%';
    document.getElementById('valCR').innerText = cr;
    
    const statusBox = document.getElementById('valStatusBox');
    if(cr <= 0.1) {
        statusBox.className = 'p-3 text-center rounded bg-success bg-opacity-10 border border-success border-opacity-25 text-success fw-bold text-uppercase';
        statusBox.innerHTML = '<i class="bi bi-check2-all me-1"></i> Status: Konsisten & Valid Terverifikasi';
    } else {
        statusBox.className = 'p-3 text-center rounded bg-danger bg-opacity-10 border border-danger border-opacity-25 text-danger fw-bold text-uppercase';
        statusBox.innerHTML = '<i class="bi bi-x-octagon-fill me-1"></i> Peringatan: Matriks Tidak Konsisten';
    }
    new bootstrap.Modal(document.getElementById('validatorModal')).show();
}

window.showAHPMatrix = function() {
    let matrixData;
    try {
        matrixData = JSON.parse(document.getElementById('matrixInput').value);
    } catch (err) { return; }

    const n = matrixData.length;
    let colSums = new Array(n).fill(0);
    
    let inputHTML = '<thead class="bg-dark bg-opacity-50"><tr><th class="text-secondary">Kriteria</th><th>C1</th><th>C2</th><th>C3</th><th>C4</th></tr></thead><tbody>';
    for (let i = 0; i < n; i++) {
        inputHTML += `<tr><td class="fw-bold text-info">C${i+1}</td>`;
        for (let j = 0; j < n; j++) {
            colSums[j] += matrixData[i][j];
            inputHTML += `<td>${matrixData[i][j]}</td>`;
        }
        inputHTML += '</tr>';
    }
    inputHTML += '<tr class="bg-dark bg-opacity-50"><td class="fw-bold text-warning">TOTAL (Pembagi)</td>';
    for (let j = 0; j < n; j++) {
        inputHTML += `<td class="fw-bold text-warning">${colSums[j].toFixed(3)}</td>`;
    }
    inputHTML += '</tr></tbody>';
    document.getElementById('ahpInputTable').innerHTML = inputHTML;

    let normHTML = '<thead class="bg-dark bg-opacity-50"><tr><th class="text-secondary">Kriteria</th><th>C1</th><th>C2</th><th>C3</th><th>C4</th><th class="text-success">Bobot (Eigen)</th></tr></thead><tbody>';
    for (let i = 0; i < n; i++) {
        normHTML += `<tr><td class="fw-bold text-info">C${i+1}</td>`;
        let rowSum = 0;
        for (let j = 0; j < n; j++) {
            let normVal = matrixData[i][j] / colSums[j];
            rowSum += normVal;
            normHTML += `<td>${normVal.toFixed(3)}</td>`;
        }
        let eigen = rowSum / n;
        normHTML += `<td class="fw-bold text-success">${eigen.toFixed(4)}</td></tr>`;
    }
    normHTML += '</tbody>';
    document.getElementById('ahpNormTable').innerHTML = normHTML;

    new bootstrap.Modal(document.getElementById('modalAHP')).show();
}

window.showSAWMatrix = function() {
    if(!currentRankingData || currentRankingData.length === 0) return;

    const eligible = currentRankingData.filter(r => {
        let st = (r.status_lahan_teks || '').toLowerCase();
        return !st.includes('cagar alam') && !st.includes('risiko tertinggi');
    });

    const maxC1 = Math.max(...eligible.map(r => parseFloat(r.c1 || 0)));
    const maxC2 = Math.max(...eligible.map(r => parseFloat(r.c2 || 0)));
    const maxC3 = Math.max(...eligible.map(r => parseFloat(r.c3 || 0)));
    const maxC4 = Math.max(...eligible.map(r => parseFloat(r.c4 || 0)));

    let rawHTML = '<thead class="bg-dark bg-opacity-50"><tr><th class="text-start ps-3">Alternatif Lokasi</th><th>C1 (Potensi)</th><th>C2 (Suhu Perm.)</th><th>C3 (Suhu Res.)</th><th>C4 (Luas)</th></tr></thead><tbody>';
    currentRankingData.forEach(r => {
        let statusText = (r.status_lahan_teks || '').toLowerCase();
        let isVeto = statusText.includes('cagar alam') || statusText.includes('risiko tertinggi');
        let rowClass = isVeto ? 'bg-danger bg-opacity-10 text-secondary' : '';
        
        rawHTML += `<tr class="${rowClass}"><td class="text-start ps-3 fw-bold">${r.nama_lokasi}</td>
        <td>${r.c1}</td><td>${r.c2}</td><td>${r.c3}</td><td>${r.c4}</td></tr>`;
    });
    rawHTML += `<tr class="bg-dark bg-opacity-50"><td class="text-start ps-3 fw-bold text-warning">NILAI MAXIMAL (Pembagi)</td>
    <td class="fw-bold text-warning">${maxC1}</td><td class="fw-bold text-warning">${maxC2}</td><td class="fw-bold text-warning">${maxC3}</td><td class="fw-bold text-warning">${maxC4}</td></tr></tbody>`;
    document.getElementById('sawRawTable').innerHTML = rawHTML;

    let calcHTML = '<thead class="bg-dark bg-opacity-50"><tr><th class="text-start ps-3">Alternatif Lokasi</th><th>C1 * W1</th><th>C2 * W2</th><th>C3 * W3</th><th>C4 * W4</th><th class="text-success">Skor (V)</th></tr></thead><tbody>';
    currentRankingData.forEach(r => {
        let statusText = (r.status_lahan_teks || '').toLowerCase();
        let isVeto = statusText.includes('cagar alam') || statusText.includes('risiko tertinggi');
        
        if(isVeto) {
            calcHTML += `<tr class="bg-danger bg-opacity-10"><td class="text-start ps-3 fw-bold text-danger">${r.nama_lokasi}</td><td colspan="4" class="text-danger fw-bold">Dieliminasi Otomatis (Veto Hukum)</td><td class="fw-bold text-danger">0.0000</td></tr>`;
        } else {
            let v1 = parseFloat(r.c1 || 0); let v2 = parseFloat(r.c2 || 0); let v3 = parseFloat(r.c3 || 0); let v4 = parseFloat(r.c4 || 0);
            let n1 = v1 / maxC1; let n2 = v2 / maxC2; let n3 = v3 / maxC3; let n4 = v4 / maxC4;
            
            let w1 = window.globalWeights[0]; let w2 = window.globalWeights[1]; let w3 = window.globalWeights[2]; let w4 = window.globalWeights[3];
            
            calcHTML += `<tr><td class="text-start ps-3 fw-bold text-info">${r.nama_lokasi}</td>
            <td style="font-size:0.8rem;">(${n1.toFixed(2)}) * ${w1.toFixed(2)} = <b class="text-white">${(n1*w1).toFixed(3)}</b></td>
            <td style="font-size:0.8rem;">(${n2.toFixed(2)}) * ${w2.toFixed(2)} = <b class="text-white">${(n2*w2).toFixed(3)}</b></td>
            <td style="font-size:0.8rem;">(${n3.toFixed(2)}) * ${w3.toFixed(2)} = <b class="text-white">${(n3*w3).toFixed(3)}</b></td>
            <td style="font-size:0.8rem;">(${n4.toFixed(2)}) * ${w4.toFixed(2)} = <b class="text-white">${(n4*w4).toFixed(3)}</b></td>
            <td class="fw-bold text-success">${parseFloat(r.skor_akhir).toFixed(4)}</td></tr>`;
        }
    });
    calcHTML += '</tbody>';
    document.getElementById('sawCalcTable').innerHTML = calcHTML;

    new bootstrap.Modal(document.getElementById('modalSAW')).show();
}

window.simpanSkenario = function() {
    if (!currentRankingData || currentRankingData.length === 0) {
        showAlert('danger', '<i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>INSTRUKSI DITOLAK:</strong> Belum ada hasil komputasi yang divalidasi. Silakan eksekusi analisis matriks terlebih dahulu.');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
    }

    const saveModal = new bootstrap.Modal(document.getElementById('saveScenarioModal'));
    document.getElementById('inputNamaSkenario').value = ''; 
    saveModal.show();

    document.getElementById('btnConfirmSaveScenario').onclick = function() {
        let namaSkenario = document.getElementById('inputNamaSkenario').value.trim();
        
        if (namaSkenario === "") {
            document.getElementById('inputNamaSkenario').focus();
            return; 
        }

        let btnConfirm = document.getElementById('btnConfirmSaveScenario');
        let originalText = btnConfirm.innerHTML;
        btnConfirm.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyinkronkan...';
        btnConfirm.disabled = true;

        let matrixData = JSON.parse(document.getElementById('matrixInput').value);
        let crText = document.getElementById('crAlert').innerText;
        let crMatch = crText.match(/CR\):\s*([\d.]+)/);
        let crVal = crMatch ? parseFloat(crMatch[1]) : 0;

        let payload = {
            nama_skenario: namaSkenario,
            matrix: matrixData,
            weights: window.globalWeights,
            cr: crVal,
            ranking: currentRankingData
        };

        fetch('save_scenario.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            saveModal.hide();
            if(data.status === 'success') {
                showAlert('success', `<i class="bi bi-cloud-check-fill me-2"></i> ${data.message} <a href="riwayat.php" class="text-white ms-2 text-decoration-underline fw-bold">Tinjau Arsip</a>`);
            } else {
                showAlert('danger', `<i class="bi bi-x-octagon-fill me-2"></i> <strong>KEGAGALAN SISTEM:</strong> ${data.message}`);
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        })
        .catch(err => {
            saveModal.hide();
            showAlert('danger', '<i class="bi bi-wifi-off me-2"></i> <strong>KONEKSI TERPUTUS:</strong> Gagal menyinkronkan data dengan server kementerian.');
            console.error(err);
        })
        .finally(() => {
            btnConfirm.innerHTML = originalText;
            btnConfirm.disabled = false;
        });
    };
};