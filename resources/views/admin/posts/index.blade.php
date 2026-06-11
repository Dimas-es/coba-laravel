<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Kelola Artikel') }}
            </h2>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                Tulis Artikel Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/80 text-emerald-800 dark:text-emerald-300 rounded-xl text-sm font-medium flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-850 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200/80 dark:border-gray-800/80">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($posts->isEmpty())
                        <div class="text-center py-12">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2v3m2 3V9m0 0l-3-3m3 3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-gray-500 dark:text-gray-400 font-medium">Belum ada artikel. Mulai tulis artikel pertamamu!</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-800 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        <th class="py-3 px-4">Cover</th>
                                        <th class="py-3 px-4">Judul</th>
                                        <th class="py-3 px-4">Penulis</th>
                                        <th class="py-3 px-4">Tanggal Dibuat</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-850 text-sm">
                                    @foreach($posts as $post)
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                            <!-- Thumbnail -->
                                            <td class="py-4 px-4">
                                                <div class="w-16 h-10 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800 border border-gray-200/50 dark:border-gray-700/50">
                                                    @if($post->image_path)
                                                        <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100 dark:bg-gray-850">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            
                                            <!-- Title -->
                                            <td class="py-4 px-4 font-semibold text-gray-900 dark:text-white max-w-xs truncate">
                                                <a href="{{ route('posts.show', $post->id) }}" target="_blank" class="hover:underline">
                                                    {{ $post->title }}
                                                </a>
                                            </td>

                                            <!-- Author -->
                                            <td class="py-4 px-4 text-gray-600 dark:text-gray-400">
                                                {{ $post->user->name }}
                                            </td>

                                            <!-- Date -->
                                            <td class="py-4 px-4 text-gray-500 dark:text-gray-400">
                                                {{ $post->created_at->format('d M Y') }}
                                            </td>

                                            <!-- Actions -->
                                            <td class="py-4 px-4 text-right space-x-2">
                                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">
                                                    Edit
                                                </a>
                                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini? Semua komentar di dalamnya juga akan terhapus.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-500">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
