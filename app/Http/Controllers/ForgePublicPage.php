<?php

namespace App\Http\Controllers;

use App\Models\ForgePage;
use App\Models\ForgeRecord;
use Illuminate\Http\Request;

class ForgePublicPage
{
    public function __invoke(Request $request, string $slug = 'home')
    {
        $page = ForgePage::where('slug', $slug)->firstOrFail(['id', 'revision']);
        $response = response('', 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
            'Content-Security-Policy' => "sandbox; default-src 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; script-src 'none'; connect-src 'none'; frame-ancestors 'none'; form-action 'none'; base-uri 'none'",
        ]);
        $response->setEtag($page->revision);
        if (!$response->isNotModified($request)) {
            // Read body and revision together so a concurrent edit always gets its own ETag.
            $full = ForgePage::findOrFail($page->id, ['revision','html']);
            $response->setEtag($full->revision);
            $html = $full->html;
            foreach (config('forge-resources', []) as $key => $schema) {
                if (($schema['publicPage'] ?? null) !== $slug) {
                    continue;
                }
                $marker = '<!--forge-table:'.$key.'-->';
                if (!str_contains($html, $marker)) {
                    continue;
                }
                $rows = [];
                foreach (ForgeRecord::where('collection', $key)->latest('id')->limit(100)->get(['payload']) as $record) {
                    $values = $record->payload;
                    $cells = array_map(fn ($field) => '<td>'.e((string) ($values[$field['key']] ?? '')).'</td>', $schema['fields']);
                    $rows[] = '<tr>'.implode('', $cells).'</tr>';
                }
                $html = str_replace($marker, implode('', $rows), $html);
            }
            $response->setContent($html);
        }
        return $response;
    }
}
