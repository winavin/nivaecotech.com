<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Webmail\Models\EmailAccount;
use Modules\Webmail\Models\EmailMessage;
use Modules\Webmail\Services\EmailService;

new #[Layout('layouts.app.sidebar')] #[Title('In-App Webmail')] class extends Component {
    use WithFileUploads;

    public ?int $selectedAccountId = null;
    public string $currentFolder = 'inbox'; // inbox, sent, starred, trash, drafts
    public string $search = '';

    public ?int $selectedMessageId = null;
    public array $selectedMessageIds = [];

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

    public bool $isSyncing = false;
    public string $syncMessage = '';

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
        $this->selectedMessageId = null;
        $this->selectedMessageIds = [];
    }

    public function selectMessage(int $id): void
    {
        $this->selectedMessageId = $id;
        $message = EmailMessage::find($id);
        if ($message && !$message->is_read) {
            $message->update(['is_read' => true]);
        }
    }

    public function toggleStar(int $id): void
    {
        $message = EmailMessage::find($id);
        if ($message) {
            $message->update(['is_starred' => !$message->is_starred]);
        }
    }

    public function syncMail(EmailService $emailService): void
    {
        $account = EmailAccount::where('user_id', auth()->id())
            ->when($this->selectedAccountId, fn($q) => $q->where('id', $this->selectedAccountId))
            ->first();

        if (!$account) {
            session()->flash('error', 'Please add or select an email account first.');
            return;
        }

        try {
            $count = $emailService->fetchEmails($account);
            session()->flash('success', "Mail sync completed. {$count} new messages fetched.");
        } catch (\Exception $e) {
            session()->flash('error', "Mail sync error: " . $e->getMessage());
        }
    }

    public function openComposeModal(?int $replyToMessageId = null, string $type = 'compose'): void
    {
        $this->reset(['composeTo', 'composeCc', 'composeBcc', 'composeSubject', 'composeBody', 'showCcBcc', 'attachments']);

        if (!$this->composeAccountId) {
            $acc = EmailAccount::where('user_id', auth()->id())->first();
            if ($acc) {
                $this->composeAccountId = $acc->id;
            } else {
                session()->flash('error', 'Please configure an email account in settings before composing.');
                return;
            }
        }

        if ($replyToMessageId) {
            $msg = EmailMessage::find($replyToMessageId);
            if ($msg) {
                if ($type === 'reply') {
                    $this->composeTo = $msg->from_email;
                    $this->composeSubject = str_starts_with($msg->subject ?? '', 'Re:') ? $msg->subject : 'Re: ' . $msg->subject;
                    $this->composeBody = "\n\n--- On " . ($msg->date ? $msg->date->format('Y-m-d H:i') : '') . ", " . $msg->from_name . " wrote:\n> " . str_replace("\n", "\n> ", $msg->body_plain ?? '');
                } elseif ($type === 'forward') {
                    $this->composeSubject = str_starts_with($msg->subject ?? '', 'Fwd:') ? $msg->subject : 'Fwd: ' . $msg->subject;
                    $this->composeBody = "\n\n--- Forwarded Message ---\nFrom: " . $msg->from_name . " <" . $msg->from_email . ">\nSubject: " . $msg->subject . "\n\n" . ($msg->body_plain ?? '');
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
            session()->flash('success', 'Email sent successfully via ' . $account->email);
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    public function moveToFolder(string $folder, ?int $id = null): void
    {
        $ids = $id ? [$id] : $this->selectedMessageIds;
        if (!empty($ids)) {
            EmailMessage::whereIn('id', $ids)->update(['folder' => $folder]);
            $this->selectedMessageIds = [];
            if ($id === $this->selectedMessageId) {
                $this->selectedMessageId = null;
            }
        }
    }

    public function deletePermanently(?int $id = null): void
    {
        $ids = $id ? [$id] : $this->selectedMessageIds;
        if (!empty($ids)) {
            EmailMessage::whereIn('id', $ids)->delete();
            $this->selectedMessageIds = [];
            if ($id === $this->selectedMessageId) {
                $this->selectedMessageId = null;
            }
        }
    }

    public function with(): array
    {
        $accounts = EmailAccount::where('user_id', auth()->id())->get();

        $messagesQuery = EmailMessage::whereHas('account', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->when($this->selectedAccountId, fn($q) => $q->where('email_account_id', $this->selectedAccountId));

        if ($this->currentFolder === 'starred') {
            $messagesQuery->where('is_starred', true);
        } else {
            $messagesQuery->where('folder', $this->currentFolder);
        }

        if ($this->search) {
            $messagesQuery->where(function ($q) {
                $q->where('subject', 'like', '%' . $this->search . '%')
                  ->orWhere('from_name', 'like', '%' . $this->search . '%')
                  ->orWhere('from_email', 'like', '%' . $this->search . '%')
                  ->orWhere('body_plain', 'like', '%' . $this->search . '%');
            });
        }

        $messages = $messagesQuery->orderBy('date', 'desc')->get();
        $selectedMessage = $this->selectedMessageId ? EmailMessage::with('attachments')->find($this->selectedMessageId) : null;

        $unreadCount = EmailMessage::whereHas('account', fn($q) => $q->where('user_id', auth()->id()))
            ->where('folder', 'inbox')
            ->where('is_read', false)
            ->count();

        return [
            'accounts' => $accounts,
            'messages' => $messages,
            'selectedMessage' => $selectedMessage,
            'unreadCount' => $unreadCount,
        ];
    }
}; ?>

<div class="h-[calc(100vh-5rem)] flex flex-col p-4 space-y-4">
    {{-- Header Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 bg-base-100 dark:bg-zinc-800 p-4 rounded-xl border border-base-200 dark:border-zinc-700 shadow-sm">
        <div class="flex items-center gap-3">
            <x-icon name="o-envelope" class="w-8 h-8 text-primary" />
            <div>
                <h1 class="text-xl font-bold leading-tight">In-App Webmail</h1>
                <p class="text-xs text-zinc-500">Operate custom SMTP & IMAP/POP3 emails directly inside your app</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($accounts->isNotEmpty())
                <select wire:model.live="selectedAccountId" class="select select-sm select-bordered">
                    <option value="">All Accounts</option>
                    @foreach ($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->email }})</option>
                    @endforeach
                </select>
            @endif

            <x-button label="Sync Mail" icon="o-arrow-path" wire:click="syncMail" class="btn-ghost btn-sm text-info" wire:loading.attr="disabled" />
            <x-button label="Account Settings" icon="o-cog-6-tooth" link="{{ route('emails.settings') }}" wire:navigate class="btn-ghost btn-sm" />
            <x-button label="Compose Email" icon="o-paper-airplane" wire:click="openComposeModal" class="btn-primary btn-sm" />
        </div>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success py-2 text-xs shadow-sm">
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-error py-2 text-xs shadow-sm">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Main Mail Grid Layout --}}
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 gap-4 overflow-hidden">
        {{-- Sidebar Folders --}}
        <div class="lg:col-span-2 bg-base-100 dark:bg-zinc-800 rounded-xl p-3 border border-base-200 dark:border-zinc-700 flex flex-col justify-between">
            <div class="space-y-1">
                <button wire:click="setFolder('inbox')" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg transition {{ $currentFolder === 'inbox' ? 'bg-primary text-primary-content' : 'hover:bg-base-200 dark:hover:bg-zinc-700' }}">
                    <span class="flex items-center gap-2">
                        <x-icon name="o-inbox" class="w-4 h-4" /> Inbox
                    </span>
                    @if ($unreadCount > 0)
                        <span class="badge badge-sm {{ $currentFolder === 'inbox' ? 'badge-neutral' : 'badge-primary' }}">{{ $unreadCount }}</span>
                    @endif
                </button>

                <button wire:click="setFolder('starred')" class="w-full flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-lg transition {{ $currentFolder === 'starred' ? 'bg-primary text-primary-content' : 'hover:bg-base-200 dark:hover:bg-zinc-700' }}">
                    <x-icon name="o-star" class="w-4 h-4" /> Starred
                </button>

                <button wire:click="setFolder('sent')" class="w-full flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-lg transition {{ $currentFolder === 'sent' ? 'bg-primary text-primary-content' : 'hover:bg-base-200 dark:hover:bg-zinc-700' }}">
                    <x-icon name="o-paper-airplane" class="w-4 h-4" /> Sent
                </button>

                <button wire:click="setFolder('trash')" class="w-full flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-lg transition {{ $currentFolder === 'trash' ? 'bg-primary text-primary-content' : 'hover:bg-base-200 dark:hover:bg-zinc-700' }}">
                    <x-icon name="o-trash" class="w-4 h-4" /> Trash
                </button>
            </div>

            <div class="pt-4 border-t border-base-200 dark:border-zinc-700 text-center">
                <span class="text-[10px] uppercase font-bold text-zinc-400">Non-Native Webmail Client</span>
            </div>
        </div>

        {{-- Email List Column --}}
        <div class="lg:col-span-4 bg-base-100 dark:bg-zinc-800 rounded-xl p-3 border border-base-200 dark:border-zinc-700 flex flex-col h-full overflow-hidden">
            {{-- Search Bar --}}
            <div class="mb-3">
                <x-input wire:model.live.debounce.300ms="search" placeholder="Search emails..." icon="o-magnifying-glass" class="input-sm w-full" />
            </div>

            {{-- Message List --}}
            <div class="flex-1 overflow-y-auto space-y-2 pr-1">
                @forelse ($messages as $msg)
                    <div wire:click="selectMessage({{ $msg->id }})" 
                        class="p-3 rounded-lg border transition cursor-pointer {{ $selectedMessageId === $msg->id ? 'border-primary bg-primary/5 dark:bg-primary/10' : 'border-base-200 dark:border-zinc-700 hover:bg-base-200/50 dark:hover:bg-zinc-700/50' }} {{ !$msg->is_read ? 'font-bold bg-base-200/30' : 'opacity-80' }}">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="truncate max-w-[160px]">{{ $msg->from_name ?: $msg->from_email }}</span>
                            <div class="flex items-center gap-1 text-[11px] text-zinc-400">
                                @if ($msg->has_attachments)
                                    <x-icon name="o-paper-clip" class="w-3 h-3" />
                                @endif
                                <span>{{ $msg->date ? $msg->date->format('M d') : '' }}</span>
                            </div>
                        </div>
                        <h4 class="text-sm truncate mb-1">{{ $msg->subject ?: '(No Subject)' }}</h4>
                        <p class="text-xs text-zinc-500 line-clamp-1 font-normal">{{ Str::limit(strip_tags($msg->body_plain ?: $msg->body_html), 70) }}</p>
                        
                        <div class="flex items-center justify-between mt-2 pt-1 border-t border-base-200/50 dark:border-zinc-700/50">
                            <button type="button" wire:click.stop="toggleStar({{ $msg->id }})" class="text-xs hover:scale-110 transition">
                                <x-icon name="o-star" class="w-4 h-4 {{ $msg->is_starred ? 'text-amber-400 fill-amber-400' : 'text-zinc-400' }}" />
                            </button>
                            <span class="text-[10px] text-zinc-400 uppercase font-mono">{{ $msg->folder }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-zinc-400">
                        <x-icon name="o-inbox" class="w-10 h-10 mx-auto mb-2 opacity-30" />
                        <p class="text-sm">No messages found in {{ $currentFolder }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Reading Pane --}}
        <div class="lg:col-span-6 bg-base-100 dark:bg-zinc-800 rounded-xl p-4 border border-base-200 dark:border-zinc-700 flex flex-col h-full overflow-hidden">
            @if ($selectedMessage)
                <div class="flex items-center justify-between pb-3 border-b border-base-200 dark:border-zinc-700 mb-4">
                    <div class="flex items-center gap-2">
                        <x-button icon="o-arrow-uturn-left" label="Reply" wire:click="openComposeModal({{ $selectedMessage->id }}, 'reply')" class="btn-ghost btn-xs" />
                        <x-button icon="o-arrow-right" label="Forward" wire:click="openComposeModal({{ $selectedMessage->id }}, 'forward')" class="btn-ghost btn-xs" />
                    </div>
                    <div class="flex items-center gap-1">
                        @if ($selectedMessage->folder !== 'trash')
                            <x-button icon="o-trash" wire:click="moveToFolder('trash', {{ $selectedMessage->id }})" tooltip="Move to Trash" class="btn-ghost btn-xs text-error" />
                        @else
                            <x-button icon="o-arrow-path-left" wire:click="moveToFolder('inbox', {{ $selectedMessage->id }})" tooltip="Restore to Inbox" class="btn-ghost btn-xs text-success" />
                            <x-button icon="o-trash" wire:click="deletePermanently({{ $selectedMessage->id }})" wire:confirm="Permanently delete message?" tooltip="Delete Forever" class="btn-ghost btn-xs text-error" />
                        @endif
                    </div>
                </div>

                <div class="space-y-3 mb-4">
                    <h2 class="text-lg font-bold">{{ $selectedMessage->subject ?: '(No Subject)' }}</h2>
                    <div class="flex items-center justify-between bg-base-200/50 dark:bg-zinc-900 p-3 rounded-lg text-xs">
                        <div>
                            <p><span class="font-bold">From:</span> {{ $selectedMessage->from_name }} &lt;{{ $selectedMessage->from_email }}&gt;</p>
                            <p><span class="font-bold">To:</span> {{ implode(', ', $selectedMessage->to ?? []) }}</p>
                        </div>
                        <span class="text-zinc-400">{{ $selectedMessage->date ? $selectedMessage->date->format('M d, Y H:i A') : '' }}</span>
                    </div>
                </div>

                @if ($selectedMessage->attachments->isNotEmpty())
                    <div class="p-3 bg-base-200/30 rounded-lg mb-4 space-y-2">
                        <span class="text-xs font-bold flex items-center gap-1">
                            <x-icon name="o-paper-clip" class="w-3.5 h-3.5" /> Attachments ({{ $selectedMessage->attachments->count() }})
                        </span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($selectedMessage->attachments as $att)
                                <a href="{{ Storage::disk('public')->url($att->file_path) }}" target="_blank" download class="btn btn-xs btn-outline gap-1">
                                    <x-icon name="o-arrow-down-tray" class="w-3 h-3" /> {{ $att->filename }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Email HTML Body Frame --}}
                <div class="flex-1 overflow-y-auto p-4 bg-white dark:bg-zinc-900 rounded-lg border border-base-200 dark:border-zinc-700 text-black dark:text-zinc-100 text-sm leading-relaxed">
                    @if ($selectedMessage->body_html)
                        {!! $selectedMessage->body_html !!}
                    @else
                        <pre class="whitespace-pre-wrap font-sans">{!! e($selectedMessage->body_plain) !!}</pre>
                    @endif
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-zinc-400">
                    <x-icon name="o-envelope-open" class="w-16 h-16 opacity-30 mb-3" />
                    <p class="text-sm">Select an email from the list to preview</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Compose Modal --}}
    <x-modal wire:model="composeModal" title="Compose New Email" class="backdrop-blur">
        <form wire:submit="sendMail" class="space-y-3">
            @if ($accounts->count() > 1)
                <x-select label="From Account" wire:model="composeAccountId" :options="$accounts->pluck('email', 'id')->map(fn($email, $id) => ['id' => $id, 'name' => $email])" required />
            @endif

            <x-input label="To" wire:model="composeTo" placeholder="recipient@domain.com" required />

            <div class="flex justify-end">
                <button type="button" wire:click="$toggle('showCcBcc')" class="text-xs text-primary underline">
                    {{ $showCcBcc ? 'Hide CC/BCC' : '+ Add CC/BCC' }}
                </button>
            </div>

            @if ($showCcBcc)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <x-input label="CC" wire:model="composeCc" placeholder="cc@domain.com" />
                    <x-input label="BCC" wire:model="composeBcc" placeholder="bcc@domain.com" />
                </div>
            @endif

            <x-input label="Subject" wire:model="composeSubject" placeholder="Email subject..." required />

            <div>
                <label class="label text-xs font-semibold">Message Body</label>
                <textarea wire:model="composeBody" rows="8" class="textarea textarea-bordered w-full text-sm font-sans" placeholder="Type your email message..." required></textarea>
            </div>

            <div>
                <label class="label text-xs font-semibold">Attach Files</label>
                <input type="file" wire:model="attachments" multiple class="file-input file-input-sm file-input-bordered w-full" />
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-base-200 dark:border-zinc-700">
                <x-button label="Cancel" wire:click="$set('composeModal', false)" class="btn-ghost btn-sm" />
                <x-button type="submit" label="Send Email" icon="o-paper-airplane" class="btn-primary btn-sm" wire:loading.attr="disabled" />
            </div>
        </form>
    </x-modal>
</div>
