<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BuilderStreak-Something Went Wrong</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
            rel="stylesheet" />
    
        <link rel="stylesheet" href="/../assets/vendor/fonts/boxicons.css" />
    
        <!-- Core CSS -->
        <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    
        <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}"
            class="template-customizer-theme-css" />
    
        <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-container {
            text-align: center;
            color: #495057;
            padding: 2rem;
        }

        .error-heading {
            color: #6c757d;
            font-weight: 300;
            margin-bottom: 1.5rem;
        }

        .error-text {
            color: #868e96;
            margin-bottom: 2rem;
            font-size: 18px;
        }

        .btn-primary {
            background-color: #6c757d;
            border: none;
            padding: 0.75rem 2rem;
        }

        .btn-primary:hover {
            background-color: #495057;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="error-container">
            <h1 class="error-heading">Oops! Something Went Wrong</h1>
            <p class="error-text">We're having trouble processing your request. Your request cannot be processed at this time.</p>
            <button class="btn btn-secondary btn-md" onclick="window.history.back()">Go Back</button>
        </div>
    </div>
</body>

</html>
