<?php

use App\Models\Blog;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new #[Title('Blog Editor - Advanced WYSIWYG Workspace')] class extends Component {
    use Toast, WithFileUploads;

    public ?int $blogId = null;
    public string $title = '';
    public string $slug = '';
    public string $category = 'Solar Parks';
    public string $excerpt = '';
    public string $content = '';
    public string $featured_image = '';
    public $cover_image = null;
    public ?string $existingCoverUrl = null;

    public string $status = 'published';
    public bool $is_featured = false;
    public bool $show_on_home = false;
    public string $tagsInput = '';
    public ?int $reading_time = null;
    public string $meta_title = '';
    public string $meta_description = '';
    public ?int $assignedAuthorId = null;

    /**
     * Active View Tab: 'editor' (Visual WYSIWYG), 'preview' (Live Guest preview), 'settings' (Metadata & SEO), 'html' (Raw HTML code)
     */
    public string $activeView = 'editor';

    public function mount(Blog|int|string|null $blog = null): void
    {
        /** @var User $currentUser */
        $currentUser = auth()->user();
        $this->assignedAuthorId = $currentUser->id;

        if ($blog) {
            $existing = $blog instanceof Blog ? $blog : Blog::where('slug', $blog)->orWhere('id', $blog)->firstOrFail();
            abort_unless($existing->canManage($currentUser), 403, 'Unauthorized to edit this blog post.');

            $this->blogId = $existing->id;
            $this->title = $existing->title;
            $this->slug = $existing->slug;
            $this->category = $existing->category ?? 'Solar Parks';
            $this->excerpt = $existing->excerpt ?? '';
            $this->content = $existing->content ?? '';
            $this->featured_image = $existing->featured_image ?? '';
            $this->existingCoverUrl = $existing->getFirstMediaUrl('cover') ?: ($existing->featured_image ?: null);

            $this->status = $existing->status;
            $this->is_featured = (bool) $existing->is_featured;
            $this->show_on_home = (bool) $existing->show_on_home;
            $this->tagsInput = is_array($existing->tags) ? implode(', ', $existing->tags) : '';
            $this->reading_time = $existing->reading_time;
            $this->meta_title = $existing->meta_title ?? '';
            $this->meta_description = $existing->meta_description ?? '';
            $this->assignedAuthorId = $existing->user_id;
        } else {
            $this->content = '';
        }
    }

    public function setView(string $view): void
    {
        $this->activeView = $view;
    }

    public function switchTab(string $tab): void
    {
        $this->setView($tab);
    }

    public function saveBlog(bool $publish = false): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:1000',
            'featured_image' => 'nullable|string|max:500',
            'cover_image' => 'nullable|image|max:10240',
            'tagsInput' => 'nullable|string|max:255',
            'reading_time' => 'nullable|integer|min:1|max:120',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        if ($publish) {
            $this->status = 'published';
        }

        $finalContent = trim($this->content);

        if (empty($finalContent) || $finalContent === '<p><br></p>') {
            $this->error('Article content cannot be empty. Please write your article in the editor.');
            return;
        }

        $tags = array_values(array_filter(array_map('trim', explode(',', $this->tagsInput))));
        $calcReadingTime = $this->reading_time ?: Blog::estimateReadingTime($finalContent);

        /** @var User $currentUser */
        $currentUser = auth()->user();

        if ($this->blogId) {
            $blog = Blog::findOrFail($this->blogId);
            abort_unless($blog->canManage($currentUser), 403, 'Unauthorized to edit this blog.');

            $userId = $currentUser->isSuperAdmin() && $this->assignedAuthorId
                ? $this->assignedAuthorId
                : $blog->user_id;

            $publishedAt = $blog->published_at;
            if ($this->status === 'published' && ! $publishedAt) {
                $publishedAt = now();
            }

            $blog->update([
                'user_id' => $userId,
                'title' => $this->title,
                'category' => $this->category,
                'excerpt' => $this->excerpt ?: null,
                'content' => $finalContent,
                'featured_image' => $this->featured_image ?: null,
                'status' => $this->status,
                'is_featured' => $this->is_featured,
                'show_on_home' => $this->show_on_home,
                'tags' => $tags,
                'reading_time' => $calcReadingTime,
                'published_at' => $publishedAt,
                'meta_title' => $this->meta_title ?: null,
                'meta_description' => $this->meta_description ?: null,
            ]);

            if ($this->cover_image) {
                $blog->addMedia($this->cover_image->getRealPath())
                    ->usingFileName($this->cover_image->getClientOriginalName())
                    ->toMediaCollection('cover');
            }

            $this->success('Article updated successfully.');
        } else {
            $userId = $currentUser->isSuperAdmin() && $this->assignedAuthorId
                ? $this->assignedAuthorId
                : $currentUser->id;

            $publishedAt = $this->status === 'published' ? now() : null;

            $blog = Blog::create([
                'user_id' => $userId,
                'title' => $this->title,
                'category' => $this->category,
                'excerpt' => $this->excerpt ?: null,
                'content' => $finalContent,
                'featured_image' => $this->featured_image ?: null,
                'status' => $this->status,
                'is_featured' => $this->is_featured,
                'show_on_home' => $this->show_on_home,
                'tags' => $tags,
                'reading_time' => $calcReadingTime,
                'published_at' => $publishedAt,
                'meta_title' => $this->meta_title ?: null,
                'meta_description' => $this->meta_description ?: null,
            ]);

            if ($this->cover_image) {
                $blog->addMedia($this->cover_image->getRealPath())
                    ->usingFileName($this->cover_image->getClientOriginalName())
                    ->toMediaCollection('cover');
            }

            $this->blogId = $blog->id;
            $this->slug = $blog->slug;
            $this->success('Article published successfully.');
        }

        $this->redirectRoute('blogs.index', navigate: true);
    }

    public function deleteBlog(): void
    {
        if (! $this->blogId) {
            return;
        }

        $blog = Blog::findOrFail($this->blogId);
        /** @var User $currentUser */
        $currentUser = auth()->user();
        abort_unless($blog->canManage($currentUser), 403, 'Unauthorized to delete this blog.');

        $title = $blog->title;
        $blog->delete();

        $this->success("Article '{$title}' deleted successfully.");
        $this->redirectRoute('blogs.index', navigate: true);
    }

    #[Computed]
    public function currentReadingTime(): int
    {
        return Blog::estimateReadingTime($this->content);
    }

    #[Computed]
    public function totalWordCount(): int
    {
        return str_word_count(strip_tags($this->content));
    }

    #[Computed]
    public function categories(): array
    {
        return [
            'Solar Parks',
            'Rooftop EPC',
            'Policy & Regulations',
            'O&M Insights',
            'Clean Energy Financing',
            'Storage & Innovation',
        ];
    }

    #[Computed]
    public function authorsList()
    {
        /** @var User $currentUser */
        $currentUser = auth()->user();
        if (! $currentUser->isSuperAdmin()) {
            return collect();
        }

        return User::orderBy('name')->get();
    }

    #[Computed]
    public function previewCover(): ?string
    {
        return $this->cover_image ? $this->cover_image->temporaryUrl() : ($this->existingCoverUrl ?: $this->featured_image);
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function previewTags(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->tagsInput))));
    }
}; ?>

<div class="w-full max-w-5xl mx-auto pb-24 space-y-5" x-data="{ activeTab: @entangle('activeView') }">
    <!-- Include Quill WYSIWYG & Cropper Assets -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <!-- Custom Theme Styling for Quill WYSIWYG -->
    <style>
        .ql-toolbar.ql-snow {
            border: 1px solid rgba(150, 150, 150, 0.15) !important;
            border-radius: 16px 16px 0 0 !important;
            background: rgba(255, 255, 255, 0.95);
            padding: 10px 14px !important;
            font-family: inherit !important;
            position: sticky;
            top: 64px;
            z-index: 30;
            backdrop-filter: blur(10px);
        }
        .dark .ql-toolbar.ql-snow {
            background: rgba(24, 24, 27, 0.95) !important;
            border-color: rgba(63, 63, 70, 0.6) !important;
        }
        .dark .ql-snow .ql-stroke {
            stroke: #a1a1aa !important;
        }
        .dark .ql-snow .ql-fill {
            fill: #a1a1aa !important;
        }
        .dark .ql-snow .ql-picker {
            color: #d4d4d8 !important;
        }
        .dark .ql-snow .ql-picker-options {
            background-color: #18181b !important;
            border-color: #3f3f46 !important;
        }
        .ql-container.ql-snow {
            border: 1px solid rgba(150, 150, 150, 0.15) !important;
            border-top: none !important;
            border-radius: 0 0 16px 16px !important;
            font-size: 16px !important;
            font-family: inherit !important;
            min-height: 480px;
            background: transparent;
        }
        .dark .ql-container.ql-snow {
            border-color: rgba(63, 63, 70, 0.6) !important;
            color: #f4f4f5 !important;
        }
        .ql-editor {
            min-height: 480px;
            padding: 24px 28px !important;
            line-height: 1.8 !important;
        }
        .ql-editor h2 {
            font-size: 1.65rem !important;
            font-weight: 800 !important;
            margin-top: 1.5rem !important;
            margin-bottom: 0.75rem !important;
            border-bottom: 1px solid rgba(150,150,150,0.15);
            padding-bottom: 0.5rem;
        }
        .ql-editor h3 {
            font-size: 1.35rem !important;
            font-weight: 700 !important;
            margin-top: 1.25rem !important;
            margin-bottom: 0.5rem !important;
        }
        .ql-editor p {
            margin-bottom: 1.15rem !important;
        }
        .ql-editor blockquote {
            border-left: 4px solid #f59e0b !important;
            padding-left: 16px !important;
            font-style: italic !important;
            margin: 1.25rem 0 !important;
            color: inherit;
        }
        .ql-editor ul, .ql-editor ol {
            padding-left: 1.5rem !important;
            margin-bottom: 1.15rem !important;
        }
        .ql-editor img {
            border-radius: 12px;
            margin: 1rem 0;
            max-width: 100%;
        }
    </style>

    <!-- Alpine.js Component Script for WYSIWYG Editor -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('wysiwygEditor', (initialContent) => ({
                quill: null,
                init() {
                    const toolbarOptions = [
                        [{ 'header': [1, 2, 3, 4, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'align': [] }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'list': 'check' }],
                        [{ 'indent': '-1'}, { 'indent': '+1' }],
                        ['blockquote', 'code-block'],
                        ['link', 'image', 'video'],
                        ['clean']
                    ];

                    this.quill = new Quill(this.$refs.editorContainer, {
                        theme: 'snow',
                        placeholder: 'Start writing your solar insight or paste content here...',
                        modules: {
                            toolbar: {
                                container: toolbarOptions,
                                handlers: {
                                    image: () => {
                                        const url = prompt('Enter Image URL (e.g. https://images.unsplash.com/...):');
                                        if (url) {
                                            const range = this.quill.getSelection(true);
                                            this.quill.insertEmbed(range.index, 'image', url);
                                        }
                                    }
                                }
                            }
                        }
                    });

                    if (initialContent) {
                        this.quill.root.innerHTML = initialContent;
                    }

                    this.quill.on('text-change', () => {
                        const html = this.quill.root.innerHTML;
                        this.$wire.set('content', html, false);
                    });
                },
                insertWidget(type) {
                    let index = 0;
                    const range = this.quill.getSelection();
                    if (range) {
                        index = range.index;
                    } else {
                        index = this.quill.getLength();
                    }
                    let html = '';
                    if (type === 'stat') {
                        html = '<div style="background: linear-gradient(135deg, rgba(22, 163, 74, 0.12), rgba(22, 163, 74, 0.03)); border: 1px solid rgba(22, 163, 74, 0.25); border-radius: 16px; padding: 20px; margin: 24px 0; text-align: center;"><div style="font-size: 32px; font-weight: 800; color: #16a34a; font-family: monospace;">500+ MW</div><div style="font-size: 15px; font-weight: 700; color: currentColor; margin-top: 4px;">Total Solar Track Record</div><div style="font-size: 13px; opacity: 0.75; margin-top: 4px;">Delivered across rooftop, ground-mount, and open access utility installations.</div></div><p><br></p>';
                    } else if (type === 'callout') {
                        html = '<div style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); border-radius: 14px; padding: 18px; margin: 24px 0;"><strong style="color: #2563eb; font-size: 14px; display: block; margin-bottom: 4px;">💡 Technical Note</strong><span style="font-size: 13.5px; opacity: 0.9;">Write your policy takeaway or engineering advice here.</span></div><p><br></p>';
                    } else if (type === 'quote') {
                        html = '<blockquote style="border-left: 4px solid #f59e0b; padding-left: 18px; margin: 24px 0; font-style: italic; font-size: 16px;">"Write a notable quote or key executive takeaway here."<br><strong style="font-size: 13px; color: #d97706; font-style: normal; display: block; margin-top: 6px;">— Industry Expert Name</strong></blockquote><p><br></p>';
                    } else if (type === 'table') {
                        html = '<table style="width: 100%; border-collapse: collapse; margin: 20px 0;"><thead><tr style="background: rgba(150,150,150,0.1);"><th style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">Parameter</th><th style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">Specification</th><th style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">Benefit</th></tr></thead><tbody><tr><td style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">Module Type</td><td style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">N-Type TOPCon Bifacial</td><td style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">+15% Energy Yield</td></tr><tr><td style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">Inverter Efficiency</td><td style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">99.0% Maximum</td><td style="border: 1px solid rgba(150,150,150,0.25); padding: 10px;">Minimal clipping losses</td></tr></tbody></table><p><br></p>';
                    }
                    this.quill.clipboard.dangerouslyPasteHTML(index, html);
                }
            }));
        });
    </script>

    <!-- SLIM UNIFIED TOP HEADER BAR -->
    <div class="flex items-center justify-between gap-3 bg-base-100/90 dark:bg-zinc-900/90 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-base-200 dark:border-zinc-800 shadow-sm sticky top-2 z-40">
        <!-- Back & Story Overview -->
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="{{ route('blogs.index') }}" wire:navigate class="btn btn-ghost btn-xs btn-circle text-gray-500 hover:text-base-content shrink-0" title="Back to All Articles">
                <x-icon name="o-arrow-left" class="w-4 h-4" />
            </a>
            <div class="h-4 w-px bg-base-300 dark:bg-zinc-700 shrink-0"></div>
            <div class="truncate">
                <span class="text-xs font-bold text-base-content truncate block">
                    {{ $title ?: 'Untitled Story' }}
                </span>
            </div>
            <span class="badge {{ $status === 'published' ? 'badge-success text-white' : 'badge-warning text-black' }} badge-xs uppercase font-semibold text-[9px] shrink-0">
                {{ $status }}
            </span>
        </div>

        <!-- CENTER SEGMENTED VIEW SWITCHER -->
        <div class="flex items-center bg-base-200 dark:bg-zinc-800 p-0.5 rounded-xl border border-base-300/60 dark:border-zinc-700/60 text-xs font-medium shrink-0">
            <button
                type="button"
                id="tab-editor-btn"
                @click="activeTab = 'editor'; $wire.setView('editor')"
                class="px-3 py-1 rounded-lg transition flex items-center gap-1.5"
                :class="activeTab === 'editor' ? 'bg-base-100 dark:bg-zinc-900 text-base-content shadow-sm font-bold' : 'text-gray-500 hover:text-base-content'"
            >
                <x-icon name="o-pencil-square" class="w-3.5 h-3.5 text-primary" />
                <span>WYSIWYG Editor</span>
            </button>
            <button
                type="button"
                id="tab-preview-btn"
                @click="activeTab = 'preview'; $wire.setView('preview')"
                class="px-3 py-1 rounded-lg transition flex items-center gap-1.5"
                :class="activeTab === 'preview' ? 'bg-base-100 dark:bg-zinc-900 text-base-content shadow-sm font-bold' : 'text-gray-500 hover:text-base-content'"
            >
                <x-icon name="o-eye" class="w-3.5 h-3.5 text-emerald-500" />
                <span>Live Preview</span>
            </button>
            <button
                type="button"
                id="tab-settings-btn"
                @click="activeTab = 'settings'; $wire.setView('settings')"
                class="px-3 py-1 rounded-lg transition flex items-center gap-1.5"
                :class="activeTab === 'settings' ? 'bg-base-100 dark:bg-zinc-900 text-base-content shadow-sm font-bold' : 'text-gray-500 hover:text-base-content'"
            >
                <x-icon name="o-cog-6-tooth" class="w-3.5 h-3.5 text-amber-500" />
                <span>Settings &amp; SEO</span>
                @if($show_on_home)
                    <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                @endif
            </button>
            <button
                type="button"
                id="tab-html-btn"
                @click="activeTab = 'html'; $wire.setView('html')"
                class="px-2.5 py-1 rounded-lg transition text-gray-500 hover:text-base-content hidden sm:flex items-center gap-1"
                :class="activeTab === 'html' ? 'bg-base-100 dark:bg-zinc-900 text-base-content shadow-sm font-bold' : ''"
                title="HTML Source Code"
            >
                <x-icon name="o-code-bracket" class="w-3.5 h-3.5" />
            </button>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center gap-1.5 shrink-0">
            <button
                type="button"
                wire:click="$set('status', 'draft'); saveBlog(false)"
                class="btn btn-ghost btn-xs text-gray-500 hover:text-base-content font-medium"
            >
                Save Draft
            </button>
            <button
                type="button"
                wire:click="saveBlog(true)"
                class="btn btn-primary btn-xs px-3 shadow-sm font-bold"
            >
                {{ $blogId ? 'Update' : 'Publish' }}
            </button>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- VIEW 1: ADVANCED WORDPRESS-STYLE WYSIWYG EDITOR CANVAS                   -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'editor'" class="max-w-4xl mx-auto space-y-4 pt-2">

        <!-- Title & Subtitle Card (Clean Document Header) -->
        <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between text-xs border-b border-base-200 dark:border-zinc-800 pb-2">
                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-1.5 bg-primary/10 px-2.5 py-0.5 rounded-lg border border-primary/20">
                        <x-icon name="o-tag" class="w-3 h-3 text-primary shrink-0" />
                        <select wire:model.live="category" class="bg-transparent border-0 text-primary text-xs font-bold focus:outline-none p-0 cursor-pointer">
                            @foreach($this->categories as $cat)
                                <option value="{{ $cat }}" class="text-base-content bg-base-100 dark:bg-zinc-900">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <span class="text-gray-400">•</span>
                    <span class="text-gray-400 text-[11px]">{{ $this->currentReadingTime }} min read</span>
                    @if($show_on_home)
                        <span class="text-gray-400">•</span>
                        <span class="text-warning text-[11px] font-semibold flex items-center gap-1">
                            ★ Home Featured
                        </span>
                    @endif
                </div>
                <div class="text-[11px] text-gray-400 font-mono">
                    {{ $this->totalWordCount }} words
                </div>
            </div>

            <!-- Big Headline Input -->
            <input
                type="text"
                wire:model.live.debounce.250ms="title"
                placeholder="Article Headline (e.g. Maximizing Solar ROI for C&I Facilities)..."
                class="w-full bg-transparent border-0 text-2xl sm:text-3xl font-extrabold text-base-content placeholder:text-gray-300 dark:placeholder:text-zinc-700 focus:outline-none p-0 leading-tight"
                required
            />

            <!-- Subtitle / Excerpt Input -->
            <input
                type="text"
                wire:model.live.debounce.250ms="excerpt"
                placeholder="Brief subtitle or excerpt summary for social cards..."
                class="w-full bg-transparent border-0 text-sm italic text-gray-500 placeholder:text-gray-400 focus:outline-none p-0"
            />
        </div>

        <!-- WordPress-Style WYSIWYG Editor Container -->
        <div
            wire:ignore
            x-data="wysiwygEditor(@js($content))"
            class="bg-base-100 dark:bg-zinc-900 rounded-2xl shadow-sm border border-base-200 dark:border-zinc-800 overflow-hidden"
        >
            <!-- Quick Component Insert Bar (WordPress Custom Blocks) -->
            <div class="px-4 py-2 bg-base-200/60 dark:bg-zinc-800/60 border-b border-base-200 dark:border-zinc-800 flex items-center justify-between flex-wrap gap-2 text-xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                    <x-icon name="o-squares-plus" class="w-3.5 h-3.5 text-primary" />
                    Quick Insert Components
                </span>
                <div class="flex items-center gap-1.5">
                    <button type="button" @click="insertWidget('stat')" class="btn btn-ghost btn-xs rounded-lg gap-1 hover:bg-base-300 dark:hover:bg-zinc-700">
                        <x-icon name="o-chart-bar" class="w-3.5 h-3.5 text-emerald-500" />
                        <span>+ Stat Card</span>
                    </button>
                    <button type="button" @click="insertWidget('callout')" class="btn btn-ghost btn-xs rounded-lg gap-1 hover:bg-base-300 dark:hover:bg-zinc-700">
                        <x-icon name="o-information-circle" class="w-3.5 h-3.5 text-blue-500" />
                        <span>+ Callout Box</span>
                    </button>
                    <button type="button" @click="insertWidget('quote')" class="btn btn-ghost btn-xs rounded-lg gap-1 hover:bg-base-300 dark:hover:bg-zinc-700">
                        <x-icon name="o-chat-bubble-left-ellipsis" class="w-3.5 h-3.5 text-amber-500" />
                        <span>+ Pull Quote</span>
                    </button>
                    <button type="button" @click="insertWidget('table')" class="btn btn-ghost btn-xs rounded-lg gap-1 hover:bg-base-300 dark:hover:bg-zinc-700">
                        <x-icon name="o-table-cells" class="w-3.5 h-3.5 text-purple-500" />
                        <span>+ Table</span>
                    </button>
                </div>
            </div>

            <!-- Quill Editor Mount Point -->
            <div x-ref="editorContainer"></div>
        </div>

        <!-- Bottom Word Count & Stats Bar -->
        <div class="flex items-center justify-between text-xs text-gray-400 px-2 font-mono">
            <span>WYSIWYG Mode • Real-time synchronization active</span>
            <span>{{ $this->totalWordCount }} words • {{ $this->currentReadingTime }} min read</span>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- VIEW 2: GUEST THEME LIVE PREVIEW                                         -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'preview'" class="max-w-3xl mx-auto bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-3xl p-6 sm:p-10 shadow-sm space-y-8">
        <div class="border-b border-base-200 dark:border-zinc-800 pb-6">
            <div class="flex items-center gap-2 mb-3">
                <span class="badge badge-primary badge-sm font-bold uppercase text-[10px] tracking-wider">{{ $category }}</span>
                <span class="badge badge-ghost badge-sm text-[10px] font-mono">{{ $this->currentReadingTime }} min read</span>
                @if($is_featured)
                    <span class="badge badge-secondary badge-sm text-[10px]">Spotlight</span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-base-content leading-tight tracking-tight">
                {{ $title ?: 'Untitled Story' }}
            </h1>

            <div class="flex items-center gap-3 mt-4 text-xs text-gray-500">
                <div class="flex items-center gap-2">
                    <div class="avatar placeholder">
                        <div class="bg-primary text-primary-content rounded-full w-6 h-6 text-xs font-bold">
                            <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                    </div>
                    <span class="font-medium text-base-content">{{ auth()->user()->name }}</span>
                </div>
                <span>•</span>
                <span>{{ now()->format('F d, Y') }}</span>
                <span>•</span>
                <span class="text-emerald-500 font-semibold flex items-center gap-1">
                    <x-icon name="o-check-circle" class="w-3.5 h-3.5" /> Verified Insight
                </span>
            </div>
        </div>

        @if($this->previewCover)
            <div class="rounded-2xl overflow-hidden max-h-[380px] w-full border border-base-300 shadow-sm">
                <img src="{{ $this->previewCover }}" alt="Cover" class="w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1509391365360-2e959784a276?auto=format&fit=crop&w=1200&q=80'">
            </div>
        @endif

        @if($excerpt)
            <div class="p-5 rounded-2xl bg-amber-500/10 border-l-4 border-amber-500 text-sm sm:text-base italic font-medium text-base-content leading-relaxed">
                "{{ $excerpt }}"
            </div>
        @endif

        <!-- Rich Content Body rendered in Guest Theme -->
        <div class="prose dark:prose-invert max-w-none text-base leading-relaxed text-base-content">
            {!! $content !!}
        </div>

        <!-- Tags Preview -->
        @if(count($this->previewTags) > 0)
            <div class="flex flex-wrap items-center gap-2 pt-6 border-t border-base-200 dark:border-zinc-800">
                <span class="text-xs font-semibold text-gray-500">Related Tags:</span>
                @foreach($this->previewTags as $t)
                    <span class="badge badge-sm badge-outline font-medium text-xs">#{{ $t }}</span>
                @endforeach
            </div>
        @endif

        <!-- Social Share Bar Preview -->
        <div class="p-4 rounded-2xl bg-base-200/50 dark:bg-zinc-800/50 border border-base-300 dark:border-zinc-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <span class="text-xs font-semibold text-base-content">Share this solar insight:</span>
            <div class="flex items-center gap-2">
                <span class="badge badge-sm bg-[#25D366] text-white border-0">WhatsApp</span>
                <span class="badge badge-sm bg-[#0A66C2] text-white border-0">LinkedIn</span>
                <span class="badge badge-sm bg-black text-white border-0">X / Post</span>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- VIEW 3: ARTICLE DETAILS & SEO SETTINGS (GROUPED IN 2 CLEAN DIVS)          -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'settings'" class="max-w-4xl mx-auto space-y-6">

        <!-- DIV 1: MEDIA, SEO & AUTHOR (FULL WIDTH INPUTS IN EXACT SEQUENCE) -->
        <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm space-y-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 border-b border-base-200 dark:border-zinc-800 pb-2">
                Media, SEO &amp; Article Details
            </h3>

            <!-- 1. Cover Image (Spatie Media Library with Cropper) -->
            <div>
                <label class="block text-xs font-medium text-base-content mb-1">Cover Image</label>
                <x-file
                    wire:model="cover_image"
                    accept="image/png, image/jpeg, image/jpg, image/webp"
                    crop-after-change
                    :crop-config="['aspectRatio' => 16 / 9]"
                    hint="Upload and crop a 16:9 featured cover image (stored via Spatie Media Library)"
                    class="w-full"
                >
                    @if($existingCoverUrl && ! $cover_image)
                        <div class="mt-2 rounded-xl overflow-hidden border border-base-200 dark:border-zinc-800 max-h-48 bg-base-200 w-full relative">
                            <img src="{{ $existingCoverUrl }}" alt="Current Cover" class="w-full h-full object-cover">
                            <div class="absolute bottom-2 left-2 bg-black/70 text-white text-[10px] px-2 py-0.5 rounded font-mono">
                                Current Cover Image
                            </div>
                        </div>
                    @endif
                </x-file>
            </div>

            <!-- 2. SEO Title Override -->
            <div>
                <label class="block text-xs font-medium text-base-content mb-1">SEO Title Override</label>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="meta_title"
                    placeholder="{{ $title ?: 'Custom title for Google search results' }}"
                    class="input input-bordered w-full text-xs"
                />
            </div>

            <!-- 3. Meta Description -->
            <div>
                <label class="block text-xs font-medium text-base-content mb-1">Meta Description</label>
                <textarea
                    wire:model.live.debounce.300ms="meta_description"
                    rows="3"
                    placeholder="Write a concise meta description for search engine snippets (150-160 characters recommended)..."
                    class="textarea textarea-bordered w-full text-xs"
                ></textarea>
            </div>

            <!-- 4. Tags -->
            <div>
                <label class="block text-xs font-medium text-base-content mb-1">Tags (Comma Separated)</label>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="tagsInput"
                    placeholder="e.g. Solar EPC, Rooftop, BESS, Policy, C&I"
                    class="input input-bordered w-full text-xs"
                />
            </div>

            <!-- 5. Author (Only if user has ability to manage blogs for all users) -->
            @if(auth()->user()->isSuperAdmin() && count($this->authorsList) > 0)
                <div>
                    <label class="block text-xs font-medium text-base-content mb-1">Author</label>
                    <select wire:model="assignedAuthorId" class="select select-bordered w-full text-xs font-medium">
                        @foreach($this->authorsList as $authUsr)
                            <option value="{{ $authUsr->id }}">{{ $authUsr->name }} ({{ $authUsr->email }})</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        <!-- DIV 2: PUBLISHING & VISIBILITY CONTROLS -->
        <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 border-b border-base-200 dark:border-zinc-800 pb-2">
                Publishing &amp; Distribution
            </h3>

            <!-- Status -->
            <div>
                <label class="block text-xs font-medium text-base-content mb-1">Status</label>
                <select wire:model="status" class="select select-bordered w-full text-xs font-semibold">
                    <option value="published">🟢 Published (Live on Website)</option>
                    <option value="draft">🟡 Draft (Hidden from Public)</option>
                    <option value="archived">⚫ Archived</option>
                </select>
            </div>

            <!-- Featured on Homepage -->
            <label class="flex items-center justify-between p-3.5 rounded-xl bg-base-200/50 dark:bg-zinc-800/50 border border-base-200 dark:border-zinc-800 cursor-pointer">
                <div>
                    <span class="text-xs font-bold text-base-content flex items-center gap-1.5">
                        🌟 Feature on Homepage
                    </span>
                    <p class="text-[11px] text-gray-500 mt-0.5">Display prominently on the public homepage solar insights carousel/grid.</p>
                </div>
                <input type="checkbox" wire:model="show_on_home" class="toggle toggle-warning toggle-sm" />
            </label>

            <!-- Spotlight Hero Banner -->
            <label class="flex items-center justify-between p-3.5 rounded-xl bg-base-200/50 dark:bg-zinc-800/50 border border-base-200 dark:border-zinc-800 cursor-pointer">
                <div>
                    <span class="text-xs font-bold text-base-content flex items-center gap-1.5">
                        📌 Spotlight Hero Banner
                    </span>
                    <p class="text-[11px] text-gray-500 mt-0.5">Pin this article to the top hero spotlight banner of the Blogs page.</p>
                </div>
                <input type="checkbox" wire:model="is_featured" class="toggle toggle-primary toggle-sm" />
            </label>

            @if($blogId)
                <!-- DIV 3: ARTICLE ACTIONS & DANGER ZONE -->
                <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 border-b border-base-200 dark:border-zinc-800 pb-2">
                        Article Actions
                    </h3>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl bg-base-200/40 dark:bg-zinc-800/40 border border-base-200 dark:border-zinc-800">
                        <div>
                            <span class="text-xs font-bold text-base-content block">Public Article Page</span>
                            <p class="text-[11px] text-gray-500 mt-0.5">Open the public-facing live article in a new tab.</p>
                        </div>
                        <a
                            href="{{ route('guest.blogs.show', $slug) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline btn-xs gap-1.5 shrink-0"
                        >
                            <x-icon name="o-arrow-top-right-on-square" class="w-3.5 h-3.5" />
                            <span>View Public Article</span>
                        </a>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl bg-error/5 border border-error/20">
                        <div>
                            <span class="text-xs font-bold text-error block">Delete this Article</span>
                            <p class="text-[11px] text-gray-500 mt-0.5">Permanently remove this article from the database.</p>
                        </div>
                        <button
                            type="button"
                            wire:confirm="Are you sure you want to permanently delete this article? This action cannot be undone."
                            wire:click="deleteBlog"
                            class="btn btn-error btn-xs text-white gap-1.5 shrink-0"
                        >
                            <x-icon name="o-trash" class="w-3.5 h-3.5" />
                            <span>Delete Article</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- VIEW 4: RAW HTML SOURCE CODE                                             -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'html'" class="max-w-4xl mx-auto bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl p-5 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Raw HTML Code</span>
                <p class="text-[11px] text-gray-400">Directly inspect or modify the HTML markup of the story.</p>
            </div>
            <button type="button" @click="activeTab = 'editor'; $wire.setView('editor')" class="btn btn-xs btn-primary gap-1">
                <x-icon name="o-pencil-square" class="w-3 h-3" /> Back to Visual Editor
            </button>
        </div>
        <textarea
            wire:model.live.debounce.300ms="content"
            rows="20"
            placeholder="<p>Write raw HTML here...</p>"
            class="textarea textarea-bordered w-full font-mono text-xs leading-relaxed"
        ></textarea>
    </div>
</div>
