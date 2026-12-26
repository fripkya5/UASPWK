<?php
    session_start();
    include('koneksi.php');
    date_default_timezone_set('Asia/Makassar');

    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'ketua') {
        header("Location: login.php");
        exit;
    }

    $nama_hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $hari_ini = $nama_hari[date('w')];

    $warna = array('Belum' => 'secondary', 'Ya' => 'success', 'Tidak' => 'danger');

    $id_kelas_ketua = 0;
    $uname_ketua = $conn->real_escape_string($_SESSION['username']);
    $q_ketua = $conn->query("SELECT role FROM users WHERE username = '$uname_ketua' LIMIT 1");
    $u_ketua = $q_ketua ? $q_ketua->fetch_assoc() : null;
    if ($u_ketua && preg_match('/^ketua-(.+)$/i', $u_ketua['role'], $m_ketua)) {
        $nama_kelas_ketua = $conn->real_escape_string(trim($m_ketua[1]));
        $q_kelas = $conn->query("SELECT id_kelas FROM kelas WHERE LOWER(nama_kelas) = LOWER('$nama_kelas_ketua') LIMIT 1");
        $r_kelas = $q_kelas ? $q_kelas->fetch_assoc() : null;
        $id_kelas_ketua = $r_kelas ? (int) $r_kelas['id_kelas'] : 0;
    }

    $data = $conn->query("SELECT jadwal.*, siswa.nama_siswa, siswa.id_kelas, kelas.nama_kelas, tugas.nama_tugas,
                                 (SELECT u.fullname FROM users u
                                  WHERE LOWER(u.role) = LOWER(CONCAT('ketua-', kelas.nama_kelas))
                                  LIMIT 1) AS nama_ketua
                          FROM jadwal
                          JOIN siswa ON jadwal.id_siswa = siswa.id_siswa
                          JOIN kelas ON siswa.id_kelas = kelas.id_kelas
                          JOIN tugas ON jadwal.id_tugas = tugas.id_tugas
                          WHERE jadwal.hari = '$hari_ini' AND siswa.id_kelas = $id_kelas_ketua
                          ORDER BY kelas.nama_kelas, siswa.nama_siswa");
?>
<!DOCTYPE html>
<html lang="id">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Piket Hari Ini - Jadwal Piket SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body style="font-family:'Poppins', sans-serif; background-color: #f4f7fb;">
    <div class="container-fluid">
        <div class="row min-vh-100">

            <div class="col-md-3 col-lg-2 p-3 d-flex flex-column" style="background-color: #0f2f45;">
                <div class="d-flex align-items-center px-2 mb-2">
                    <img src="logo.png" width="36" height="36" class="me-2" alt="Logo SMK">
                    <span class="fw-semibold text-white">SMK NEGERI 1 SUWAWA</span>
                </div>
                <div class="small text-white-50 px-2 mb-4"><?php echo htmlspecialchars($_SESSION['nama']); ?> (Ketua Kelas)</div>

                <ul class="nav nav-pills flex-column gap-1 mb-3">
                    <li class="nav-item"><a class="nav-link active text-white" style="background-color: #2a9d8f;" href="halamanKekel.php">Jadwal Piket</a></li>
                </ul>

                <a href="logout.php" class="btn btn-outline-light btn-sm mt-md-auto">Logout</a>
            </div>

            <div class="col-md-9 col-lg-10 p-3 p-md-5">
                <h4 class="fw-semibold mb-4">Jadwal Piket Hari Ini</h4>

            <?php
                if (isset($_SESSION['danger'])) { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['danger']); ?></div>
            <?php
                    unset($_SESSION['danger']);
                } ?>
            <?php if ($id_kelas_ketua == 0) { ?>
                <div class="alert alert-warning">Akun Anda belum terhubung ke kelas. Isi role dengan format ketua-NAMAKELAS (contoh: ketua-X).</div>
            <?php } ?>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <p class="fw-semibold">Hari ini: <?php echo $hari_ini; ?></p>
                
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Tugas</th>
                                <th>Ketua Kelas</th>
                                <th>Status</th>
                                <th>Bertugas?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($data->num_rows == 0) { ?>
                                <tr><td colspan="7" class="text-secondary">Belum ada jadwal untuk hari ini.</td></tr>
                            <?php } ?>
                            <?php $no = 1; while ($r = $data->fetch_assoc()) {
                                $status_tampil = !empty($r['bertugas']) ? $r['bertugas'] : 'Belum'; ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_siswa']); ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_kelas']); ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_tugas']); ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_ketua'] ?? '-'); ?></td>
                                    <td><span class="badge text-bg-<?php echo $warna[$status_tampil]; ?>"><?php echo $status_tampil; ?></span></td>
                                    <td>
                                        <?php if ($id_kelas_ketua != 0 && (int) $r['id_kelas'] === $id_kelas_ketua) { ?>
                                        <form method="POST" action="eksekusi.php" class="d-flex gap-2">
                                            <input type="hidden" name="id_jadwal" value="<?php echo $r['id_jadwal']; ?>">
                                            <?php if ($status_tampil == 'Belum') { ?>
                                                <button type="submit" name="btnstatus" value="Ya" class="btn btn-sm btn-outline-success">Ya</button>
                                                <button type="submit" name="btnstatus" value="Tidak" class="btn btn-sm btn-outline-danger">Tidak</button>
                                            <?php } else { ?>
                                                <!-- TAMBAHAN: sudah Ya / Tidak, bisa diulang kembali ke Belum -->
                                                <button type="submit" name="btnstatus" value="Belum" class="btn btn-sm btn-outline-secondary">Ubah</button>
                                            <?php } ?>
                                        </form>
                                        <?php } else { ?>
                                            <span class="text-secondary small">-</span>
                                        <?php } ?>
                                    </td>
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
