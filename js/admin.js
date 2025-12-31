let allReports = [];
let filteredReports = [];

// Load data when page loads
window.addEventListener('load', function() {
    loadData();
});

async function fetchJsonAuth(url, options) {
    const response = await fetch(url, options);
    if (response.status === 401) {
        window.location.href = 'admin.php';
        return null;
    }
    return await response.json();
}

// Load all data
async function loadData() {
    const bulan = document.getElementById('filterBulan').value;
    const tahun = document.getElementById('filterTahun').value;
    
    try {
        // Load statistics
        const statsData = await fetchJsonAuth(`api/laporan_statistik.php?bulan=${bulan}&tahun=${tahun}`);
        if (!statsData) return;
        
        if (statsData.success) {
            updateStatistics(statsData.statistics);
            updateRekapitulasi(statsData.rekapitulasi);
        }
        
        // Load reports
        const reportsData = await fetchJsonAuth(`api/laporan_list.php?bulan=${bulan}&tahun=${tahun}`);
        if (!reportsData) return;
        
        if (reportsData.success) {
            allReports = reportsData.data;
            filteredReports = reportsData.data;
            displayReports();
        }
    } catch (error) {
        console.error('Error loading data:', error);
        alert('Gagal memuat data');
    }
}

// Update statistics cards
function updateStatistics(stats) {
    document.getElementById('totalLaporan').textContent = stats.total || 0;
    document.getElementById('raziaRutin').textContent = stats.rutin || 0;
    document.getElementById('raziaInsidentil').textContent = stats.insidentil || 0;
    const gabEl = document.getElementById('raziaGabungan');
    if (gabEl) gabEl.textContent = stats.gabungan || 0;
    document.getElementById('totalWBP').textContent = stats.total_wbp || 0;
}

// Update rekapitulasi table
function updateRekapitulasi(rekap) {
    const tbody = document.getElementById('rekapTableBody');
    const container = document.getElementById('rekapContainer');
    
    if (rekap.length > 0) {
        container.style.display = 'block';
        tbody.innerHTML = '';
        
        const bulanNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        rekap.forEach(item => {
            const row = `
                <tr>
                    <td>${bulanNames[item.bulan - 1]} ${item.tahun}</td>
                    <td>${item.total_razia}</td>
                    <td>${item.rutin}</td>
                    <td>${item.insidentil}</td>
                    <td>${item.total_wbp}</td>
                </tr>
            `;
            tbody.innerHTML += row;
        });
    } else {
        container.style.display = 'none';
    }
}

// Display reports in table
function displayReports() {
    const tbody = document.getElementById('laporanTableBody');
    
    if (filteredReports.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">Tidak ada data laporan</td></tr>';
        return;
    }
    
    tbody.innerHTML = '';
    
    filteredReports.forEach(report => {
        const tanggal = new Date(report.tanggal_razia).toLocaleDateString('id-ID');
        const badgeClass = report.jenis_razia === 'RUTIN' ? 'badge-rutin' : 
                          report.jenis_razia === 'INSIDENTIL' ? 'badge-insidentil' : 'badge-gabungan';
        const hasImages = (Array.isArray(report.images) && report.images.length > 0) || !!(report.gambar_1 || report.gambar_2 || report.gambar_3 || report.gambar_4 || report.gambar_5);
        
        const row = `
            <tr>
                <td>${tanggal}</td>
                <td>${report.waktu_razia}</td>
                <td>${report.rupam}</td>
                <td>${report.kamar || '-'}</td>
                <td><span class="badge ${badgeClass}">${report.jenis_razia}</span></td>
                <td>${report.jumlah_wbp}</td>
                <td>
                    <button class="btn-info" onclick="viewDetail(${report.id})">Detail</button>
                    <button class="btn-danger" onclick="deleteReport(${report.id})">Hapus</button>
                    ${hasImages ? `<button class="btn-success" onclick="downloadImagesZip(${report.id})">Download Foto</button>` : ''}
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

// Apply filter
function applyFilter() {
    loadData();
}

// View detail
function viewDetail(id) {
    const report = allReports.find(r => r.id == id);
    if (!report) return;
    
    const tanggal = new Date(report.tanggal_razia).toLocaleDateString('id-ID');
    
    let imagesHtml = '';
    const listImages = Array.isArray(report.images) ? report.images : [];
    listImages.forEach(gambar => {
        imagesHtml += `<a href="uploads/${gambar}" download title="Download"><img src="uploads/${gambar}" style="width: 150px; height: 150px; object-fit: cover; margin: 5px; border-radius: 6px;"></a>`;
    });
    for (let i = 1; i <= 5; i++) {
        const gambar = report['gambar_' + i];
        if (gambar && !listImages.includes(gambar)) {
            imagesHtml += `<a href="uploads/${gambar}" download title="Download"><img src="uploads/${gambar}" style="width: 150px; height: 150px; object-fit: cover; margin: 5px; border-radius: 6px;"></a>`;
        }
    }
    
    const modalBody = `
        <div class="detail-item">
            <div class="detail-label">Tanggal Razia</div>
            <div class="detail-value">${tanggal} - ${report.waktu_razia}</div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Email Pelapor</div>
            <div class="detail-value">${report.email || '-'}</div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">RUPAM</div>
            <div class="detail-value">${report.rupam}</div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Nama Petugas</div>
            <div class="detail-value">${report.nama || '-'}</div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Kamar Hunian</div>
            <div class="detail-value">${report.kamar || '-'}</div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Jenis Razia</div>
            <div class="detail-value"><span class="badge ${report.jenis_razia === 'RUTIN' ? 'badge-rutin' : 'badge-insidentil'}">${report.jenis_razia}</span></div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Jumlah WBP</div>
            <div class="detail-value">${report.jumlah_wbp} orang</div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Hasil Sitaan</div>
            <div class="detail-value">${report.hasil_sitaan}</div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Detail Barang Sitaan</div>
            <div class="detail-value">
                HP/Elektronik: ${report.hp_elektronik || '-'}<br>
                Senjata Tajam: ${report.senjata_tajam || '-'}<br>
                Plastik/Kain/Kayu: ${report.plastik_kain || '-'}<br>
                Barang Bernilai: ${report.barang_bernilai || '-'}<br>
                Narkoba: ${report.narkoba || '-'}
            </div>
        </div>
        
        ${report.tanggal_pemusnahan ? `
        <div class="detail-item">
            <div class="detail-label">Tanggal/Waktu Pemusnahan</div>
            <div class="detail-value">${new Date(report.tanggal_pemusnahan).toLocaleDateString('id-ID')}</div>
        </div>` : ''}
        
        ${report.tindakan ? `
        <div class="detail-item">
            <div class="detail-label">Tindakan</div>
            <div class="detail-value">${report.tindakan}</div>
        </div>` : ''}
        
        <div class="detail-item">
            <div class="detail-label">Penanggung Jawab</div>
            <div class="detail-value">${report.penanggung_jawab}</div>
        </div>
        
        ${report.evaluasi ? `
        <div class="detail-item">
            <div class="detail-label">Evaluasi dan Rekomendasi</div>
            <div class="detail-value">${report.evaluasi}</div>
        </div>` : ''}
        
        ${imagesHtml ? `
        <div class="detail-item">
            <div class="detail-label">Foto Dokumentasi</div>
            <div class="detail-value">${imagesHtml}<div style="margin-top:8px;"><button class="btn-success" onclick="downloadImagesZip(${report.id})">Download Semua Foto (ZIP)</button></div></div>
        </div>` : ''}
    `;
    
    document.getElementById('modalBody').innerHTML = modalBody;
    document.getElementById('modalDetail').style.display = 'block';
}

// Close modal
function closeModal() {
    document.getElementById('modalDetail').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('modalDetail');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

// Delete report
async function deleteReport(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus laporan ini?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('id', id);
        
        const result = await fetchJsonAuth('api/laporan_hapus.php', {
            method: 'POST',
            body: formData
        });
        if (!result) return;
        
        if (result.success) {
            alert('Laporan berhasil dihapus');
            loadData();
        } else {
            alert('Gagal menghapus laporan: ' + result.message);
        }
    } catch (error) {
        alert('Terjadi kesalahan: ' + error.message);
    }
}

// Download images as ZIP
function downloadImagesZip(id) {
    const win = window.open(`api/laporan_foto_zip.php?id=${encodeURIComponent(id)}`, '_blank');
    if (!win) {
        alert('Popup diblokir browser. Izinkan popup untuk download ZIP.');
    }
}

function exportPDF() {
    if (filteredReports.length === 0) {
        alert('Tidak ada data untuk diekspor');
        return;
    }

    const bulan = document.getElementById('filterBulan').value || 'semua';
    const tahun = document.getElementById('filterTahun').value || new Date().getFullYear();

    const headers = [
        'Tanggal', 'Waktu', 'Email', 'RUPAM', 'Nama', 'Kamar', 'Jenis Razia', 'Jumlah WBP',
        'Hasil Sitaan', 'HP/Elektronik', 'Senjata Tajam', 'Plastik/Kain/Kayu', 'Barang Bernilai',
        'Narkoba', 'Tindakan', 'Penanggung Jawab', 'Evaluasi', 'Tanggal Pemusnahan'
    ];
    const rows = filteredReports.map(r => [
        formatDateId(r.tanggal_razia),
        safeText(r.waktu_razia),
        safeText(r.email),
        safeText(r.rupam),
        safeText(r.nama),
        safeText(r.kamar),
        safeText(r.jenis_razia),
        safeText(r.jumlah_wbp),
        safeText(r.hasil_sitaan),
        safeText(r.hp_elektronik),
        safeText(r.senjata_tajam),
        safeText(r.plastik_kain),
        safeText(r.barang_bernilai),
        safeText(r.narkoba),
        safeText(r.tindakan),
        safeText(r.penanggung_jawab),
        safeText(r.evaluasi),
        formatDateId(r.tanggal_pemusnahan)
    ]);

    const totalWbp = filteredReports.reduce((sum, r) => sum + (Number(r.jumlah_wbp) || 0), 0);
    rows.push(['', '', '', '', '', '', 'TOTAL WBP', String(totalWbp), '', '', '', '', '', '', '', '', '', '']);

    const tableHead = `<tr>${headers.map(h => `<th>${escapeHtml(h)}</th>`).join('')}</tr>`;
    const tableBody = rows
        .map((row, idx) => {
            const isTotalRow = idx === rows.length - 1;
            const trStyle = isTotalRow ? ' style="font-weight:700;background:#f3f4f6;"' : '';
            return `<tr${trStyle}>${row.map(cell => `<td>${escapeHtml(String(cell))}</td>`).join('')}</tr>`;
        })
        .join('');
    const colGroup = '';

    const html = `<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Export PDF</title>
  <style>
    @page{size:A4 landscape;margin:10mm;}
    body{font-family:Arial, sans-serif;font-size:11px;}
    h2{margin:0 0 12px 0;}
    .meta{margin:0 0 12px 0;color:#374151;}
    table{border-collapse:collapse;width:100%;table-layout:fixed;}
    th,td{border:1px solid #333;padding:6px;vertical-align:top;word-break:break-word;white-space:normal;}
    th{background:#f3f4f6;}
    @media print {
      button{display:none;}
    }
  </style>
</head>
<body>
  <h2>Daftar Laporan Razia</h2>
  <div class="meta">Filter Bulan: ${escapeHtml(String(bulan))} | Filter Tahun: ${escapeHtml(String(tahun))} | Total Data: ${rows.length - 1}</div>
  <br>
  <table>
    ${colGroup}
    <thead>${tableHead}</thead>
    <tbody>${tableBody}</tbody>
  </table>
  <script>
    window.onload = function(){ window.print(); };
  </script>
</body>
</html>`;

    const win = window.open('', '_blank');
    if (!win) {
        alert('Popup diblokir browser. Izinkan popup untuk export PDF.');
        return;
    }
    win.document.open();
    win.document.write(html);
    win.document.close();
}

function escapeHtml(value) {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function safeText(value) {
    if (value === null || value === undefined) return '';
    return String(value).trim();
}

function formatDateId(value) {
    const s = safeText(value);
    const match = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
    if (!match) return s;
    return `${match[3]}/${match[2]}/${match[1]}`;
}

function csvEscape(value) {
    const s = safeText(value)
        .replace(/[\r\n\t]+/g, ' ')
        .replace(/\s{2,}/g, ' ')
        .trim()
        .replaceAll('"', '""');
    return `"${s}"`;
}
