<?php

use App\Models\Book;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$total = Book::count();
$perPage = 12;
$lastPage = ceil($total / $perPage);

echo "Total Books: " . $total . "\n";
echo "Per Page: " . $perPage . "\n";
echo "Last Page: " . $lastPage . "\n";

$page1 = Book::paginate($perPage, ['*'], 'page', 1);
echo "Page 1 Items: " . $page1->count() . "\n";
echo "Page 1 hasMorePages: " . ($page1->hasMorePages() ? 'Yes' : 'No') . "\n";

$page2 = Book::paginate($perPage, ['*'], 'page', 2);
echo "Page 2 Items: " . $page2->count() . "\n";
echo "Page 2 hasMorePages: " . ($page2->hasMorePages() ? 'Yes' : 'No') . "\n";

$page3 = Book::paginate($perPage, ['*'], 'page', 3);
echo "Page 3 Items: " . $page3->count() . "\n";
