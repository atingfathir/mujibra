<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Integrityst Tiket</title>
    
    <!-- Google Fonts: Poppins for headings, Lato for body -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS for Minimalist Design with Ornamentation -->
    <style>
        :root {
            --primary-color: #8A2BE2; /* A vibrant purple for a concert feel */
            --dark-color: #1a1a2e;
            --text-color: #333;
            --light-text-color: #f7f9fc;
            --white-color: #ffffff;
            --border-color: #e8eaf6;
        }

        body {
            background-color: var(--dark-color);
            background-image: radial-gradient(circle at top center, #4a0e4e, #1a1a2e);
            background-attachment: fixed;
            font-family: 'Lato', sans-serif;
            color: var(--text-color);
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
        }

        .content-wrapper {
            background-color: var(--white-color);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .form-control, .form-select {
            border: 1px solid #ced4da;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(138, 43, 226, 0.2);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #7B1FA2;
            border-color: #7B1FA2;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">Integrityst</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Order Ticket</a>
                <a class="nav-link" href="/info">Pricing</a>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container">
            <div class="content-wrapper p-4 p-md-5">
                @yield('content')
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
