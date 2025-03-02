<?php

namespace App\Livewire\Pages;

use App\Models\Page as ModelsPage;
use Livewire\Component;

class Page extends Component
{
    public ModelsPage $page;

    public function render()
    {
        return view('livewire.pages.page');
    }

    public function mount($slug)
    {
        $this->page = ModelsPage::query()->where('slug', $slug)->firstOrFail();
    }

}
