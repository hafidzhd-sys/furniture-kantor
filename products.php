<?php
include 'config.php';

$query = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Produk</title>

<style>

body{
    font-family:Poppins,sans-serif;
    background:#f5f7fb;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
    padding:30px;
}

.card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.info{
    padding:20px;
}

</style>

</head>
<body>

<div class="grid">

<?php while($p = mysqli_fetch_assoc($query)) { ?>

<div class="card">

    <img src="<?php echo $p['image']; ?>">

    <div class="info">

        <h3>
            <?php echo $p['name']; ?>
        </h3>

        <p>
            Rp <?php echo number_format($p['price']); ?>
        </p>

    </div>

</div>

<?php } ?>

</div>

</body>
</html>