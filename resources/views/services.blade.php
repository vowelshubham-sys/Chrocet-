<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MascheNSoul - Services & Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      padding-top: 70px;
    }

    .service-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.15);
    }

    .fixed-img {
      height: 220px;
      object-fit: cover;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">
<x-navbar />


  <header class="text-black d-flex align-items-center text-center py-5 bg-light">
    <div class="container">
      <h1 class="fw-bold display-5">Our Services</h1>
      <p class="lead">We create handmade crochet items and also take custom orders.</p>
    </div>
  </header>

  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4 fw-bold">What We Offer</h2>
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm service-card text-center p-4">
            <div class="mb-3">
              <img src="https://cdn-icons-png.flaticon.com/512/1047/1047711.png" alt="Custom Orders" width="60">
            </div>
            <h5 class="card-title fw-bold">Custom Crochet Orders</h5>
            <p class="card-text">Order items with your choice of colors, patterns and designs.</p>
            <a href="#" class="btn btn-danger">Learn More</a>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm service-card text-center p-4">
            <div class="mb-3">
              <img src="https://cdn-icons-png.flaticon.com/512/4306/4306784.png" alt="Ready-made" width="60">
            </div>
            <h5 class="card-title fw-bold">Ready-Made Products</h5>
            <p class="card-text">Choose from our handmade bags, jewelry, and accessories.</p>
            <a href="#" class="btn btn-danger">Browse Items</a>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm service-card text-center p-4">
            <div class="mb-3">
              <img src="https://cdn-icons-png.flaticon.com/512/1046/1046857.png" alt="Gift Wrapping" width="60">
            </div>
            <h5 class="card-title fw-bold">Gift Wrapping & Delivery</h5>
            <p class="card-text">Send crochet gifts with wrapping and doorstep delivery.</p>
            <a href="#" class="btn btn-danger">Order Now</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4 fw-bold">Our Products</h2>
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm">
            <img src="{{ asset('images/WhatsApp Image 2025-09-28 at 7.59.14 PM (1).jpeg') }}" class="card-img-top fixed-img" alt="Product 1">
            <div class="card-body">
              <h5 class="card-title">Crochet Bow Handbag</h5>
              <p class="card-text">Black handbag with a big white crochet bow.</p>
              <a href="#" class="btn btn-danger">View Details</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm">
            <img src="{{ asset('images/WhatsApp Image 2025-09-28 at 7.59.13 PM.jpeg') }}" class="card-img-top fixed-img" alt="Product 2">
            <div class="card-body">
              <h5 class="card-title">Crochet Rose Hair Accessory</h5>
              <p class="card-text">Red rose hair clip with crochet strands.</p>
              <a href="#" class="btn btn-danger">View Details</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm">
            <img src="{{ asset('images/WhatsApp Image 2025-09-28 at 7.59.16 PM.jpeg') }}" class="card-img-top fixed-img" alt="Product 3">
            <div class="card-body">
              <h5 class="card-title">Crochet Hoop Earrings</h5>
              <p class="card-text">Red crochet hoops with natural shells.</p>
              <a href="#" class="btn btn-danger">View Details</a>
            </div>
          </div>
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
