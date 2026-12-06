<?php

return [
    // Supply only information suitable for the local instance's exported invoices.
    'invoice_sender' => env('ROLLROCK_INVOICE_SENDER', 'Roll&Rock'),
    'invoice_recipient' => env('ROLLROCK_INVOICE_RECIPIENT', ''),
    'payment_instructions' => env('ROLLROCK_PAYMENT_INSTRUCTIONS', ''),
];
