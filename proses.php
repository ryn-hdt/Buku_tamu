
<?php
// 1. Memastikan halaman hanya menerima POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

// 2. Mengambil data dari form
$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

// 3. Memastikan semua input berbentuk teks
if (
    !is_string($nama) ||
    !is_string($email) ||
    !is_string($pesan)
) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

// 4. Membersihkan spasi di awal dan akhir
$nama = trim($nama);
$email = trim($email);
$pesan = trim($pesan);

// 5. Menyiapkan daftar kesalahan
$errors = [];

// Validasi nama
if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}

// Validasi email
if (
    mb_strlen($email, "UTF-8") > 120 ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false
) {
    $errors[] = "Email belum valid atau terlalu panjang.";
}

// Validasi pesan
if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
}

// 6. Menentukan status HTTP jika validasi gagal
if ($errors) {
    http_response_code(422);
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Respons Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main>
    <?php if ($errors): ?>

        <h1>Periksa kembali isian</h1>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li>
                    <?= htmlspecialchars(
                        $error,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        "UTF-8"
                    ) ?>
                </li>
            <?php endforeach; ?>
        </ul>

    <?php else: ?>

        <h1>Data berhasil diterima</h1>

        <p>
            Nama:
            <?= htmlspecialchars(
                $nama,
                ENT_QUOTES | ENT_SUBSTITUTE,
                "UTF-8"
            ) ?>
        </p>

        <p>
            Email:
            <?= htmlspecialchars(
                $email,
                ENT_QUOTES | ENT_SUBSTITUTE,
                "UTF-8"
            ) ?>
        </p>

        <h2>Pesan</h2>

        <p class="pesan">
            <?= htmlspecialchars(
                $pesan,
                ENT_QUOTES | ENT_SUBSTITUTE,
                "UTF-8"
            ) ?>
        </p>

        <p>Data hanya ditampilkan, tidak disimpan permanen.</p>

    <?php endif; ?>

    <a href="index.php">Kembali ke form</a>
</main>

</body>
</html>