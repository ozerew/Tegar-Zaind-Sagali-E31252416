<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa | Tegar</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #800000, #000000);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            animation: fadeUp 0.8s ease;
        }

        .card-header {
            background: linear-gradient(135deg, #800000, #b30000);
            color: white;
            border-radius: 20px 20px 0 0;
            text-align: center;
            padding: 20px;
        }

        .form-control, .form-select {
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #800000;
            box-shadow: 0 0 0 0.2rem rgba(128,0,0,0.25);
        }

        .btn-custom {
            background: linear-gradient(135deg, #800000, #b30000);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 10px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(128,0,0,0.5);
            color: white;
        }

        .btn-outline-custom {
            border-radius: 30px;
            border: 2px solid #800000;
            color: #800000;
        }

        .btn-outline-custom:hover {
            background-color: #800000;
            color: white;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">📝 Form Input Data Mahasiswa</h3>
                    <small>Silakan isi data dengan benar</small>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama mahasiswa" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIM Mahasiswa</label>
                            <input type="text" class="form-control" name="nim" placeholder="Masukkan NIM" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" required>
                                <option value="">-- Pilih Program Studi --</option>
                                <option>Teknik Informatika</option>
                                <option>Sistem Informasi</option>
                                <option>Manajemen Informatika</option>
                                <option>Teknik Komputer</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-custom">💾 Simpan Data</button>
                            <button type="reset" class="btn btn-secondary">♻ Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="belajar.php" class="btn btn-outline-custom">⬅ Kembali ke Halaman Belajar</a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $_POST['nama'];
    $nim    = $_POST['nim'];
    $prodi  = $_POST['prodi'];
    $alamat = $_POST['alamat'];

    echo "<div style='max-width:600px;margin:30px auto;background:#fff;padding:20px;border-radius:15px;box-shadow:0 10px 20px rgba(0,0,0,0.3)'>";
    echo "<h4>📌 Data Mahasiswa</h4><hr>";
    echo "Nama : $nama <br>";
    echo "NIM : $nim <br>";
    echo "Program Studi : $prodi <br>";
    echo "Alamat : $alamat <br>";
    echo "</div>";
}
?>
