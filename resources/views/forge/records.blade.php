@extends('forge.admin-layout')
@section('title'){{ $schema['label'] }}@endsection
@section('content')
<div class="crumb"><a href="{{ url('forge-admin') }}">Content dashboard</a> / Collections</div>
<h1>{{ $schema['label'] }}</h1>
<p class="intro">{{ $records->total() }} {{ $records->total() === 1 ? 'record' : 'records' }} in this collection.</p>
@if(!empty($schema['publicApi']))<p class="note">This collection publishes its latest 100 products to the website feed.</p>@endif
@if(!empty($schema['publicPage']))<p class="note">The website shows all fields from the latest 100 records in this table.</p>@endif
<section class="card">
    <div class="section-head"><h2>Records</h2><a class="button secondary" href="{{ route('forge.records', $collection) }}#record-editor">Add record</a></div>
    @if($records->isEmpty())<p class="muted">Create the first record using the form below.</p>@else
        <label class="search">Filter this page of records<input id="record-filter" type="search" placeholder="Search these records"></label>
        <div class="scroll"><table><thead><tr><th scope="col">Record</th>@foreach($schema['fields'] as $field)<th scope="col">{{ $field['label'] }}</th>@endforeach</tr></thead><tbody>
        @foreach($records as $record)
            @php($values=$record->payload)
            <tr data-record-row><td><a href="{{ route('forge.record.edit', [$collection,$record->id]) }}#record-editor">Edit #{{ $record->id }}</a></td>
            @foreach($schema['fields'] as $field)<td>{{ $values[$field['key']] ?? '' }}</td>@endforeach</tr>
        @endforeach
        </tbody></table></div>
        <p id="no-record-matches" role="status" hidden>No matches on this page.</p>
        {{ $records->links('pagination::simple-default') }}
    @endif
</section>
<section class="card" id="record-editor">
    <h2>{{ $current ? 'Edit record #'.$current->id : 'New record' }}</h2>
    <form method="post" action="{{ route('forge.records.save', ['collection'=>$collection,'id'=>$current?->id]) }}">
        @csrf
        <div class="fields">
            @foreach($schema['fields'] as $field)<label>{{ $field['label'] }}
                @if(($schema['source'] ?? '') === 'Webflow CSV')<textarea rows="3" name="{{ $field['key'] }}">{{ old($field['key'], $current?->payload[$field['key']] ?? '') }}</textarea>
                @else<input type="{{ $field['type'] }}" @if($field['type']==='number') step="any" @endif name="{{ $field['key'] }}" value="{{ old($field['key'], $current?->payload[$field['key']] ?? '') }}">@endif
            </label>@endforeach
        </div>
        <div class="actions"><button>{{ $current ? 'Save changes' : 'Create record' }}</button>@if($current)<a href="{{ route('forge.records', $collection) }}">Cancel</a>@endif</div>
    </form>
    @if($current)<details><summary>Delete record</summary>
        <form method="post" action="{{ route('forge.records.delete', [$collection,$current->id]) }}">@csrf @method('DELETE')
            <p>Permanently delete record #{{ $current->id }} from this collection?</p><button class="danger">Delete record #{{ $current->id }}</button>
        </form>
    </details>@endif
</section>
@endsection
