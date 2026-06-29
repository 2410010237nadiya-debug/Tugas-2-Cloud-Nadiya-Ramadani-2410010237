<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 - Cloud Computing</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .status {
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .info-box {
            background-color: #e2e3e5;
            padding: 15px;
            border-radius: 6px;
            text-align: left;
            font-family: monospace;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="container">

<?php

$host = 'db';
$user = 'root';
$pass = 'root';
$db = 'my_first_db';

$conn = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "<h1>❌ KONEKSI GAGAL!</h1>";
    echo "Error: " . mysqli_connect_error();
} else {
    echo "<h1>✅ Sukses Terhubung ke Database MySQL!</h1>";
    echo "<h2>Selamat Datang di Proyek PHP Docker.</h2>";
    mysqli_close($conn);
}

echo "<hr>";
echo "<h3>Informasi Environment Docker:</h3>";
echo "<div class='info-box'>"; 
echo "<p><strong>Nama Host (Container ID):</strong> " . gethostname() . "</p>";
echo "<p><strong>Versi PHP:</strong> " . phpversion() . "</p>";
echo "<p><strong>Waktu Server:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "</div>";

?>

</div> </body>
</html>