<?php
return [
    // Opt-in: IP addresses are shared with IPinfo only when a token is configured.
    'ipinfo_token' => env('QR_IPINFO_TOKEN'),
    // Enable only when requests come exclusively through a trusted Cloudflare proxy.
    'trust_cf_country' => env('QR_TRUST_CF_COUNTRY', false),
];
