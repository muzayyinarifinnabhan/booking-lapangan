<?php
// ===============================
// LOGIKA PHP
// ===============================
$halaman = "home";
$pesan = "";
$struk = "";

if (isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];

    if ($aksi == "pilih_lapangan") {
        $halaman = "pilih_lapangan";
    } elseif ($aksi == "pilih_jadwal") {
        $lapangan = $_POST['lapangan'];
        $halaman = "form_booking";
    } elseif ($aksi == "kirim_form") {
        $nama     = $_POST['nama'];
        $lapangan = $_POST['lapangan'];
        $tanggal  = $_POST['tanggal'];
        $waktu    = $_POST['waktu'];

        if (empty($nama) || empty($lapangan) || empty($tanggal) || empty($waktu)) {
            $pesan = "<div style='background:#ffe6e6; color:#b30000; padding:10px; border-radius:6px;'>❌ Lengkapi semua data!</div>";
            $halaman = "form_booking";
        } else {
            $halaman = "pilihan_struk";
            $struk = "
                <div style='background:#f0f9ff; padding:15px; border-radius:8px; border:1px solid #cce5ff; margin-top:10px;'>
                    <h3 style='color:#007bff; text-align:center;'>📋 STRUK BOOKING</h3>
                    <table border='0' cellpadding='8' style='margin:auto; font-size:15px;'>
                        <tr><th align='left'>Nama</th><td>: $nama</td></tr>
                        <tr><th align='left'>Lapangan</th><td>: $lapangan</td></tr>
                        <tr><th align='left'>Tanggal</th><td>: $tanggal</td></tr>
                        <tr><th align='left'>Waktu</th><td>: $waktu</td></tr>
                    </table>
                </div>
            ";
        }
    } elseif ($aksi == "cetak_struk" || $aksi == "simpan_struk") {
        $halaman = "selesai";
        $pesan = "<div style='background:#e6ffed; color:#006600; padding:10px; border-radius:6px;'>✅ Data booking berhasil disimpan!</div>";
    }
}
?>

<!-- ===============================
     TAMPILAN HTML
     =============================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Booking Lapangan</title>
</head>
<body style="font-family: 'Segoe UI', Arial, sans-serif; background:linear-gradient(120deg, #dfe9f3, #ffffff); margin:0; padding:0;">
    <div style="max-width:650px; margin:60px auto; background:white; border-radius:15px; box-shadow:0 0 15px rgba(0,0,0,0.1); padding:30px;">
        <h1 style="text-align:center; color:#007bff; margin-bottom:10px;">🏟️ Sistem Booking Lapangan</h1>
        <hr style="border:0; border-top:2px solid #007bff; width:50%; margin:auto; margin-bottom:25px;">

        <?php if ($halaman == "home"): ?>
            <p style="text-align:center; color:#333;">Selamat datang di sistem booking lapangan olahraga.<br>Silakan mulai dengan memilih lapangan.</p>
            <form method="post" style="text-align:center; margin-top:25px;">
                <button type="submit" name="aksi" value="pilih_lapangan"
                    style="background:#007bff; color:white; border:none; padding:12px 25px; border-radius:8px; cursor:pointer; font-size:16px;"
                    onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007bff'">
                    Pilih Lapangan
                </button>
            </form>

        <?php elseif ($halaman == "pilih_lapangan"): ?>
            <h2 style="text-align:center; color:#007bff;">Pilih Lapangan</h2>
            <form method="post" style="text-align:center; margin-top:20px;">
                <select name="lapangan" style="width:90%; padding:10px; border-radius:6px; border:1px solid #ccc;">
                    <option value="">-- Pilih Lapangan --</option>
                    <option value="Futsal">Futsal</option>
                    <option value="Badminton">Badminton</option>
                    <option value="Basket">Basket</option>
                    <option value="Tenis">Tenis</option>
                </select><br><br>
                <button type="submit" name="aksi" value="pilih_jadwal"
                    style="background:#007bff; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;"
                    onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007bff'">
                    Booking Jadwal
                </button>
            </form>

        <?php elseif ($halaman == "form_booking"): ?>
            <h2 style="text-align:center; color:#007bff;">Isi Form Pemesanan</h2>
            <form method="post" style="margin-top:20px;">
                <label><b>Nama Pemesan:</b></label><br>
                <input type="text" name="nama" placeholder="Masukkan nama anda" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;"><br><br>

                <label><b>Lapangan:</b></label><br>
                <select name="lapangan" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
                    <option value="Futsal">Futsal</option>
                    <option value="Badminton">Badminton</option>
                    <option value="Basket">Basket</option>
                    <option value="Tenis">Tenis</option>
                </select><br><br>

                <label><b>Tanggal Booking:</b></label><br>
                <input type="date" name="tanggal" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;"><br><br>

                <label><b>Waktu Booking:</b></label><br>
                <input type="time" name="waktu" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;"><br><br>

                <div style="text-align:center;">
                    <button type="submit" name="aksi" value="kirim_form"
                        style="background:#007bff; color:white; border:none; padding:10px 25px; border-radius:8px; cursor:pointer;"
                        onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007bff'">
                        Kirim
                    </button>
                </div>
            </form>
            <div style="margin-top:15px; text-align:center;"><?php echo $pesan; ?></div>

        <?php elseif ($halaman == "pilihan_struk"): ?>
            <h2 style="text-align:center; color:#007bff;">Pilih Aksi Struk</h2>
            <div style="text-align:center; margin:15px;">
                <?php echo $struk; ?>
            </div>
            <div style="text-align:center; margin-top:20px;">
                <form method="post">
                    <button type="submit" name="aksi" value="cetak_struk"
                        style="background:#28a745; color:white; border:none; padding:10px 25px; border-radius:8px; cursor:pointer; margin-right:10px;"
                        onmouseover="this.style.background='#1e7e34'" onmouseout="this.style.background='#28a745'">
                        Cetak Struk
                    </button>
                    <button type="submit" name="aksi" value="simpan_struk"
                        style="background:#17a2b8; color:white; border:none; padding:10px 25px; border-radius:8px; cursor:pointer;"
                        onmouseover="this.style.background='#117a8b'" onmouseout="this.style.background='#17a2b8'">
                        Simpan Struk
                    </button>
                </form>
            </div>

        <?php elseif ($halaman == "selesai"): ?>
            <h2 style="text-align:center; color:#007bff;">🎉 Booking Selesai</h2>
            <div style="text-align:center;"><?php echo $pesan; ?></div>
            <form method="post" style="text-align:center; margin-top:20px;">
                <button type="submit" name="aksi" value="pilih_lapangan"
                    style="background:#007bff; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;"
                    onmouseover="this.style.background='#0056b3'" onmouseout="this.style.background='#007bff'">
                    Booking Lagi
                </button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
