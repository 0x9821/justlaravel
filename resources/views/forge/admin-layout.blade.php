<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('forge.name') }}</title>
    <link rel="stylesheet" href="{{ asset('forge-build/admin-ui.css') }}?v={{ substr(hash_file('sha256', public_path('forge-build/admin-ui.css')), 0, 16) }}">
    @stack('forge-head')
    <style>
        :root{font:16px/1.5 system-ui,sans-serif;color:#18243a;background:#f4f6fa;color-scheme:light}
        *{box-sizing:border-box}body{margin:0}a{color:#2949ae}a:hover{text-decoration:underline}
        :focus-visible{outline:3px solid #477af0;outline-offset:3px}[hidden]{display:none!important}
        .skip{position:absolute;left:10px;top:-6rem;z-index:1;background:white;padding:10px}.skip:focus{top:10px}
        .bar{background:#162238;color:#f6f8ff}.bar-inner{max-width:86rem;min-height:64px;margin:auto;padding:.75rem clamp(1rem,4vw,3rem);display:flex;align-items:center;gap:1rem}
        .brand{display:flex;align-items:center;gap:.65rem;color:white;text-decoration:none;font-weight:750}.mark{display:grid;place-items:center;width:32px;height:32px;border:1px solid #8ba8fa;border-radius:9px;background:#304d88;font-size:20px;font-weight:800}
        .site-name{border-left:1px solid #45536c;padding-left:1rem;color:#d2d9e8;overflow-wrap:anywhere}.bar-link{margin-left:auto;white-space:nowrap;color:white}
        .shell{max-width:86rem;margin:auto;display:grid;grid-template-columns:minmax(12rem,16rem) minmax(0,1fr);gap:clamp(1.4rem,3vw,3.2rem);padding:clamp(1rem,4vw,3rem)}
        .side{align-self:start}.side nav{display:grid;gap:.35rem}.side a{display:block;padding:.55rem .75rem;color:#37455e;text-decoration:none;overflow-wrap:anywhere;border-radius:6px}.side a:hover,.side a[aria-current="page"]{background:#e3eafa;color:#203e91}
        .side h2{font-size:.82rem;color:#4c5a73;margin:1.6rem .75rem .45rem}.side p{margin:.4rem .75rem;font-size:.9rem;color:#57647a}
        main{min-width:0}.crumb{font-size:.88rem;color:#56657c}.crumb a{text-decoration:none}
        h1{font-size:clamp(1.8rem,4vw,2.6rem);line-height:1.12;letter-spacing:-.04em;margin:.6rem 0;overflow-wrap:anywhere}h2{font-size:1.18rem;letter-spacing:-.015em;margin:0}h3{font-size:1rem}
        .intro{color:#56657c;margin:.5rem 0 1.4rem}.card{background:white;border:1px solid #d4ddeb;border-radius:13px;padding:clamp(1rem,2vw,1.5rem);margin:1rem 0}.section-head,.actions{display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}.actions{justify-content:flex-start}
        .counts{display:grid;grid-template-columns:repeat(auto-fit,minmax(8rem,1fr));gap:.65rem}.count{background:white;border:1px solid #d4ddeb;border-radius:10px;padding:.8rem 1rem}.count span{display:block;color:#536079;font-size:.88rem}.count strong{font-size:1.6rem}
        .search{max-width:18rem;font-size:.9rem}.search input{margin-bottom:0}.directory{list-style:none;margin:1rem 0 0;padding:0}.directory li,.row{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:.8rem 0;border-top:1px solid #e3e8ef;overflow-wrap:anywhere}.directory a{font-weight:600}.tag{font-size:.82rem;color:#41536d}.muted,.hint{color:#56657c}.hint{font-size:.9rem}.success,.error,.note{padding:.75rem 1rem;border-radius:7px}.success{background:#e6f4eb;color:#135633}.error{background:#fff0ef;color:#88262a}.note{background:#edf2fc;color:#304b7a}
        label{display:block;font-weight:600}input,textarea{display:block;width:100%;border:1px solid #a8b5c9;border-radius:6px;padding:.6rem .75rem;font:inherit;background:white;color:inherit;margin:.3rem 0 1rem}textarea{resize:vertical}.code{font:.85rem/1.6 ui-monospace,monospace}
        .button,button{display:inline-flex;align-items:center;justify-content:center;border-radius:7px;border:1px solid #2e4eb5;background:#2e4eb5;color:#fff;text-decoration:none;cursor:pointer;padding:.55rem .95rem;font:600 .95rem/1.4 system-ui,sans-serif}.button:hover,button:hover{background:#233e94;color:#fff;text-decoration:none}.secondary{background:white;border-color:#b3bfd3;color:#20395f}.danger{background:#9d2c35;border-color:#9d2c35}
        .fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,15rem),1fr));gap:0 1rem}.scroll{overflow:auto;max-width:100%}table{border-collapse:collapse;width:100%;font-size:.94rem}th,td{text-align:left;vertical-align:top;padding:.7rem;border-bottom:1px solid #dce3ef}th{background:#f1f4f9}td{max-width:26rem;overflow-wrap:anywhere}summary{cursor:pointer;font-weight:600}details{margin-top:.8rem}nav[role="navigation"]{margin-top:1rem}
        @media(max-width:760px){.shell{grid-template-columns:1fr}.side{border-bottom:1px solid #d4ddeb;padding-bottom:.75rem}.side nav{display:flex;flex-wrap:wrap}.side h2{margin:.7rem .75rem .2rem}.site-name{display:none}}
    </style>
</head>
<body>
<a href="#content" class="skip">Skip to content</a>
<header class="bar"><div class="bar-inner">
    <a class="brand" href="{{ url('forge-admin') }}"><span class="mark" aria-hidden="true">F</span> ForgeCMS</a>
    <span class="site-name">{{ config('forge.name') }}</span>
    <a class="bar-link" href="{{ url('/') }}" target="_blank" rel="noopener">View website</a>
</div></header>
<div class="shell">
    <aside class="side"><nav aria-label="CMS navigation"><a href="{{ url('forge-admin') }}" @if(request()->is('forge-admin')) aria-current="page" @endif>Content dashboard</a>
        @if(Route::has('forge.updates'))<a href="{{ route('forge.updates') }}">Update Center</a>@endif
    </nav>
        @if(config('forge-resources', []))
        <h2>Record collections</h2><nav aria-label="Record collections">
            @foreach(config('forge-resources', []) as $key => $entry)
                <a href="{{ route('forge.records', $key) }}" @if(request()->route('collection') === $key) aria-current="page" @endif>{{ $entry['label'] }}</a>
            @endforeach
        </nav>@endif
    </aside>
    <main id="content">
        @if(session('status'))<p role="status" class="success">{{ session('status') }}</p>@endif
        @if($errors->any())<div role="alert" class="error"><strong>Check the following fields</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
@php($client = json_decode(is_file(storage_path('app/forge-client.json')) ? file_get_contents(storage_path('app/forge-client.json')) : '{}', true))
@if(!empty($client['admin']))<script src="{{ asset('forge-build/'.$client['admin']) }}" defer></script>@endif
@stack('forge-scripts')
</body></html>
