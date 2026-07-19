@component('mail::message')
# {{ $subject }}

{!! nl2br(e($messageContent)) !!}

---

This is a broadcast message sent to **all users** from the  
**{{ config('app.name') }}** Admin Panel.

If you no longer wish to receive these emails, please contact support.

Thank you,<br>
{{ config('app.name') }} Team
@endcomponent