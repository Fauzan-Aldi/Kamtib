<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pelaporan Razia - Rutan Tanjung Balai Karimun</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1>Sistem Pelaporan Razia</h1>
            <p>Rutan Kelas IIB Tanjung Balai Karimun</p>
        </div>
    </header>

    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="active">Form Laporan</a>
        </div>
    </nav>

    <main class="container">
        <div class="form-container">
            <div class="form-section">
                <h3>PELAPORAN HASIL RAZIA BLOK HUNIAN RUTAN KELAS IIB TANJUNG BALAI KARIMUN</h3>
                <p style="color:#6b7280;margin-top:8px;">
                    Razia rutin kamar hunian merupakan kegiatan pemeriksaan yang dilakukan secara berkala oleh petugas untuk mengecek kondisi kamar penghuni. Pemeriksaan ini biasanya meliputi pengecekan badan, kebersihan kamar, serta memastikan tidak ada benda terlarang atau pelanggaran aturan.
                </p>
                <div class="subheading">Tujuan</div>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-title">Menjaga keamanan dan ketertiban</div>
                        <div class="info-desc">Untuk mencegah dan menindak keberadaan barang terlarang (seperti senjata tajam, narkoba, alat komunikasi ilegal, dll.).</div>
                    </div>
                    <div class="info-card">
                        <div class="info-title">Mengawasi kepatuhan terhadap aturan</div>
                        <div class="info-desc">Untuk memastikan penghuni mematuhi tata tertib yang berlaku.</div>
                    </div>
                    <div class="info-card">
                        <div class="info-title">Menjaga kebersihan dan kesehatan lingkungan</div>
                        <div class="info-desc">Razia membantu menjamin kondisi kamar tetap rapi, bersih, dan layak huni.</div>
                    </div>
                    <div class="info-card">
                        <div class="info-title">Mencegah pelanggaran atau kejahatan</div>
                        <div class="info-desc">Dengan pengawasan rutin, potensi tindakan yang merugikan dapat dicegah lebih awal.</div>
                    </div>
                    <div class="info-card">
                        <div class="info-title">Memberikan rasa aman</div>
                        <div class="info-desc">Penghuni merasa lebih aman karena lingkungan terkontrol dan bebas dari ancaman.</div>
                    </div>
                </div>
            </div>
            <!-- Header form dihapus sesuai arahan -->

            <form id="raziaForm" enctype="multipart/form-data">
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required placeholder="">
                </div>

                <!-- RUPAM -->
                <div class="form-group">
                    <label for="rupam">RUPAM Yang Melaksanakan Razia <span class="required">*</span></label>
                    <select id="rupam" name="rupam" required>
                        <option value="">Pilih RUPAM</option>
                        <option value="RUPAM I">RUPAM I</option>
                        <option value="RUPAM II">RUPAM II</option>
                        <option value="RUPAM III">RUPAM III</option>
                        <option value="RUPAM IV">RUPAM IV</option>
                        <option value="RUPAM I DAN II">RUPAM I DAN II</option>
                        <option value="RUPAM I DAN III">RUPAM I DAN III</option>
                        <option value="RUPAM I DAN IV">RUPAM I DAN IV</option>
                        <option value="RUPAM II DAN I">RUPAM II DAN I</option>
                        <option value="RUPAM II DAN III">RUPAM II DAN III</option>
                        <option value="RUPAM II DAN IV">RUPAM II DAN IV</option>
                        <option value="RUPAM III DAN I">RUPAM III DAN I</option>
                        <option value="RUPAM III DAN II">RUPAM III DAN II</option>
                        <option value="RUPAM III DAN IV">RUPAM III DAN IV</option>
                        <option value="RUPAM IV DAN I">RUPAM IV DAN I</option>
                        <option value="RUPAM IV DAN II">RUPAM IV DAN II</option>
                        <option value="RUPAM IV DAN III">RUPAM IV DAN III</option>
                    </select>
                </div>

                <!-- Nama -->
                <div class="form-group">
                    <label for="nama">Nama Petugas</label>
                    <select id="nama" name="nama">
                        <option value="">Pilih Nama</option>
                        <option value="MUHAMMAD YANI">MUHAMMAD YANI</option>
                        <option value="ARISTIANTO MARWIS">ARISTIANTO MARWIS</option>
                        <option value="ANDIKA SAPUTRA">ANDIKA SAPUTRA</option>
                        <option value="HAIRUL ARIFIN">HAIRUL ARIFIN</option>
                        <option value="ENGGAR HIDAYAT">ENGGAR HIDAYAT</option>
                        <option value="MOHAMMAD HIDAYAT">MOHAMMAD HIDAYAT</option>
                        <option value="SENAT DEMOKRASI">SENAT DEMOKRASI</option>
                        <option value="YUDHA NOVI YENDRI">YUDHA NOVI YENDRI</option>
                        <option value="WAHYU WARJUNA">WAHYU WARJUNA</option>
                        <option value="DEBY FEBRIANSYAH">DEBY FEBRIANSYAH</option>
                        <option value="REONALDO H. MANURUNG">REONALDO H. MANURUNG</option>
                        <option value="SAMUEL YEDIJAH PARDEDE">SAMUEL YEDIJAH PARDEDE</option>
                        <option value="REZKI DAMAR SURYA">REZKI DAMAR SURYA</option>
                        <option value="BUDI ASWIN">BUDI ASWIN</option>
                        <option value="ARDIANSYAH">ARDIANSYAH</option>
                        <option value="JUNAIDI">JUNAIDI</option>
                        <option value="JEJAKA SETIA">JEJAKA SETIA</option>
                        <option value="YONI PURWANSYAH">YONI PURWANSYAH</option>
                        <option value="MUHD FRIYO SIGIT">MUHD FRIYO SIGIT</option>
                        <option value="FATUR RAHMAN">FATUR RAHMAN</option>
                        <option value="AMRIZAL">AMRIZAL</option>
                        <option value="M.AIDIL AZMI">M.AIDIL AZMI</option>
                        <option value="HASZIMAN MAULANA">HASZIMAN MAULANA</option>
                        <option value="ARKHAN HANIF MAHMUDI">ARKHAN HANIF MAHMUDI</option>
                        <option value="ADI WINALDI">ADI WINALDI</option>
                        <option value="ABU ANWAR">ABU ANWAR</option>
                        <option value="RIDHO PERMANA ZAPUTRA">RIDHO PERMANA ZAPUTRA</option>
                        <option value="ROY LAMHOT SIMAMORA">ROY LAMHOT SIMAMORA</option>
                        <option value="FEDRIANSYAH">FEDRIANSYAH</option>
                        <option value="SYAMSUL HUDA">SYAMSUL HUDA</option>
                        <option value="RISTIO RENALDO">RISTIO RENALDO</option>
                        <option value="JUNAEDI">JUNAEDI</option>
                    </select>
                </div>

                <!-- Kamar Hunian -->
                <div class="form-group">
                    <label for="kamar">Kamar Hunian</label>
                    <select id="kamar" name="kamar">
                        <option value="">Pilih Kamar</option>
                        <option value="KAMAR ADMISI/ORIENTASI (01)">KAMAR ADMISI/ORIENTASI (01)</option>
                        <option value="KAMAR 02">KAMAR 02</option>
                        <option value="KAMAR 03">KAMAR 03</option>
                        <option value="KAMAR 04">KAMAR 04</option>
                        <option value="KAMAR 05">KAMAR 05</option>
                        <option value="KAMAR 06">KAMAR 06</option>
                        <option value="KAMAR 07">KAMAR 07</option>
                        <option value="KAMAR 08">KAMAR 08</option>
                        <option value="KAMAR 09">KAMAR 09</option>
                        <option value="KAMAR 10">KAMAR 10</option>
                        <option value="KAMAR 11">KAMAR 11</option>
                        <option value="KAMAR 12">KAMAR 12</option>
                        <option value="KAMAR 15 (TAMPING)">KAMAR 15 (TAMPING)</option>
                        <option value="STRAFF SELL (16)">STRAFF SELL (16)</option>
                        <option value="STRAFF SELL (17)">STRAFF SELL (17)</option>
                        <option value="STRAFF SELL (18)">STRAFF SELL (18)</option>
                        <option value="STRAFF SELL (19)">STRAFF SELL (19)</option>
                        <option value="KAMAR 20">KAMAR 20</option>
                        <option value="KAMAR 21">KAMAR 21</option>
                        <option value="KAMAR 22">KAMAR 22</option>
                        <option value="KAMAR 23">KAMAR 23</option>
                        <option value="KAMAR SANTRI 24">KAMAR SANTRI 24</option>
                        <option value="KAMAR SANTRI 25">KAMAR SANTRI 25</option>
                        <option value="KAMAR 26">KAMAR 26</option>
                        <option value="KAMAR 27">KAMAR 27</option>
                        <option value="KAMAR 28">KAMAR 28</option>
                        <option value="KAMAR 29">KAMAR 29</option>
                        <option value="KAMAR 30 (TAMPING)">KAMAR 30 (TAMPING)</option>
                        <option value="KAMAR 31 (TAMPING)">KAMAR 31 (TAMPING)</option>
                        <option value="KAMAR 32 (RESIDIVIS)">KAMAR 32 (RESIDIVIS)</option>
                        <option value="KAMAR 33 (WANITA)">KAMAR 33 (WANITA)</option>
                        <option value="KAMAR 34 (WANITA)">KAMAR 34 (WANITA)</option>
                    </select>
                </div>

                <!-- Tanggal & Waktu -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggalRazia">Tanggal Pelaksanaan Razia <span class="required">*</span></label>
                        <input type="date" id="tanggalRazia" name="tanggalRazia" required>
                    </div>
                    <div class="form-group">
                        <label for="waktuRazia">Waktu Pelaksanaan <span class="required">*</span></label>
                        <input type="time" id="waktuRazia" name="waktuRazia" required>
                    </div>
                </div>

                <!-- Tanggal Pemusnahan -->
                <div class="form-group">
                    <label for="tanggalPemusnahan">Waktu Pemusnahan</label>
                    <input type="date" id="tanggalPemusnahan" name="tanggalPemusnahan">
                </div>

                

                <!-- Barang Sitaan -->
                <div class="form-section">
                    <h3>Detail Barang Sitaan</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="hpElektronik">HP / Elektronik</label>
                            <input type="text" id="hpElektronik" name="hpElektronik" placeholder="Keterangan">
                        </div>
                        <div class="form-group">
                            <label for="senjataTajam">Senjata Tajam / Logam</label>
                            <input type="text" id="senjataTajam" name="senjataTajam" placeholder="Keterangan">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="plastikKain">Plastik / Kain / Kayu</label>
                            <input type="text" id="plastikKain" name="plastikKain" placeholder="Keterangan">
                        </div>
                        <div class="form-group">
                            <label for="barangBernilai">Barang Bernilai</label>
                            <input type="text" id="barangBernilai" name="barangBernilai" placeholder="Keterangan">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="narkoba">Narkoba (Jika Ditemukan)</label>
                        <input type="text" id="narkoba" name="narkoba" placeholder="Keterangan">
                    </div>
                </div>

                <!-- Jenis Razia -->
                <div class="form-group">
                    <label for="jenisRazia">Jenis Razia <span class="required">*</span></label>
                    <select id="jenisRazia" name="jenisRazia" required>
                        <option value="">Pilih Jenis</option>
                        <option value="RUTIN">RUTIN</option>
                        <option value="INSIDENTIL">INSIDENTIL</option>
                        <option value="GABUNGAN">GABUNGAN</option>
                    </select>
                </div>

                <!-- Jumlah WBP -->
                <div class="form-group">
                    <label for="jumlahWBP">Jumlah WBP (Warga Binaan Pemasyarakatan) Dalam Kamar Hunian <span class="required">*</span></label>
                    <input type="number" id="jumlahWBP" name="jumlahWBP" required placeholder="">
                </div>

                <!-- Hasil Sitaan -->
                <div class="form-group">
                    <label for="hasilSitaan">Hasil Sitaan / Temuan Barang Terlarang <span class="required">*</span></label>
                    <textarea id="hasilSitaan" name="hasilSitaan" rows="4" required placeholder=""></textarea>
                </div>

                <!-- Tindakan -->
                <div class="form-group">
                    <label>Tindakan Yang Diambil</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="tindakan" value="TEGURAN"> TEGURAN</label>
                        <label><input type="checkbox" name="tindakan" value="PENYITAAN BARANG BUKTI"> PENYITAAN BARANG BUKTI</label>
                        <label><input type="checkbox" name="tindakan" value="PEMERIKSAAN LANJUTAN TERHADAP WBP"> PEMERIKSAAN LANJUTAN TERHADAP WBP</label>
                        <label><input type="checkbox" name="tindakan" value="REKOMENDASI TINDAKAN KEAMANAN"> REKOMENDASI TINDAKAN KEAMANAN</label>
                        <label><input type="checkbox" name="tindakan" value="LAPORAN KE PIMPINAN JIKA PERLU"> LAPORAN KE PIMPINAN JIKA PERLU</label>
                    </div>
                </div>

                <!-- Penanggung Jawab -->
                <div class="form-group">
                    <label for="penanggungJawab">Yang Bertanggung Jawab Barang Sitaan <span class="required">*</span></label>
                    <input type="text" id="penanggungJawab" name="penanggungJawab" required placeholder="">
                </div>

                <!-- Evaluasi -->
                <div class="form-group">
                    <label for="evaluasi">Evaluasi dan Rekomendasi</label>
                    <textarea id="evaluasi" name="evaluasi" rows="4" placeholder=""></textarea>
                </div>

                <!-- Upload Gambar -->
                <div class="form-group">
                    <label for="images">Upload Hasil Barang Sitaan dan Pegawai (Maksimal 10 MB)</label>
                    <input type="file" id="images" name="images[]" accept="image/*" multiple>
                    <div id="imagePreview" class="image-preview"></div>
                </div>

                <!-- Submit Button -->
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Rutan Kelas IIB Tanjung Balai Karimun. Sistem Pelaporan Razia.</p>
    </footer>

    <script src="js/form.js"></script>
</body>
</html>
