@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MascheNSoul - Handmade Crochet</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        .hero {
            background: url("{{ asset('images/WhatsApp Image 2025-09-28 at 7.59.14 PM.jpeg') }}");
            background-size: cover;
            background-position: center;
            color: white;
            height: 60vh;
            display: flex;
            align-items: center;
            text-align: center;
        }

        .fix-img {
            height: 230px;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <x-navbar />

    <header class="hero">
        <div class="container">
            <h1 class="fw-bold">Welcome to MascheNSoul</h1>
            <p>Handmade crochet items made with love and care</p>
            <a href="#" class="btn btn-danger">Shop Now</a>
        </div>
    </header>

    <section class="py-5">
        <div class="container">

            <h2 class="text-center fw-bold mb-4">Featured Items</h2>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/WhatsApp Image 2025-09-28 at 7.58.15 PM.jpeg') }}" class="card-img-top fix-img" alt="Item 1">
                        <div class="card-body">
                            <h5 class="card-title">Crochet Glasses Case</h5>
                            <p class="card-text">Handmade case with bear design for glasses.</p>
                            <a href="#" class="btn btn-danger btn-sm">View</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/WhatsApp Image 2025-09-28 at 7.58.47 PM.jpeg') }}" class="card-img-top fix-img" alt="Item 2">
                        <div class="card-body">
                            <h5 class="card-title">Crochet Astronaut Dolls</h5>
                            <p class="card-text">Cute astronaut dolls made with yarn.</p>
                            <a href="#" class="btn btn-danger btn-sm">View</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ asset('images/WhatsApp Image 2025-09-28 at 7.59.08 PM.jpeg') }}" class="card-img-top fix-img" alt="Item 3">
                        <div class="card-body">
                            <h5 class="card-title">Crochet Jellyfish Keychain</h5>
                            <p class="card-text">Keychain inspired by jellyfish design.</p>
                            <a href="#" class="btn btn-danger btn-sm">View</a>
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
