<?php
include("db.php");
include("auth.php");
require_login();

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM news WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $description = $_POST['description'];

    if($_FILES['image']['name'] != "")
    {
        $image = $_FILES['image']['name'];
        $temp = $_FILES['image']['tmp_name'];

        move_uploaded_file($temp, "uploads/".$image);

        $sql = "UPDATE news
                SET title='$title',
                    description='$description',
                    image='$image'
                WHERE id='$id'";
    }
    else
    {
        $sql = "UPDATE news
                SET title='$title',
                    description='$description'
                WHERE id='$id'";
    }

    if(mysqli_query($conn, $sql))
    {
        header("Location:index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Article</title>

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

    <div class="row justify-content-center">

        <div class="col-md-8">

            <h2>Edit Article</h2>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>Title</label>

                    <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="<?php echo $row['title']; ?>"
                    required>
                </div>

                <div class="mb-3">
                    <label>Description</label>

                    <textarea
                    name="description"
                    class="form-control"
                    rows="6"
                    required><?php echo $row['description']; ?></textarea>
                </div>

                <div class="mb-3">

                    <img
                    src="uploads/<?php echo $row['image']; ?>"
                    width="200"
                    class="mb-3">

                    <input
                    type="file"
                    name="image"
                    class="form-control">

                </div>

                <button
                class="btn btn-success"
                name="update">
                Update
                </button>

                <a
                href="index.php"
                class="btn btn-secondary">
                Cancel
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
