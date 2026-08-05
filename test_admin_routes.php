<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$user = \App\Models\User::where('email', 'nurhidayat2329@gmail.com')->first();
$app->make('auth')->login($user);

$routes = [
    '/admin/berita',
    '/admin/umkm',
    '/admin/wisata',
    '/admin/pengaduan',
    '/admin/aparatur',
    '/admin/settings'
];

foreach ($routes as $route) {
    $request = Illuminate\Http\Request::create($route, 'GET');
    $response = $kernel->handle($request);
    echo $route . ' -> ' . $response->getStatusCode() . "\n";
}
