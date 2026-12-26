<?php
    session_start();
    include('koneksi.php');

    $daftar_kelas = $conn->query("SELECT nama_kelas FROM kelas ORDER BY nama_kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Register - Jadwal Piket SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center" style="background: url('bg.png') center/cover no-repeat fixed;">
        <div class="card bg-white bg-opacity-20 text-black shadow border border-white border-opacity-25 rounded-4 w-100 position-relative" style="max-width: 450px; top: 10px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-center">
                    <img src="logo.png" width="70" height="70" class="me-2" alt="Logo SMK"><br>
                </div>
                <p class="text-center">SMK NEGERI 1 SUWAWA</p>

                <?php

                if (isset($_SESSION['pesan'])) { ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['pesan']); ?></div>
                <?php
                        unset($_SESSION['pesan']);
                    } ?>

                <form method="POST" action="eksekusi.php">
                    <div class="mb-3 mt-3">
                        <label>Username:</label>
                        <input type="text" class="form-control" id="username" placeholder="Enter username" name="username">
                    </div>

                    <div class="mb-3 mt-3">
                        <label>Fullname:</label>
                        <input type="text" class="form-control" id="fullname" placeholder="Enter fullname" name="fullname">
                    </div>

                    <div class="mb-3 mt-3">
                        <label>Phone:</label>
                        <input type="number" class="form-control" id="phone" placeholder="Enter phone" name="phone">
                    </div>

                    <div class="mb-3">
                        <label>Password:</label>
                        <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-control" name="role" id="role" required>
                            <option value="">--- Pilih Role ---</option>
                            <option value="operator">Operator</option>
                            <option value="wali">Wali Kelas</option>
                            <option value="ketua">Ketua Kelas</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="boxkelas" style="display: none;">
                        <label class="form-label">Kelas</label>
                        <select class="form-control" name="kelas_ketua" id="kelas_ketua" disabled>
                            <option value="">--- Pilih Kelas ---</option>
                            <?php while ($k = $daftar_kelas->fetch_assoc()) { ?>
                                <option value="<?php echo htmlspecialchars($k['nama_kelas']); ?>"><?php echo htmlspecialchars($k['nama_kelas']); ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="btnregister" class="btn btn-primary">Daftar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   
    <script>
        document.getElementById('role').addEventListener('change', function () {
            var ketua = this.value === 'ketua';
            var kelas = document.getElementById('kelas_ketua');
            document.getElementById('boxkelas').style.display = ketua ? 'block' : 'none';
            kelas.disabled = !ketua;
            kelas.required = ketua;
            if (!ketua) { kelas.value = ''; }
        });
    </script>
</body>
</html>
