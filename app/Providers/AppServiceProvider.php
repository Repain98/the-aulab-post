<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (Schema::hasTable('categories')) {
            $categories = Category::all();
            View::share(['categories' => $categories]);

            $heroImages = [
                'Tech' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2070',
                'Politica' => 'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?q=80&w=2070',
                'Sport' => 'https://images.unsplash.com/photo-1574680178050-55c6a6a96e0a',
                'Food & Drink' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=2070',
                'Intrattenimento' => 'https://images.unsplash.com/photo-1603190287605-e6ade32fa852',
                'Economia' => 'https://plus.unsplash.com/premium_photo-1681487769650-a0c3fbaed85a',
            ];
            View::share(['heroImages' => $heroImages]);
        }

        if (Schema::hasTable('tags')) {
            $tags = Tag::all();
            View::share(['tags' => $tags]);
        }
    }
}
