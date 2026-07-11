<?php
include 'includes/db.php';

$message = "";

if(isset($_POST['register'])){

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $message = "<div class='alert alert-danger'>
                        Email already exists.
                    </div>";

    }elseif($password != $confirm){

        $message = "<div class='alert alert-danger'>
                        Passwords do not match.
                    </div>";

    }else{

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn,"INSERT INTO users
        (fullname,email,password,address,contact)
        VALUES
        ('$fullname','$email','$hashedPassword','$address','$contact')");

        $message = "<div class='alert alert-success'>
                        Registration Successful!
                    </div>";
    }

}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow p-4 rounded-4">

                <h2 class="text-center mb-4">
                    Create Account
                </h2>

                <?= $message; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label>Complete Name</label>
                        <input type="text"
                        name="fullname"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email"
                        name="email"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                        name="password"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password"
                        name="confirm_password"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">
                        <label>Complete Address</label>
                        <textarea
                        name="address"
                        class="form-control"
                        rows="3"
                        required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Contact Number</label>
                        <input type="text"
                        name="contact"
                        class="form-control"
                        required>
                    </div>

                    <button
                    type="submit"
                    name="register"
                    class="btn btn-gold w-100">

                        Register

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>