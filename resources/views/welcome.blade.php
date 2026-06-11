@extends('layouts.frontend')

@section('title', 'Beranda - AuraBlog')

@section('content')
    <!-- Hero Section -->
    <div class="relative rounded-3xl overflow-hidden mb-12 bg-gradient-to-tr from-slate-900 via-indigo-950 to-slate-900 border border-slate-800 text-white shadow-2xl">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,rgba(99,102,241,0.15),transparent_60%)]"></div>
        <div class="relative max-w-3xl mx-auto px-6 py-16 sm:py-24 text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 mb-4 animate-pulse">
                Selamat Datang
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-6 bg-gradient-to-r from-white via-indigo-100 to-indigo-300 bg-clip-text text-transparent">
                Jelajahi Inspirasi, Pengetahuan & Cerita Baru
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto mb-8">
                Temukan berbagai artikel menarik buatan para kreator hebat, kembangkan pengetahuan baru setiap hari di platform blog modern kami.
            </p>
        </div>
    </div>

    <!-- Blog Posts Grid -->
    <div>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mb-8">Artikel Terbaru</h2>

        @if($posts->isEmpty())
            <div class="text-center py-16 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800 bg-white/50 dark:bg-slate-900/30">
                <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Belum ada artikel yang dipublikasikan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <article class="flex flex-col bg-white dark:bg-slate-950 rounded-2xl overflow-hidden border border-slate-200/60 dark:border-slate-800/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                        <!-- Cover Image -->
                        <div class="relative aspect-[16/10] bg-slate-100 dark:bg-slate-900 overflow-hidden">
                            @if($post->image_path)
                                <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/20 dark:to-purple-950/20">
                                    <svg class="w-10 h-10 text-indigo-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="flex-grow p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center space-x-2 text-xs text-slate-500 dark:text-slate-400 mb-3">
                                    <span>Oleh {{ $post->user->name }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $post->created_at->format('d M Y') }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 line-clamp-2 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 line-clamp-3">
                                    {{ Str::limit(strip_tags($post->content), 120) }}
                                </p>
                            </div>
                            
                            <div>
                                <a href="{{ route('posts.show', $post->id) }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 dark:hover:text-indigo-300">
                                    Baca Selengkapnya
                                    <svg class="w-4 h-4 ml-1.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
