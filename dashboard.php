<?php
    session_start();
    include('koneksi.php');
    date_default_timezone_set('Asia/Makassar');

    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'operator') {
        header("Location: login.php");
        exit;
    }

    $nama_hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $hari_ini = $nama_hari[date('w')];

    $jml_jurusan = $conn->query("SELECT COUNT(*) AS n FROM jurusan")->fetch_assoc();
    $jml_kelas = $conn->query("SELECT COUNT(*) AS n FROM kelas")->fetch_assoc();
    $jml_siswa = $conn->query("SELECT COUNT(*) AS n FROM siswa")->fetch_assoc();
    $jml_jadwal = $conn->query("SELECT COUNT(*) AS n FROM jadwal")->fetch_assoc();

    $data = $conn->query("SELECT siswa.nama_siswa, kelas.nama_kelas, tugas.nama_tugas FROM jadwal JOIN siswa ON jadwal.id_siswa = siswa.id_siswa JOIN kelas ON siswa.id_kelas = kelas.id_kelas JOIN tugas ON jadwal.id_tugas = tugas.id_tugas WHERE jadwal.hari = '$hari_ini' ORDER BY kelas.nama_kelas, siswa.nama_siswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Jadwal Piket SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body style="font-family: 'Poppins', sans-serif; background-color: #f4f7fb;">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <div class="col-md-3 col-lg-2 p-3 d-flex flex-column" style="background-color: #0f2f45;">
                <div class="d-flex align-items-center px-2 mb-2">
                    <img src="logo.png" width="36" height="36" class="me-2" alt="Logo SMK">
                    <span class="fw-semibold text-white">SMK NEGERI 1 SUWAWA</span>
                </div>
                <div class="small text-white-50 px-2 mb-4"><?php(Operator)</div>
                <hr color-white>

                <ul class="nav nav-pills flex-column gap-1 mb-3">
                    <li class="nav-item"><a class="nav-link active text-white" style="background-color: #2a9d8f;" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="halamanJurusan.php">Data Jurusan</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="halamanKelas.php">Data Kelas</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="halamanSiswa.php">Data Siswa</a></li>
                </ul>

                <a href="logout.php" class="btn btn-outline-light btn-sm mt-md-auto">Logout</a>
            </div>

            <!-- Isi halaman -->
            <div class="col-md-9 col-lg-10 p-3 p-md-5">
                <h4 class="fw-semibold mb-4">Dashboard</h4>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="text-secondary small">Jurusan</div>
                        <div class="fs-3 fw-semibold"><?php echo $jml_jurusan['n']; ?></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="text-secondary small">Kelas</div>
                        <div class="fs-3 fw-semibold"><?php echo $jml_kelas['n']; ?></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="text-secondary small">Siswa</div>
                        <div class="fs-3 fw-semibold"><?php echo $jml_siswa['n']; ?></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="text-secondary small">Jadwal piket</div>
                        <div class="fs-3 fw-semibold"><?php echo $jml_jadwal['n']; ?></div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-semibold mb-3">Jadwal piket hari ini (<?php echo $hari_ini; ?>)</h6>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Nama Siswa</th><th>Kelas</th><th>Tugas</th></tr>
                        </thead>
                        <tbody>
                            <?php if ($data->num_rows == 0) { ?>
                                <tr><td colspan="3" class="text-secondary">Belum ada jadwal untuk hari ini.</td></tr>
                            <?php } ?>
                            <?php while ($r = $data->fetch_assoc()) { ?>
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
            </div>

        </div>
    </div>
</body>
</html>
