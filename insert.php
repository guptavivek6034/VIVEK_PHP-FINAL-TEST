
<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==='POST'){
    $dish = $_POST['dish'];
    $category = $_POST['category'];
    $type =$_POST['type'];
    $price =$_POST['price'];
    $avaiable_date = $_POST['available_date'];
    $description = $_POST['description'];

    $sql = $conn->prepare("insert into user1(dish,category,type,price,available_date,description) values(?,?,?,?,?,?)");
    $sql->bind_param('sssiis',$dish,$category,$type,$price,$avaiable_date,$description);

    if($sql->execute()){
        header("Location:dashboard.php");
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Register Form</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
</head>

<body style="background: linear-gradient(135deg, #2a0f24, #af1e1e, #0f766e);">

    <main class="container min-vh-100 d-flex align-items-center justify-content-center">

        <div class="col-12 col-md-7 col-lg-5">

            <h2 class="text-center text-white fw-bold mb-4">
                Register With Us
            </h2>

            <p class="text-center text-white mb-4">
                Create your account to get started
            </p>

            <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label fw-semibold"> Dish Name</label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            name="dish"
                            placeholder="Enter  dish name"
                            required
                        />
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            name="category"
                            placeholder=""
                            required
                        />
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Type</label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            name="type"
                            placeholder="Enter type"
                            required
                        />
                    </div>

                     <div class="mb-4">
                        <label class="form-label fw-semibold">Price</label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            name="price"
                            placeholder="Enter type"
                            required
                        />
                    </div>
                    

                     <div class="mb-4">
                        <label class="form-label fw-semibold">Available date</label>

                        <input
                            type="date"
                            class="form-control form-control-lg"
                            name="available_date"
                            placeholder="Enter date"
                            required
                        />
                    </div>
                    

                     <div class="mb-4">
                        <label class="form-label fw-semibold">description</label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            name="description"
                            placeholder="description"
                            required
                        />
                    </div>





                    <button
                        type="submit"
                        class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold"
                    >
                        Register
                    </button>

                    <p class="text-center mt-4 mb-0">
                        Already have an account?
                        <a href="login.php" class="text-primary fw-semibold text-decoration-none">
                            Login
                        </a>
                    </p>

                </form>

            </div>

        </div>

    </main>

    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>
</html>
