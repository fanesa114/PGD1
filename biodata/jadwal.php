<?php
// Jadwal Pelajaran X PPLG 1
$jadwalPelajaran = [
    "Senin" => ["Bahasa Inggris","Bahasa Inggris","Informatika","Inormatika","KKA","KKA","GIM","GIM","GIM","GIM"],
    "Selasa" => ["Matematika","Matematika","Seni Musik","Seni Musik","IPAS","IPAS","IPAS","IPAS","Bahasa Indonesia","Bahasa Indonesia"],
    "Rabu"   => ["Pendidikan Agama&Pekerti","Pendidikan Agama&Pekerti","Pendididkan Agama&Pekerti","Pendidikan Olahraga","Pendidikan Olahraga","Pendidikan Olahraga","Bahasa Jawa","Bahasa Jawa","Sejarah","Sejarah"],
    "Kamis"  => ["Bahasa Inggris","Bahasa Inggris","PGD","PGD","PGD","PGD","PGD","PGD","PGD","PGD"],
    "Jumat"  => ["IPAS","IPAS","Matematika","Mateatika","Pendidikan Pancasila","Pendidikan Pancasila","Bahasa Indonesia","Bahasa Indonesia","-","-"]
];

// Jadwal Piket Kelas
$jadwalPiket = [
    "Senin" => ["Fanezza","Cahaya","Aca","Azka","Rama","Nafi'u","Ridwan"],
    "Selasa"=> ["Love","Diva","Angel","Galuh","Teo","Syaarif","Zidni"],
    "Rabu"  => ["Ines","Nashwa","Oliv","Kirey","Marta","Khoyru","Reizo"],
    "Kamis" => ["Jihan","Valen","Jason","Tata","Bunga","Qais","Gavian"],
    "Jumat" => ["Alin","Ihsan","Virda","Windy","Nove","Ubay","Kael","Leon"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pelajaran & Piket</title>
    <style>
        body { font-family: Arial; background: #fffaf0; margin: 20px; }
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 5px; text-align: center; }
        .highlight { background-color: yellow; font-weight: bold; }
    </style>
</head>
<body>
    <h1>📖 Jadwal Pelajaran X PPLG 1</h1>
    <table>
        <tr>
            <th>Hari</th>
            <th>Jam ke 1</th>
            <th>Jam ke 2</th>
            <th>Jam ke  3</th>
            <th>Jam ke 4</th>
            <th>Jam ke 5</th>
            <th>Jam ke  6</th>
            <th>Jam ke 7</th>
            <th>Jam ke 8</th>
            <th>Jam ke 9</th>
            <th>Jam ke 10</th>
        </tr>
        <?php foreach($jadwalPelajaran as $hari => $mapel): ?>
        <tr>
            <td><?= $hari ?></td>
            <?php 
            // tampilkan mapel sesuai jumlah jam
            for($i=0;$i<10;$i++): 
                echo "<td>".($mapel[$i] ?? "")."</td>";
            endfor;
            ?>
        </tr>
        <?php endforeach; ?>
    </table>

    <h1>🧹 Jadwal Piket Kelas</h1>
    <table>
        <tr><th>Hari</th><th>Petugas</th></tr>
        <?php foreach($jadwalPiket as $hari => $petugas): ?>
        <tr>
            <td><?= $hari ?></td>
            <td>
                <?php foreach($petugas as $p): ?>
                    <span class="<?= (strtolower($p)=="fanezza")?'highlight':'' ?>"><?= $p ?></span>
                <?php endforeach; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="biodata.php">⬅️ Kembali ke Biodata</a></p>
</body>
</html>