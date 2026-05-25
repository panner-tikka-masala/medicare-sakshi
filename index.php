<?php

// ==========================================
// DATABASE CONNECTION
// ==========================================

$host = "localhost";
$user = "root";
$password = "";
$database = "medical_store";

// Create connection (we first connect without database to create it if it doesn't exist)
$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database");
mysqli_select_db($conn, $database);

// Create table if it doesn't exist
$tableQuery = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL
)";
mysqli_query($conn, $tableQuery);


// ==========================================
// ADD PRODUCT
// ==========================================

if (isset($_POST['add_product'])) {

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $insert = "INSERT INTO products(name, category, price, quantity)
               VALUES('$name', '$category', '$price', '$quantity')";

    mysqli_query($conn, $insert);
}



// ==========================================
// DELETE PRODUCT
// ==========================================

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
}



// ==========================================
// UPDATE PRODUCT
// ==========================================

if (isset($_POST['update_product'])) {

    $id = $_POST['id'];

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $update = "UPDATE products
               SET
               name='$name',
               category='$category',
               price='$price',
               quantity='$quantity'
               WHERE id=$id";

    mysqli_query($conn, $update);
}



// ==========================================
// FETCH PRODUCTS
// ==========================================

$products = mysqli_query($conn, "SELECT * FROM products");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>MediCare Medical Store</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>

        body{

            background-color: #f4f8fb;
            font-family: Arial, sans-serif;

        }

        .hero-section{

            background: linear-gradient(to right, #0d6efd, #0dcaf0);
            color: white;
            padding: 80px 20px;
            border-radius: 12px;
            text-align: center;

        }

        .card:hover{

            transform: scale(1.03);
            transition: 0.3s;

        }

        footer{

            background-color: #212529;
            color: white;
            padding: 15px;
            margin-top: 40px;

        }

    </style>

</head>

<body>



<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand fw-bold" href="#">

            MediCare Store

        </a>

    </div>

</nav>



<!-- HERO SECTION -->

<div class="container my-5">

    <div class="hero-section shadow">

        <h1 class="display-4 fw-bold">

            Welcome to MediCare Medical Store

        </h1>

        <p class="lead mt-3">

            Your trusted online medical and healthcare partner

        </p>

    </div>

</div>



<!-- OFFER ALERT -->

<div class="container">

    <div class="alert alert-success text-center"
         id="offerBox">

        Special Offer: Get 20% Discount on Medicines!

    </div>

    <div class="text-center mb-4">

        <button class="btn btn-danger"
                id="hideBtn">

            Hide Offer

        </button>

        <button class="btn btn-success"
                id="showBtn">

            Show Offer

        </button>

    </div>

</div>



<!-- PRODUCT CARDS -->

<div class="container">

    <h2 class="text-center text-primary mb-5">

        Featured Products

    </h2>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card shadow h-100">

                <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?q=80&w=1000&auto=format&fit=crop"
                     class="card-img-top"
                     height="250"
                     alt="Paracetamol">

                <div class="card-body">

                    <h5 class="card-title">

                        Paracetamol

                    </h5>

                    <p class="card-text">

                        Effective medicine for fever relief.

                    </p>

                    <button class="btn btn-primary">

                        Buy Now

                    </button>

                </div>

            </div>

        </div>



        <div class="col-md-4">

            <div class="card shadow h-100">

                <img src="https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?q=80&w=1000&auto=format&fit=crop"
                     class="card-img-top"
                     height="250"
                     alt="Vitamin Tablets">

                <div class="card-body">

                    <h5 class="card-title">

                        Vitamin Tablets

                    </h5>

                    <p class="card-text">

                        Daily vitamins for better immunity.

                    </p>

                    <button class="btn btn-success">

                        Add to Cart

                    </button>

                </div>

            </div>

        </div>



        <div class="col-md-4">

            <div class="card shadow h-100">

                <img src="https://images.unsplash.com/photo-1584017911766-d451b3d0e843?q=80&w=1000&auto=format&fit=crop"
                     class="card-img-top"
                     height="250"
                     alt="First Aid Kit">

                <div class="card-body">

                    <h5 class="card-title">

                        First Aid Kit

                    </h5>

                    <p class="card-text">

                        Emergency medical support kit.

                    </p>

                    <button class="btn btn-danger">

                        Order Now

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>



<!-- ADD PRODUCT FORM -->

<div class="container my-5">

    <div class="card shadow p-4">

        <h2 class="text-primary mb-4">

            Add Product

        </h2>

        <form method="POST">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Product Name"
                           required>

                </div>

                <div class="col-md-3 mb-3">

                    <input type="text"
                           name="category"
                           class="form-control"
                           placeholder="Category"
                           required>

                </div>

                <div class="col-md-2 mb-3">

                    <input type="number"
                           name="price"
                           class="form-control"
                           placeholder="Price"
                           required>

                </div>

                <div class="col-md-2 mb-3">

                    <input type="number"
                           name="quantity"
                           class="form-control"
                           placeholder="Quantity"
                           required>

                </div>

                <div class="col-md-2 mb-3">

                    <button type="submit"
                            name="add_product"
                            class="btn btn-primary w-100">

                        Add

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>



<!-- PRODUCT TABLE -->

<div class="container my-5">

    <div class="card shadow p-4">

        <h2 class="text-primary mb-4">

            Product Inventory

        </h2>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                if ($products && mysqli_num_rows($products) > 0) {
                    while($row = mysqli_fetch_assoc($products)){

                ?>

                    <tr>

                        <td>

                            <?php echo $row['id']; ?>

                        </td>

                        <td>

                            <?php echo $row['name']; ?>

                        </td>

                        <td>

                            <?php echo $row['category']; ?>

                        </td>

                        <td>

                            ₹<?php echo $row['price']; ?>

                        </td>

                        <td>

                            <?php echo $row['quantity']; ?>

                        </td>

                        <td>

                            <!-- DELETE -->

                            <a href="?delete=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm">

                               Delete

                            </a>

                        </td>

                    </tr>

                <?php

                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No products found</td></tr>";
                }

                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>



<!-- REGISTRATION FORM -->

<div class="container my-5">

    <div class="card shadow p-4">

        <h2 class="text-primary mb-4">

            Customer Registration

        </h2>

        <form id="registerForm">

            <div class="mb-3">

                <label class="form-label">

                    Full Name

                </label>

                <input type="text"
                       id="name"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Email Address

                </label>

                <input type="text"
                       id="email"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Age

                </label>

                <input type="text"
                       id="age"
                       class="form-control">

            </div>

            <button type="button"
                    onclick="validateForm()"
                    class="btn btn-success">

                Register

            </button>

        </form>

        <div id="result"
             class="mt-4"></div>

    </div>

</div>



<!-- AJAX RANDOM USER -->

<div class="container my-5">

    <div class="card shadow p-4">

        <h2 class="text-primary text-center mb-4">

            Fetch Random Customer Data

        </h2>

        <div class="text-center">

            <button class="btn btn-primary btn-lg"
                    id="loadUser">

                Load Customer

            </button>

        </div>

        <div id="userData"
             class="mt-4"></div>

    </div>

</div>



<!-- CONTACT FORM -->

<div class="container my-5">

    <div class="card shadow p-4">

        <h2 class="text-primary mb-4">

            Contact Us

        </h2>

        <form>

            <div class="mb-3">

                <label>Name</label>

                <input type="text"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Message</label>

                <textarea class="form-control"
                          rows="4"></textarea>

            </div>

            <button class="btn btn-primary">

                Submit

            </button>

        </form>

    </div>

</div>



<!-- FOOTER -->

<footer class="text-center">

    <p class="mb-0">

        &copy; 2026 MediCare Medical Store

    </p>

</footer>



<!-- JAVASCRIPT -->

<script>

    // HIDE OFFER

    $("#hideBtn").click(function(){

        $("#offerBox").slideUp();

    });

    // SHOW OFFER

    $("#showBtn").click(function(){

        $("#offerBox").slideDown();

    });




    // FORM VALIDATION

    function validateForm(){

        let name = document.getElementById("name").value.trim();

        let email = document.getElementById("email").value.trim();

        let age = Number(document.getElementById("age").value);

        let result = document.getElementById("result");

        if(name === "" || email === "" || age === 0){

            result.innerHTML =

            "<div class='alert alert-danger'>All fields are required.</div>";

            return;

        }

        if(!email.includes("@")){

            result.innerHTML =

            "<div class='alert alert-warning'>Invalid Email</div>";

            return;

        }

        if(isNaN(age) || age < 18){

            result.innerHTML =

            "<div class='alert alert-warning'>Age must be 18 or above</div>";

            return;

        }

        result.innerHTML =

        "<div class='alert alert-success'>" +

        "<h5>Registration Successful!</h5>" +

        "<p>Name: " + name + "</p>" +

        "<p>Email: " + email + "</p>" +

        "<p>Age: " + age + "</p>" +

        "</div>";

    }




    // AJAX RANDOM USER

    $("#loadUser").click(function(){

        $("#userData").html(

            "<div class='text-center'>" +

            "<div class='spinner-border text-primary'></div>" +

            "</div>"

        );

        $.ajax({

            url: "https://randomuser.me/api/",
            type: "GET",

            success: function(response){

                let user = response.results[0];

                let output = `

                <div class="card p-4">

                    <div class="text-center">

                        <img src="${user.picture.large}"

                             class="rounded-circle mb-3"
                             alt="Random User">

                        <h3>

                            ${user.name.first} ${user.name.last}

                        </h3>

                    </div>

                    <p><strong>Email:</strong> ${user.email}</p>

                    <p><strong>Phone:</strong> ${user.phone}</p>

                    <p><strong>Country:</strong> ${user.location.country}</p>

                </div>

                `;

                $("#userData").html(output);

            }

        });

    });

</script>



<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
