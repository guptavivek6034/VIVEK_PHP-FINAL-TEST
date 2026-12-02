
<?php

include 'db.php';

if(!isset($_SESSION['name'])){
    header("Location:login.php");
}

$result = $conn->query("select * from user1");

if($_SERVER["REQUEST_METHOD"]==='POST'){
    $dish = $_POST['dish'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $sql = $conn->prepare("insert into menu(dish,category,price,desciption) values(?,?,?,?)");

    $sql->bind_param('ssdi',$dish,$category,$price,$description);

    if($sql->execute()){
        header("Location:h.php");
    }else{
        echo "<script>alert('Error...');</script>";
    }

}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Restaurant Menu Page</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    />
</head>

<body style="background: linear-gradient(135deg, #0f172a, #1e40af, #0f766e);">

    <header class="container pt-3">

        <nav class="navbar navbar-expand-md navbar-light bg-white rounded-4 shadow-lg">

            <div class="container">

                <a class="navbar-brand" href="#">
                    User Management Module
                </a>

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
                            <h5 class="fw-bold mb-0">
                                Hello <?php echo $_SESSION['name']; ?>
                            </h5>
                        </li>

                    </ul>

                    <form class="d-flex my-2 my-lg-0" action="logout.php">

                        <button
                            class="btn btn-outline-danger my-2 my-sm-0 rounded-3 fw-semibold"
                            type="submit"
                        >
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </nav>

    </header>

    <main class="container min-vh-100 py-5">

        <h2 class="text-center text-white fw-bold mb-4">
            Add Product Details
        </h2>

        <div class="row justify-content-center">

            <div class="col-12 col-md-8 col-lg-6">

                <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dish</label>

                            <input
                                type="text"
                                class="form-control form-control-lg"
                                name="dish"
                                placeholder="Enter dish name"
                                required
                            />
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Category</label>

                            <input
                                type="text"
                                class="form-control form-control-lg"
                                name="category"
                                placeholder="Enter product category"
                                required
                            />
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Price</label>

                            <input
                                type="text"
                                class="form-control form-control-lg"
                                name="price"
                                placeholder="Enter  price"
                                required
                            />
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">description</label>

                            <input
                                type="text"
                                class="form-control form-control-lg"
                                name="description"
                                placeholder="Enter food description"
                                required
                            />
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold"
                        >
                            Submit
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="container my-5">

            <h2 class="text-center text-white fw-bold mb-4">
                Food Details
            </h2>

            <div class="bg-white p-3 p-md-4 rounded-4 shadow-lg">

                <div class="table-responsive-md">

                    <table class="table table-hover table-striped table-bordered border-2 text-center align-middle mb-0">

                        <thead class="table-primary">
                            <tr>
                                <th scope="col">Dish</th>
                                <th scope="col">Category</th>
                                <th scope="col">Price</th>
                                <th scope="col">Description</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>

                        <?php while($row = $result -> fetch_assoc()) { ?>

                        <tr>
                            <th><?php echo $row['dish']?></th>
                            <th><?php echo $row['category']?></th>
                            <th><?php echo $row['price']?></th>
                            <th><?php echo $row['description']?></th>



                        </tr>

                        <?php } ?>

                    </table>

                </div>

            </div>

        </div>

    </main>

    <footer>
        <!-- place footer here -->
    </footer>

    <!-- Bootstrap JavaScript Bundle -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>

</body>
</html>
