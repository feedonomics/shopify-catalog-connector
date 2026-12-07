<?php

require_once(__DIR__ . '/vendor/autoload.php');

// Optional: renewal of expiring Shopify tokens, see config/offline_token_refresh.php.example
if (is_file(__DIR__ . '/config/offline_token_refresh.php')) {
	require_once(__DIR__ . '/config/offline_token_refresh.php');
}
