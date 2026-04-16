<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Toko Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <?php include 'sidebar.php'; ?>

    <div class="content">
        <?php
        if (isset($_GET['page'])) {
            if ($_GET['page'] == "produk") {
                include 'produk.php';
            } elseif ($_GET['page'] == "pelanggan") {
                include 'pelanggan.php';
            } else {
                include 'home.php';
            }
        } else {
            include 'home.php';
        }
        ?>
    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>