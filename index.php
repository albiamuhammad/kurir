<?php
//Instruksi ke-1 Pembuatan Array
$layanan = [
    "Reguler",
    "Ekspres",
    "Same Day",
    "Instant",
    "Drone Delivery",
];

//Instruksi ke-2 Pengurutan Array
sort($layanan);

//Instruksi ke-6 Fungsi hitung_biaya_kirim beserta komentar untuk menjelaskan fungsi tersebut
/**
 * Fungsi hitung_biaya_kirim
 *
 * Fungsi ini digunakan untuk menghitung total biaya pengiriman kurir
 * berdasarkan biaya dasar platform, jarak tempuh, dan tarif per km.
 *
 * @param int $biaya_dasar   Biaya dasar/platform sesuai jenis layanan (Rupiah)
 * @param int $jarak         Jarak tempuh pengiriman dalam kilometer (km)
 * @param int $biaya_per_km  Tarif yang dikenakan per kilometer (Rupiah)
 * @return int               Total biaya = biaya_dasar + (jarak * biaya_per_km)
 */
function hitung_biaya_kirim($biaya_dasar, $jarak, $biaya_per_km) {
    $total_biaya = $biaya_dasar + ($jarak * $biaya_per_km);
    return $total_biaya;
}


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Kurir Online</title>
    <!-- Instruksi ke-4 Hubungkan CSS -->
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>
<div class="container mt-5">
    <div class="header d-flex align-items-center mb-3">
        <!-- Instruksi ke-5 Penambahan Logo -->
        <div><img src="logo.png" alt="Logo Perusahaan" style="max-height: 180px;" class="me-3">
    </div>
       
        <h1>Form Pemesanan Kurir Online</h1>
    </div>
    <form action="" method="POST">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Anda">
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No Hp</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan No Hp">
        </div>

        <div class="mb-3">
            <label for="layanan" class="form-label">Jenis Layanan</label>
            <!-- Instruksi ke-3 Pilihan Jenis Layanan menggunakan Dropdown memanfaatkan perulangan array -->
            <select class="form-control" id="layanan" name="layanan">
                <option value="">-- Pilih Jenis Layanan --</option>
                <?php foreach ($layanan as $nama_layanan) : ?>
                    <option value="<?= $nama_layanan ?>"><?= $nama_layanan ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="jarak" class="form-label">Jarak Pengiriman (km)</label>
            <input type="number" class="form-control" id="jarak" name="jarak" placeholder="Masukkan Jarak">
        </div>

        <button type="submit" class="btn btn-primary" name="hitung">Hitung</button>
    </form>


    <?php 
      if(isset($_POST['hitung'])){
        $nama = $_POST["nama"];
        $no_hp = $_POST["no_hp"];
        $jenis_layanan = $_POST["layanan"];
        $jarak_pengiriman = (int)$_POST["jarak"];

        $total_biaya = 0;
        $hasil = "";

        //Instruksi ke-7 kontrol percabangan untuk menentukan biaya platform dan biaya per km berdasarkan jenis layanan
        //Instruksi ke-8 Simpan biaya dasar dalam variabel $biaya_dasar dan biaya per km dalam $tarif_per_km
        if ($jenis_layanan === "Reguler") {
            $biaya_dasar = 8000;
            $tarif_per_km = 3000;
        } elseif ($jenis_layanan === "Ekspres") {
            $biaya_dasar = 10000;
            $tarif_per_km = 4000;
        } elseif ($jenis_layanan === "Same Day") {
            $biaya_dasar = 15000;
            $tarif_per_km = 5000;
        } elseif ($jenis_layanan === "Instant") {
            $biaya_dasar = 20000;
            $tarif_per_km = 7000;
        } elseif ($jenis_layanan === "Drone Delivery") {
            $biaya_dasar = 30000;
            $tarif_per_km = 10000;
        } else {
            $biaya_dasar = 0;
            $tarif_per_km = 0;
        }
        

        // Hitung total biaya
        $total_biaya = hitung_biaya_kirim($biaya_dasar, $jarak_pengiriman, $tarif_per_km);

        // Simpan ke file JSON
        $data = [
            "nama" => $nama,
            "no_hp" => $no_hp,
            "layanan" => $jenis_layanan,
            "jarak" => $jarak_pengiriman,
            "total_biaya" => $total_biaya
        ];

        $file = 'data.json';
        //Instruksi ke-9 Simpan data pemesanan ke file data.json dalam format JSON
        $existing = [];
        if (file_exists($file)) {
            $isi = file_get_contents($file);
            $existing = json_decode($isi, true) ?? [];
        }
        $existing[] = $data;
        file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT));

        echo "<div class='alert alert-success mt-4'>
        <h5>Pemesanan Berhasil:</h5>
        <strong>Nama:</strong> " . $nama . "<br>
        <strong>No Hp:</strong> " . $no_hp . "<br>
        <strong>Jenis Layanan:</strong> " . $jenis_layanan . "<br>
        <strong>Jarak:</strong> " . $jarak_pengiriman . " km <br>
        <strong>Total Biaya:</strong> Rp " . number_format($total_biaya, 0, ',', '.')."<br>
        </div>";
      }
    //Instruksi ke-13 Buatlah FILE README yang menjelaskan Deskripsi Aplikasi, Tujuan aplikasi, Cara penggunaan, Struktur folder
  
    ?>
</div>
</body>
</html>
