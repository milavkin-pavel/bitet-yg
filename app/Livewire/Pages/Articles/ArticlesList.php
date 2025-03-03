<?php

namespace App\Livewire\Pages\Articles;

use App\Models\Article;
use Livewire\Component;

class ArticlesList extends Component
{
    public $acticles;

    public function render()
    {
        return view('livewire.pages.articles.articles-list');
    }

    public function mount()
    {
        $this->acticles = Article::query()->orderByDesc('id')->get(['id', 'title', 'images']);
        $this->acticles = collect($this->acticles)->chunk(3);
    }

}
