<?php
include("db.php");
include("auth.php");
require_login();

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Get image name
    $result = mysqli_query($conn, "SELECT image FROM news WHERE id='$id'");

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        // Delete image from uploads folder
        if(file_exists("uploads/".$row['image']))
        {
            unlink("uploads/".$row['image']);
        }

        // Delete article from database
        mysqli_query($conn, "DELETE FROM news WHERE id='$id'");
    }
}

header("Location: index.php");
exit();
?>
