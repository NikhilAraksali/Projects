<?php
include("db.php");
include("auth.php");

$result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Blog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f5f5;
        }

        .card img{
            height:220px;
            object-fit:cover;
        }

        .card{
            transition:0.3s;
        }

        .card:hover{
            transform:scale(1.02);
        }

        .navbar-brand{
            font-weight:bold;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">News Blog</a>

        <div class="d-flex gap-2 align-items-center">
            <?php if (is_logged_in()): ?>
                <span class="text-light small d-none d-md-inline">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="add.php" class="btn btn-warning">Add Article</a>
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-warning">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <div class="row">

<?php

if(mysqli_num_rows($result)>0)
{
    while($row=mysqli_fetch_assoc($result))
    {
?>

<div class="col-md-4 mb-4">

<div class="card shadow">

<img src="uploads/<?php echo $row['image']; ?>" class="card-img-top">

<div class="card-body">

<h4>
<?php echo $row['title']; ?>
</h4>

<p>
<?php
echo substr($row['description'],0,100);
?>...
</p>

<a href="article.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary">
Read More
</a>

<?php if (is_logged_in()): ?>
    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Edit</a>
    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this article?')">Delete</a>
<?php endif; ?>

</div>

</div>

</div>

<?php
    }
}
else
{
?>

<div class="col-12">
    <div class="alert alert-info text-center">
        No Articles Found.
    </div>
</div>

<?php
}
?>

    </div>

</div>

</body>
</html>
