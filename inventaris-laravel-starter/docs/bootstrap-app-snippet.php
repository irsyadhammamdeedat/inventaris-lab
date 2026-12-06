// Tambahkan alias ini di dalam withMiddleware pada bootstrap/app.php Laravel 11/12:
$middleware->alias([
    'role' => \App\Http\Middleware\RoleMiddleware::class,
]);
