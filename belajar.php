<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Tegar</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #800000, #000000);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            animation: fadeIn 1s ease-in-out;
        }

        .card-header {
            background: transparent;
            border-bottom: none;
            padding-top: 30px;
        }

        .card-title {
            font-weight: bold;
            color: #800000;
        }

        .card-text {
            color: #555;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .btn-custom {
            background: linear-gradient(135deg, #800000, #d80d0d);
            border: none;
            color: #fff;
            padding: 10px 30px;
            border-radius: 30px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(128,0,0,0.5);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-header">
                        <h1 class="card-title">Welcome to Tegar</h1>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Simple website built with HTML & Bootstrap.<br>
                            Clean, modern, and responsive design.
                        </p>
                        <a href="tabel.php" class="btn btn-custom">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>