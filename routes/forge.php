<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\ForgePage;
use App\Http\Middleware\ForgeAdmin;
Route::middleware(['throttle:30,1', ForgeAdmin::class])->prefix('forge-admin')->group(function () {
 Route::get('/records/{collection}', [\App\Http\Controllers\ForgeRecords::class, 'index'])->name('forge.records');
 Route::get('/records/{collection}/{id}/edit', [\App\Http\Controllers\ForgeRecords::class, 'index'])->whereNumber('id')->name('forge.record.edit');
 Route::post('/records/{collection}/{id?}', [\App\Http\Controllers\ForgeRecords::class, 'save'])->whereNumber('id')->name('forge.records.save');
 Route::delete('/records/{collection}/{id}', [\App\Http\Controllers\ForgeRecords::class, 'destroy'])->whereNumber('id')->name('forge.records.delete');
 Route::get('/', fn () => view('forge.admin', ['current' => null]));
 Route::get('/{page}/edit', fn (ForgePage $page) => view('forge.admin', ['current' => $page]));
 Route::post('/{page}', function (Request $request, ForgePage $page) {
  $data = $request->validate(['title' => 'required|string|max:255', 'description' => 'nullable|string|max:1000', 'html' => 'required|string|max:104857600']);
  $doc = new DOMDocument();
  $previous = libxml_use_internal_errors(true);
  $doc->loadHTML('<?xml encoding="utf-8" ?>' . $data['html'], LIBXML_NONET | LIBXML_PARSEHUGE);
  libxml_clear_errors(); libxml_use_internal_errors($previous);
  $title = $doc->getElementsByTagName('title')->item(0);
  if (!$title) { $title = $doc->createElement('title'); $doc->getElementsByTagName('head')->item(0)?->appendChild($title); }
  $title->textContent = $data['title'];
  $xpath = new DOMXPath($doc);
  $meta = $xpath->query('//meta[@name="description"]')->item(0);
  if (!$meta) { $meta = $doc->createElement('meta'); $meta->setAttribute('name', 'description'); $doc->getElementsByTagName('head')->item(0)?->appendChild($meta); }
  $meta->setAttribute('content', $data['description'] ?? '');
  foreach ($doc->childNodes as $node) { if ($node->nodeType === XML_PI_NODE) $doc->removeChild($node); }
  $data['html'] = $doc->saveHTML();
  $page->update($data);
  return back()->with('status', 'Page saved.');
 });
});

$stateless = [
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
];
Route::get('/forge-media/{file}', \App\Http\Controllers\ForgeMedia::class)
    ->withoutMiddleware($stateless)->where('file', '[a-f0-9]{64}\.[a-z0-9]+');
if (is_file(storage_path('app/forge-frontend.json'))) {
    Route::get('/forge-bundle/{digest}', [\App\Http\Controllers\ForgeFrontend::class, 'bundle'])
        ->where('digest','[a-f0-9]{64}\.[a-z0-9]+')->withoutMiddleware($stateless);
    Route::get('/api/{feed}', [\App\Http\Controllers\ForgeFrontend::class, 'products'])->where('feed', '.+')
        ->withoutMiddleware($stateless)->middleware('throttle:120,1');
    Route::get('/{path?}', [\App\Http\Controllers\ForgeFrontend::class, 'page'])
        ->where('path', '(?!forge-admin(?:/|$)|api(?:/|$)|up$).+')->withoutMiddleware($stateless);
}
Route::get('/{slug?}', \App\Http\Controllers\ForgePublicPage::class)
    ->withoutMiddleware($stateless)->middleware('throttle:120,1')->where('slug', '[a-z0-9-]+');
