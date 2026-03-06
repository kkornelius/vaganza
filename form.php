<?php 
include "connect.php"; 

// Ambil ID rumah dari URL
$house_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($house_id) {
    // Ambil data rumah dari database berdasarkan ID
    $query = mysqli_query($conn, "SELECT * FROM rumah WHERE id = $house_id");
    $house = mysqli_fetch_assoc($query);
    if (!$house) {
        die("Rumah tidak ditemukan.");
    }
} else {
    die("ID rumah tidak ditemukan.");
}

// Proses pengiriman form
$response = ["status" => "", "message" => ""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $house_id = mysqli_real_escape_string($conn, $house['id']);

    $sql = "INSERT INTO transaksi (nama_pembeli, telepon, pesan, id_rumah) 
            VALUES ('$name', '$phone', '$message', '$house_id')";

    if (mysqli_query($conn, $sql)) {
        $response["status"] = "success";
        $response["message"] = "Data berhasil disimpan.";
    } else {
        $response["status"] = "error";
        $response["message"] = "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    echo json_encode($response);
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .hero {
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(
                rgba(0, 0, 0, .6),
                rgba(0, 0, 0, .6)
            ), url("img/BN.jpg");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }
        .my-6 {
            margin-top: 4rem !important;
            margin-bottom: 4rem !important;
        }
        .contact-form {
            max-width: 600px;
            width: 100%;
        }
        .contact-form .form-floating {
            margin-bottom: 1.5rem;
        }
        .contact-form textarea {
            resize: none;
        }
        .navbar {
            z-index: 99;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-warning position-sticky top-0 start-0 end-0 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">VAGANZA VILLAGE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#rumah">Rumah</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

<div class="container my-6" id="contact">
        <h2 class="fw-bold text-center mb-5">Form Pembelian</h2>
        <form id="contactForm" method="post" action="">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="floatingname" placeholder="Jhone Doe" required>
                        <label for="floatingname">Your Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="tel" name="phone" class="form-control" id="floatingphone" placeholder="0812******90" required>
                        <label for="floatingphone">Phone</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea class="form-control" name="message" placeholder="Leave a comment here" id="floatingTextarea" required></textarea>
                        <label for="floatingTextarea">Message</label>
                    </div>
                    <button type="submit" class="btn btn-warning" style="max-width: 600px">Submit</button>
                </div>
            </div> 
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Mencegah form dari submit standar

            const formData = new FormData(this);

            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    // Kirim pesan ke API WhatsApp
                    const phone = formData.get('phone');
                    const message = `Saya ${formData.get('name')} sudah memesan, mohon diperiksa.`;
                    window.open(`https://api.whatsapp.com/send?phone=6281977996224&text=${encodeURIComponent(message)}`, '_blank');
                } else {
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>
