<?php
// Variabel biodata
$namaLengkap = "Fanezza Anandita Putri";
$namaPanggilan = "Fanesa";
$agama = "Islam";
$tempatLahir = "Demak";
$tanggalLahir = 14;
$bulanLahir = "Juni";
$tahunLahir = 2009;
$alamat = "Jl. bumirejo turus rt 11 rw 01";
$keinginan10Tahun = "Menjadi orang sukses";
$hobi = ["memasak", "Joging"];
$skills = [
    "Programming" => 80,
    "Design" => 70,
    "Public Speaking" => 80
];
$gender = "Perempuan";
$riwayatPendidikan = [
    ["SD", "SD Negeri 1 Banjarejo", 2016, 2022],
    ["SMP", "SMP Negeri 1 Karangawen", 2022, 2025],
    ["SMK", "SMK Negeri 8 Semarang", 2025, 2028]
];
$kewarganegaraan = "Indonesia";
$noWa = "087735275363";
$email = "fanezzaananditaputri@email.com";
$umur = date("Y") - $tahunLahir;
$makananFavorit = ["Nasi Goreng", "Sate Ayam", "Bakso"];
$minumanFavorit = ["Es Teh", "Jus jambu", "Kopi Susu"];
$foto = "foto.jpeg"; 
$motto = "Hidup adalah belajar tanpa henti";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata Fanezza</title>
    <style>
        body { font-family: Arial; background: #f0f8ff; margin: 20px; }
        .marquee { color: pink; font-weight: bold; }
        img { width: 200px; border-radius: 10px; }
        table, th, td { border: 1px solid pink; border-collapse: collapse; padding: 8px; }
        .skills div { margin: 5px 0; }
    </style>
</head>
<body>
    <h1>📌 Biodata</h1>
    <img src="<?= $foto ?>" alt="Foto">

    <p>Nama Lengkap: <?= $namaLengkap ?></p>
    <p>Nama Panggilan: <?= $namaPanggilan ?></p>
    <p>Agama: <?= $agama ?></p>
    <p>Tempat, Tanggal Lahir: <?= $tempatLahir ?>, <?= $tanggalLahir ?> <?= $bulanLahir ?> <?= $tahunLahir ?></p>
    <p>Alamat: <?= $alamat ?></p>
    <p>Gender: <?= $gender ?></p>
    <p>Kewarganegaraan: <?= $kewarganegaraan ?></p>
    <p>No WA: <?= $noWa ?></p>
    <p>Email: <?= $email ?></p>
    <p>Umur: <?= $umur ?> tahun</p>

    <h2>🎯 Keinginan 10 Tahun Lagi</h2>
    <p>
        Hai namaku <?= $namaPanggilan ?>, saat ini tahun <?= date("Y") ?>, 
        aku adalah seorang pelajar yang berumur <?= $umur ?> tahun. 
        10 tahun lagi di tahun <?= date("Y")+10 ?>, di umur <?= $umur+10 ?> 
        aku adalah <?= $keinginan10Tahun ?>. Aku ingin terus berkembang, 
        rencana yang akan aku tempuh adalah belajar, bekerja keras, dan berdoa.
    </p>

    <h2>📚 Riwayat Pendidikan</h2>
    <table>
        <tr><th>Tingkat</th><th>Nama Sekolah</th><th>Tahun Mulai</th><th>Tahun Lulus</th></tr>
        <?php foreach($riwayatPendidikan as $rp): ?>
        <tr>
            <td><?= $rp[0] ?></td>
            <td><?= $rp[1] ?></td>
            <td><?= $rp[2] ?></td>
            <td><?= $rp[3] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>⚡ Skills</h2>
    <div class="skills">
        <?php foreach($skills as $skill => $value): ?>
            <div><?= $skill ?>: <progress value="<?= $value ?>" max="100"></progress> <?= $value ?>%</div>
        <?php endforeach; ?>
    </div>

    <h2>🎲 Hobi</h2>
    <ol>
        <?php foreach($hobi as $h): ?>
            <li><?= $h ?></li>
        <?php endforeach; ?>
    </ol>

    <h2>🍴 Makanan Favorit</h2>
    <ul style="list-style-type: square;">
        <?php foreach($makananFavorit as $m): ?>
            <li><?= $m ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>🥤 Minuman Favorit</h2>
    <ol type="A">
        <?php foreach($minumanFavorit as $minum): ?>
            <li><?= $minum ?></li>
        <?php endforeach; ?>
    </ol>

    <marquee class="marquee"><?= $motto ?></marquee>

    <p><a href="jadwal.php">➡️ Lihat Jadwal Pelajaran & Piket</a></p>

</body>
</html>