<?php
session_start();
include 'includes/db.php';

$message = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query) == 1){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            // Audit Log
            mysqli_query($conn,"INSERT INTO audit_logs(user_id,activity)
            VALUES('{$user['user_id']}','Logged In')");

            if($user['role'] == "admin"){

                header("Location: admin/dashboard.php");

            }else{

                header("Location: index.php");

            }

            exit();

        }else{

            $message = "<div class='alert alert-danger'>
                        Incorrect password.
                        </div>";

        }

    }else{

        $message = "<div class='alert alert-danger'>
                    Email not found.
                    </div>";

    }

}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5">

            <div class="card shadow p-4 rounded-4">

                <h2 class="text-center mb-4">
                    Login
                </h2>

                <?= $message; ?>

                <form method="POST">

                    <div class="mb-3">

                        <label>Email</label>

                        <input
                        type="email"
                        name="email"
                        class="form-control"
                        required>

                    </div>

                    <div class="mb-3">

                        <label>Password</label>

                        <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>

                    </div>

                    <button
                    type="submit"
                    name="login"
                    class="btn btn-gold w-100">

                        Login

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>