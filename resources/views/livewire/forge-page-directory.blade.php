<div>
    <div class="fui:grid fui:grid-cols-1 fui:gap-3 fui:sm:grid-cols-3">
        <x-forge.stat :label="$compiled ? 'Application routes' : 'Website pages'" :value="$total" />
        <x-forge.stat label="Record collections" :value="count(config('forge-resources', []))" />
        <x-forge.stat label="Selected modules" :value="count(config('forge.modules', []))" />
    </div>
    <section class="card" aria-labelledby="directory-heading">
        <div class="section-head">
            <h2 id="directory-heading">{{ $compiled ? 'Application routes' : 'Website pages' }}</h2>
            <label class="search">Search {{ $compiled ? 'routes' : 'pages' }}
                <input wire:model.live.debounce.350ms="search" type="search" maxlength="150" placeholder="{{ $compiled ? 'Find a route' : 'Find a page' }}">
            </label>
        </div>
        @if($compiled)<p class="hint">To change a screen layout, rebuild the template and import it in ForgeCMS Studio.</p>@endif
        <ul class="directory">
            @foreach($items as $item)
                <li wire:key="entry-{{ $item['key'] }}">
                    <a href="{{ $item['url'] }}" @if($compiled) target="_blank" rel="noopener" @endif>{{ $item['label'] }}</a>
                    <span class="tag">{{ $compiled ? 'Open route' : 'Edit page' }}</span>
                </li>
            @endforeach
        </ul>
        <div class="fui:flex fui:flex-wrap fui:items-center fui:justify-between fui:gap-3">
            <p class="hint" role="status">{{ $count ? $count.' '.\Illuminate\Support\Str::plural('result', $count).' · Page '.$page.' of '.$last : 'No matches found.' }}</p>
            @if($last > 1)
                <nav aria-label="Directory pages" class="fui:flex fui:gap-2">
                    <x-forge.page-button action="previous" :disabled="$page === 1">Previous</x-forge.page-button>
                    <x-forge.page-button action="next" :disabled="$page === $last">Next</x-forge.page-button>
                </nav>
            @endif
        </div>
    </section>
</div>
