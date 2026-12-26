<?php
    session_start();
    include('koneksi.php');
    date_default_timezone_set('Asia/Makassar');

    // Cek login: hanya role wali yang boleh membuka file ini
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'wali') {
        header("Location: login.php");
        exit;
    }

    $id_edit = 0;
    $nama = '';

    if (isset($_GET['edit'])) {
        $id_edit = (int) $_GET['edit'];
        $baris = $conn->query("SELECT * FROM tugas WHERE id_tugas = $id_edit")->fetch_assoc();
        if ($baris) {
            $nama = $baris['nama_tugas'];
        } else {
            $id_edit = 0;
        }
    }

    $data = $conn->query("SELECT * FROM tugas ORDER BY id_tugas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Tugas - Jadwal Piket SMK</title>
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
                    <li class="nav-item"><a class="nav-link active text-white" style="background-color: #2a9d8f;" href="halamanTugas.php">Data Tugas</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="halamanJadwal.php">Jadwal Piket</a></li>
                </ul>

                <a href="logout.php" class="btn btn-outline-light btn-sm mt-md-auto">Logout</a>
            </div>

            <div class="col-md-9 col-lg-10 p-3 p-md-9">
                <h4 class="fw-semibold mb-4">Data Tugas</h4>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <form method="POST" action="eksekusi.php" class="row g-3">
                    <input type="hidden" name="id_tugas" value="<?php echo $id_edit; ?>">
                    <div class="col-md-6">
                        <label class="form-label">Nama tugas</label>
                        <input type="text" class="form-control" name="nama_tugas" value="<?php echo htmlspecialchars($nama); ?>" required>
                    </div>
                    <div class="col-md-6 d-flex align-items-end gap-2">
                        <?php if ($id_edit) { ?>
                            <button type="submit" name="btnedittugas" class="btn btn-dark">Simpan perubahan</button>
                            <a href="halamanTugas.php" class="btn btn-light">Batal</a>
                        <?php } else { ?>
                            <button type="submit" name="btntambahtugas" class="btn btn-dark">Tambah tugas</button>
                        <?php } ?>
                    </div>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>No</th><th>Nama Tugas</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $data->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($r['nama_tugas']); ?></td>
                                    <td>
                                        <a href="halamanTugas.php?edit=<?php echo $r['id_tugas']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="eksekusi.php?hapustugas=<?php echo $r['id_tugas']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus tugas ini?')">Hapus</a>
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
