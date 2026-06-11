@extends('layouts.frontend')

@section('title', $post->title . ' - AuraBlog')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 mb-6 group">
            <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Beranda
        </a>

        <!-- Article Container -->
        <article class="bg-white dark:bg-slate-950 border border-slate-200/60 dark:border-slate-800/80 rounded-3xl overflow-hidden shadow-sm p-6 sm:p-10 mb-12">
            <!-- Article Header -->
            <header class="mb-8">
                <div class="flex items-center space-x-3 text-sm text-slate-500 dark:text-slate-400 mb-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300">
                        Oleh {{ $post->user->name }}
                    </span>
                    <span>&bull;</span>
                    <span>{{ $post->created_at->format('d F Y') }}</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white leading-tight">
                    {{ $post->title }}
                </h1>
            </header>

            <!-- Cover Image -->
            @if($post->image_path)
                <div class="aspect-[21/9] rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 mb-8 shadow-inner">
                    <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <!-- Article Content -->
            <div class="prose prose-indigo dark:prose-invert max-w-none text-slate-700 dark:text-slate-300 leading-relaxed text-base sm:text-lg space-y-6">
                {!! nl2br(e($post->content)) !!}
            </div>
        </article>

        <!-- Comments Section -->
        <section class="border-t border-slate-200 dark:border-slate-800 pt-10">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 flex items-center">
                Komentar
                <span class="ml-3 px-2.5 py-0.5 text-sm rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-semibold shadow-sm">
                    {{ $post->comments->count() }}
                </span>
            </h2>

            <!-- Form Tulis Komentar -->
            <div class="mb-10">
                @auth
                    <form action="{{ route('comments.store', $post->id) }}" method="POST" class="bg-white dark:bg-slate-950 border border-slate-200/60 dark:border-slate-800/80 rounded-2xl p-6 shadow-sm">
                        @csrf
                        <div class="mb-4">
                            <label for="body" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Tinggalkan Komentar</label>
                            <textarea id="body" name="body" rows="4" required class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 focus:border-indigo-500 focus:ring-indigo-500 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm shadow-sm transition" placeholder="Tulis komentar kamu di sini..."></textarea>
                            @error('body')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-md shadow-indigo-100 dark:shadow-none transition-all duration-200">
                                Kirim Komentar
                            </button>
                        </div>
                    </form>
                @else
                    <div class="bg-slate-100/80 dark:bg-slate-950/40 border border-slate-200/60 dark:border-slate-800/60 rounded-2xl p-6 text-center shadow-sm">
                        <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 font-medium">Kamu harus masuk akun terlebih dahulu untuk memberikan komentar.</p>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800/80 hover:bg-indigo-50 dark:hover:bg-indigo-950/20 transition">
                            Masuk Sekarang
                        </a>
                    </div>
                @endauth
            </div>

            <!-- List Komentar -->
            @if($post->comments->isEmpty())
                <div class="text-center py-10 rounded-2xl bg-white/50 dark:bg-slate-900/30 border border-dashed border-slate-200 dark:border-slate-800">
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Jadilah yang pertama untuk memberikan komentar di artikel ini!</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($post->comments as $comment)
                        <div class="flex space-x-4 bg-white dark:bg-slate-950 border border-slate-200/60 dark:border-slate-800/80 rounded-2xl p-5 shadow-sm">
                            <!-- Avatar placeholder -->
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>
                            </div>
                            
                            <!-- Comment Body -->
                            <div class="flex-grow">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <span class="text-sm font-bold text-slate-950 dark:text-white">{{ $comment->user->name }}</span>
                                        @if($comment->user->role === 'admin')
                                            <span class="ml-2 px-1.5 py-0.5 text-[10px] font-semibold bg-indigo-50 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 rounded border border-indigo-200/40 dark:border-indigo-900/40">Staff</span>
                                        @endif
                                        <span class="text-xs text-slate-400 dark:text-slate-500 ml-2">&bull; {{ $comment->created_at->diffForHumans() }}</span>
                                    </div>

                                    <!-- Delete Button (Only owner or admin) -->
                                    @auth
                                        @if(auth()->user()->role === 'admin' || auth()->id() === $comment->user_id)
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus komentar ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-500 transition-colors p-1" title="Hapus komentar">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                                <p class="text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line leading-relaxed">
                                    {{ $comment->body }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
