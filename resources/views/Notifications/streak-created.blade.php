<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Streak Created!</title>
    <style>
        /* Basic email styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        h1, h2 {
            color: #007bff;
        }
        .btn {
            display: inline-block;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        /* Responsive styles */
        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center">
            <h1>🎉 New Streak Created!</h1>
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
                <a href="{{ $url }}" class="btn">View Streak Details</a>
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