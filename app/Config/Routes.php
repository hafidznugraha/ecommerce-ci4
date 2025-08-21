<?php

// Product
$routes->get('/', 'Product::index');

// Auth
$routes->get('login', 'Auth::login');        // GET = tampilkan view
$routes->post('login', 'Auth::loginPost');   // POST = proses form
$routes->post('auth/register', 'Auth::register'); // Proses form register