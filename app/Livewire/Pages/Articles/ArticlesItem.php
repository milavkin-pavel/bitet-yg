<?php

namespace App\Livewire\Pages\Articles;

use App\Models\Article;
use Livewire\Component;

class ArticlesItem extends Component
{
    public Article $article;

    public function render()
    {
        return view('livewire.pages.articles.articles-item');
    }

    public function mount(int $id, ?string $slug = null)
    {
        $this->article = Article::findOrFail($id);
        
        // Редирект на правильный URL, если slug не совпадает
        if ($slug !== $this->article->slug) {
            return redirect()->to($this->article->url);
        }
    }
}