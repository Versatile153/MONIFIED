@component('mail::message')
# {{ $subject ?? 'Message from Administrator' }}

{!! nl2br(e($messageContent)) !!}

Thanks,<br>
{{ config('app.name') }} Team
@endcomponent