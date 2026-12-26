<?php
    session_start();
    include('koneksi.php');
    date_default_timezone_set('Asia/Makassar');

    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'operator') {
        header("Location: login.php");
        exit;
    }

    $id_edit = 0;
    $nama = '';
    $id_jurusan = 0;
    $wali = '';

    if (isset($_GET['edit'])) {
        $id_edit = (int) $_GET['edit'];
        $baris = $conn->query("SELECT * FROM kelas WHERE id_kelas = $id_edit")->fetch_assoc();
        if ($baris) {
            $nama = $baris['nama_kelas'];
            $id_jurusan = $baris['id_jurusan'];
            $wali = $baris['wali_kelas'];
        } else {
            $id_edit = 0;
        }
    }

    $daftar_jurusan = $conn->query("SELECT * FROM jurusan ORDER BY nama_jurusan");
    $daftar_wali = $conn->query("SELECT fullname FROM users WHERE role = 'wali' ORDER BY fullname");
    $data = $conn->query("SELECT kelas.*, jurusan.nama_jurusan FROM kelas JOIN jurusan ON kelas.id_jurusan = jurusan.id_jurusan ORDER BY kelas.nama_kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kelas - Jadwal Piket SMK</title>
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
                    <li class="nav-item"><a class="nav-link text-white" href="halamanJurusan.php">Data Jurusan</a></li>
                    <li class="nav-item"><a class="nav-link active text-white" style="background-color: #2a9d8f;" href="halamanKelas.php">Data Kelas</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="halamanSiswa.php">Data Siswa</a></li>
                </ul>

                <a href="logout.php" class="btn btn-outline-light btn-sm mt-md-auto">Logout</a>
            </div>

            <div class="col-md-9 col-lg-10 p-3 p-md-5">
                <h4 class="fw-semibold mb-4">Data Kelas</h4>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <form method="POST" action="eksekusi.php" class="row g-3">
                    <input type="hidden" name="id_kelas" value="<?php echo $id_edit; ?>">
                    <div class="col-md-3">
                        <label class="form-label">Nama kelas</label>
                        <input type="text" class="form-control" name="nama_kelas" value="<?php echo htmlspecialchars($nama); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jurusan</label>
                        <select class="form-select text-muted" name="id_jurusan" required>
                            <option value="">--- Jurusan ---</option>
                            <?php while ($j = $daftar_jurusan->fetch_assoc()) { ?>
                                <option value="<?php echo $j['id_jurusan']; ?>" <?php if ($id_jurusan == $j['id_jurusan']) { echo 'selected'; } ?>><?php echo htmlspecialchars($j['nama_jurusan']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Wali kelas</label>
                        <select class="form-select text-muted" name="wali_kelas" required>
                            <option value="">--- Wali Kelas ---</option>
                            <?php while ($w = $daftar_wali->fetch_assoc()) { ?>
                                <option value="<?php echo htmlspecialchars($w['fullname']); ?>" <?php if ($wali == $w['fullname']) { echo 'selected'; } ?>><?php echo htmlspecialchars($w['fullname']); ?></option>
                            <?php } ?>
                        </select>                    
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <?php if ($id_edit) { ?>
                            <button type="submit" name="btneditkelas" class="btn btn-dark">Simpan perubahan</button>
                            <a href="halamanKelas.php" class="btn btn-light">Batal</a>
                        <?php } else { ?>
                            <button type="submit" name="btntambahkelas" class="btn btn-dark">Tambah kelas</button>
                        <?php } ?>
                    </div>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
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
                                <th>Nama Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $data->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_kelas']); ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_jurusan']); ?></td>
                                    <td><?php echo htmlspecialchars($r['wali_kelas']); ?></td>
                                    <td>
                                        <a href="halamanKelas.php?edit=<?php echo $r['id_kelas']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="eksekusi.php?hapuskelas=<?php echo $r['id_kelas']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kelas ini? Siswa di dalamnya ikut terhapus.')">Hapus</a>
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
