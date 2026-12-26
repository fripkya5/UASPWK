<?php
    include('koneksi.php');
    date_default_timezone_set('Asia/Makassar');

    $nama_hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $hari_ini = $nama_hari[date('w')];

    $data = $conn->query("SELECT siswa.nama_siswa, kelas.nama_kelas, tugas.nama_tugas FROM jadwal JOIN siswa ON jadwal.id_siswa = siswa.id_siswa JOIN kelas ON siswa.id_kelas = kelas.id_kelas JOIN tugas ON jadwal.id_tugas = tugas.id_tugas WHERE jadwal.hari = '$hari_ini' ORDER BY kelas.nama_kelas, siswa.nama_siswa");

    $per_kelas = array();
    while ($r = $data->fetch_assoc()) {
        $per_kelas[$r['nama_kelas']][] = $r;
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Piket Kelas - SMK Negeri 1 Suwawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body style="font-family: 'Poppins', sans-serif; background-color: #f4f7fb;">

    <nav style="background-color: #0f2f45;">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <div class="d-flex align-items-center">
                <img src="logo.png" width="36" height="36" class="me-2" alt="Logo SMK">
                <span class="fw-semibold text-white">SMK NEGERI 1 SUWAWA</span>
            </div>
            <a href="login.php" class="btn btn-light btn-sm px-4">Login</a>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="fw-semibold mb-1 text-center">Jadwal piket hari <?php echo $hari_ini; ?></h2>
        <hr>
        <div class="row g-4">
            <?php foreach ($per_kelas as $kelas => $baris) { ?>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-semibold mb-3">Kelas <?php echo htmlspecialchars($kelas); ?></h5>
                        <table class="table align-middle mb-0" style="table-layout: fixed;">
                            <thead class="table-light">
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Tugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($baris as $r) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($r['nama_siswa']); ?></td>
                                        <td><?php echo htmlspecialchars($r['nama_kelas']); ?></td>
                                        <td><?php echo htmlspecialchars($r['nama_tugas']); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>