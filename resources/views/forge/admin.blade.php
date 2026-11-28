@extends('forge.admin-layout')
@section('title', 'Content dashboard')
@section('content')
@php
    $frontendPath = storage_path('app/forge-frontend.json');
    $compiled = is_file($frontendPath);
    $editing = $current && !$compiled;
@endphp
@if($editing)
    <div class="crumb"><a href="{{ url('forge-admin') }}">Content dashboard</a> / Edit page</div>
    <h1>{{ $current->title }}</h1>
    <p class="intro">Update page content and search information. Saving publishes your changes.</p>
    <form method="post" action="{{ url('forge-admin/'.$current->id) }}" id="page-editor">
        @csrf
        <section class="card">
            <h2>Page details</h2>
            <label>Page title<input name="title" maxlength="255" required value="{{ old('title', $current->title) }}"></label>
            <label>Search description<textarea name="description" rows="2" maxlength="1000">{{ old('description', $current->description) }}</textarea></label>
        </section>
        <section class="card" id="text-panel" hidden>
            <h2>Page text</h2>
            <p class="hint">Edit the headings, paragraphs and labels from your template. Richly formatted elements can be edited in Template HTML.</p>
            <label class="search">Find a text field<input type="search" id="text-filter" placeholder="Search page text"></label>
            <div id="text-fields"></div>
            <button type="button" class="secondary" id="more-fields" hidden>Show more fields</button>
        </section>
        <section class="card"><details id="markup-panel" open>
            <summary>Template HTML</summary><p class="hint">Edit markup to change the page structure, links and richly formatted content.</p>
            <label>HTML source<textarea class="code" id="page-html" name="html" rows="16" required>{{ old('html', $current->html) }}</textarea></label>
        </details></section>
        <div class="actions"><button>Save and publish</button>
            <a class="button secondary" href="{{ url($current->slug === 'home' ? '/' : $current->slug) }}" target="_blank" rel="noopener">View page</a>
        </div>
    </form>
@else
    <h1>Content dashboard</h1>
    <p class="intro">{{ $compiled ? 'Open your application routes and manage the collections connected to your build.' : 'Manage the pages and record collections on your website.' }}</p>
    @livewire('forge-page-directory')
    @push('forge-head') @livewireStyles @endpush
    @push('forge-scripts') @livewireScripts @endpush
    @if(config('forge.modules', []))<section class="card"><details><summary>Selected modules</summary>
        <p>{{ implode(', ', array_map('ucfirst', config('forge.modules', []))) }}</p>
        <p class="hint">See MODULES.md in the project for the implementation status of each module.</p>
    </details></section>@endif
@endif
@endsection
