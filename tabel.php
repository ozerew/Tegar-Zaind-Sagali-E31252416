<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tabel | Tegar</title>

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
            animation: slideUp 0.8s ease;
        }

        .card-header {
            background: linear-gradient(135deg, #800000, #b30000);
            color: white;
            border-radius: 20px 20px 0 0;
            text-align: center;
            padding: 20px;
        }

        table {
            border-radius: 15px;
            overflow: hidden;
        }

        thead {
            background-color: #2c2c2c;
            color: white;
        }

        tbody tr {
            transition: 0.3s;
        }

        tbody tr:hover {
            background-color: rgba(128, 0, 0, 0.1);
            transform: scale(1.01);
        }

        .btn-custom {
            background: linear-gradient(135deg, #800000, #b30000);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(128,0,0,0.5);
            color: white;
        }

        @keyframes slideUp {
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
            <div class="col-md-10">

                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">📋 Data Pengguna</h2>
                        <small>Tabel data menggunakan Bootstrap</small>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead>
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Kota</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">1</td>
                                        <td>Cantika Puspa Citra Lestari</td>
                                        <td>cantika@gmail.com</td>
                                        <td>Jember</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">2</td>
                                        <td>Muhammad Fathin Nailar Ridho</td>
                                        <td>fathin@gmail.com</td>
                                        <td>Bandung</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">3</td>
                                        <td>Budi Santoso</td>
                                        <td>budi@email.com</td>
                                        <td>Surabaya</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">4</td>
                                        <td>Rina Wijaya</td>
                                        <td>rina@email.com</td>
                                        <td>Semarang</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between mt-4 flex-wrap gap-2">
                            <a href="form.php" class="btn btn-custom">⬅ Kembali</a>
                            <a href="form.html" class="btn btn-custom">➕ Input Form</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
