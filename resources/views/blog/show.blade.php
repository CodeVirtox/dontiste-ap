@extends('layouts.site')

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-14">
        <a href="{{ route('blog.index') }}" class="mb-6 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-800">{{ __('site.back_to_blog') }}</a>

        <h1 class="mb-4 text-4xl font-bold text-slate-900">{{ $post->title }}</h1>
        <p class="mb-8 text-sm text-slate-500">{{ optional($post->published_at)->format('M d, Y') }}</p>

        @if ($post->featured_image)
            <div class="mb-8 overflow-hidden rounded-2xl border border-slate-200">
                <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
            </div>
        @endif

        <div class="prose max-w-none prose-slate">
            {!! $post->content !!}
        </div>
    </article>
@endsection
