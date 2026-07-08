<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SocialMediaPost;

$posts = SocialMediaPost::orderBy('id', 'desc')->limit(10)->get(['id', 'title', 'platforms', 'status', 'created_at', 'posted_at', 'error_log']);
foreach ($posts as $post) {
    echo "ID: {$post->id} | Title: {$post->title} | Status: {$post->status} | Platforms: " . implode(',', $post->platforms) . " | Created: {$post->created_at} | Posted: {$post->posted_at}\n";
    if ($post->status === 'failed') {
        echo "Error Log: " . json_encode($post->error_log) . "\n";
    }
    echo "-------------------\n";
}
