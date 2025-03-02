<?php

namespace App\Livewire\Pages\News;

use App\Models\News;
use Livewire\Component;

class NewsList extends Component
{
    public $news;

    public function render()
    {
        return view('livewire.pages.news.news-list');
    }

    public function mount()
    {
        $this->news = News::query()->orderByDesc('news_date')->get(['id', 'title', 'images', 'news_date']);
        $this->news = collect($this->news)->chunk(3);
    }

}
