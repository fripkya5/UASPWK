<?php
    session_start();
    include('koneksi.php');
    date_default_timezone_set('Asia/Makassar');

    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'wali') {
        header("Location: login.php");
        exit;
    }

    $pesan_danger = $_SESSION['danger'] ?? '';
    unset($_SESSION['danger']);

    

    $daftar_hari = array('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

    $id_edit = 0;
    $id_siswa = 0;
    $hari = 'Senin';
    $id_tugas = 0;

    if (isset($_GET['edit'])) {
        $id_edit = (int) $_GET['edit'];
        $baris = $conn->query("SELECT * FROM jadwal WHERE id_jadwal = $id_edit")->fetch_assoc();
        if ($baris) {
            $id_siswa = $baris['id_siswa'];
            $hari = $baris['hari'];
            $id_tugas = $baris['id_tugas'];
        } else {
            $id_edit = 0;
        }
    }

    $daftar_siswa = $conn->query("SELECT siswa.id_siswa, siswa.nama_siswa, kelas.nama_kelas
                                  FROM siswa
                                  JOIN kelas ON siswa.id_kelas = kelas.id_kelas
                                  ORDER BY kelas.nama_kelas, siswa.nama_siswa");
    $daftar_tugas = $conn->query("SELECT * FROM tugas ORDER BY nama_tugas");
    $data = $conn->query("SELECT jadwal.*, siswa.nama_siswa, kelas.nama_kelas, tugas.nama_tugas, kelas.wali_kelas
                          FROM jadwal
                          JOIN siswa ON jadwal.id_siswa = siswa.id_siswa
                          JOIN kelas ON siswa.id_kelas = kelas.id_kelas
                          JOIN tugas ON jadwal.id_tugas = tugas.id_tugas
                          ORDER BY FIELD(jadwal.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), kelas.nama_kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Piket - Jadwal Piket SMK</title>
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
                <div class="small text-white-50 px-2 mb-4">(Wali Kelas)</div>
                <br>
                <ul class="nav nav-pills flex-column gap-1 mb-3">
                    <li class="nav-item"><a class="nav-link text-white" href="halamanTugas.php">Data Tugas</a></li>
                    <li class="nav-item"><a class="nav-link active text-white" style="background-color: #2a9d8f;" href="halamanJadwal.php">Jadwal Piket</a></li>
                </ul>

                <a href="logout.php" class="btn btn-outline-light btn-sm mt-md-auto">Logout</a>
            </div>

            <div class="col-md-9 col-lg-10 p-3 p-md-5">
                <h4 class="fw-semibold mb-4">Jadwal Piket</h4>

                <?php if ($pesan_danger != '') { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($pesan_danger); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <form method="POST" action="eksekusi.php" class="row g-3">
                        <input type="hidden" name="id_jadwal" value="<?php echo $id_edit; ?>">
                        <div class="col-md-3">
                            <label class="form-label">Siswa</label>
                            <select class="form-select" name="id_siswa" required>
                                <option value="">--- Pilih Siswa ---</option>
                                <?php while ($s = $daftar_siswa->fetch_assoc()) { ?>
                                    <option value="<?php echo $s['id_siswa']; ?>" <?php if ($id_siswa == $s['id_siswa']) { echo 'selected'; } ?>><?php echo htmlspecialchars($s['nama_siswa']); ?> (<?php echo htmlspecialchars($s['nama_kelas']); ?>)</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Hari</label>
                            <select class="form-select" name="hari" required>
                                <?php foreach ($daftar_hari as $h) { ?>
                                    <option value="<?php echo $h; ?>" <?php if ($hari == $h) { echo 'selected'; } ?>><?php echo $h; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tugas</label>
                            <select class="form-select" name="id_tugas" required>
                                <option value="">--- Pilih Tugas ---</option>
                                <?php while ($t = $daftar_tugas->fetch_assoc()) { ?>
                                    <option value="<?php echo $t['id_tugas']; ?>" <?php if ($id_tugas == $t['id_tugas']) { echo 'selected'; } ?>><?php echo htmlspecialchars($t['nama_tugas']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <?php if ($id_edit) { ?>
                                <button type="submit" name="btneditjadwal" class="btn btn-dark">Simpan perubahan</button>
                                <a href="halamanJadwal.php" class="btn btn-light">Batal</a>
                            <?php } else { ?>
                                <button type="submit" name="btntambahjadwal" class="btn btn-dark">Tambah jadwal</button>
                            <?php } ?>
                        </div>
                    </form>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Hari</th>
                                    <th>Tugas</th>
                                    <th>Wali Kelas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($r = $data->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($r['nama_siswa']); ?></td>
                                        <td><?php echo htmlspecialchars($r['nama_kelas']); ?></td>
                                        <td><?php echo htmlspecialchars($r['hari']); ?></td>
                                        <td><?php echo htmlspecialchars($r['nama_tugas']); ?></td>
                                        <td><?php echo htmlspecialchars($r['wali_kelas'] ?? '-'); ?></td>
                                        <td>
                                            <a href="halamanJadwal.php?edit=<?php echo $r['id_jadwal']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <a href="eksekusi.php?hapusjadwal=<?php echo $r['id_jadwal']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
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
