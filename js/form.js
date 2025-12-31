// ============================================
// FILE: js/form.js
// JavaScript untuk form laporan
// ============================================

let selectedImages = [];
function renderPreview() {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    selectedImages.forEach((file, idx) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'preview-item';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'remove-btn';
        btn.textContent = '×';
        btn.onclick = function() {
            selectedImages.splice(idx, 1);
            renderPreview();
        };
        wrapper.appendChild(img);
        wrapper.appendChild(btn);
        preview.appendChild(wrapper);
    });
}
document.getElementById('images').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    const valid = files.filter(f => f.size <= 10485760);
    const invalidCount = files.length - valid.length;
    if (invalidCount > 0) {
        alert('Beberapa file melebihi 10MB dan tidak akan diunggah.');
    }
    selectedImages = selectedImages.concat(valid);
    renderPreview();
    e.target.value = '';
});

// Handle form submission
document.getElementById('raziaForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    
    // Get all form fields
    formData.append('email', document.getElementById('email').value);
    formData.append('rupam', document.getElementById('rupam').value);
    formData.append('nama', document.getElementById('nama').value);
    formData.append('kamar', document.getElementById('kamar').value);
    formData.append('tanggalRazia', document.getElementById('tanggalRazia').value);
    formData.append('waktuRazia', document.getElementById('waktuRazia').value);
    formData.append('tanggalPemusnahan', document.getElementById('tanggalPemusnahan').value);
    
    formData.append('hpElektronik', document.getElementById('hpElektronik').value);
    formData.append('senjataTajam', document.getElementById('senjataTajam').value);
    formData.append('plastikKain', document.getElementById('plastikKain').value);
    formData.append('barangBernilai', document.getElementById('barangBernilai').value);
    formData.append('narkoba', document.getElementById('narkoba').value);
    formData.append('jenisRazia', document.getElementById('jenisRazia').value);
    formData.append('jumlahWBP', document.getElementById('jumlahWBP').value);
    formData.append('hasilSitaan', document.getElementById('hasilSitaan').value);
    
    // Get checkboxes for tindakan
    const tindakan = [];
    document.querySelectorAll('input[name="tindakan"]:checked').forEach(cb => {
        tindakan.push(cb.value);
    });
    formData.append('tindakan', tindakan.join(', '));
    
    formData.append('penanggungJawab', document.getElementById('penanggungJawab').value);
    formData.append('evaluasi', document.getElementById('evaluasi').value);
    
    // Get images
    for (let i = 0; i < selectedImages.length; i++) {
        if (selectedImages[i].size > 10485760) {
            alert('Ukuran foto maksimal 10MB per file. Mohon kurangi ukuran file.');
            return;
        }
        formData.append('images[]', selectedImages[i]);
    }
    
    try {
        const response = await fetch('api/laporan_submit.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Laporan berhasil disimpan!');
            document.getElementById('raziaForm').reset();
            document.getElementById('imagePreview').innerHTML = '';
        } else {
            alert('Gagal menyimpan laporan: ' + result.message);
        }
    } catch (error) {
        alert('Terjadi kesalahan: ' + error.message);
    }
});

// Auto-set current date
window.addEventListener('load', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggalRazia').value = today;
    
    const now = new Date();
    const currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                       now.getMinutes().toString().padStart(2, '0');
    document.getElementById('waktuRazia').value = currentTime;
});
