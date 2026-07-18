<?php
$image = $_GET['img'];
?>

<!DOCTYPE html>
<html>
<head>
<title>View Image</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4 text-center">

<button onclick="history.back()" class="btn btn-secondary mb-3">
⬅ Back
</button>

<br>

<img src="uploads/<?php echo $image; ?>" 
class="img-fluid" style="max-height:500px; border-radius:10px;">

</body>
</html>