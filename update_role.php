<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$u = \App\Models\User::where('email', 'nurhidayat2329@gmail.com')->first();
if ($u) {
    $u->role = 'admin';
    $u->save();
    echo "User updated to admin successfully.\n";
} else {
    echo "User not found.\n";
}
