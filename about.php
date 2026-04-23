<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Emmatotes</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      display: flex;
      height: 100vh;
    }

    /* LEFT SIDE (IMAGE) */
    .left {
      flex: 1;
      background: url('assets/images/banner.jpeg') center/cover no-repeat;
      filter: grayscale(100%);
    }

    /* RIGHT SIDE */
    .right {
      flex: 1;
      background: #ff7a00;
      color: white;
      padding: 80px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow-y: auto;
    }

    /* BIG FADED TEXT */
    .bg-text {
      position: absolute;
      top: 30px;
      left: 50px;
      font-size: 120px;
      color: rgba(255,255,255,0.15);
      text-transform: lowercase;
    }

    .content {
      max-width: 500px;
      z-index: 1;
    }

    .content h2 {
      margin-bottom: 20px;
      font-size: 28px;
    }

    .content p {
      font-size: 17px;
      line-height: 1.7;
      margin-bottom: 20px;
    }

    .btn {
      padding: 12px 20px;
      background: white;
      color: #ff7a00;
      border: none;
      cursor: pointer;
      border-radius: 5px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn:hover {
      background: #222;
      color: white;
    }

    .extra {
      display: none;
      margin-top: 20px;
    }

    /* MOBILE */
    @media(max-width: 768px) {
      body {
        flex-direction: column;
      }

      .right {
        padding: 40px;
      }

      .bg-text {
        font-size: 60px;
        top: 20px;
        left: 20px;
      }
    }
  </style>
</head>

<body>

  <!-- IMAGE -->
  <div class="left"></div>

  <!-- CONTENT -->
  <div class="right">
    <h1 class="bg-text">about</h1>

    <div class="content">
      <h2>About Emmatotes</h2>

      <p>
        At <strong>Emmatotes</strong>, we believe a tote bag is more than just an accessory — it’s a statement of style, purpose, and everyday practicality.
      </p>

      <p>
        Our journey began with a simple idea: to create high-quality, durable, and stylish tote bags that fit seamlessly into modern lifestyles. Whether you’re heading to work, class, shopping, or traveling, our bags are designed to carry your essentials with ease while complementing your personal style.
      </p>

      <button class="btn" onclick="toggleMore()">Learn More</button>

      <div class="extra" id="moreText">
        <p>
          We are passionate about craftsmanship and detail. Each tote bag is carefully selected or designed using quality materials that ensure durability, comfort, and timeless appeal. We focus on combining functionality with fashion so that you never have to choose between the two.
        </p>

        <p>
          Sustainability also matters to us. We aim to promote reusable alternatives to plastic bags, helping you make a stylish choice that is also kinder to the environment.
        </p>

        <p>
          Thank you for being part of our story. We’re here to carry your world — one tote at a time.
        </p>
      </div>
    </div>
  </div>

  <script>
    function toggleMore() {
      var moreText = document.getElementById("moreText");
      moreText.style.display =
        (moreText.style.display === "block") ? "none" : "block";
    }
  </script>

</body>
</html>