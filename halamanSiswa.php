<?php
    session_start();
    include('koneksi.php');
    date_default_timezone_set('Asia/Makassar');

    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'operator') {
        header("Location: login.php");
        exit;
    }

    $id_edit = 0;
    $nis = '';
    $nama = '';
    $jk = 'L';
    $id_kelas = 0;

    if (isset($_GET['edit'])) {
        $id_edit = (int) $_GET['edit'];
        $baris = $conn->query("SELECT * FROM siswa WHERE id_siswa = $id_edit")->fetch_assoc();
        if ($baris) {
            $nis = $baris['nis'];
            $nama = $baris['nama_siswa'];
            $jk = $baris['jk'];
            $id_kelas = $baris['id_kelas'];
        } else {
            $id_edit = 0;
        }
    }

    $cari = '';
    if (isset($_GET['cari'])) {
        $cari = $conn->real_escape_string($_GET['cari']);
    }

    $daftar_kelas = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas");
    $daftar_siswa = $conn->query("SELECT * FROM siswa ORDER BY nama_siswa");
    $data = $conn->query("SELECT siswa.*, kelas.nama_kelas FROM siswa JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE siswa.nama_siswa LIKE '%$cari%' ORDER BY kelas.nama_kelas, siswa.nama_siswa");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa - Jadwal Piket SMK</title>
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
                <div class="small text-white-50 px-2 mb-4">(Operator)</div>
                <hr color-white>

                <ul class="nav nav-pills flex-column gap-1 mb-3">
                    <li class="nav-item"><a class="nav-link text-white" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-white"  href="halamanJurusan.php">Data Jurusan</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="halamanKelas.php">Data Kelas</a></li>
                    <li class="nav-item"><a class="nav-link active text-white" style="background-color: #2a9d8f;" href="halamanSiswa.php">Data Siswa</a></li>
                </ul>

                <a href="logout.php" class="btn btn-outline-light btn-sm mt-md-auto">Logout</a>
            </div>

            <!-- Isi halaman -->
            <div class="col-md-9 col-lg-10 p-3 p-md-5">
                <h4 class="fw-semibold mb-4">Data Siswa</h4>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <form method="POST" action="eksekusi.php" class="row g-3">
                    <input type="hidden" name="id_siswa" value="<?php echo $id_edit; ?>">
                    <div class="col-md-3">
                        <label class="form-label">NIS</label>
                        <input type="text" class="form-control" name="nis" value="<?php echo htmlspecialchars($nis); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nama siswa</label>
                        <input type="text" class="form-control" name="nama_siswa" value="<?php echo htmlspecialchars($nama); ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">L/P</label>
                        <select class="form-select" name="jk" required>
                            <option value="L" <?php if ($jk == 'L') { echo 'selected'; } ?>>L</option>
                            <option value="P" <?php if ($jk == 'P') { echo 'selected'; } ?>>P</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kelas</label>
                        <select class="form-select" name="id_kelas" required>
                            <option value="">--- Pilih ---</option>
                            <?php while ($k = $daftar_kelas->fetch_assoc()) { ?>
                                <option value="<?php echo $k['id_kelas']; ?>" <?php if ($id_kelas == $k['id_kelas']) { echo 'selected'; } ?>><?php echo htmlspecialchars($k['nama_kelas']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <?php if ($id_edit) { ?>
                            <button type="submit" name="btneditsiswa" class="btn btn-dark">Simpan</button>
                            <a href="halamanSiswa.php" class="btn btn-light">Batal</a>
                        <?php } else { ?>
                            <button type="submit" name="btntambahsiswa" class="btn btn-dark">Tambah</button>
                        <?php } ?>
                    </div>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form method="GET" action="halamanSiswa.php" class="mb-3">
                    <input type="text" class="form-control" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari nama siswa lalu tekan Enter" style="max-width: 320px;">
                </form>

                <div class="table-responsive">
                    <?php
                        if (isset($_SESSION['pesan'])) {
                                echo "<div class='alert alert-warning text-center'>" . $_SESSION['pesan'] . "</div>";
                            unset($_SESSION['pesan']);
                        }
                    ?>
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>L/P</th>
                                <th>Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $data->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($r['nis']); ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_siswa']); ?></td>
                                    <td><?php echo $r['jk']; ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_kelas']); ?></td>
                                    <td>
                                        <a href="halamanSiswa.php?edit=<?php echo $r['id_siswa']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="eksekusi.php?hapussiswa=<?php echo $r['id_siswa']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus siswa ini?')">Hapus</a>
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
