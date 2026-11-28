<?php

namespace App\Http\Controllers;

use App\Models\ForgeRecord;
use App\Models\ForgePage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ForgeRecords
{
    private function schema(string $collection): array
    {
        $schemas = config('forge-resources');
        abort_unless(isset($schemas[$collection]), 404);
        return $schemas[$collection];
    }

    private function record(string $collection, int $id): ForgeRecord
    {
        return ForgeRecord::where('collection', $collection)->findOrFail($id);
    }

    private function values(Request $request, array $schema): array
    {
        $rules = [];
        foreach ($schema['fields'] as $field) {
            $rules[$field['key']] = match ($field['type']) {
                'number' => 'nullable|numeric',
                'date' => 'nullable|date_format:Y-m-d',
                'email' => 'nullable|email|max:254',
                default => ($schema['source'] ?? '') === 'Webflow CSV' ? 'nullable|string' : 'nullable|string|max:2000',
            };
        }
        if (!empty($schema['publicApi'])) {
            $rules = ['sku'=>'required|string|max:100', 'name'=>'required|string|max:255',
                'price'=>'required|numeric|min:0', 'stock'=>'required|integer|min:0'];
        }
        $values = $request->validate($rules);
        if (!count(array_filter($values, fn ($value) => $value !== null && $value !== ''))) {
            throw \Illuminate\Validation\ValidationException::withMessages(['record' => 'Enter at least one field.']);
        }
        return $values;
    }

    public function index(string $collection, ?int $id = null)
    {
        $schema = $this->schema($collection);
        return view('forge.records', [
            'schema' => $schema, 'collection' => $collection,
            'current' => $id === null ? null : $this->record($collection, $id),
            'records' => ForgeRecord::where('collection', $collection)->latest('id')->paginate(25),
        ]);
    }

    private function publishChange(array $schema, callable $write): void
    {
        DB::transaction(function () use ($schema, $write) {
            $write();
            if (!empty($schema['publicPage'])) {
                ForgePage::where('slug', $schema['publicPage'])->update(['revision' => (string) Str::uuid()]);
            }
        });
    }

    public function save(Request $request, string $collection, ?int $id = null)
    {
        $schema = $this->schema($collection);
        $values = $this->values($request, $schema);
        $record = $id === null ? new ForgeRecord() : $this->record($collection, $id);
        $record->collection = $collection;
        $record->payload = $values;
        $this->publishChange($schema, fn () => $record->save());
        return redirect()->route('forge.records', $collection)->with('status', 'Record saved.');
    }

    public function destroy(string $collection, int $id)
    {
        $schema = $this->schema($collection);
        $this->publishChange($schema, fn () => $this->record($collection, $id)->delete());
        return redirect()->route('forge.records', $collection)->with('status', 'Record deleted.');
    }
}
