<?php
// Daftar route. Format: $router->get('/path', 'NamaController@method');
// Urutan penting: '/books/create' harus sebelum '/books/{id}'.

// Beranda
$router->get('/', 'HomeController@index');

// Autentikasi
$router->get('/login',     'AuthController@showLogin');
$router->post('/login',    'AuthController@login');
$router->get('/register',  'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout',    'AuthController@logout');

// Buku
$router->get('/books',               'BookController@index');
$router->get('/books/create',        'BookController@create');
$router->post('/books/create',       'BookController@store');
$router->get('/books/{id}',          'BookController@show');
$router->get('/books/{id}/edit',     'BookController@edit');
$router->post('/books/{id}/edit',    'BookController@update');
$router->post('/books/{id}/delete',  'BookController@delete');
$router->get('/my-books',            'BookController@mine');

// Pesanan
$router->post('/books/{id}/order',     'OrderController@store');
$router->get('/orders/incoming',       'OrderController@incoming');
$router->get('/orders/history',        'OrderController@history');
$router->post('/orders/{id}/accept',   'OrderController@accept');
$router->post('/orders/{id}/reject',   'OrderController@reject');
$router->post('/orders/{id}/complete', 'OrderController@complete');
$router->post('/orders/{id}/cancel',   'OrderController@cancel');

// Chat (satu percakapan per pesanan)
$router->get('/chats',              'ChatController@index');
$router->get('/orders/{id}/chat',   'ChatController@show');
$router->post('/orders/{id}/chat',  'ChatController@send');

// Profil
$router->get('/profile',   'ProfileController@index');
$router->post('/profile',  'ProfileController@update');
