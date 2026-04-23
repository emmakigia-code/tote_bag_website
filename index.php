<?php
session_start();
require_once 'config/database.php';

/* -----------------------------
   WISHLIST COUNT (SAFE)
------------------------------*/
$wishlist_count = isset($_SESSION['wishlist']) 
    ? count($_SESSION['wishlist']) 
    : 0;

/* -----------------------------
   CART COUNT (SAFE)
------------------------------*/
$cart_count = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

/* -----------------------------
   SEARCH + CATEGORY FILTER
------------------------------*/
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? null;

$sql = "SELECT * FROM products WHERE 1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($category)) {
    $sql .= " AND category_id = ?";
    $params[] = $category;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<?php
// 1. Database connection (or include db.php)
require('config/database.php');

// 2. SEARCH LOGIC (THIS IS THE IMPORTANT PART)
$search = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);

    $stmt = $pdo->prepare("
        SELECT * FROM products 
        WHERE name LIKE :search
    ");

    $stmt->execute([
        ':search' => '%' . $search . '%'
    ]);

} else {
    $stmt = $pdo->prepare("SELECT * FROM products");
    $stmt->execute();
}

$products = $stmt->fetchAll();
?>

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EmmaTotes - Quality Tote bags</title>

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
    rel="stylesheet">

  <!-- 
    - preload banner
  -->
  <link rel="preload" href="./assets/images/hero-banner1.jpeg" as="image">

</head>

<body id="top">

  <!-- 
    - #HEADER
  -->

  <header class="header" data-header>
    <div class="container">

      <div class="overlay" data-overlay></div>

      <a href="index.php" class="logo">EmmaTotes</a>

      <button class="nav-open-btn" data-nav-open-btn aria-label="Open Menu">
        <ion-icon name="menu-outline"></ion-icon>
      </button>

      <nav class="navbar" data-navbar>

        <button class="nav-close-btn" data-nav-close-btn aria-label="Close Menu">
          <ion-icon name="close-outline"></ion-icon>
        </button>

        <a href="#" class="logo">
          <img src="./assets/images/logo.svg">
        </a>

        <ul class="navbar-list">

          <li class="navbar-item">
            <a href="index.php" class="navbar-link">Home</a>
          </li>

          <li class="navbar-item">
            <a href="about.php" class="navbar-link">About</a>
          </li>

          <li class="navbar-item">
            <a href="products.php" class="navbar-link">Products</a>
          </li>

          <li class="navbar-item">
            <a href="contact.php" class="navbar-link">Contact</a>
          </li>

        </ul>

        <ul class="nav-action-list">

<!-- SEARCH BAR -->
        <form method="GET" action="search.php" style="display:flex; gap:5px;">
    <input 
        type="text" 
        name="search" 
        placeholder="Search products..." 
        value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"
        style="padding:5px;"
    >
     <button class="nav-action-btn">
              <ion-icon name="search-outline" aria-hidden="true"></ion-icon>

              <span class="nav-action-text">Search</span>
    </button>
</form>


 <!-- LOGIN -->
<li>
  <button class="nav-action-btn user-btn"
    <?php if (isset($_SESSION['user_name'])): ?>
      onclick="toggleDropdown()"
    <?php else: ?>
      onclick="openModal('login')"
    <?php endif; ?>
  >
    
    <?php if (isset($_SESSION['user_name'])): ?>
      
      <ion-icon name="person"></ion-icon>
      <span class="username">
        <?= htmlspecialchars($_SESSION['user_name']); ?>
      </span>

    <?php else: ?>

      <ion-icon name="person-outline"></ion-icon>

    <?php endif; ?>

  </button>
</li>

<div id="userDropdown" class="user-dropdown">
  <a href="profile.php">Profile</a>
  <a href="logout.php">Logout</a>
</div>

 <!-- WISHLIST -->
  <li>
    <a href="wishlist_view.php" class="nav-action-btn">
      <ion-icon name="heart-outline"></ion-icon>

      <span id="wishlist-count" class="nav-action-badge">
        <?= $wishlist_count ?>
      </span>
    </a>
  </li>
      
      <li>
  <a href="cart.php" class="nav-action-btn">
    <ion-icon name="bag-outline" aria-hidden="true"></ion-icon>

    <span class="nav-action-text">Cart</span>

    <?php
    $cart_count = 0;

    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $cart_count += $item['quantity'];
        }
    }
    ?>

    <?php if ($cart_count > 0): ?>
      <data class="nav-action-badge">
        <?= $cart_count; ?>
      </data>
    <?php endif; ?>

  </a>
</li>

        </ul>

      </nav>

    </div>
  </header>





  <main>
    <article>

      <!-- 
        - #HERO
      -->
  
      <section class="section hero" style="background-image: url('./assets/images/banner.jpeg')">
        <div class="container">

          <h2 class="h1 hero-title">
            Emma <strong>Tote bags Collection</strong>
          </h2>

          <p class="hero-text">
          Cute, aesthetic tote bags perfect for everyday use ; school, work,errands, shopping, or gifts.<br>
            🌸 Stylish designs<br>
            🌸 Durable heavy canvas material<br>
            🌸 Lightweight & reusable<br>
            🌸Very affordable<br>
            🌸We also do customized on requests<br>

          Get yours today🕐
          </p>

          <button class="btn btn-primary" onclick="window.location.href='products.php'">
           <span>Shop Now</span>
           <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
          </button>
        </div>
      </section>





      <!-- 
        - #COLLECTION
      -->

      <section class="section collection">
        <div class="container">

          <ul class="collection-list has-scrollbar">

            <li>
              <div class="collection-card" style="background-image: url('./assets/images/20.jpeg')">
                <h3 class="h4 card-title">Large Tote</h3>

                <a href="index.php?category=2" class="btn btn-secondary">
                  <span>Explore All</span>

                  <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                </a>
              </div>
            </li>

            <li>
              <div class="collection-card" style="background-image: url('./assets/images/12.jpeg')">
                <h3 class="h4 card-title">Small Totes</h3>

                <a href="index.php?category=1" class="btn btn-secondary">
                  <span>Explore All</span>

                  <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                </a>
              </div>
            </li>

           

          </ul>

        </div>
      </section>





      <?php
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search != '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $like = "%$search%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM products");
    $stmt->execute();
}

$products = $stmt->fetchAll();
?>

<section class="section product">
  <div class="container">

    <h2 class="h2 section-title">Products</h2>

    <?php if (!empty($search)) { ?>
      <p>Results for "<strong><?php echo htmlspecialchars($search); ?></strong>"</p>
    <?php } ?>

    <ul class="product-list">

      <?php if (!empty($products)) { ?>

        <?php foreach ($products as $product) { ?>

          <li class="product-item">
            <div class="product-card">

              <figure class="card-banner">
                <img src="./assets/images/<?php echo $product['image']; ?>"
                     width="312" height="350"
                     class="image-contain"
                     loading="lazy">
              </figure>

              <div class="card-content">

                <h3 class="h3 card-title">
                  <?php echo htmlspecialchars($product['name']); ?>
                </h3>

                <p><?php echo htmlspecialchars($product['description']); ?></p>

                <data class="card-price">
                  Ksh <?php echo $product['price']; ?>
                </data>

   <form action="add_to_cart.php" method="POST">
    <input type="hidden" name="product_id" value="<?= $product['id']; ?>">

    <button type="submit" class="add-to-cart">
        🛒 Add to Cart
    </button>
</form>

<button 
  class="wishlist-btn"
  onclick="addToWishlist(<?= $product['id']; ?>, this)">
  ❤️
</button>

              </div>

            </div>
          </li>

        <?php } ?>

      <?php } else { ?>

        <p style="color:red;">
          No products found for "<?php echo htmlspecialchars($search); ?>"
        </p>

      <?php } ?>

    </ul>

  </div>
</section>




      <!-- 
        - #SPECIAL
      -->
<?php
$stmt = $pdo->prepare("SELECT * FROM products WHERE is_special = 1 LIMIT 6");
$stmt->execute();
$specialProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="section special">
  <div class="container">

    <div class="special-banner" style="background-image: url('./assets/images/20.jpeg')">
      <h2 class="h3 banner-title">New Trend Edition</h2>

      <a href="shop.php" class="btn btn-link">
        <span>Explore All</span>
        <ion-icon name="arrow-forward-outline"></ion-icon>
      </a>
    </div>

    <div class="special-product">

      <h2 class="h2 section-title">
        <span class="text">Special</span>
        <span class="line"></span>
      </h2>

      <?php if (!empty($specialProducts)): ?>

        <ul class="has-scrollbar">

          <?php foreach ($specialProducts as $product): ?>

            <li class="product-item">
              <div class="product-card" tabindex="0">

                <figure class="card-banner">
                  <img src="./assets/images/<?php echo $product['image']; ?>"
                       width="312" height="350"
                       loading="lazy"
                       class="image-contain">

                  <ul class="card-action-list">

                    <!-- ADD TO CART -->
                    <li class="card-action-item">
                      <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                        <button type="submit" class="card-action-btn">
                          <ion-icon name="cart-outline"></ion-icon>
                        </button>
                      </form>
                      <div class="card-action-tooltip">Add to Cart</div>
                    </li>

                    <!-- ADD TO WISHLIST -->

                    <li class="card-action-item">
  <button 
    class="card-action-btn wishlist-btn"
    onclick="addToWishlist(<?= $product['id']; ?>, this)">
    <ion-icon name="heart-outline"></ion-icon>
  </button>
  <div class="card-action-tooltip">Add to Wishlist</div>
</li>

<script>
function addToWishlist(productId, btn) {
  fetch('add_to_wishlist.php?add=' + productId)
    .then(response => response.text())
    .then(data => {
      // Optional: change icon to filled heart
      btn.innerHTML = '<ion-icon name="heart"></ion-icon>';

      // Optional: visual feedback
      btn.style.color = 'red';

      console.log("Added to wishlist");
    })
    .catch(error => console.error('Error:', error));
}
</script>

                  </ul>
                </figure>

                <div class="card-content">

                  <h3 class="h3 card-title">
                    <?php echo htmlspecialchars($product['name']); ?>
                  </h3>

                  <p><?php echo htmlspecialchars($product['description']); ?></p>

                  <data class="card-price">
                    Ksh <?php echo $product['price']; ?>
                  </data>

                </div>

              </div>
            </li>

          <?php endforeach; ?>

        </ul>

      <?php else: ?>

        <p style="color:red;">No special products available</p>

      <?php endif; ?>

    </div>

  </div>
</section>


      <!-- 
        - #SERVICE
      -->
        <section class="section service">
  <div class="container">

    <ul class="service-list">

      <!-- FREE DELIVERY -->
      <li class="service-item">
        <div class="service-card">

          <div class="card-icon">
            <img src="./assets/images/service-1.png" alt="Free Delivery">
          </div>

          <div class="card-text-box">
            <h3 class="h4 card-title">Free Delivery</h3>
            <p class="card-text">
              All orders over <span>Ksh 200</span>
            </p>
          </div>

        </div>
      </li>

      <!-- MPESA -->
      <li class="service-item">
        <div class="service-card">

          <div class="card-icon">
            <img src="./assets/images/service-2.jpg" alt="Mpesa">
          </div>

          <div class="card-text-box">
            <h3 class="h4 card-title">Lipa na Mpesa</h3>
            <p class="card-text">
              100% secure payment
            </p>
          </div>

        </div>
      </li>

    </ul>

  </div>
</section>





      <!-- 
        - #INSTA POST
      -->

      <section class="section insta-post">

        <ul class="insta-post-list has-scrollbar">

          <li class="insta-post-item">
            <img src="./assets/images/23.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="insta-post-item">
            <img src="./assets/images/22.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="insta-post-item">
            <img src="./assets/images/21.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="insta-post-item">
            <img src="./assets/images/20.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="insta-post-item">
            <img src="./assets/images/19.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="insta-post-item">
            <img src="./assets/images/18.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="insta-post-item">
            <img src="./assets/images/17.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="insta-post-item">
            <img src="./assets/images/16.jpeg" width="100" height="100" loading="lazy" alt="Instagram post"
              class="insta-post-banner image-contain">

            <a href="#" class="insta-post-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

        </ul>

      </section>

    </article>
  </main>





  <!-- 
    - #FOOTER
  -->

  <footer class="footer">

    <div class="footer-top section">
      <div class="container">

        <div class="footer-brand">

          <a href="index.php" class="logo">
            <img src="./assets/images/logo.svg">
          </a>

          <ul class="social-list">

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-facebook"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-twitter"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-pinterest"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-linkedin"></ion-icon>
              </a>
            </li>

          </ul>

        </div>

        <div class="footer-link-box">

          <ul class="footer-list">

            <li>
              <p class="footer-list-title">Contact Us</p>
            </li>

            <li>
              <address class="footer-link">
                <ion-icon name="location"></ion-icon>

                <span class="footer-link-text">
                zimmerman
                </span>
              </address>
            </li>

            <li>
              <a href="tel:+557343673257" class="footer-link">
                <ion-icon name="call"></ion-icon>

                <span class="footer-link-text">+254743260641</span>
              </a>
            </li>

            <li>
              <a href="mailto:emmakigia@gmail.com" class="footer-link">
                <ion-icon name="mail"></ion-icon>

                <span class="footer-link-text">emmakigia@gmail.com</span>
              </a>
            </li>

          </ul>

          <ul class="footer-list">

            <li>
              <p class="footer-list-title">My Account</p>
            </li>

            <li>
              <a href="#" class="footer-link">
                <ion-icon name="chevron-forward-outline"></ion-icon>

                <span class="footer-link-text">My Account</span>
              </a>
            </li>

            <li>
              <a href="cart.php" class="footer-link">
                <ion-icon name="chevron-forward-outline"></ion-icon>

                <span class="footer-link-text">View Cart</span>
              </a>
            </li>

            <li>
              <a href="wishlist_view.php" class="footer-link">
                <ion-icon name="chevron-forward-outline"></ion-icon>

                <span class="footer-link-text">Wishlist</span>
              </a>
            </li>

            <li>
              <a href="products.php" class="footer-link">
                <ion-icon name="chevron-forward-outline"></ion-icon>

                <span class="footer-link-text">New Products</span>
              </a>
            </li>

          </ul>

          <div class="footer-list">

            <p class="footer-list-title">Opening Time</p>

            <table class="footer-table">
              <tbody>

                <tr class="table-row">
                  <th class="table-head" scope="row">Mon:</th>

                  <td class="table-data">8AM - 5PM</td>
                </tr>

                <tr class="table-row">
                  <th class="table-head" scope="row">Tue:</th>

                  <td class="table-data">8AM - 5PM</td>
                </tr>

                <tr class="table-row">
                  <th class="table-head" scope="row">Wed:</th>

                  <td class="table-data">8AM - 5PM</td>
                </tr>

                <tr class="table-row">
                  <th class="table-head" scope="row">Fri:</th>

                  <td class="table-data">7AM - 5PM</td>
                </tr>

                <tr class="table-row">
                  <th class="table-head" scope="row">Sat:</th>

                  <td class="table-data">9AM - 1PM</td>
                </tr>

                <tr class="table-row">
                  <th class="table-head" scope="row">Sun:</th>

                  <td class="table-data">Closed</td>
                </tr>

              </tbody>
            </table>

          </div>

        </div>

      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">

     

  </footer>





  <!-- 
    - #GO TO TOP
  -->

  <a href="#top" class="go-top-btn" data-go-top>
    <ion-icon name="arrow-up-outline"></ion-icon>
  </a>





  <!-- 
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>

  <!-- 
    - ionicon link
  -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <div id="authModal" class="modal">

  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>

    <!-- LOGIN -->
    <div id="loginForm" class="form-section active">
      <h2>Login</h2>
      <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
    </div>

    <!-- SIGNUP -->
    <div id="signupForm" class="form-section">
      <h2>Sign Up</h2>
      <form action="register.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Create Account</button>
      </form>
    </div>

  </div>
</div>

<script>
function openModal(type) {
  document.getElementById("authModal").style.display = "block";
}

function closeModal() {
  document.getElementById("authModal").style.display = "none";
}

function toggleDropdown() {
  const dropdown = document.getElementById("userDropdown");
  dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
}
</script>

</body>

</html>