<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->seo_title ?: $post->title }} — {{ \App\Support\Adminkit::name() }}</title>
    @if ($post->seo_description)
        <meta name="description" content="{{ $post->seo_description }}">
    @endif
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-6 py-5">
            <a href="{{ route('blog.index') }}" class="text-lg font-semibold tracking-tight">
                {{ \App\Support\Adminkit::name() }} Blog
            </a>
            <a href="{{ url('/admin') }}" class="text-sm font-medium text-gray-600 hover:text-gray-950">
                Admin panel
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl px-6 py-10">
        <a href="{{ route('blog.index') }}" class="text-sm text-gray-500 hover:text-gray-900">&larr; All posts</a>

        <article class="mt-6">
            <header>
                @if ($post->category)
                    <span class="text-xs font-medium uppercase tracking-wide text-indigo-600">{{ $post->category->name }}</span>
                @endif
                <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">{{ $post->title }}</h1>
                <p class="mt-3 text-sm text-gray-500">
                    @if ($post->author)
                        By {{ $post->author->name }} ·
                    @endif
                    {{ $post->published_at?->format(\App\Support\Adminkit::dateFormat()) }}
                </p>
            </header>

            @if ($post->featured_image)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->featured_image) }}" alt="{{ $post->title }}" class="mt-6 w-full rounded-xl object-cover">
            @endif

            @if ($post->excerpt)
                <p class="mt-6 text-lg text-gray-600">{{ $post->excerpt }}</p>
            @endif

            <div class="blog-content mt-6">
                {!! $post->content !!}
            </div>
        </article>
    </main>
</body>
</html>
