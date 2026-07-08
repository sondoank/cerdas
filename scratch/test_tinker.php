<?php
$user = \App\Models\User::find(1);
Auth::login($user);
$request = Illuminate\Http\Request::create('/dashboard?chart_filter=today', 'GET');
$controller = new \App\Http\Controllers\DashboardController();
try {
    $response = $controller->index($request);
    $data = $response->toResponse($request)->getOriginalContent();
    print_r($data->getData()['page']['props']['chartData']);
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
