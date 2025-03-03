<?php

namespace App\Livewire\Pages\Articles;

use App\Models\Article;
use Livewire\Component;

class ArticlesItem extends Component
{
    public $article;

    public function render()
    {
        return view('livewire.pages.articles.articles-item');
    }

    public function mount($id)
    {
        $this->article = Article::query()->findOrFail($id);
    }

}
