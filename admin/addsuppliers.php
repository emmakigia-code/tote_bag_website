<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . "/tots/config/database.php");

include "sidenav.php";
include "topheader.php";

/* =========================
   ADD USER (PDO)
========================= */
if (isset($_POST['btn_save'])) {

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone      = $_POST['phone'];
    $city       = $_POST['city'];
    $address    = $_POST['country'];

    $stmt = $pdo->prepare("
        INSERT INTO user_info
        (first_name, last_name, email, password, mobile, address1, address2)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $first_name,
        $last_name,
        $email,
        $password,
        $phone,
        $city,
        $address
    ]);

    echo "<script>alert('User added successfully');</script>";
}
?>

<!-- =========================
     HTML FORM
========================= -->
<div class="content">
<div class="container-fluid">

<div class="col-md-12">
<div class="card">

<div class="card-header card-header-primary">
    <h4 class="card-title">Add User</h4>
</div>

<div class="card-body">

<form method="post">

    <div class="row">

        <div class="col-md-6">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>

    </div>

    <br>

    <label>Email</label>
    <input type="email" name="email" class="form-control" required>

    <br>

    <label>Password</label>
    <input type="password" name="password" class="form-control" required>

    <br>

    <label>Phone</label>
    <input type="text" name="phone" class="form-control" required>

    <br>

    <label>City</label>
    <input type="text" name="city" class="form-control" required>

    <br>

    <label>Address</label>
    <input type="text" name="country" class="form-control" required>

    <br>

    <button type="submit" name="btn_save" class="btn btn-primary">
        Add User
    </button>

</form>

</div>
</div>
</div>

</div>
</div>

<?php include "footer.php"; ?>