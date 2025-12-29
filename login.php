<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #eef1f6;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .card-login {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 15px;
        }
        .btn-login {
            background-color: #0d6efd;
            border: none;
            padding: 10px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="card card-login shadow-lg">
        <div class="card-body p-5">
            <h3 class="text-center mb-4 fw-bold text-primary">Login Admin</h3>
            <p class="text-center text-muted mb-4">Silakan masuk untuk mengelola data</p>
            
            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert alert-danger'>Login gagal! Username/Password salah.</div>";
                } else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='alert alert-warning'>Anda harus login dulu.</div>";
                } else if($_GET['pesan'] == "logout"){
                    echo "<div class='alert alert-success'>Anda berhasil logout.</div>";
                }
            }
            ?>

            <form action="cek_login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-login">Masuk Sistem</button>
            </form>
        </div>
        <div class="card-footer text-center py-3 bg-light" style="border-radius: 0 0 15px 15px;">
            <small class="text-muted">Universitas Dian Nuswantoro</small>
        </div>
    </div>
</body>
</html>