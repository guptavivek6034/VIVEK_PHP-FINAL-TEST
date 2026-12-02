<?php
include 'db.php';

$error = "";

if($_SERVER["REQUEST_METHOD"]==='POST'){
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql = $conn->prepare("select name,password from user where email=?");
    $sql->bind_param('s',$email);
    $sql->execute();
    $sql->bind_result($name,$password);

    if($sql->fetch()){

        if(password_verify($pass,$password)){
            $_SESSION['name'] = $name;
            header('Location:dashboard.php');
        }else{
            $error = "Invalid email or password!";
        }

    }else{
        $error = "Invalid email or password!";
    }

}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Login Form</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
</head>

<body style="background: linear-gradient(135deg, #0f172a, #af1e3b, #31760f);">

    <main class="container min-vh-100 d-flex align-items-center justify-content-center">

        <div class="col-12 col-md-7 col-lg-5">

            <h2 class="text-center text-white fw-bold mb-4">
                Welcome Back
            </h2>

            <p class="text-center text-white mb-4">
                Login to your account
            </p>

            <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

                <?php if($error != ""){ ?>

                    <div class="alert alert-danger alert-dismissible fade show" role="alert">

                        <strong>Error!</strong>
                        <?php echo $error; ?>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                        ></button>

                    </div>

                <?php } ?>

                <form method="POST">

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

                    <button
                        type="submit"
                        class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold"
                    >
                        Login
                    </button>

                    <p class="text-center mt-4 mb-0">
                        Don't have an account?
                        <a href="register.php" class="text-primary fw-semibold text-decoration-none">
                            Register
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
