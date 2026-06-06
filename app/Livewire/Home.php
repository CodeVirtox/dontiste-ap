<?php

namespace App\Livewire;

use App\Models\BlogPost;
use App\Models\BeforeAfter;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Home extends Component
{
    public ?int $prefillServiceId = null;

    public function mount(): void
    {
        $serviceId = request()->integer('service');
        $this->prefillServiceId = $serviceId > 0 ? $serviceId : null;
    }

    public function render()
    {
        $services = Schema::hasTable('services')
            ? Service::query()->where('is_active', true)->orderBy('name')->get()
            : new Collection();

        $posts = Schema::hasTable('blog_posts')
            ? BlogPost::query()->published()->latest('published_at')->limit(3)->get()
            : new Collection();

        $beforeAfters = Schema::hasTable('before_afters')
            ? BeforeAfter::query()->active()->latest()->limit(6)->get()
            : new Collection();

        $reviews = Schema::hasTable('reviews')
            ? Review::query()->approved()->latest('approved_at')->limit(6)->get()
            : new Collection();

        $settings = settings();

        return view('livewire.home', [
            'services' => $services,
            'posts' => $posts,
            'beforeAfters' => $beforeAfters,
            'reviews' => $reviews,
            'settings' => $settings,
            'prefillServiceId' => $this->prefillServiceId,
        ])->layout('layouts.site', [
            'metaTitle' => $settings->site_name ?: __('site.meta_title'),
            'metaDescription' => $settings->hero_description ?: __('site.meta_description'),
        ]);
    }
}
