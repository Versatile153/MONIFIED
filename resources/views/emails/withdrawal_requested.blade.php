@component('mail::message')
# Withdrawal Request Received

Hello {{ $withdrawal->user->name }},

We’ve received your withdrawal request for **₦{{ number_format($withdrawal->amount, 2) }}**.

### Withdrawal Details:
- **Bank Name**: {{ $withdrawal->bank_name }}
- **Account Number**: {{ $withdrawal->account_number }}
- **Account Name**: {{ $withdrawal->account_name }}
- **Amount**: ₦{{ number_format($withdrawal->amount, 2) }}
- **Status**: Pending

Our team is now processing your request. This usually takes **1–3 business days**. You will receive another notification once the withdrawal is completed.

If you have any questions, feel free to contact our support team.

Thank you for choosing **Farm Markets Ads**!

Best regards,  
**Farm Markets Ads** Team
@endcomponent