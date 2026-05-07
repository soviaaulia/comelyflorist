<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comely Florist | Tentang Kami</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .tentang-kami {
            background-color:#E4C4EB;/* Ganti dengan warna background yang diinginkan */
            padding: 30px;
            border-radius: 10px; /* Opsional: tambahkan border-radius untuk sudut yang melengkung */
            display: flex;
            flex-direction: row-reverse; /* Reverse the order of items */
            align-items: center;
            justify-content: space-between;
        }

        .gambar-tentang-kami {
            max-width: 35%; /* Ubah lebar gambar sesuai kebutuhan */
            margin-left: auto; /* Pushes the image to the right */
            border-radius: 10px; /* Opsional: tambahkan border-radius untuk sudut yang melengkung */
        }

        .text-tentang-kami {
            max-width: 70%; /* Ubah lebar teks sesuai kebutuhan */
        }
    </style>
</head>

<body>
    <?php require "navbar.php"; ?>

    <!--banner-->
    <div class="container-fluid banner-produk d-flex align-items-center">
        <div class="container">
            <h1 class="text-black text-center">Tentang Kami</h1>
        </div>
    </div>

    <!-- main-->
    <div class="container-fluid py-5">
        <div class="container fs-5 text-center tentang-kami">
            <img src="image/bunga2.png" alt="Deskripsi Gambar" class="gambar-tentang-kami">
            <div class="text-tentang-kami">
                <p>
                    Comely Florist merupakan toko bunga yang berlokasi di Jl.Makmur IV Rt.10 Rw.02, No.9 Kel.Susukan Kec.Ciracas Jakarta Timur 
                    yang berdiri sejak tahun 2023 dan menyediakan berbagai rangkaian buket bunga berkualitas untuk berbagai momen spesial anda
                    khususnya bagi anda yang berlokasi di wilayah daerah Jakarta.
                    
                </p>

                <p>
                Tidak hanya buket bunga saja, kami menawarkan berbagai pilihan buket snack dan money buket untuk setiap kesempatan, 
                    mulai dari perayaan wisuda, Anniversary, hingga perayaan ulang tahun, dan segala yang ada di antaranya.
                    Sehingga memudahkan pelanggan untuk mendapatkan buket yang indah tanpa harus menunggu lama dan menguras kantong.
                </p>
                
                <p>
                    Kunjungi toko fisik kami di lokasi atau jelajahi koleksi buet kami secara online melalui website kami. Kami berharap dapat membantu Anda menghias momen-momen penting dalam hidup Anda dengan sentuhan bunga yang indah dari Comely Florist.
                    Jika Anda memiliki pertanyaan lebih lanjut atau ingin mendiskusikan kebutuhan buket khusus, 
                    jangan ragu untuk menghubungi kami melalui WhatsApp, Instagram atau Email. Kami siap membantu Anda menciptakan momen spesial yang tak terlupakan 
                    dengan bunga-bunga yang penuh kasih.
                </p>
            </div>
        </div>
    </div>

    <!--footer-->
    <?php require "footer.php"; ?>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>
</html>
