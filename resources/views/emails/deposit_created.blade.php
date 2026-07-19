<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deposit Confirmation - Farmers Market Ads</title>

<style>
body{
    margin:0;
    padding:0;
    font-family: Arial, Helvetica, sans-serif;
    background:#f4f6f8;
    color:#333;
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
    color:white;
    text-align:center;
    padding:25px;
    font-size:22px;
    font-weight:bold;
}

.content{
    padding:35px;
}

.details{
    background:#fff8f0;
    border:1px solid #fed7aa;
    border-radius:6px;
    padding:15px;
    margin:25px 0;
}

.details p{
    margin:8px 0;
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

<table width="100%" cellpadding="20">
<tr>
<td>

<div class="container">

<div class="header">
Farmers Market Ads
</div>

<div class="content">

<h2>Hello {{ $name }},</h2>

<p>
Your deposit request has been successfully created. Below are the details of your transaction:
</p>

<div class="details">
<p><strong>Amount:</strong> ₦{{ number_format($amount) }}</p>
<p><strong>Bank:</strong> {{ $bank_name }}</p>
<p><strong>Account Number:</strong> {{ $account_number }}</p>
</div>

<p>
To complete your deposit, please upload your payment receipt.
</p>

<p style="text-align:center;margin-top:25px;">
<a href="{{ url('deposit') }}" class="button">Upload Receipt</a>
</p>

<p style="margin-top:30px;">
If you have any questions, please contact our support team.
</p>

<p>
<strong>Email:</strong> support@farmersmarketads.com
</p>

</div>

<div class="footer">
© {{ date('Y') }} Farmers Market Ads. All rights reserved.
</div>

</div>

</td>
</tr>
</table>

</body>
</html>