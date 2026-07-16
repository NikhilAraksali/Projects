<?php
include("db.php");

if(!isset($_GET['id']))
{
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM news WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)==0)
{
    echo "Article not found.";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['title']; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand">News Blog</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow p-4">

        <img src="uploads/<?php echo $row['image']; ?>"
             class="article-image">

        <h2 class="article-title">
            <?php echo $row['title']; ?>
        </h2>

        <p class="article-date">
            Published:
            <?php echo date("d M Y", strtotime($row['created_at'])); ?>
        </p>

        <hr>

        <p style="font-size:18px; line-height:30px;">
            <?php echo nl2br($row['description']); ?>
        </p>

        <br>

        <a href="index.php" class="btn btn-primary">
            ← Back to Home
        </a>

    </div>

</div>

</body>
</html>