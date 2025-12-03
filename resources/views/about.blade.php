<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MascheNSoul - About Us</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  <style>
    body {
      padding-top: 70px;
    }

    .about-section {
      background-color: #f8f9fa;
      padding: 50px 0;
    }

    .about-section img {
      max-height: 400px;
      object-fit: contain;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

<x-navbar />


  <section class="about-section">
    <div class="container">
      <div class="row align-items-center g-4">

        <div class="col-lg-6">
          <h2 class="fw-bold mb-3">About <span class="text-danger">MascheNSoul</span></h2>
          <p>
            MascheNSoul is my small crochet project where I make handmade items.
            I started it because I enjoy making creative things with yarn.
          </p>
          <p>
            Here you will find keychains, small toys, and home items.
            Every product is made with patience and simple crochet techniques.
          </p>
          <p>
            My aim is to share handmade work with people who like unique items.
            Thank you for visiting and supporting my work!
          </p>
        </div>

        <div class="col-lg-6 text-center">
          <img src="{{ asset('images/MacheSoul_-removebg-preview.png') }}" class="img-fluid rounded" alt="About Image">
        </div>

      </div>
    </div>
  </section>

  <footer class="bg-light text-center py-3 mt-auto">
    <small>&copy; 2025 MascheNSoul | All rights reserved</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
