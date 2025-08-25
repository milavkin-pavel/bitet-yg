<?php

namespace App\Livewire\Pages\News;

use App\Models\News;
use Livewire\Component;

class NewsItem extends Component
{
    public News $news;

    public function render()
    {
        return view('livewire.pages.news.news-item');
    }

    public function mount(int $id, ?string $slug = null)
    {
        $this->news = News::findOrFail($id);
        
        // Редирект на правильный URL, если slug не совпадает или отсутствует
        if ($slug !== $this->news->slug) {
            return redirect()->to($this->news->url);
        }
    }
}