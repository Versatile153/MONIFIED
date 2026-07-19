<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Receipt Received - Farmers Market Ads</title>

<style>
body{
    margin:0;
    padding:0;
    background:#f4f6f8;
    font-family:Arial, Helvetica, sans-serif;
}

.wrapper{
    width:100%;
    padding:30px 0;
}

.container{
    max-width:600px;
    margin:auto;
    background:#ffffff;
    border-radius:8px;
    overflow:hidden;
}

.header{
    background:#FC8500;
    color:#ffffff;
    text-align:center;
    padding:25px;
    font-size:22px;
    font-weight:bold;
}

.content{
    padding:35px;
}

.info-box{
    background:#fff7ed;
    border:1px solid #fed7aa;
    border-radius:6px;
    padding:15px;
    margin:25px 0;
}

.button{
    display:inline-block;
    background:#FC8500;
    color:#fff !important;
    padding:12px 28px;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold;
}

.footer{
    text-align:center;
    font-size:13px;
    color:#777;
    padding:20px;
    border-top:1px solid #eee;
}
</style>

</head>

<body>

<div class="wrapper">

<div class="container">

<div class="header">
Farmers Market Ads
</div>

<div class="content">

<h2>Hello {{ $name }},</h2>

<p>
We have successfully received your payment receipt.
</p>

<div class="info-box">
<p><strong>Deposit Amount:</strong> ₦{{ number_format($amount) }}</p>
<p><strong>Status:</strong> Under Review</p>
</div>

<p>
Our finance team is currently verifying your payment. Once the confirmation is complete, your deposit will be credited to your account.
</p>

<p>
This process usually takes a short time depending on payment confirmation.
</p>

<p style="text-align:center;margin-top:25px;">
<a href="{{ url('/dashboard') }}" class="button">
Go to Dashboard
</a>
</p>

<p style="margin-top:30px;">
If you need assistance, contact our support team.
</p>

<p>
<strong>Email:</strong> support@farmersmarketads.com
</p>

</div>

<div class="footer">
© {{ date('Y') }} Farmers Market Ads. All rights reserved.
</div>

</div>

</div>

</body>
</html>