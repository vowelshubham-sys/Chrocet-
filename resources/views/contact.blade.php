<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MascheNSoul - Contact Us</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      padding-top: 70px;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

<x-navbar />


  <main class="flex-grow-1">
    <section class="py-5">
      <div class="container">
        <h2 class="text-center mb-4 fw-bold">Contact Us</h2>
        <div class="row g-5">
          <div class="col-lg-6">
            <form action="{{ route('contact.store') }}" method="POST">

             @csrf
              <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter your name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" required>
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Your Message</label>
                <textarea id="message" name="message" class="form-control" rows="5" placeholder="Type your message"
                  required>{{ old('message') }}</textarea>
              </div>
              <button type="submit" class="btn btn-danger">Send Message</button>
            </form>
          </div>
          <div class="col-lg-6">
            <h5 class="fw-bold mb-3">Get in Touch</h5>
            <p>If you have any questions, feel free to reach out to us. We’d love to hear from you!</p>
            <ul class="list-unstyled">
              <li class="mb-2"><strong>Phone:</strong> +91 8451279600</li>
              <li class="mb-2"><strong>Email:</strong> contact@maschensoul.com</li>
              <li class="mb-2"><strong>Address:</strong> Ahmedabad, Gujarat</li>
            </ul>
            <div class="ratio ratio-16x9 rounded shadow-sm">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3687.0289485562273!2d72.57136221537438!3d23.02250501702559!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e84f08d9b19fb%3A0xdea6b5b0f6cfe8b9!2sAhmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1696580600000"
                style="border:0;" allowfullscreen="" loading="lazy">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="bg-light text-center py-3 mt-auto">
    <small>&copy; 2025 MascheNSoul | All rights reserved</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
