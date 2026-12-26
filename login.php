<?php
    session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Jadwal Piket SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center" style="background: url('bg.png') center/cover no-repeat fixed;">
         <div class="card bg-white bg-opacity-5 shadow rounded-4 border border-white w-100 position-relative" style="max-width: 600px; top: -35px; height: 520px;">
            <div class="card-body p-md-5">
                <div class="d-flex justify-content-center">
                    <img src="logo.png" width="70" height="70" class="me-2" alt="Logo SMK"><br>
                </div>
                <p class="text-center">SMK NEGERI 1 SUWAWA</p>

                <?php
                    if (isset($_SESSION['pesan'])) {
                            echo "<div class='alert alert-warning text-center'>" . $_SESSION['pesan'] . "</div>";
                        unset($_SESSION['pesan']);
                    }
                ?>
                
                <form action="eksekusi.php" method="POST">
                    <label>Username</label>
                    <input type="text" class="form-control mb-1 text-center" name="username" placeholder="Username" required>

                    <label>Password</label>
                    <input type="password" class="form-control mb-2 text-center" name="password" placeholder="Password" required>

                    <button type="submit" name="btnlogin" class="btn btn-info w-100 text-white"> Masuk </button>
                </form>

                <p class="text-center text-black small mt-4 mb-2">
                    Hanya Operator, Wali Kelas, dan Ketua Kelas yang bisa masuk.
                </p>

                <div class="d-flex justify-content-end">
                    <a href="register.php">
                        <button class="btn btn-danger" type="submit">
                            Register
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>