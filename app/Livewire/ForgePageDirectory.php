<?php

namespace App\Livewire;

use App\Models\ForgePage;
use App\Providers\ForgeUiServiceProvider;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ForgePageDirectory extends Component
{
    private const PER_PAGE = 25;

    public string $search = '';

    #[Locked]
    public int $page = 1;

    public function boot(): void
    {
        abort_unless(app()->getProvider(ForgeUiServiceProvider::class), 503, 'Register the Forge UI provider before opening the admin directory.');
    }

    public function updatedSearch(): void
    {
        $this->search = mb_substr($this->search, 0, 150);
        $this->page = 1;
    }

    public function previous(): void
    {
        $this->page = max(1, $this->page - 1);
    }

    public function next(): void
    {
        $this->page++;
    }

    public function render(): View
    {
        $manifest = storage_path('app/forge-frontend.json');
        $compiled = is_file($manifest);
        $term = trim($this->search);

        if ($compiled) {
            $index = storage_path('app/forge-routes.json');
            $paths = is_file($index)
                ? json_decode(file_get_contents($index), true, 512, JSON_THROW_ON_ERROR)
                : array_keys(json_decode(file_get_contents($manifest), true, 512, JSON_THROW_ON_ERROR)['routes'] ?? []);
            $routes = collect($paths);
            $total = $routes->count();
            $matches = $term === '' ? $routes : $routes->filter(fn ($path) => mb_stripos($path, $term) !== false);
            $count = $matches->count();
        } else {
            $query = ForgePage::query();
            $total = $query->count();
            if ($term !== '') {
                $pattern = strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']);
                $query->whereRaw("LOWER(title) LIKE LOWER(?) ESCAPE '!'", ['%'.$pattern.'%']);
            }
            $count = $term === '' ? $total : $query->count();
        }

        $last = max(1, (int) ceil($count / self::PER_PAGE));
        $this->page = min($last, $this->page);
        $items = $compiled
            ? $matches->forPage($this->page, self::PER_PAGE)->map(fn ($path) => [
                'key' => $path, 'label' => $path, 'url' => url('/').'/'.ltrim($path, '/'),
            ])
            : $query->orderBy('id')->forPage($this->page, self::PER_PAGE)->get(['id', 'title'])->map(fn ($page) => [
                'key' => $page->id, 'label' => $page->title, 'url' => url('forge-admin/'.$page->id.'/edit'),
            ]);

        return view('livewire.forge-page-directory', compact('compiled', 'total', 'count', 'last', 'items'));
    }
}
