<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$articles = DB::table('blog_articles')->orderBy('id', 'desc')->take(10)->get();

foreach ($articles as $article) {
    // Get the raw text
    $text = strip_tags($article->content_id);
    
    // Find the first sentence (ending in . or ?)
    $firstSentence = '';
    preg_match('/^.*?[.?]/', $text, $matches);
    
    if (!empty($matches[0])) {
        $firstSentence = trim($matches[0]);
    } else {
        // Fallback if no punctuation
        $firstSentence = substr($text, 0, 150);
    }
    
    DB::table('blog_articles')->where('id', $article->id)->update([
        'meta_description_id' => $firstSentence,
        'meta_description_en' => $firstSentence
    ]);
    
    echo "Updated meta for ID {$article->id}: {$firstSentence}\n";
}
echo "Done.\n";
