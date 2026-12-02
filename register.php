
<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==='POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['pass'],PASSWORD_DEFAULT);
    $mobile =$_POST['mobile'];
    $food =$_POST['food'];
    $city = $_POST['city'];
    $address = $_POST['address'];

    $sql = $conn->prepare("insert into user1(name,email,password,mobile,food,city,address) values(?,?,?,?,?,?,?)");
    $sql->bind_param('sssisss',$name,$email,$password,$mobile,$food,$city,$address);

    if($sql->execute()){
        header("Location:login.php");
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
                        <label class="form-label fw-semibold">Name</label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            name="name"
                            placeholder="Enter your name"
                            required
                        />
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>

                        <input
                            type="email"
                            class="form-control form-control-lg"
                            name="email"
                            placeholder="Enter your email"
                            required
                        />
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>

                        <input
                            type="password"
                            class="form-control form-control-lg"
                            name="pass"
                            placeholder="Enter your password"
                            required
                        />
                    </div>
                    

                     <div class="mb-4">
                        <label class="form-label fw-semibold">mobile</label>

                        <input
                            type="bigint"
                            class="form-control form-control-lg"
                            name="mobile"
                            placeholder="Enter your number"
                            required
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Food Preference</label>
                        <select
                            class="form-select form-select-lg"
                            name="food"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="">Veg</option>
                            <option value="">Non-veg</option>
                        </select>
                    </div>
                    

            
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <select
                            class="form-select form-select-lg"
                            name="city"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Nashik">Nashik</option>
                        </select>
                    </div>
                    



                     <div class="mb-4">
                        <label class="form-label fw-semibold">address</label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            name="address"
                            placeholder="Enter address"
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
