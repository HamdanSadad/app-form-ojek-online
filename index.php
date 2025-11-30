<?php
//Instruksi ke-1 Pembuatan Array
//.....
$layanan = [
    ["nama" => "Reguler", "biaya_dasar" => 5000, "tarif_per_km" => 2000],
    ["nama" => "Express", "biaya_dasar" => 10000, "tarif_per_km" => 3000],
    ["nama" => "Same Day", "biaya_dasar" => 20000, "tarif_per_km" => 5000]
];

//Instruksi ke-2 Pengurutan Array
//.....
usort($layanan, function($a, $b) {
    return $a['biaya_dasar'] <=> $b['biaya_dasar'];
});


//Instruksi ke-6 Fungsi hitung_biaya_kirim beserta komentar untuk menjelaskan fungsi tersebut
//....
function hitung_biaya_kirim($biaya_dasar, $jarak, $tarif_per_km) {
    return $biaya_dasar + ($jarak * $tarif_per_km);
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Kurir Online</title>
    <!-- Instruksi ke-4 Hubungkan CSS -->
    <!-- ..... -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container mt-5">
    <div class="header">
        <!-- Instruksi ke-5 Penambahan Logo -->
        <!-- .... -->
        <img src="logo.png" alt="Logo Kurir Online" class="logo mb-3">
        <h1 class="text-center">Pemesanan Kurir Online</h1>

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
            <!-- ........ -->
            <select class="form-select" id="layanan" name="layanan">
                <?php foreach ($layanan as $service): ?>
                    <option value="<?php echo $service['nama']; ?>">
                        <?php echo $service['nama'] . " (Biaya Dasar: Rp " . number_format($service['biaya_dasar'], 0, ',', '.') . ", Tarif per km: Rp " . number_format($service['tarif_per_km'], 0, ',', '.') . ")"; ?>
                    </option>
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
        //.....
        foreach ($layanan as $service) {
            if ($service['nama'] === $jenis_layanan) {
                $biaya_dasar = $service['biaya_dasar'];
                $tarif_per_km = $service['tarif_per_km'];
                break;
            }
        }
        //Instruksi ke-8 Simpan biaya dasar dalam variabel $biaya_dasar dan biaya per km dalam $tarif_per_km
        //.....
        

        // Hitung total biaya
        $total_biaya = hitung_biaya_kirim($biaya_dasar, $jarak_pengiriman, $tarif_per_km);
        //Instruksi ke-10 Buat validasi untuk memastikan input jarak adalah angka positif
        //.....
        if ($jarak_pengiriman < 0) {
            echo "<div class='alert alert-danger mt-4'>Jarak pengiriman harus berupa angka positif.</div>";
            exit;
        }
        //Instruksi ke-11 Buat validasi untuk memastikan input nama dan no_hp tidak kosong
        //.....
        if (empty($nama) || empty($no_hp)) {
            echo "<div class='alert alert-danger mt-4'>Nama dan No Hp tidak boleh kosong.</div>";
            exit;
        }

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
        //.....
        if (file_exists($file)) {
            $current_data = file_get_contents($file);
            $array_data = json_decode($current_data, true);
            $array_data[] = $data;
            file_put_contents($file, json_encode($array_data, JSON_PRETTY_PRINT));
        } else {
            $array_data = [$data];
            file_put_contents($file, json_encode($array_data, JSON_PRETTY_PRINT));
        }
        //Instruksi ke-12 Tampilkan hasil pemesanan dalam format yang rapi menggunakan Bootstrap Alert
        //.....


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
    //.....

  
    ?>
</div>
</body>
</html>
