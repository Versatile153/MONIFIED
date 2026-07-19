<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Confirmation</title>

    <!-- Add Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Inline CSS for better compatibility across email clients */
        .email-container {
            background-color: #f8f9fa;
            padding: 30px;
        }

        .email-header {
            text-align: center;
            padding-bottom: 10px;
        }

        .email-body {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .footer {
            text-align: center;
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 30px;
        }

        .logo {
            max-width: 200px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container email-container">
        <!-- Header -->
        <div class="email-header">
            <img src="https://pictures.autods.com/OfficialSite/New/20231030162905/online-seller.png" alt="Digital Product Logo" class="logo">
            <h2 class="text-primary">Deposit Confirmation</h2>
        </div>

        <!-- Body -->
        <div class="email-body">
            <h4>Hello {{ $user_name }},</h4>
            <p>We received your deposit of <strong>N{{ $amount }}</strong> via {{ $payment_method }}.</p>

            <p>Thank you for your transaction. We are processing your deposit and will update you shortly.</p>
            <p>If you have any questions or need further assistance, feel free to contact our support team.</p>

            <p>Best regards,<br>Digital Product Team</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} Digital Online Products. All rights reserved.</p>
        </div>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
