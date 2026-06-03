<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$user = \App\Models\User::first();
if (!$user) {
    die("No user found");
}

$token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);

$request = Illuminate\Http\Request::create('/api/auth/me', 'GET');
$request->headers->set('Accept', 'application/json');
$request->cookies->set('jwt_access_token', $token);

$response = $kernel->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
echo "Content: " . $response->getContent() . "\n";
