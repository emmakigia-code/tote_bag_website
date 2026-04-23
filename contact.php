<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Emmatotes</title>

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

    /* LEFT SIDE */
    .left {
      flex: 1;
      background: url('assets/images/banner.jpeg') center/cover no-repeat;
      filter: grayscale(100%);
    }

    /* RIGHT SIDE */
    .right {
      flex: 1;
      background: #111;
      color: white;
      padding: 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .bg-text {
      position: absolute;
      top: 30px;
      left: 50px;
      font-size: 100px;
      color: rgba(255,255,255,0.08);
      text-transform: lowercase;
    }

    .content {
      max-width: 500px;
      z-index: 1;
    }

    h2 {
      margin-bottom: 20px;
    }

    p {
      margin-bottom: 15px;
      line-height: 1.6;
      color: #ccc;
    }

    /* FORM */
    form {
      display: flex;
      flex-direction: column;
      margin-top: 20px;
    }

    input, textarea {
      padding: 12px;
      margin-bottom: 12px;
      border: none;
      border-radius: 5px;
      outline: none;
    }

    textarea {
      resize: none;
      height: 120px;
    }

    .btn {
      padding: 12px;
      background: #ff7a00;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
      border-radius: 5px;
      transition: 0.3s;
    }

    .btn:hover {
      background: white;
      color: #111;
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

    <h1 class="bg-text">contact</h1>

    <div class="content">

      <h2>Contact Us</h2>

      <p>We’d love to hear from you! Whether it’s feedback, questions, or custom orders — reach out anytime.</p>

      <p><strong>Email:</strong> emmakigia@gmail.com</p>
      <p><strong>Phone:</strong> +254 743 260 641</p>
      <p><strong>Location:</strong> Nairobi, Kenya</p>

      <form action="send_message.php" method="POST">

        <input type="text" name="name" placeholder="Your Name" required>

        <input type="email" name="email" placeholder="Your Email" required>

        <textarea name="message" placeholder="Your Message..." required></textarea>

        <button type="submit" class="btn">Send Message</button>

      </form>

    </div>
  </div>

</body>
</html>