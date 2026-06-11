<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Artikel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-850 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200/80 dark:border-gray-800/80">
                <div class="p-6 sm:p-8">
                    
                    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Judul -->
                        <div>
                            <label for="title" class="block text-sm font-semibold text-gray-750 dark:text-gray-300 mb-2">Judul Artikel</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required
                                class="w-full rounded-xl border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50 focus:border-indigo-500 focus:ring-indigo-500 text-gray-800 dark:text-gray-100 placeholder-gray-450 dark:placeholder-gray-550 text-sm shadow-sm transition">
                            @error('title')
                                <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Gambar Cover -->
                        <div>
                            <label for="image" class="block text-sm font-semibold text-gray-750 dark:text-gray-300 mb-2">Gambar Cover</label>
                            
                            <!-- Pratinjau Gambar Lama -->
                            @if($post->image_path)
                                <div class="mb-4">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Gambar Cover Saat Ini:</p>
                                    <div class="w-48 h-28 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-800 bg-gray-55 dark:bg-gray-900">
                                        <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                    </div>
                                </div>
                            @endif

                            <input type="file" name="image" id="image" accept="image/*"
                                class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-950/40 dark:file:text-indigo-300 hover:file:bg-indigo-100/85 transition cursor-pointer">
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">Pilih file baru hanya jika Anda ingin mengganti gambar cover saat ini.</p>
                            @error('image')
                                <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Konten -->
                        <div>
                            <label for="content" class="block text-sm font-semibold text-gray-750 dark:text-gray-300 mb-2">Isi Konten</label>
                            <textarea name="content" id="content" rows="12" required
                                class="w-full rounded-xl border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50 focus:border-indigo-500 focus:ring-indigo-500 text-gray-800 dark:text-gray-100 placeholder-gray-450 dark:placeholder-gray-550 text-sm shadow-sm transition">{{ old('content', $post->content) }}</textarea>
                            @error('content')
                                <p class="text-rose-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-center justify-end space-x-4 border-t border-gray-100 dark:border-gray-800/80 pt-6">
                            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-md shadow-indigo-100 dark:shadow-none transition-all duration-200">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
