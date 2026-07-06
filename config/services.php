<?php
return [
    'mailgun'  => ['domain'=>env('MAILGUN_DOMAIN'),'secret'=>env('MAILGUN_SECRET'),'endpoint'=>env('MAILGUN_ENDPOINT','api.mailgun.net'),'scheme'=>'https'],
    'postmark' => ['token'=>env('POSTMARK_TOKEN')],
    'ses'      => ['key'=>env('AWS_ACCESS_KEY_ID'),'secret'=>env('AWS_SECRET_ACCESS_KEY'),'region'=>env('AWS_DEFAULT_REGION','us-east-1')],
    'stripe'   => ['key'=>env('STRIPE_KEY'),'secret'=>env('STRIPE_SECRET'),'webhook_secret'=>env('STRIPE_WEBHOOK_SECRET')],
    'paypal'   => ['mode'=>env('PAYPAL_MODE','sandbox'),'sandbox'=>['client_id'=>env('PAYPAL_SANDBOX_CLIENT_ID'),'client_secret'=>env('PAYPAL_SANDBOX_CLIENT_SECRET')],'live'=>['client_id'=>env('PAYPAL_LIVE_CLIENT_ID'),'client_secret'=>env('PAYPAL_LIVE_CLIENT_SECRET')]],
    'gemini'    => ['api_key' => env('GEMINI_API_KEY'), 'model' => env('GEMINI_MODEL',  'gemini-2.5-flash')],
    'google'   => ['client_id'=>env('GOOGLE_CLIENT_ID'),'client_secret'=>env('GOOGLE_CLIENT_SECRET'),'redirect'=>env('GOOGLE_REDIRECT_URI')],
    'zoom'     => ['account_id'=>env('ZOOM_ACCOUNT_ID'),'client_id'=>env('ZOOM_CLIENT_ID'),'client_secret'=>env('ZOOM_CLIENT_SECRET')],
    'twilio'   => ['sid'=>env('TWILIO_SID'),'token'=>env('TWILIO_AUTH_TOKEN'),'whatsapp_from'=>env('TWILIO_WHATSAPP_FROM')],
];
