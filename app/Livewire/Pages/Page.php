<?php

namespace App\Livewire\Pages;

use App\Models\Page as ModelsPage;
use App\Models\Reference;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Page extends Component
{
    public ModelsPage $page;
    public ?Collection $references;

    public function render()
    {
        return view('livewire.pages.page');
    }

    public function mount($slug)
    {
        $this->page = ModelsPage::query()->where('slug', $slug)->firstOrFail();

        if($slug == 'reference'){
            $this->references = Reference::query()
                ->orderBy('order_column')
                ->get(['title', 'content']);
        }

    }

}
