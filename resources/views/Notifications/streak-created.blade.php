<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎉 New Streak Created! - BuilderStreak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Additional custom styles */
        .btn-primary {
            --bs-btn-bg: #0077b6;
            --bs-btn-border-color: #0077b6;
            --bs-btn-hover-bg: #005a8e;
            --bs-btn-hover-border-color: #005a8e;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="text-center">
            <h1 class="text-primary">🎉 New Streak Created!</h1>
            <p>Hello, {{ $notifiable->name }}!</p>
        </div>
        <p>Your new streak has been successfully created on our platform. Let's get started!</p>
        
        <div class="my-4">
            <h2>📅 Streak Duration</h2>
            <p>
                <strong>Start Date:</strong> {{ $startDate }}<br>
                <strong>End Date:</strong> {{ $endDate }}
            </p>
        </div>
        
        <div class="my-4">
            <h2>📈 Track Your Progress</h2>
            <p>View your streak's performance and analytics by clicking the button below:</p>
            <div class="text-center">
                <a href="{{ $url }}" class="btn btn-primary">View Streak Details</a>
            </div>
        </div>
        
        <p class="my-4">We're excited to see you crush your goals! 💪 Keep up the great work.</p>
        
        <p class="text-end">
            Best regards,<br>
            <strong>The BuilderStreak Team</strong> 🚀
        </p>
    </div>
</body>
</html>