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

    public function mount($id)
    {
        $this->news = News::query()->findOrFail($id);
    }

}
