@extends('layouts.app')

@section('title', ($isEdit ? 'Sunting Naskah Berita' : 'Tulis Naskah Berita Baru').' — Warta BM3')

@section('content')
    <section class="portal-container pt-8">
        <div class="mb-5 flex items-center justify-between gap-3">
            <a href="{{ route('dashboard.index') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                Kembali ke Meja Redaksi
            </a>
            @if ($isEdit)
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">{{ $post->statusLabel() }}</span>
            @endif
        </div>

        @if ($isEdit && $post->revision_note)
            <div class="mb-6 p-4 rounded-2xl border border-red-200 dark:border-red-900 bg-red-50 dark:bg-red-950/60 text-red-800 dark:text-red-300 text-sm space-y-1">
                <div class="font-bold">Catatan Revisi dari Pembina:</div>
                <p>{{ $post->revision_note }}</p>
            </div>
        @endif

        <form
            method="POST"
            action="{{ $isEdit ? route('editorial.posts.update', $post) : route('editorial.posts.store') }}"
            enctype="multipart/form-data"
            class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="lg:col-span-8 p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-5">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white pb-3 border-b border-slate-100 dark:border-slate-800">
                    {{ $isEdit ? 'Sunting Naskah Artikel' : 'Tulis Naskah Berita / Edaran Baru' }}
                </h1>

                <div class="space-y-1.5">
                    <label for="post-title" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Judul Utama Artikel</label>
                    <input id="post-title" type="text" name="title" value="{{ old('title', $post->title) }}" required minlength="8" maxlength="200" placeholder="Tulis judul berita yang jelas dan informatif..." class="fb-input text-base font-bold">
                </div>

                <div class="space-y-1.5">
                    <label for="post-excerpt" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Ringkasan Teras Berita (1–2 kalimat)</label>
                    <textarea id="post-excerpt" name="excerpt" rows="2" required minlength="20" maxlength="360" placeholder="Ringkasan singkat yang muncul di kartu berita..." class="fb-input">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div class="space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label for="editorial-body-input" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Isi Naskah Lengkap</label>
                        <div class="flex items-center gap-3 text-xs text-slate-500 tabular-nums-mono">
                            <span id="editor-word-count">0 kata</span>
                            <span id="editor-read-time">Estimasi baca 1 menit</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 p-2 rounded-t-xl border border-b-0 border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                        <button type="button" data-editor-cmd="bold" class="px-2.5 py-1 text-xs font-bold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:border-blue-500 cursor-pointer">B</button>
                        <button type="button" data-editor-cmd="italic" class="px-2.5 py-1 text-xs italic rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:border-blue-500 cursor-pointer">I</button>
                        <button type="button" data-editor-cmd="formatBlock" data-editor-val="H2" class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:border-blue-500 cursor-pointer">Subjudul</button>
                        <button type="button" data-editor-cmd="insertUnorderedList" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:border-blue-500 cursor-pointer">Daftar Poin</button>
                        <button type="button" data-editor-cmd="formatBlock" data-editor-val="BLOCKQUOTE" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:border-blue-500 cursor-pointer">Kutipan</button>
                    </div>

                    <div
                        id="editorial-rich-surface"
                        contenteditable="true"
                        role="textbox"
                        aria-multiline="true"
                        class="min-h-72 p-4 rounded-b-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-gray-900 article-prose max-w-none focus:outline-2 focus:outline-blue-600"
                    >{!! old('body', $post->body ?: '<p>Tulis isi liputan atau pengumuman di sini...</p>') !!}</div>

                    <textarea id="editorial-body-input" name="body" class="sr-only" tabindex="-1">{{ old('body', $post->body) }}</textarea>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-5">
                <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                        Klasifikasi &amp; Sasaran
                    </h2>

                    <div class="space-y-1.5">
                        <label for="category_id" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Rubrik Berita</label>
                        <select id="category_id" name="category_id" required class="fb-input text-xs">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id) === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="target_audience" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Sasaran Pembaca</label>
                        <select id="target_audience" name="target_audience" required class="fb-input text-xs">
                            <option value="all" @selected(old('target_audience', $post->target_audience) === 'all')>Semua Warga BM3</option>
                            <option value="students" @selected(old('target_audience', $post->target_audience) === 'students')>Khusus Siswa</option>
                            <option value="teachers" @selected(old('target_audience', $post->target_audience) === 'teachers')>Guru &amp; Staf</option>
                            <option value="parents" @selected(old('target_audience', $post->target_audience) === 'parents')>Orang Tua / Wali</option>
                        </select>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2 text-xs">
                            <div class="font-bold text-slate-900 dark:text-white">Penempatan Khusus (Admin)</div>
                            <label class="flex items-center gap-2 cursor-pointer text-slate-600 dark:text-slate-300">
                                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured)) class="rounded text-blue-600">
                                <span>Jadikan Berita Utama Hero</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-slate-600 dark:text-slate-300">
                                <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $post->is_pinned)) class="rounded text-blue-600">
                                <span>Sematkan di Kartu Edaran</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-slate-600 dark:text-slate-300">
                                <input type="checkbox" name="is_urgent" value="1" @checked(old('is_urgent', $post->is_urgent)) class="rounded text-blue-600">
                                <span>Tandai Siaran Penting</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-3.5">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                        Foto Sampul Artikel
                    </h2>

                    <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100">
                        <img id="cover-preset-preview" src="{{ $post->coverUrl() }}" alt="Pratinjau sampul" class="w-full aspect-video object-cover">
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_preset" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Pilih Foto Dokumentasi BM3</label>
                        <select id="cover_preset" name="cover_preset" class="fb-input text-xs">
                            @foreach ($coverPresets as $presetPath => $presetLabel)
                                <option value="{{ $presetPath }}" @selected(old('cover_preset', $post->cover_image) === $presetPath)>{{ $presetLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_upload" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Atau Unggah Foto Baru (JPG/PNG/WebP, maks. 2MB)</label>
                        <input id="cover_upload" type="file" name="cover_upload" accept=".jpg,.jpeg,.png,.webp" class="fb-input text-xs py-1.5">
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_caption" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Keterangan Foto</label>
                        <input id="cover_caption" type="text" name="cover_caption" value="{{ old('cover_caption', $post->cover_caption) }}" placeholder="Keterangan singkat foto..." class="fb-input text-xs">
                    </div>
                </div>

                <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-2.5">
                    @if (auth()->user()->isAdmin())
                        <button type="submit" name="submit_action" value="publish" class="uiv-btn-primary w-full justify-center py-2.5">Terbitkan Sekarang</button>
                    @else
                        <button type="submit" name="submit_action" value="submit" class="uiv-btn-primary w-full justify-center py-2.5">Kirim ke Meja Kurasi Pembina</button>
                    @endif
                    <button type="submit" name="submit_action" value="draft" class="uiv-btn-secondary w-full py-2.5">Simpan sebagai Draf</button>
                </div>

                @if ($isEdit && $post->revisions->isNotEmpty())
                    <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-3">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Riwayat Status Naskah</h3>
                        <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                            @foreach ($post->revisions as $rev)
                                <div class="py-2 first:pt-0 last:pb-0 space-y-0.5">
                                    <div class="font-bold text-slate-800 dark:text-slate-200">{{ $rev->actor->name }} mengubah status ke {{ $rev->to_status }}</div>
                                    @if ($rev->note)
                                        <div class="text-slate-600 dark:text-slate-400">{{ $rev->note }}</div>
                                    @endif
                                    <div class="text-slate-500 dark:text-slate-400 tabular-nums-mono">{{ $rev->created_at->translatedFormat('d M Y, H:i') }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </form>
    </section>
@endsection
