<?php
/**
 * Application Routes
 */

// ── Public / Auth ──────────────────────────────────────────────────────────────
$router->get('/',                      'ShopController@index');
$router->get('/shop',                  'ShopController@shop');
$router->get('/product/:slug',         'ShopController@product');
$router->post('/product/:slug/review', 'ShopController@submitReview', ['auth', 'csrf']);
$router->get('/search',                'ShopController@search');
$router->get('/download',              'ShopController@download');

// ── Auth ──────────────────────────────────────────────────────────────────────
$router->get('/login',                 'AuthController@loginForm',    ['guest']);
$router->post('/login',                'AuthController@login',        ['csrf']);
$router->get('/register',              'AuthController@registerForm', ['guest']);
$router->post('/register',             'AuthController@register',     ['csrf']);
$router->get('/logout',                'AuthController@logout',       ['auth']);
$router->get('/verify-email',          'AuthController@verifyEmail');
$router->get('/forgot-password',       'AuthController@forgotForm',   ['guest']);
$router->post('/forgot-password',      'AuthController@forgot',       ['csrf']);
$router->get('/reset-password',        'AuthController@resetForm',    ['guest']);
$router->post('/reset-password',       'AuthController@reset',        ['csrf']);

// ── Checkout ──────────────────────────────────────────────────────────────────
$router->get('/checkout',              'CheckoutController@index',    ['auth']);
$router->post('/checkout',             'CheckoutController@process',  ['auth', 'csrf']);
$router->get('/checkout/apply-coupon', 'CheckoutController@applyCoupon', ['auth']);
$router->get('/payment/:id',           'CheckoutController@payment',  ['auth']);
$router->post('/payment/:id/confirm',  'CheckoutController@manualConfirm', ['auth', 'csrf']);

// ── User Dashboard ────────────────────────────────────────────────────────────
$router->get('/dashboard',             'DashboardController@index',   ['auth']);
$router->get('/dashboard/orders',      'DashboardController@orders',  ['auth']);
$router->get('/dashboard/order/:id',   'DashboardController@orderDetail', ['auth']);
$router->get('/dashboard/downloads',   'DashboardController@downloads', ['auth']);
$router->get('/dashboard/wallet',      'DashboardController@wallet',  ['auth']);
$router->get('/dashboard/profile',     'DashboardController@profile', ['auth']);
$router->post('/dashboard/profile',    'DashboardController@updateProfile', ['auth', 'csrf']);
$router->get('/dashboard/notifications', 'DashboardController@notifications', ['auth']);

// ── Admin ─────────────────────────────────────────────────────────────────────
$router->get('/admin',                        'AdminDashboardController@index',    ['admin']);
$router->get('/admin/products',               'AdminProductController@index',      ['admin']);
$router->get('/admin/products/create',        'AdminProductController@create',     ['admin']);
$router->post('/admin/products/create',       'AdminProductController@store',      ['admin', 'csrf']);
$router->get('/admin/products/edit/:id',      'AdminProductController@edit',       ['admin']);
$router->post('/admin/products/edit/:id',     'AdminProductController@update',     ['admin', 'csrf']);
$router->post('/admin/products/delete/:id',   'AdminProductController@delete',     ['admin', 'csrf']);

$router->get('/admin/orders',                 'AdminOrderController@index',        ['admin']);
$router->get('/admin/orders/:id',             'AdminOrderController@detail',       ['admin']);
$router->post('/admin/orders/:id/confirm',    'AdminOrderController@confirm',      ['admin', 'csrf']);
$router->post('/admin/orders/:id/refund',     'AdminOrderController@refund',       ['admin', 'csrf']);

$router->get('/admin/users',                  'AdminUserController@index',         ['admin']);
$router->get('/admin/users/:id',              'AdminUserController@detail',        ['admin']);
$router->post('/admin/users/:id/edit',        'AdminUserController@edit',          ['admin', 'csrf']);
$router->post('/admin/users/:id/verify',      'AdminUserController@verify',        ['admin', 'csrf']);
$router->post('/admin/users/:id/ban',         'AdminUserController@ban',           ['admin', 'csrf']);
$router->post('/admin/users/:id/unban',       'AdminUserController@unban',         ['admin', 'csrf']);
$router->post('/admin/users/:id/impersonate', 'AdminUserController@impersonate',   ['admin', 'csrf']);
$router->get('/admin/impersonate/leave',      'AdminUserController@leaveImpersonation', ['auth']);

$router->get('/admin/categories',             'AdminCategoryController@index',     ['admin']);
$router->post('/admin/categories',            'AdminCategoryController@store',     ['admin', 'csrf']);
$router->post('/admin/categories/delete/:id', 'AdminCategoryController@delete',   ['admin', 'csrf']);

$router->get('/admin/coupons',                'AdminCouponController@index',       ['admin']);
$router->post('/admin/coupons',               'AdminCouponController@store',       ['admin', 'csrf']);
$router->post('/admin/coupons/delete/:id',    'AdminCouponController@delete',      ['admin', 'csrf']);

$router->get('/admin/settings',               'AdminSettingController@index',      ['admin']);
$router->post('/admin/settings',              'AdminSettingController@update',     ['admin', 'csrf']);
$router->get('/admin/settings/payments',      'AdminSettingController@payments',   ['admin']);
$router->post('/admin/settings/payments',     'AdminSettingController@updatePayments', ['admin', 'csrf']);

$router->get('/admin/notifications',          'AdminNotificationController@index', ['admin']);
$router->post('/admin/notifications/broadcast', 'AdminNotificationController@broadcast', ['admin', 'csrf']);

// ── Cart (AJAX & Form) ──────────────────────────────────────────
$router->post('/cart/add',             'CartController@add');
$router->post('/cart/buy_now',         'CartController@buyNow');
$router->post('/cart/remove',          'CartController@remove');
$router->post('/cart/clear',           'CartController@clear');
$router->post('/cart/empty',           'CartController@empty');
$router->get('/cart/count',            'CartController@count');

// ── Payment API ───────────────────────────────────────────────
$router->post('/api/payment/webhook',       'PaymentController@webhook');
$router->get('/api/payment/status/:id',    'PaymentController@status', ['auth']);
