<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul; ?></title>
    <style>
        body {
            /* Menggunakan gambar sebagai background */
            background-image: url('<?= base_url("img/2.png"); ?>');
            background-size: cover;        /* Gambar menutupi seluruh layar */
            background-position: center;   /* Gambar berada di tengah */
            background-repeat: no-repeat;
            background-attachment: fixed;  /* Background tidak ikut ter-scroll */
            
            font-family: 'Segoe UI', Tahoma, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            /* Membuat card agak transparan agar background terlihat sedikit */
            background: rgba(255, 255, 255, 0.9); 
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 450px;
            backdrop-filter: blur(5px); /* Efek blur di belakang card */
        }

        h1 { color: #2c3e50; margin-top: 0; }
        p { color: #34495e; line-height: 1.6; }
    </style>
</head>
<body>

    <div class="card">
        <img src="<?= base_url('img/univ.png'); ?>" alt="Profile Picture">
        
        <h1><?= $judul; ?></h1>
        <p><?= $isi; ?></p>
    </div>

</body>
</html>