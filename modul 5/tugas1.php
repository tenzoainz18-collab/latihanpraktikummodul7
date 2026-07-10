<?php
$nama = "";
$email = "";
$pesan = "";
$error = "";
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["nama"]) || empty($_POST["email"]) || empty($_POST["pesan"])) {
        $error = "Semua kolom wajib diisi!";
    } else {
        $nama = htmlspecialchars($_POST["nama"]);
        $email = htmlspecialchars($_POST["email"]);
        $pesan = htmlspecialchars($_POST["pesan"]);
        $sukses = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buku Tamu Digital STITEK Bontang</title>

<style>
body{
    font-family: Arial, sans-serif;
    background-color:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:700px;
    margin:auto;
}

.header{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:20px;
    border-radius:10px 10px 0 0;
}

.card{
    background:white;
    padding:25px;
    border-radius:0 0 10px 10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.15);
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
}

input[type="text"],
input[type="email"],
textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

textarea{
    resize:vertical;
}

button{
    margin-top:20px;
    background:#0d6efd;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0b5ed7;
}

.error{
    margin-top:20px;
    padding:15px;
    background:#f8d7da;
    color:#842029;
    border-radius:5px;
}

.success{
    margin-top:20px;
    padding:15px;
    background:#d1e7dd;
    color:#0f5132;
    border-radius:5px;
}

.data{
    margin-top:10px;
    background:#ffffff;
    border:1px solid #ccc;
    padding:15px;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="container">

    <div class="header">
        <h1>Buku Tamu Digital STITEK Bontang</h1>
    </div>

    <div class="card">

        <form method="POST" action="">
            <label>Nama Lengkap</label>
            <input type="text" name="nama">

            <label>Alamat Email</label>
            <input type="email" name="email">

            <label>Pesan / Komentar</label>
            <textarea name="pesan" rows="5"></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>

        <?php if($error != "") { ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <?php if($sukses) { ?>
            <div class="success">
                <h3>Pesan berhasil dikirim!</h3>

                <div class="data">
                    <p><strong>Nama Lengkap:</strong> <?php echo $nama; ?></p>
                    <p><strong>Alamat Email:</strong> <?php echo $email; ?></p>
                    <p><strong>Pesan / Komentar:</strong></p>
                    <p><?php echo nl2br($pesan); ?></p>
                </div>
            </div>
        <?php } ?>

    </div>

</div>

</body>
</html>