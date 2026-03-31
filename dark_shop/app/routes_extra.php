<!-- Append these routes to app/routes.php -->
<?php
// Add these at the bottom of routes.php

// ── Cart (AJAX) ───────────────────────────────────────────────
$router->post('/cart/add',    'CartController@add');
$router->post('/cart/remove', 'CartController@remove');
$router->post('/cart/clear',  'CartController@clear');
$router->get('/cart/count',   'CartController@count');

// ── Payment API ───────────────────────────────────────────────
$router->post('/api/payment/webhook',   'PaymentController@webhook');
$router->get('/api/payment/status/:id','PaymentController@status',  ['auth']);
