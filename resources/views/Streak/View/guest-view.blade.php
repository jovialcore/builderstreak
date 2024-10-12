<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lightscope</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .header-bg {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .pre-launch-offer {
            font-size: 0.9rem;
        }

        .main-heading {
            font-size: 3rem;
            font-weight: bold;
        }

        .sub-heading {
            font-size: 1.2rem;
        }
    </style>
</head>

<body>
    <header class="header-bg py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">lightscope <sup class="text-muted small">BETA</sup></div>
                <button class="btn btn-outline-secondary">Menu</button>
            </div>
        </div>
    </header>

    <main class="container mt-5">
        <div class="text-center mb-4">
            <span class="badge bg-light text-dark pre-launch-offer p-2">
                <span class="text-success">•</span> Pre-launch offer &nbsp; 30% discount for the first 50 users &gt;
            </span>
        </div>

        <h1 class="main-heading text-center mb-3">Find your customers<br>in seconds with AI</h1>
        <p class="sub-heading text-center text-muted mb-4">
            lightscope scrapes social media and finds leads ready to buy your<br>product or service
        </p>
        <div class="text-center">
            <button class="btn btn-dark btn-lg px-4 py-2">Find my customers</button>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
