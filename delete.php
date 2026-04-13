<?php 

include 'db1.php';

if (isset($_GET["book_id"])) {
    $id=$_GET["book_id"];
    $sql=$conn->prepare("delete from book where book_id=?");
    $sql->bind_param("i" , $book_id);
    if ($sql->execute()) {
        header("Location:home.php");
    }
}

?>