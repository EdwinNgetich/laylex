<?php
include("../config/db.php");
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $row['name']; ?> | Furniture Store</title>
<link href="../assets/css/style.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<?php include("../navbar.php"); ?>

<div class="container my-5">
  <div class="row g-4">
    <div class="col-md-6">
      <img src="../uploads/products/<?php echo htmlspecialchars($row['image']); ?>" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-6">
      <h2><?php echo htmlspecialchars($row['name']); ?></h2>
      <a href="https://wa.me/2547XXXXXXXX?text=I%20am%20interested%20in%20<?php echo urlencode($row['name']); ?>" class="btn btn-success btn-lg">Enquire via WhatsApp</a>
    </div>
  </div>
</div>

</body>
</html>
