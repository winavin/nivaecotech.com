<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;
use Modules\Webmail\Models\EmailAccount;
use Modules\Webmail\Services\EmailService;

new #[Layout('layouts.app.employee-sidebar-fullbleed')] #[Title('In-App Webmail')] class extends Component {
    use Toast, WithFileUploads;

    public ?int $selectedAccountId = null;
    public string $currentFolder = 'inbox'; // inbox, sent, trash
    public string $search = '';

    public int $perPage = 20;
    public bool $hasMore = true;

    public ?string $selectedMessageUid = null;
    public array $cachedSingleMessage = [];

    // Mobile: whether to show the sidebar or the reading pane
    public bool $showMobileSidebar = true;

    // Compose Modal
    public bool $composeModal = false;
    public ?int $composeAccountId = null;
    public string $composeTo = '';
    public string $composeCc = '';
    public string $composeBcc = '';
    public string $composeSubject = '';
    public string $composeBody = '';
    public bool $showCcBcc = false;
    public array $attachments = [];

    public function mount(): void
    {
        $defaultAccount = EmailAccount::where('user_id', auth()->id())->where('is_default', true)->first()
            ?? EmailAccount::where('user_id', auth()->id())->first();

        if ($defaultAccount) {
            $this->selectedAccountId = $defaultAccount->id;
            $this->composeAccountId = $defaultAccount->id;
        }
    }

    public function setFolder(string $folder): void
    {
        $this->currentFolder = $folder;
        $this->perPage = 20;
        $this->hasMore = true;
        $this->selectedMessageUid = null;
        $this->cachedSingleMessage = [];
        $this->showMobileSidebar = true;
    }

    public function loadMore(): void
    {
        if ($this->hasMore) {
            $this->perPage += 20;
        }
    }

    public function selectMessage(string $uid, EmailService $emailService): void
    {
        $this->selectedMessageUid = $uid;
        $this->showMobileSidebar = false;
        $account = $this->getSelectedAccount();
        if ($account) {
            $this->cachedSingleMessage = $emailService->fetchSingleEmail($account, $uid, $this->currentFolder) ?? [];
        }
    }

    public function syncMail(EmailService $emailService): void
    {
        $account = $this->getSelectedAccount();

        if (!$account) {
            $this->error('Please add or select an email account first.');
            return;
        }

        try {
            $messages = $emailService->fetchEmails($account, $this->currentFolder, $this->perPage);
            $this->success("Mail sync completed. Loaded " . count($messages) . " messages.");
        } catch (\Exception $e) {
            $this->error("Mail sync error: " . $e->getMessage());
        }
    }

    public function openComposeModal(?string $replyToUid = null, string $type = 'compose', EmailService $emailService = null): void
    {
        $this->reset(['composeTo', 'composeCc', 'composeBcc', 'composeSubject', 'composeBody', 'showCcBcc', 'attachments']);

        if (!$this->composeAccountId) {
            $acc = EmailAccount::where('user_id', auth()->id())->first();
            if ($acc) {
                $this->composeAccountId = $acc->id;
            } else {
                $this->error('Please configure an email account in settings before composing.');
                return;
            }
        }

        if ($replyToUid && $emailService) {
            $account = $this->getSelectedAccount();
            if ($account) {
                $msg = $emailService->fetchSingleEmail($account, $replyToUid, $this->currentFolder);
                if ($msg) {
                    if ($type === 'reply') {
                        $this->composeTo = $msg['from_email'] ?? '';
                        $this->composeSubject = str_starts_with($msg['subject'] ?? '', 'Re:') ? $msg['subject'] : 'Re: ' . ($msg['subject'] ?? '');
                        $this->composeBody = "\n\n--- On " . ($msg['date'] ?? '') . ", " . ($msg['from_name'] ?? '') . " wrote:\n> " . str_replace("\n", "\n> ", $msg['body_plain'] ?? '');
                    } elseif ($type === 'forward') {
                        $this->composeSubject = str_starts_with($msg['subject'] ?? '', 'Fwd:') ? $msg['subject'] : 'Fwd: ' . ($msg['subject'] ?? '');
                        $this->composeBody = "\n\n--- Forwarded Message ---\nFrom: " . ($msg['from_name'] ?? '') . " <" . ($msg['from_email'] ?? '') . ">\nSubject: " . ($msg['subject'] ?? '') . "\n\n" . ($msg['body_plain'] ?? '');
                    }
                }
            }
        }

        $this->composeModal = true;
    }

    public function sendMail(EmailService $emailService): void
    {
        $this->validate([
            'composeAccountId' => 'required|exists:email_accounts,id',
            'composeTo' => 'required',
            'composeSubject' => 'required|string',
            'composeBody' => 'required|string',
        ]);

        $account = EmailAccount::where('user_id', auth()->id())->findOrFail($this->composeAccountId);

        try {
            $emailService->sendEmail($account, [
                'to' => $this->composeTo,
                'cc' => $this->composeCc,
                'bcc' => $this->composeBcc,
                'subject' => $this->composeSubject,
                'body_plain' => $this->composeBody,
                'body_html' => nl2br(e($this->composeBody)),
            ], $this->attachments);

            $this->composeModal = false;
            $this->success('Email sent successfully via ' . $account->email);
        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
        }
    }

    private function getSelectedAccount(): ?EmailAccount
    {
        return EmailAccount::where('user_id', auth()->id())
            ->when($this->selectedAccountId, fn($q) => $q->where('id', $this->selectedAccountId))
            ->first();
    }

    public function with(EmailService $emailService): array
    {
        $accounts = EmailAccount::where('user_id', auth()->id())->get();
        $account = $this->getSelectedAccount();

        $messages = [];
        if ($account) {
            try {
                $messages = $emailService->fetchEmails($account, $this->currentFolder, $this->perPage);
            } catch (\Exception $e) {
                $messages = [];
            }
        }

        $this->hasMore = count($messages) >= $this->perPage;

        if ($this->search && !empty($messages)) {
            $messages = array_filter($messages, function ($msg) {
                $query = strtolower($this->search);
                return str_contains(strtolower($msg['subject'] ?? ''), $query) ||
                       str_contains(strtolower($msg['from_name'] ?? ''), $query) ||
                       str_contains(strtolower($msg['from_email'] ?? ''), $query) ||
                       str_contains(strtolower($msg['to_display'] ?? ''), $query);
            });
        }

        $selectedMessage = null;
        if ($this->selectedMessageUid && !empty($this->cachedSingleMessage)) {
            $selectedMessage = $this->cachedSingleMessage;
        }

        $unreadCount = count(array_filter($messages, fn($m) => !($m['is_read'] ?? true)));

        $groupedMessages = [];
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        foreach (array_values($messages) as $msg) {
            $timestamp = !empty($msg['date']) ? strtotime($msg['date']) : time();
            $msgDate = date('Y-m-d', $timestamp);

            if ($msgDate === $today) {
                $groupLabel = __('Today');
            } elseif ($msgDate === $yesterday) {
                $groupLabel = __('Yesterday');
            } else {
                $groupLabel = date('M j, Y', $timestamp);
            }

            $groupedMessages[$groupLabel][] = $msg;
        }

        return [
            'accounts' => $accounts,
            'messages' => array_values($messages),
            'groupedMessages' => $groupedMessages,
            'selectedMessage' => $selectedMessage,
            'unreadCount' => $unreadCount,
        ];
    }
}; ?>

<div class="h-full flex bg-base-100 dark:bg-zinc-900 overflow-hidden" wire:loading.class="cursor-wait" wire:target="selectMessage, syncMail, setFolder, loadMore" x-data="{ mobileSidebar: @entangle('showMobileSidebar') }">
    <!-- Left Sidebar: Mail Folders & Messages List -->
    <div
        class="bg-base-100 dark:bg-zinc-900 border-e border-base-200 dark:border-zinc-800 p-4 flex flex-col gap-3 shrink-0 overflow-y-auto overflow-x-hidden md:w-72 lg:w-80"
        :class="mobileSidebar ? 'flex w-full' : 'hidden md:flex md:w-72 lg:w-80'"
    >
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-base-content flex items-center gap-2">
                <x-icon name="o-envelope" class="w-6 h-6 text-primary" />
                <span>{{ __('Webmail') }}</span>
            </h2>
            <div class="flex gap-1">
                <button 
                    wire:click="syncMail" 
                    wire:loading.attr="disabled"
                    wire:target="syncMail, setFolder, loadMore, selectedAccountId"
                    class="btn btn-ghost btn-sm text-primary btn-square cursor-pointer"
                    title="{{ __('Sync Mail') }}"
                >
                    <x-icon name="o-arrow-path" class="w-4 h-4" wire:loading.class="animate-spin" wire:target="syncMail, setFolder, loadMore, selectedAccountId" />
                </button>
                <x-button icon="o-cog-6-tooth" class="btn-ghost btn-sm text-primary cursor-pointer" tooltip="{{ __('Accounts') }}" link="{{ route('emails.settings') }}" wire:navigate />
                <x-button icon="o-pencil-square" class="btn-ghost btn-sm text-primary cursor-pointer" tooltip="{{ __('Compose Email') }}" wire:click="openComposeModal" />
            </div>
        </div>

        <x-input placeholder="{{ __('Search emails...') }}" icon="o-magnifying-glass" wire:model.live.debounce.300ms="search" clearable class="input-sm" />

        <!-- Folder Toggle Tabs -->
        <div class="flex p-1 bg-base-200 dark:bg-zinc-800 rounded-lg text-xs font-medium shrink-0">
            <button 
                wire:click="setFolder('inbox')" 
                class="flex-1 py-1.5 px-2 rounded-md transition-all flex items-center justify-center gap-1.5 cursor-pointer {{ $currentFolder === 'inbox' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'text-base-content/60 hover:text-base-content' }}">
                <x-icon name="o-inbox" class="w-3.5 h-3.5" />
                <span>{{ __('Inbox') }}</span>
                @if ($unreadCount > 0)
                    <span class="badge badge-xs {{ $currentFolder === 'inbox' ? 'badge-primary' : 'badge-ghost' }}">{{ $unreadCount }}</span>
                @endif
            </button>
            <button 
                wire:click="setFolder('sent')" 
                class="flex-1 py-1.5 px-2 rounded-md transition-all flex items-center justify-center gap-1.5 cursor-pointer {{ $currentFolder === 'sent' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'text-base-content/60 hover:text-base-content' }}">
                <x-icon name="o-paper-airplane" class="w-3.5 h-3.5" />
                <span>{{ __('Sent') }}</span>
            </button>
            <button 
                wire:click="setFolder('trash')" 
                class="flex-1 py-1.5 px-2 rounded-md transition-all flex items-center justify-center gap-1.5 cursor-pointer {{ $currentFolder === 'trash' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'text-base-content/60 hover:text-base-content' }}">
                <x-icon name="o-trash" class="w-3.5 h-3.5" />
                <span>{{ __('Trash') }}</span>
            </button>
        </div>

        @if ($accounts->isNotEmpty())
            <div class="px-0.5">
                <select wire:model.live="selectedAccountId" class="select select-xs select-bordered w-full text-xs bg-base-100 dark:bg-zinc-900 border-base-200 dark:border-zinc-800 text-base-content/80 rounded-lg cursor-pointer">
                    <option value="">{{ __('All Email Accounts') }}</option>
                    @foreach ($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->email }})</option>
                    @endforeach
                </select>
            </div>
        @endif

        <!-- Message List -->
        <div 
            @scroll.passive.debounce.150ms="if ($el.scrollTop + $el.clientHeight >= $el.scrollHeight - 60 && $wire.hasMore) { $wire.loadMore() }"
            class="flex-1 overflow-y-auto flex flex-col gap-1 pr-0.5"
        >
            @forelse ($groupedMessages as $dateLabel => $msgs)
                <div class="px-1.5 py-1 mt-2 mb-0.5 text-[10px] font-bold tracking-wider text-base-content/50 uppercase flex items-center gap-2">
                    <span>{{ $dateLabel }}</span>
                    <div class="h-px flex-1 bg-base-200 dark:bg-zinc-800"></div>
                </div>
                @foreach ($msgs as $msg)
                    <button 
                        wire:key="email-msg-{{ $msg['uid'] }}"
                        wire:click="selectMessage('{{ $msg['uid'] }}')" 
                        @click="mobileSidebar = false"
                        wire:loading.class="cursor-wait opacity-60"
                        wire:target="selectMessage('{{ $msg['uid'] }}')"
                        class="w-full min-w-0 text-left p-2.5 rounded-xl transition-all flex items-center gap-3 border border-transparent cursor-pointer {{ $selectedMessageUid === $msg['uid'] ? 'bg-primary text-primary-content shadow-sm' : 'hover:bg-base-200 dark:hover:bg-zinc-800/80 text-base-content' }}">
                        
                        <div class="p-2 rounded-lg shrink-0 {{ $selectedMessageUid === $msg['uid'] ? 'bg-primary-content/20 text-primary-content' : 'bg-base-200 dark:bg-zinc-800 text-base-content' }}">
                            <x-icon name="o-envelope" class="w-4 h-4 {{ !($msg['is_read'] ?? true) ? 'text-primary font-bold' : 'opacity-70' }}" />
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1 mb-0.5">
                                <span class="font-bold text-xs truncate {{ !($msg['is_read'] ?? true) ? '' : 'opacity-90' }}">
                                    @if ($currentFolder === 'sent')
                                        To: {{ $msg['to_name'] ?? ($msg['to_display'] ?? ($msg['to'][0] ?? '')) }}
                                    @else
                                        {{ $msg['from_name'] ?: $msg['from_email'] }}
                                    @endif
                                </span>
                                <span class="text-[10px] shrink-0 opacity-70 flex items-center gap-1">
                                    @if (!empty($msg['has_attachments']))
                                        <x-icon name="o-paper-clip" class="w-3 h-3" />
                                    @endif
                                    <span>{{ date('H:i', strtotime($msg['date'] ?? 'now')) }}</span>
                                </span>
                            </div>
                            <div class="text-[11px] truncate opacity-80 font-medium">
                                {{ $msg['subject'] ?: __('(No Subject)') }}
                            </div>
                        </div>
                    </button>
                @endforeach
            @empty
                <div class="text-xs text-base-content/50 px-3 py-6 text-center italic flex flex-col items-center justify-center gap-2">
                    <x-icon name="o-inbox" class="w-8 h-8 opacity-30" />
                    <span>{{ __('No messages found in ') . $currentFolder }}</span>
                </div>
            @endforelse

            <div wire:loading wire:target="loadMore" class="py-3 text-center text-xs text-primary flex items-center justify-center gap-2">
                <x-icon name="o-arrow-path" class="w-4 h-4 animate-spin text-primary" />
                <span>{{ __('Loading older emails...') }}</span>
            </div>
        </div>
    </div>

    <!-- Right Pane: Email Reading Pane -->
    <div
        class="flex-1 bg-base-100 dark:bg-zinc-900 flex-col overflow-hidden min-w-0"
        :class="mobileSidebar ? 'hidden md:flex' : 'flex'"
        wire:loading.class="cursor-wait"
        wire:target="selectMessage"
    >
        <!-- Fetching Indicator -->
        <div wire:loading.flex wire:target="selectMessage" class="h-full flex flex-col items-center justify-center text-center text-base-content/60 my-auto p-6">
            <x-icon name="o-arrow-path" class="w-10 h-10 mb-3 text-primary animate-spin" />
            <p class="font-medium text-sm text-base-content/80">{{ __('Fetching email contents...') }}</p>
            <p class="text-xs text-base-content/50 mt-1">{{ __('Please wait a moment...') }}</p>
        </div>

        <div wire:loading.remove wire:target="selectMessage" class="h-full flex flex-col min-w-0">
            @if ($selectedMessage)
                <!-- Mail Header -->
                <div class="px-4 py-3 md:px-6 md:py-4 border-b border-base-200 dark:border-zinc-800 flex items-center justify-between bg-base-200/30 dark:bg-zinc-900/50">
                    <div class="flex items-center gap-2 md:gap-3 min-w-0">
                        <button
                            class="md:hidden btn btn-ghost btn-sm btn-circle shrink-0 text-base-content hover:bg-base-300 dark:hover:bg-zinc-800 cursor-pointer"
                            @click="mobileSidebar = true"
                            aria-label="{{ __('Back to email list') }}"
                            title="{{ __('Back to email list') }}"
                        >
                            <x-icon name="o-arrow-left" class="w-5 h-5 text-primary" />
                        </button>
                        <div class="p-2 rounded-lg bg-primary/10 text-primary shrink-0">
                            <x-icon name="o-envelope-open" class="w-6 h-6" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-sm md:text-lg text-base-content flex items-center gap-1 md:gap-2 truncate">
                                <span class="truncate">{{ $selectedMessage['subject'] ?? __('(No Subject)') }}</span>
                                <span class="badge badge-sm badge-outline uppercase text-[10px] shrink-0">{{ $currentFolder }}</span>
                            </h3>
                            <p class="text-xs text-base-content/60 truncate flex items-center gap-2">
                                @if ($currentFolder === 'sent')
                                    <span><strong class="text-base-content/80">{{ __('To:') }}</strong> {{ $selectedMessage['to_display'] ?? implode(', ', $selectedMessage['to'] ?? []) }}</span>
                                @else
                                    <span><strong class="text-base-content/80">{{ __('From:') }}</strong> {{ $selectedMessage['from_name'] ?? '' }} &lt;{{ $selectedMessage['from_email'] ?? '' }}&gt;</span>
                                @endif
                                <span class="hidden sm:inline">•</span>
                                <span class="hidden sm:inline">{{ !empty($selectedMessage['date']) ? date('M j, Y H:i', strtotime($selectedMessage['date'])) : '' }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 md:gap-2 shrink-0">
                        <x-button icon="o-arrow-uturn-left" label="{{ __('Reply') }}" wire:click="openComposeModal('{{ $selectedMessage['uid'] }}', 'reply')" class="btn-ghost btn-sm text-xs cursor-pointer" />
                        <x-button icon="o-arrow-right" label="{{ __('Forward') }}" wire:click="openComposeModal('{{ $selectedMessage['uid'] }}', 'forward')" class="btn-ghost btn-sm text-xs cursor-pointer" />
                    </div>
                </div>

                <!-- Email Details & Body Frame -->
                <div class="flex-1 p-3 md:p-6 overflow-y-auto space-y-3 md:space-y-4 bg-base-100/50 dark:bg-zinc-950/20">
                    <div class="px-4 py-2.5 rounded-xl bg-base-200/50 dark:bg-zinc-800/50 border border-base-200 dark:border-zinc-800 text-xs flex flex-wrap items-center justify-between gap-2 text-base-content/70">
                        <div>
                            <span class="font-semibold text-base-content">{{ __('To:') }}</span> {{ implode(', ', $selectedMessage['to'] ?? []) }}
                        </div>
                        <div class="text-[11px] opacity-70">
                            {{ $selectedMessage['date'] ?? '' }}
                        </div>
                    </div>

                    <!-- Primary Email Content -->
                    <div class="p-4 md:p-6 rounded-2xl bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 shadow-xs text-base-content text-sm leading-relaxed overflow-x-auto shrink-0">
                        @if (!empty($selectedMessage['body_html']))
                            <iframe
                                srcdoc="{{ $selectedMessage['body_html'] }}"
                                class="w-full border-0 min-h-[250px] rounded-xl bg-transparent"
                                x-data
                                x-init="$el.onload = () => {
                                    try {
                                        const doc = $el.contentDocument || $el.contentWindow.document;
                                        const isDark = document.documentElement.getAttribute('data-theme') === 'dark'
                                            || document.documentElement.classList.contains('dark')
                                            || window.matchMedia('(prefers-color-scheme: dark)').matches;
                                        if (isDark && doc.body) doc.body.classList.add('dark-mode');
                                        const resize = () => {
                                            if (doc && doc.body) {
                                                const h = Math.max(doc.body.scrollHeight, doc.documentElement.scrollHeight, 250);
                                                $el.style.height = (h + 30) + 'px';
                                            }
                                        };
                                        resize();
                                        setTimeout(resize, 300);
                                        setTimeout(resize, 1000);
                                        if ($el.contentWindow.ResizeObserver && doc.body) {
                                            new $el.contentWindow.ResizeObserver(resize).observe(doc.body);
                                        }
                                    } catch(e) {}
                                }"
                            ></iframe>
                        @else
                            <div class="whitespace-pre-wrap font-sans text-sm text-base-content/90 leading-normal select-text">
                                {!! e($selectedMessage['body_plain'] ?? '') !!}
                            </div>
                        @endif
                    </div>

                    <!-- Quoted Trail / Email Thread History -->
                    @if (!empty($selectedMessage['trail']))
                        <div class="mt-6 space-y-4">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-base-content/50">
                                <x-icon name="o-clock" class="w-4 h-4 text-primary" />
                                <span>{{ __('Email History & Thread') }} ({{ count($selectedMessage['trail']) }})</span>
                                <div class="h-px flex-1 bg-base-200 dark:bg-zinc-800"></div>
                            </div>

                            @foreach ($selectedMessage['trail'] as $index => $trailItem)
                                <div class="rounded-2xl border border-base-200 dark:border-zinc-800 bg-base-100 dark:bg-zinc-900 shadow-xs overflow-hidden">
                                    <div class="px-4 py-3 border-b border-base-200/60 dark:border-zinc-800/60 bg-base-200/40 dark:bg-zinc-800/40 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <x-icon name="o-arrow-uturn-left" class="w-4 h-4 text-primary shrink-0" />
                                            <span class="text-xs font-semibold text-base-content/90 truncate">
                                                {{ $trailItem['header'] ?: __('Quoted Email Trail') }}
                                            </span>
                                        </div>
                                        @if (!empty($trailItem['date']))
                                            <span class="text-xs text-base-content/50 shrink-0">{{ $trailItem['date'] }}</span>
                                        @endif
                                    </div>

                                    <div class="p-4 bg-base-100 dark:bg-zinc-900 text-xs leading-relaxed">
                                        @if (!empty($trailItem['html']))
                                            <iframe
                                                srcdoc="{{ $trailItem['html'] }}"
                                                class="w-full border-0 min-h-[150px] rounded-lg bg-transparent"
                                                x-data
                                                x-init="$el.onload = () => {
                                                    try {
                                                        const doc = $el.contentDocument || $el.contentWindow.document;
                                                        const isDark = document.documentElement.getAttribute('data-theme') === 'dark'
                                                            || document.documentElement.classList.contains('dark')
                                                            || window.matchMedia('(prefers-color-scheme: dark)').matches;
                                                        if (isDark && doc.body) doc.body.classList.add('dark-mode');
                                                        const resize = () => {
                                                            if (doc && doc.body) {
                                                                const h = Math.max(doc.body.scrollHeight, doc.documentElement.scrollHeight, 150);
                                                                $el.style.height = (h + 30) + 'px';
                                                            }
                                                        };
                                                        resize();
                                                        setTimeout(resize, 300);
                                                        setTimeout(resize, 1000);
                                                        if ($el.contentWindow.ResizeObserver && doc.body) {
                                                            new $el.contentWindow.ResizeObserver(resize).observe(doc.body);
                                                        }
                                                    } catch(e) {}
                                                }"
                                            ></iframe>
                                        @else
                                            <div class="whitespace-pre-wrap font-sans text-xs text-base-content/80 select-text">
                                                {!! e($trailItem['plain'] ?? '') !!}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="h-full flex flex-col items-center justify-center text-center text-base-content/50 my-auto p-6">
                    <x-icon name="o-envelope-open" class="w-12 h-12 mb-2 text-base-content/30" />
                    <p class="font-medium text-sm text-base-content/70">{{ __('No email selected.') }}</p>
                    <p class="text-xs text-base-content/50 mt-1">{{ __('Select an email from the left list to view its details.') }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Compose Modal -->
    <x-modal wire:model="composeModal" title="{{ __('Compose Email') }}" class="backdrop-blur">
        <form wire:submit="sendMail" class="space-y-3">
            @if ($accounts->count() > 1)
                <x-select label="{{ __('From Account') }}" wire:model="composeAccountId" :options="$accounts->pluck('email', 'id')->map(fn($email, $id) => ['id' => $id, 'name' => $email])" required />
            @endif

            <x-input label="{{ __('To') }}" wire:model="composeTo" placeholder="recipient@domain.com" required />

            <div class="flex justify-end">
                <button type="button" wire:click="$toggle('showCcBcc')" class="text-xs text-primary underline cursor-pointer">
                    {{ $showCcBcc ? __('Hide CC/BCC') : __('+ Add CC/BCC') }}
                </button>
            </div>

            @if ($showCcBcc)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <x-input label="{{ __('CC') }}" wire:model="composeCc" placeholder="cc@domain.com" />
                    <x-input label="{{ __('BCC') }}" wire:model="composeBcc" placeholder="bcc@domain.com" />
                </div>
            @endif

            <x-input label="{{ __('Subject') }}" wire:model="composeSubject" placeholder="{{ __('Email subject...') }}" required />

            <div>
                <label class="label text-xs font-semibold text-base-content/80">{{ __('Message Body') }}</label>
                <textarea wire:model="composeBody" rows="7" class="textarea textarea-bordered w-full text-sm font-sans bg-base-100 dark:bg-zinc-900 border-base-300 dark:border-zinc-700" placeholder="{{ __('Type your email message...') }}" required></textarea>
            </div>

            <div>
                <label class="label text-xs font-semibold text-base-content/80">{{ __('Attach Files') }}</label>
                <input type="file" wire:model="attachments" multiple class="file-input file-input-sm file-input-bordered w-full bg-base-100 dark:bg-zinc-900 cursor-pointer" />
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-base-200 dark:border-zinc-800">
                <x-button label="{{ __('Cancel') }}" wire:click="$set('composeModal', false)" class="btn-ghost btn-sm cursor-pointer" />
                <x-button type="submit" label="{{ __('Send Email') }}" icon="o-paper-airplane" class="btn-primary btn-sm cursor-pointer" wire:loading.attr="disabled" />
            </div>
        </form>
    </x-modal>
</div>
