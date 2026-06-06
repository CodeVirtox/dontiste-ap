<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'posts' => BlogPost::query()->published()->latest('published_at')->paginate(9),
            'metaTitle' => 'Dental Blog',
            'metaDescription' => 'Read the latest dental health articles and clinic updates.',
        ]);
    }

    public function show(BlogPost $blogPost): View
    {
        abort_unless($blogPost->status === 'published', 404);

        return view('blog.show', [
            'post' => $blogPost,
            'metaTitle' => $blogPost->meta_title ?: $blogPost->title,
            'metaDescription' => $blogPost->meta_description ?: str($blogPost->content)->stripTags()->limit(160)->value(),
        ]);
    }
}
