<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog — {{ \App\Support\Adminkit::name() }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
            <a href="{{ route('blog.index') }}" class="text-lg font-semibold tracking-tight">
                {{ \App\Support\Adminkit::name() }} Blog
            </a>
            <a href="{{ url('/admin') }}" class="text-sm font-medium text-gray-600 hover:text-gray-950">
                Admin panel
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">
        <h1 class="text-3xl font-bold tracking-tight">Latest posts</h1>

        @if ($posts->isEmpty())
            <div class="mt-10 rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center">
                <p class="text-base font-medium">No published posts yet</p>
                <p class="mt-1 text-sm text-gray-500">Published articles will appear here.</p>
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        @if ($post->featured_image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->featured_image) }}" alt="{{ $post->title }}" class="h-40 w-full object-cover">
                        @endif
                        <div class="p-5">
                            @if ($post->category)
                                <span class="text-xs font-medium uppercase tracking-wide text-indigo-600">{{ $post->category->name }}</span>
                            @endif
                            <h2 class="mt-2 text-lg font-semibold leading-snug">
                                <a href="{{ route('blog.show', $post->slug) }}" class="hover:underline">{{ $post->title }}</a>
                            </h2>
                            @if ($post->excerpt)
                                <p class="mt-2 line-clamp-3 text-sm text-gray-600">{{ $post->excerpt }}</p>
                            @endif
                            <p class="mt-4 text-xs text-gray-500">
                                {{ $post->published_at?->format(\App\Support\Adminkit::dateFormat()) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif
    </main>
</body>
</html>
