<?php
    session_start();
    $pesan = "";
    function cariJadwalSiswa($conn, $id_siswa, $kecuali_id = 0) {
        $sql = $conn->query("SELECT s.nama_siswa, j.hari FROM jadwal j JOIN siswa s ON s.id_siswa = j.id_siswa WHERE j.id_siswa = $id_siswa AND j.id_jadwal <> $kecuali_id LIMIT 1"); return $sql->fetch_assoc();
    }

    function tingkatDariNamaKelas($nama_kelas) {
        if (preg_match('/(?<![A-Za-z0-9])(XII|XI|X|12|11|10)(?![A-Za-z0-9])/i', (string) $nama_kelas, $m)) {
            $peta = array('X' => 10, 'XI' => 11, 'XII' => 12, '10' => 10, '11' => 11, '12' => 12);
            return $peta[strtoupper($m[1])];
        }
        return null;
    }

    function kelasBolehDikelolaWali($conn) {
        $identitas = array();
        foreach (array($_SESSION['username'] ?? '', $_SESSION['nama'] ?? '') as $v) {
            $v = strtolower(trim((string) $v));
            if ($v !== '') {
                $identitas[] = $v;
            }
        }

        $semua = array();
        $hasil = $conn->query("SELECT id_kelas, nama_kelas, id_jurusan, wali_kelas FROM kelas");
        while ($k = $hasil->fetch_assoc()) {
            $semua[] = $k;
        }

        $boleh = array();
        foreach ($semua as $milik) {
            if (!in_array(strtolower(trim((string) $milik['wali_kelas'])), $identitas, true)) {
                continue;
            }
            $boleh[(int) $milik['id_kelas']] = $milik['nama_kelas'];

            $tingkat = tingkatDariNamaKelas($milik['nama_kelas']);
            if ($tingkat === null) {
                continue;
            }
            foreach ($semua as $k) {
                if ($k['id_jurusan'] == $milik['id_jurusan'] && tingkatDariNamaKelas($k['nama_kelas']) === $tingkat) {
                    $boleh[(int) $k['id_kelas']] = $k['nama_kelas'];
                }
            }
        }
        return $boleh;
    }

    function kelasKetua($conn) {
        $uname = $conn->real_escape_string(trim((string) ($_SESSION['username'] ?? '')));
        if ($uname === '') {
            return 0;
        }
        $q = $conn->query("SELECT role FROM users WHERE username = '$uname' LIMIT 1");
        $u = $q ? $q->fetch_assoc() : null;
        if (!$u || !preg_match('/^ketua-(.+)$/i', $u['role'], $m)) {
            return 0;
        }
        $nama = $conn->real_escape_string(trim($m[1]));
        $q = $conn->query("SELECT id_kelas FROM kelas WHERE LOWER(nama_kelas) = LOWER('$nama') LIMIT 1");
        $r = $q ? $q->fetch_assoc() : null;
        return $r ? (int) $r['id_kelas'] : 0;
    }

    if (isset($_POST['btnregister'])) {
        include('koneksi.php');

        $uname = $conn->real_escape_string($_POST['username']);
        $fname = $conn->real_escape_string($_POST['fullname']);
        $hp = $conn->real_escape_string($_POST['phone']);
        $role = $conn->real_escape_string($_POST['role']);

        if ($_POST['role'] == 'ketua') {
            $kelas_ketua = $conn->real_escape_string(trim((string) ($_POST['kelas_ketua'] ?? '')));
            $cek_kelas = $conn->query("SELECT nama_kelas FROM kelas WHERE nama_kelas = '$kelas_ketua' LIMIT 1");

            if ($kelas_ketua === '' || !$cek_kelas || $cek_kelas->num_rows == 0) {
                $_SESSION['pesan'] = "Ketua kelas harus memilih kelas yang terdaftar.";
                header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'login.php'));
                exit;
            }

            $role = $conn->real_escape_string('ketua-' . $cek_kelas->fetch_assoc()['nama_kelas']);
        }

        $passwd = password_hash($_POST['pswd'], PASSWORD_DEFAULT);

        $sql = "SELECT * FROM users WHERE username='$uname'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $_SESSION['pesan'] = "Username sudah ada! Silakan login atau gunakan username lain.";
            header("Location: login.php");
            exit;
        }

        $sql = "INSERT INTO users (username, fullname, phone, role, password) VALUES ('$uname', '$fname', '$hp', '$role', '$passwd')";

        if ($conn->query($sql) === TRUE) {
            header("Location: login.php?");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    }

    if (isset($_POST['btnlogin'])) {
        include('koneksi.php');

        $uname = $conn->real_escape_string($_POST['username']);
        $passwd = $conn->real_escape_string($_POST['password']);

        $sql = $conn->query("SELECT username, fullname, password, role FROM users WHERE username = '$uname'");
        $user = $sql->fetch_assoc();

        if ($user && (
            password_verify($passwd, $user['password']) ||
            $passwd == $user['password']
        )) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            if (preg_match('/^ketua-.+$/i', $user['role'])) {
                $_SESSION['role'] = 'ketua';
                $user['role'] = 'ketua';
            }

            $halaman = [
                'operator' => 'dashboard.php',
                'wali' => 'halamanTugas.php',
                'ketua' => 'halamanKekel.php'
            ];

            header("Location: " . ($halaman[$user['role']] ?? 'login.php'));
            exit;
        }

        header("Location: login.php?error=1");
        exit;
    }

    if (isset($_SESSION['role']) && $_SESSION['role'] == 'operator') {
        include('koneksi.php');

        if (isset($_POST['btntambahjurusan'])) {
            $kode = $conn->real_escape_string($_POST['kode_jurusan']);
            $nama = $conn->real_escape_string($_POST['nama_jurusan']);

            $conn->query("INSERT INTO jurusan(kode_jurusan, nama_jurusan) VALUES ('$kode', '$nama')");
            header("Location: halamanJurusan.php");
            exit;
        }

        if (isset($_POST['btneditjurusan'])) {
            $id = (int) $_POST['id_jurusan'];
            $kode = $conn->real_escape_string($_POST['kode_jurusan']);
            $nama = $conn->real_escape_string($_POST['nama_jurusan']);

            $conn->query("UPDATE jurusan SET kode_jurusan = '$kode', nama_jurusan = '$nama' WHERE id_jurusan = $id");
            header("Location: halamanJurusan.php");
            exit;
        }

        if (isset($_GET['hapusjurusan'])) {
            $id = (int) $_GET['hapusjurusan'];

            $conn->query("DELETE FROM jurusan WHERE id_jurusan = $id");
            header("Location: halamanJurusan.php");
            exit;
        }

        if (isset($_POST['btntambahkelas'])) {
            $nama = $conn->real_escape_string($_POST['nama_kelas']);
            $id_jurusan = (int) $_POST['id_jurusan'];
            $wali = $conn->real_escape_string($_POST['wali_kelas']);

            $sql = "SELECT * FROM kelas WHERE wali_kelas = '$wali'";
            $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $_SESSION['pesan'] = "Wali kelas hanya cukup untuk satu kelas";
             header("Location: halamanKelas.php");
            exit;
        }
            $conn->query("INSERT INTO kelas(nama_kelas, id_jurusan, wali_kelas) VALUES ('$nama', $id_jurusan, '$wali')");
            header("Location: halamanKelas.php");
            exit;
        }

        if (isset($_POST['btneditkelas'])) {
            $id = (int) $_POST['id_kelas'];
            $nama = $conn->real_escape_string($_POST['nama_kelas']);
            $id_jurusan = (int) $_POST['id_jurusan'];
            $wali = $conn->real_escape_string($_POST['wali_kelas']);

            $conn->query("UPDATE kelas SET nama_kelas = '$nama', id_jurusan = $id_jurusan, wali_kelas = '$wali' WHERE id_kelas = $id");
            header("Location: halamanKelas.php");
            exit;
        }

        if (isset($_GET['hapuskelas'])) {
            $id = (int) $_GET['hapuskelas'];

            $conn->query("DELETE FROM kelas WHERE id_kelas = $id");
            header("Location: halamanKelas.php");
            exit;
        }

        if (isset($_POST['btntambahsiswa'])) {
            $nis = $conn->real_escape_string($_POST['nis']);
            $nama = $conn->real_escape_string($_POST['nama_siswa']);
            $jk = $conn->real_escape_string($_POST['jk']);
            $id_kelas = (int) $_POST['id_kelas'];

            $sql = "SELECT * FROM siswa WHERE nama_siswa = '$nama'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $_SESSION['pesan'] = "Nama Siswa Sudah Terdaftar";
                header("Location: halamanSiswa.php");
                exit;
            }
            $conn->query("INSERT INTO siswa(nis, nama_siswa, jk, id_kelas) VALUES ('$nis', '$nama', '$jk', $id_kelas)");
            header("Location: halamanSiswa.php");
            exit;
        }

        if (isset($_POST['btneditsiswa'])) {
            $id = (int) $_POST['id_siswa'];
            $nis = $conn->real_escape_string($_POST['nis']);
            $nama = $conn->real_escape_string($_POST['nama_siswa']);
            $jk = $conn->real_escape_string($_POST['jk']);
            $id_kelas = (int) $_POST['id_kelas'];

            $conn->query("UPDATE siswa SET nis = '$nis', nama_siswa = '$nama', jk = '$jk', id_kelas = $id_kelas WHERE id_siswa = $id");
            header("Location: halamanSiswa.php");
            exit;
        }

        if (isset($_GET['hapussiswa'])) {
            $id = (int) $_GET['hapussiswa'];

            $conn->query("DELETE FROM siswa WHERE id_siswa = $id");
            header("Location: halamanSiswa.php");
            exit;
        }
    }

    if (isset($_SESSION['role']) && $_SESSION['role'] == 'wali') {
        include('koneksi.php');

    
        if (isset($_POST['btntambahjadwal']) || isset($_POST['btneditjadwal']) || isset($_GET['hapusjadwal'])) {
            $kelas_boleh = kelasBolehDikelolaWali($conn);

            if (count($kelas_boleh) == 0) {
                $_SESSION['danger'] = "Akun Anda belum terdaftar sebagai wali kelas, sehingga tidak dapat mengelola jadwal piket.";
                header("Location: halamanJadwal.php");
                exit;
            }

            $ids_boleh = implode(',', array_map('intval', array_keys($kelas_boleh)));
            $nama_boleh = implode(', ', $kelas_boleh);

            if (isset($_POST['btntambahjadwal']) || isset($_POST['btneditjadwal'])) {
                $cek_siswa = (int) ($_POST['id_siswa'] ?? 0);
                $siswa_ok = $conn->query("SELECT 1 FROM siswa WHERE id_siswa = $cek_siswa AND id_kelas IN ($ids_boleh)");

                if ($siswa_ok->num_rows == 0) {
                    $_SESSION['danger'] = "Anda hanya dapat membuat jadwal piket untuk siswa kelas " . $nama_boleh . ".";
                    header("Location: halamanJadwal.php");
                    exit;
                }
                $conn->query("SELECT * FROM kelas WHERE wali_kelas = '$wali'");
            }

            foreach (array(
                array(isset($_POST['btneditjadwal']), $_POST['id_jadwal'] ?? 0),
                array(isset($_GET['hapusjadwal']), $_GET['hapusjadwal'] ?? 0)
            ) as $aksi) {
                if (!$aksi[0]) {
                    continue;
                }
                $cek_jadwal = (int) $aksi[1];
                $jadwal_ok = $conn->query("SELECT 1 FROM jadwal
                                           JOIN siswa ON jadwal.id_siswa = siswa.id_siswa
                                           WHERE jadwal.id_jadwal = $cek_jadwal AND siswa.id_kelas IN ($ids_boleh)");

                if ($jadwal_ok->num_rows == 0) {
                    $_SESSION['danger'] = "Jadwal tersebut bukan milik siswa kelas " . $nama_boleh . ".";
                    header("Location: halamanJadwal.php");
                    exit;
                }
            }
        }
        

        if (isset($_POST['btntambahtugas'])) {
            $nama = $conn->real_escape_string($_POST['nama_tugas']);

            $conn->query("INSERT INTO tugas(nama_tugas) VALUES ('$nama')");
            header("Location: halamanTugas.php");
            exit;
        }

        if (isset($_POST['btnedittugas'])) {
            $id = (int) $_POST['id_tugas'];
            $nama = $conn->real_escape_string($_POST['nama_tugas']);

            $conn->query("UPDATE tugas SET nama_tugas = '$nama' WHERE id_tugas = $id");
            header("Location: halamanTugas.php");
            exit;
        }

        if (isset($_GET['hapustugas'])) {
            $id = (int) $_GET['hapustugas'];

            $conn->query("DELETE FROM tugas WHERE id_tugas = $id");
            header("Location: halamanTugas.php");
            exit;
        }

        if (isset($_POST['btntambahjadwal'])) {
            $id_siswa = (int) $_POST['id_siswa'];
            $hari = $conn->real_escape_string($_POST['hari']);
            $id_tugas = (int) $_POST['id_tugas'];

            $ada = cariJadwalSiswa($conn, $id_siswa);

            if ($ada) {
                $_SESSION['danger'] = $ada['nama_siswa'] . " sudah memiliki jadwal piket pada hari " . $ada['hari'] . ".";
            } else {
                $conn->query("INSERT INTO jadwal(id_siswa, hari, id_tugas) VALUES ($id_siswa, '$hari', $id_tugas)");
            }

            header("Location: halamanJadwal.php");
            exit;
        }

        if (isset($_POST['btneditjadwal'])) {
            $id = (int) $_POST['id_jadwal'];
            $id_siswa = (int) $_POST['id_siswa'];
            $hari = $conn->real_escape_string($_POST['hari']);
            $id_tugas = (int) $_POST['id_tugas'];

            $ada = cariJadwalSiswa($conn, $id_siswa, $id);

            if ($ada) {
                $_SESSION['danger'] = $ada['nama_siswa'] . " sudah memiliki jadwal piket pada hari " . $ada['hari'] . ".";
            } else {
                $conn->query("UPDATE jadwal SET id_siswa = $id_siswa, hari = '$hari', id_tugas = $id_tugas WHERE id_jadwal = $id");
            }

            header("Location: halamanJadwal.php");
            exit;
        }

        if (isset($_GET['hapusjadwal'])) {
            $id = (int) $_GET['hapusjadwal'];

            $conn->query("DELETE FROM jadwal WHERE id_jadwal = $id");
            header("Location: halamanJadwal.php");
            exit;
        }
    }

    if (isset($_SESSION['role']) && $_SESSION['role'] == 'ketua') {
        include('koneksi.php');

        if (isset($_POST['btnstatus'])) {
            $id_kelas_ketua = kelasKetua($conn);
            $cek_jadwal = (int) ($_POST['id_jadwal'] ?? 0);

            $jadwal_ok = $conn->query("SELECT 1 FROM jadwal
                                       JOIN siswa ON jadwal.id_siswa = siswa.id_siswa
                                       WHERE jadwal.id_jadwal = $cek_jadwal AND siswa.id_kelas = $id_kelas_ketua");

            if ($id_kelas_ketua == 0 || $jadwal_ok->num_rows == 0) {
                $_SESSION['danger'] = "Anda hanya dapat mengabsen anggota kelas Anda sendiri.";
                header("Location: halamanKekel.php");
                exit;
            }
        }

        if (isset($_POST['btnstatus'])) {
            $id = (int) $_POST['id_jadwal'];
            $status = $conn->real_escape_string($_POST['btnstatus']);

            $conn->query("UPDATE jadwal SET bertugas = '$status' WHERE id_jadwal = $id");
            header("Location: halamanKekel.php");
            exit;
        }
    }
?>
