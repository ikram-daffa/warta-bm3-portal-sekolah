@extends('layouts.app')

@section('title', ($isEdit ? 'Sunting Naskah Berita' : 'Tulis Naskah Berita Baru').' — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8">
        <div class="mb-5 flex items-center justify-between gap-3">
            <a href="{{ route('dashboard.index') }}" class="text-xs font-semibold text-ink-secondary hover:text-accent hover:underline underline-offset-4">
                Kembali ke Meja Redaksi
            </a>
            @if ($isEdit)
                <span class="editorial-tag">{{ $post->statusLabel() }}</span>
            @endif
        </div>

        @if ($isEdit && $post->revision_note)
            <div class="mb-6 p-4 rounded-[4px] border border-accent bg-accent-soft text-accent text-sm space-y-1">
                <div class="font-bold">Catatan Revisi dari Pembina:</div>
                <p>{{ $post->revision_note }}</p>
            </div>
        @endif

        <form
            method="POST"
            action="{{ $isEdit ? route('editorial.posts.update', $post) : route('editorial.posts.store') }}"
            enctype="multipart/form-data"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <!-- Left Column: Main Editorial Manuscript (8 cols) -->
            <div class="lg:col-span-8 p-6 rounded-[4px] border border-rule-strong bg-surface space-y-5">
                <h1 class="font-editorial text-2xl font-bold text-ink pb-3 border-b border-rule">
                    {{ $isEdit ? 'Sunting Naskah Artikel' : 'Tulis Naskah Berita / Edaran Baru' }}
                </h1>

                <div class="space-y-1.5">
                    <label for="post-title" class="block text-sm font-semibold text-ink">Judul Utama Artikel</label>
                    <input
                        id="post-title"
                        type="text"
                        name="title"
                        value="{{ old('title', $post->title) }}"
                        required
                        minlength="8"
                        maxlength="200"
                        placeholder="Tulis judul berita yang jelas, faktual, dan ringkas..."
                        class="editorial-input font-editorial text-lg font-bold"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="post-excerpt" class="block text-sm font-semibold text-ink">Ringkasan Teras Berita (1–2 kalimat pembuka)</label>
                    <textarea
                        id="post-excerpt"
                        name="excerpt"
                        rows="2"
                        required
                        minlength="20"
                        maxlength="360"
                        placeholder="Inti informasi yang tampil di halaman depan sebelum pembaca membuka artikel penuh..."
                        class="editorial-input text-sm"
                    >{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <!-- Interactive Editorial Rich-Text Composer -->
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label for="editorial-body-input" class="block text-sm font-semibold text-ink">Isi Naskah Lengkap</label>
                        <div class="flex items-center gap-3 text-xs text-ink-muted tabular-nums-mono">
                            <span id="editor-word-count">0 kata</span>
                            <span id="editor-read-time">Estimasi baca 1 menit</span>
                        </div>
                    </div>

                    <!-- Formatting Toolbar -->
                    <div class="flex flex-wrap items-center gap-1 p-1.5 rounded-t-[3px] border border-b-0 border-rule bg-surface-muted">
                        <button type="button" data-editor-cmd="bold" class="px-2.5 py-1 text-xs font-bold rounded-[2px] bg-surface border border-rule hover:border-ink cursor-pointer" title="Tebal">
                            B
                        </button>
                        <button type="button" data-editor-cmd="italic" class="px-2.5 py-1 text-xs italic rounded-[2px] bg-surface border border-rule hover:border-ink cursor-pointer" title="Miring">
                            I
                        </button>
                        <button type="button" data-editor-cmd="formatBlock" data-editor-val="H2" class="px-2.5 py-1 text-xs font-semibold rounded-[2px] bg-surface border border-rule hover:border-ink cursor-pointer">
                            Subjudul
                        </button>
                        <button type="button" data-editor-cmd="insertUnorderedList" class="px-2.5 py-1 text-xs font-medium rounded-[2px] bg-surface border border-rule hover:border-ink cursor-pointer">
                            Daftar Poin
                        </button>
                        <button type="button" data-editor-cmd="formatBlock" data-editor-val="BLOCKQUOTE" class="px-2.5 py-1 text-xs font-medium rounded-[2px] bg-surface border border-rule hover:border-ink cursor-pointer">
                            Kutipan
                        </button>
                    </div>

                    <div
                        id="editorial-rich-surface"
                        contenteditable="true"
                        role="textbox"
                        aria-multiline="true"
                        class="min-h-72 p-4 rounded-b-[3px] border border-rule bg-surface article-prose max-w-none focus:outline-2 focus:outline-accent"
                    >{!! old('body', $post->body ?: '<p>Tulis isi liputan atau pengumuman di sini...</p>') !!}</div>

                    <textarea id="editorial-body-input" name="body" class="sr-only" tabindex="-1">{{ old('body', $post->body) }}</textarea>
                </div>
            </div>

            <!-- Right Column: Metadata, Cover Illustration & Publishing Controls (4 cols) -->
            <aside class="lg:col-span-4 space-y-5">
                <div class="p-5 rounded-[4px] border border-rule bg-surface space-y-4">
                    <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                        Klasifikasi &amp; Sasaran
                    </h2>

                    <div class="space-y-1.5">
                        <label for="category_id" class="block text-xs font-semibold text-ink">Rubrik Berita</label>
                        <select id="category_id" name="category_id" required class="editorial-input text-sm">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="target_audience" class="block text-xs font-semibold text-ink">Sasaran Pembaca Utama</label>
                        <select id="target_audience" name="target_audience" required class="editorial-input text-sm">
                            <option value="all" @selected(old('target_audience', $post->target_audience) === 'all')>Semua Warga BM3</option>
                            <option value="students" @selected(old('target_audience', $post->target_audience) === 'students')>Khusus Siswa</option>
                            <option value="teachers" @selected(old('target_audience', $post->target_audience) === 'teachers')>Guru &amp; Staf</option>
                            <option value="parents" @selected(old('target_audience', $post->target_audience) === 'parents')>Orang Tua / Wali</option>
                        </select>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div class="pt-2 border-t border-rule space-y-2 text-xs">
                            <div class="font-semibold text-ink">Penempatan Khusus (Admin/Pembina)</div>
                            <label class="flex items-center gap-2 text-ink-secondary cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured)) class="accent-accent">
                                <span>Jadikan Berita Utama Halaman Depan</span>
                            </label>
                            <label class="flex items-center gap-2 text-ink-secondary cursor-pointer">
                                <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $post->is_pinned)) class="accent-accent">
                                <span>Sematkan di Kolom Edaran Resmi</span>
                            </label>
                            <label class="flex items-center gap-2 text-ink-secondary cursor-pointer">
                                <input type="checkbox" name="is_urgent" value="1" @checked(old('is_urgent', $post->is_urgent)) class="accent-accent">
                                <span>Tandai sebagai Siaran Penting</span>
                            </label>
                        </div>
                    @endif
                </div>

                <!-- Cover Plate Selection / File Upload -->
                <div class="p-5 rounded-[4px] border border-rule bg-surface space-y-3.5">
                    <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                        Visual Sampul Liputan
                    </h2>

                    <div class="overflow-hidden rounded-[3px] border border-rule bg-surface-muted">
                        <img
                            id="cover-preset-preview"
                            src="{{ $post->coverUrl() }}"
                            alt="Pratinjau sampul"
                            class="w-full aspect-[16/10] object-cover"
                        >
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_preset" class="block text-xs font-semibold text-ink">Pilih Ilustrasi Editorial BM3</label>
                        <select id="cover_preset" name="cover_preset" class="editorial-input text-xs">
                            @foreach ($coverPresets as $presetPath => $presetLabel)
                                <option value="{{ $presetPath }}" @selected(old('cover_preset', $post->cover_image) === $presetPath)>
                                    {{ $presetLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_upload" class="block text-xs font-semibold text-ink">Atau Unggah Foto Dokumentasi (JPG/PNG/WebP, maks. 2MB)</label>
                        <input id="cover_upload" type="file" name="cover_upload" accept=".jpg,.jpeg,.png,.webp" class="editorial-input text-xs py-1.5">
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_caption" class="block text-xs font-semibold text-ink">Keterangan Gambar (Caption)</label>
                        <input
                            id="cover_caption"
                            type="text"
                            name="cover_caption"
                            value="{{ old('cover_caption', $post->cover_caption) }}"
                            placeholder="Contoh: Suasana presentasi proyek di Lab PPLG 1..."
                            class="editorial-input text-xs"
                        >
                    </div>
                </div>

                <!-- Workflow Submit Buttons -->
                <div class="p-5 rounded-[4px] border border-rule-strong bg-surface space-y-2.5">
                    @if (auth()->user()->isAdmin())
                        <button type="submit" name="submit_action" value="publish" class="btn-press-primary w-full">
                            Terbitkan Sekarang
                        </button>
                    @else
                        <button type="submit" name="submit_action" value="submit" class="btn-press-primary w-full">
                            Kirim ke Meja Kurasi Pembina
                        </button>
                    @endif

                    <button type="submit" name="submit_action" value="draft" class="btn-press-outline w-full">
                        Simpan sebagai Draf
                    </button>
                </div>

                @if ($isEdit && $post->revisions->isNotEmpty())
                    <div class="p-5 rounded-[4px] border border-rule bg-surface space-y-2.5">
                        <h3 class="font-editorial text-sm font-bold text-ink">Riwayat Status Naskah</h3>
                        <div class="divide-y divide-rule text-xs">
                            @foreach ($post->revisions as $rev)
                                <div class="py-2 first:pt-0 last:pb-0 space-y-0.5">
                                    <div class="font-semibold text-ink">{{ $rev->actor->name }} mengubah status ke {{ $rev->to_status }}</div>
                                    @if ($rev->note)
                                        <div class="text-ink-secondary">{{ $rev->note }}</div>
                                    @endif
                                    <div class="text-ink-muted tabular-nums-mono">{{ $rev->created_at->translatedFormat('d M Y, H:i') }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </form>
    </section>
@endsection
