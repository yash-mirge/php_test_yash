<?php 


include 'db1.php';

$result=$conn->query("select * from book");

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $book_id=$_POST["bookid"];  
    $book_title=$_POST["bookt"];
    $author_name=$_POST["aname"];
    $genre=$_POST["genre"];
    $available_copies=$_POST["acopies"];

    $sql=$conn->prepare("insert into book(book_id,book_title,author_name,genre,available_copies) values(?,?,?,?,?)");
    $sql->bind_param("isssi", $book_id , $book_title , $author_name  , $genre, $available_copies);
    if ($sql->execute()) {
        header("Location:home.php");
    }
}



?>


<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <h5>Hello<?php echo $_SESSION["name"]?></h5>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Add Book
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Update Book</a>
                            </li>
                          
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                        
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
        <h3 class="text-center my-4">Add Books</h3>

        <div
            class="container col-5 shadow rounded p-4"
        >
<form action="" method="POST">
    <div class="mb-3">
        <label for="" class="form-label">Book Id</label>
        <input
            type="number"
            class="form-control"
            name="bookid"
            id=""
            aria-describedby="helpId"
            placeholder=""
        />
        
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Book Title</label>
        <input
            type="text"
            class="form-control"
            name="bookt"
            id=""
            aria-describedby="helpId"
            placeholder=""
        />
        
    </div>
    <div class="mb-3">
        <label for="" class="form-label">Author Name</label>

        <input
            type="text"
            class="form-control"
            name="aname"
            id=""
            aria-describedby="helpId"
            placeholder=""
        />
        
    </div>
    <div class="mb-3">
        <label for="" class="form-label">Genre</label>
        <input
            type="text"
            class="form-control"
            name="genre"
            id=""
            aria-describedby="helpId"
            placeholder=""
        />
        
    </div>
      <div class="mb-3">
        <label for="" class="form-label">Available Copies</label>
        <input
            type="number"
            class="form-control"
            name="acopies"
            id=""
            aria-describedby="helpId"
            placeholder=""
        />
        
    </div>
    <button
        type="submit"
        class="btn btn-primary"
    >
        Submit
    </button>
    
</form>
        </div>


        <h3 class="text-center">List of Books</h3>

        <div
            class="container"
        >
            <div
                class="table-responsive"
            >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <th scope="col">Book Id</th>
                            <th scope="col">Book Title</th>
                            <th scope="col">Author Name</th>
                            <th scope="col">Genre</th>
                            <th scope="col">Available Copies</th>
                            <th scope="col">ACTIONS</th>
                            <th scope="col">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php  while ($row=$result->fetch_assoc()) {?>
                 
                        <tr class="">
                            <td scope="row"><?= $row["book_id"] ?></td>
                            <td><?= $row["book_title"] ?></td>
                            <td><?= $row["author_name"] ?></td>
                            <td><?= $row["genre"] ?></td>
                            <td><?= $row["available_copies"] ?></td>
                            <td><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="edit.php?book_id=<?= $row["book_id"]?>"
                                role="button"
                                >Edit</a
                            >
                            </td>
                            <td><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="delete.php?book_id=<?= $row["book_id"]?>"
                                role="button"
                                >Delete</a
                            >
                            </td>
                        </tr>

                        <?php } ?>
                        
                    </tbody>
                </table>
            </div>
            
        </div>
        
        
        
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
