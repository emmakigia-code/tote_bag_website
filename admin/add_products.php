<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . "/tots/config/database.php");

/* =========================
   ADD PRODUCT
========================= */
if (isset($_POST['btn_save'])) {

    $name = $_POST['product_name'];
    $description = $_POST['details'];
    $price = $_POST['price'];
    $category_id = $_POST['product_type'];

    $image_name = $_FILES['picture']['name'];
    $tmp_name = $_FILES['picture']['tmp_name'];
    $size = $_FILES['picture']['size'];
    $type = $_FILES['picture']['type'];

    $allowed = ["image/jpeg", "image/jpg", "image/png", "image/gif"];

    if (in_array($type, $allowed)) {

        if ($size <= 5000000) {

            $new_image = time() . "_" . $image_name;
            move_uploaded_file($tmp_name, "../../product_images/" . $new_image);

            $stmt = $pdo->prepare("
                INSERT INTO products (name, description, price, image, category_id)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $description,
                $price,
                $new_image,
                $category_id
            ]);

            header("Location: add_products.php?success=1");
            exit();

        } else {
            echo "❌ File too large! Max 5MB allowed.";
        }

    } else {
        echo "❌ Invalid image format! Only JPG, PNG, GIF allowed.";
    }
}
?>

<!-- =========================
     FORM UI
========================= -->

<div class="content">
    <div class="container-fluid">

        <form method="post" enctype="multipart/form-data">

            <div class="row">

                <!-- LEFT SIDE -->
                <div class="col-md-7">

                    <div class="card">
                        <div class="card-header card-header-primary">
                            <h5>Add Product</h5>
                        </div>

                        <div class="card-body">

                            <label>Product Name</label>
                            <input type="text" name="product_name" class="form-control" required>

                            <br>

                            <label>Image</label>
                            <input type="file" name="picture" class="form-control" required>

                            <br>

                            <label>Description</label>
                            <textarea name="details" class="form-control" required></textarea>

                            <br>

                            <label>Price</label>
                            <input type="number" name="price" class="form-control" required>

                        </div>
                    </div>

                </div>

                <!-- RIGHT SIDE -->
                <div class="col-md-5">

                    <div class="card">
                        <div class="card-header card-header-primary">
                            <h5>Category</h5>
                        </div>

                        <div class="card-body">

                            <label>Category ID</label>
                            <input type="number" name="product_type" class="form-control" required>

                        </div>

                        <div class="card-footer">
                            <button type="submit" name="btn_save" class="btn btn-primary w-100">
                                Save Product
                            </button>
                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>
</div>

<?php include "footer.php"; ?>