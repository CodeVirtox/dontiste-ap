@extends('layouts.site')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-14">
        <h1 class="mb-2 text-3xl font-bold text-slate-900">{{ __('site.blog_title') }}</h1>
        <p class="mb-8 text-slate-600">{{ __('site.blog_subtitle') }}</p>

        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($posts as $post)
                <a href="{{ route('blog.show', $post) }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-4 h-40 overflow-hidden rounded-xl bg-slate-100">
                        @if ($post->featured_image)
                            <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        @endif
                    </div>
                    <h2 class="mb-2 line-clamp-2 text-lg font-semibold">{{ $post->title }}</h2>
                    <p class="line-clamp-3 text-sm text-slate-600">{{ str($post->content)->stripTags()->limit(140) }}</p>
                </a>
            @empty
                <p class="text-slate-500">{{ __('site.no_blog_posts') }}</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
