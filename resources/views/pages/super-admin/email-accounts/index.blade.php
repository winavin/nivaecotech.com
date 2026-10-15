<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;
use Modules\Webmail\Models\EmailAccount;
use Modules\Webmail\Services\EmailService;

new #[Layout('layouts.app.employee-sidebar-fullbleed')] #[Title('Email Account Settings')] class extends Component {
    use Toast;

    public bool $accountModal = false;
    public ?int $editingAccountId = null;

    public string $name = '';
    public string $email = '';
    public string $preset = 'custom';

    // SMTP
    public string $smtp_host = '';
    public int $smtp_port = 587;
    public string $smtp_encryption = 'tls';
    public string $smtp_username = '';
    public string $smtp_password = '';

    // Incoming (IMAP / POP3)
    public string $protocol = 'imap';
    public string $incoming_host = '';
    public int $incoming_port = 993;
    public string $incoming_encryption = 'ssl';
    public string $incoming_username = '';
    public string $incoming_password = '';

    public bool $is_active = true;
    public bool $is_default = false;

    public string $testingStatus = '';
    public string $testingError = '';

    public function mount(): void
    {
        //
    }

    public function applyPreset(string $presetName): void
    {
        $this->preset = $presetName;
        if ($presetName === 'gmail') {
            $this->smtp_host = 'smtp.gmail.com';
            $this->smtp_port = 587;
            $this->smtp_encryption = 'tls';
            $this->protocol = 'imap';
            $this->incoming_host = 'imap.gmail.com';
            $this->incoming_port = 993;
            $this->incoming_encryption = 'ssl';
        } elseif ($presetName === 'outlook') {
            $this->smtp_host = 'smtp.office365.com';
            $this->smtp_port = 587;
            $this->smtp_encryption = 'tls';
            $this->protocol = 'imap';
            $this->incoming_host = 'outlook.office365.com';
            $this->incoming_port = 993;
            $this->incoming_encryption = 'ssl';
        }
    }

    public function openCreateModal(): void
    {
        $this->reset(['editingAccountId', 'name', 'email', 'preset', 'smtp_host', 'smtp_port', 'smtp_encryption', 'smtp_username', 'smtp_password', 'protocol', 'incoming_host', 'incoming_port', 'incoming_encryption', 'incoming_username', 'incoming_password', 'is_active', 'is_default', 'testingStatus', 'testingError']);
        $this->preset = 'custom';
        $this->accountModal = true;
    }

    public function openEditModal(int $id): void
    {
        $account = EmailAccount::where('user_id', auth()->id())->findOrFail($id);
        $this->editingAccountId = $account->id;
        $this->name = $account->name;
        $this->email = $account->email;
        $this->smtp_host = $account->smtp_host;
        $this->smtp_port = $account->smtp_port;
        $this->smtp_encryption = $account->smtp_encryption;
        $this->smtp_username = $account->smtp_username;
        $this->smtp_password = $account->smtp_password;
        $this->protocol = $account->protocol;
        $this->incoming_host = $account->incoming_host;
        $this->incoming_port = $account->incoming_port;
        $this->incoming_encryption = $account->incoming_encryption;
        $this->incoming_username = $account->incoming_username;
        $this->incoming_password = $account->incoming_password;
        $this->is_active = $account->is_active;
        $this->is_default = $account->is_default;
        $this->testingStatus = '';
        $this->testingError = '';
        $this->accountModal = true;
    }

    public function testConnections(EmailService $emailService): void
    {
        $this->validate([
            'email' => 'required|email',
            'smtp_host' => 'required',
            'smtp_port' => 'required|numeric',
            'smtp_username' => 'required',
            'smtp_password' => 'required',
            'incoming_host' => 'required',
            'incoming_port' => 'required|numeric',
            'incoming_username' => 'required',
            'incoming_password' => 'required',
        ]);

        $this->testingStatus = 'Testing SMTP & Incoming connections...';
        $this->testingError = '';

        try {
            $emailService->testSmtpConnection([
                'smtp_host' => $this->smtp_host,
                'smtp_port' => $this->smtp_port,
                'smtp_encryption' => $this->smtp_encryption,
                'smtp_username' => $this->smtp_username,
                'smtp_password' => $this->smtp_password,
            ]);

            $emailService->testIncomingConnection([
                'protocol' => $this->protocol,
                'incoming_host' => $this->incoming_host,
                'incoming_port' => $this->incoming_port,
                'incoming_encryption' => $this->incoming_encryption,
                'incoming_username' => $this->incoming_username,
                'incoming_password' => $this->incoming_password,
            ]);

            $this->testingStatus = 'Connection successful! Both SMTP and ' . strtoupper($this->protocol) . ' verified.';
        } catch (\Exception $e) {
            $this->testingStatus = '';
            $this->testingError = $e->getMessage();
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'smtp_host' => 'required|string',
            'smtp_port' => 'required|integer',
            'smtp_encryption' => 'required|string',
            'smtp_username' => 'required|string',
            'smtp_password' => 'required|string',
            'protocol' => 'required|in:imap,pop3',
            'incoming_host' => 'required|string',
            'incoming_port' => 'required|integer',
            'incoming_encryption' => 'required|string',
            'incoming_username' => 'required|string',
            'incoming_password' => 'required|string',
        ]);

        if ($this->is_default) {
            EmailAccount::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        $data = [
            'user_id' => auth()->id(),
            'name' => $this->name,
            'email' => $this->email,
            'smtp_host' => $this->smtp_host,
            'smtp_port' => $this->smtp_port,
            'smtp_encryption' => $this->smtp_encryption,
            'smtp_username' => $this->smtp_username,
            'smtp_password' => $this->smtp_password,
            'protocol' => $this->protocol,
            'incoming_host' => $this->incoming_host,
            'incoming_port' => $this->incoming_port,
            'incoming_encryption' => $this->incoming_encryption,
            'incoming_username' => $this->incoming_username,
            'incoming_password' => $this->incoming_password,
            'is_active' => $this->is_active,
            'is_default' => $this->is_default,
        ];

        if ($this->editingAccountId) {
            $account = EmailAccount::where('user_id', auth()->id())->findOrFail($this->editingAccountId);
            $account->update($data);
            $this->success('Email account updated successfully.');
        } else {
            if (EmailAccount::where('user_id', auth()->id())->count() === 0) {
                $data['is_default'] = true;
            }
            EmailAccount::create($data);
            $this->success('Email account created successfully.');
        }

        $this->accountModal = false;
    }

    public function setDefault(int $id): void
    {
        EmailAccount::where('user_id', auth()->id())->update(['is_default' => false]);
        EmailAccount::where('user_id', auth()->id())->where('id', $id)->update(['is_default' => true]);
        $this->success('Default email account updated.');
    }

    public function deleteAccount(int $id): void
    {
        EmailAccount::where('user_id', auth()->id())->where('id', $id)->delete();
        $this->success('Email account deleted.');
    }

    public function with(): array
    {
        return [
            'accounts' => EmailAccount::where('user_id', auth()->id())->get(),
        ];
    }
}; ?>

<div class="h-full flex flex-col bg-base-100 dark:bg-zinc-900 overflow-hidden">
    <!-- Header Bar -->
    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-base-200 dark:border-zinc-800 flex items-center justify-between bg-base-200/30 dark:bg-zinc-900/50 shrink-0">
        <div class="flex items-center gap-3">
            <div class="p-2 rounded-lg bg-primary/10 text-primary shrink-0">
                <x-icon name="o-cog-6-tooth" class="w-6 h-6" />
            </div>
            <div>
                <h1 class="text-base md:text-lg font-bold text-base-content leading-tight">{{ __('Email Account Settings') }}</h1>
                <p class="text-xs text-base-content/60">{{ __('Manage SMTP and IMAP/POP3 email configurations') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <x-button label="{{ __('Back to Webmail') }}" icon="o-arrow-left" link="{{ route('emails.index') }}" wire:navigate class="btn-ghost btn-sm text-xs" />
            <x-button label="{{ __('Add Account') }}" icon="o-plus" wire:click="openCreateModal" class="btn-primary btn-sm text-xs" />
        </div>
    </div>

    <!-- Main Content Grid / Card List Area -->
    <div class="flex-1 p-4 md:p-6 overflow-y-auto bg-base-100/50 dark:bg-zinc-950/20">
        <div class="max-w-5xl mx-auto space-y-4">
            @if ($accounts->isEmpty())
                <div class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl p-8 text-center flex flex-col items-center justify-center my-8 shadow-xs">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-3">
                        <x-icon name="o-envelope-open" class="w-6 h-6" />
                    </div>
                    <h3 class="text-base font-bold text-base-content mb-1">{{ __('No Email Accounts Configured') }}</h3>
                    <p class="text-xs text-base-content/60 max-w-md mb-4">{{ __('Add your SMTP and IMAP/POP3 email server credentials to send and receive emails directly within the webmail client.') }}</p>
                    <x-button label="{{ __('Add First Account') }}" icon="o-plus" wire:click="openCreateModal" class="btn-primary btn-sm" />
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($accounts as $acc)
                        <div wire:key="account-card-{{ $acc->id }}" class="bg-base-100 dark:bg-zinc-900 border border-base-200 dark:border-zinc-800 rounded-2xl p-4 md:p-5 flex flex-col justify-between shadow-xs hover:border-primary/50 transition-all">
                            <div>
                                <!-- Top info row -->
                                <div class="flex items-start justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary font-bold flex items-center justify-center text-sm shrink-0">
                                            {{ strtoupper(substr($acc->name, 0, 2)) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2">
                                                <h4 class="font-bold text-sm text-base-content truncate">{{ $acc->name }}</h4>
                                                @if ($acc->is_default)
                                                    <span class="badge badge-primary badge-xs font-semibold">{{ __('Default') }}</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-base-content/60 truncate font-mono mt-0.5">{{ $acc->email }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="shrink-0">
                                        @if ($acc->is_active)
                                            <span class="badge badge-success badge-soft badge-sm text-[10px]">{{ __('Active') }}</span>
                                        @else
                                            <span class="badge badge-ghost badge-sm text-[10px]">{{ __('Inactive') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Server Details Grid -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 my-3 text-xs bg-base-200/50 dark:bg-zinc-800/50 p-3 rounded-xl border border-base-200/60 dark:border-zinc-800">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50 block mb-0.5">{{ __('Outgoing (SMTP)') }}</span>
                                        <div class="font-mono text-xs text-base-content/90 truncate" title="{{ $acc->smtp_host }}:{{ $acc->smtp_port }}">
                                            {{ $acc->smtp_host }}:{{ $acc->smtp_port }}
                                        </div>
                                        <span class="text-[10px] text-base-content/60 uppercase">{{ $acc->smtp_encryption ?: 'No Enc' }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50 block mb-0.5">{{ __('Incoming (' . strtoupper($acc->protocol) . ')') }}</span>
                                        <div class="font-mono text-xs text-base-content/90 truncate" title="{{ $acc->incoming_host }}:{{ $acc->incoming_port }}">
                                            {{ $acc->incoming_host }}:{{ $acc->incoming_port }}
                                        </div>
                                        <span class="text-[10px] text-base-content/60 uppercase">{{ $acc->incoming_encryption ?: 'No Enc' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Actions -->
                            <div class="flex items-center justify-between pt-3 border-t border-base-200 dark:border-zinc-800/80 mt-2">
                                <div>
                                    @if (!$acc->is_default)
                                        <x-button icon="o-star" label="{{ __('Set Default') }}" wire:click="setDefault({{ $acc->id }})" class="btn-ghost btn-xs text-amber-500 hover:bg-amber-500/10" />
                                    @endif
                                </div>
                                <div class="flex items-center gap-1">
                                    <x-button icon="o-pencil-square" label="{{ __('Edit') }}" wire:click="openEditModal({{ $acc->id }})" class="btn-ghost btn-xs text-base-content/70 hover:text-base-content" />
                                    <x-button icon="o-trash" label="{{ __('Delete') }}" wire:click="deleteAccount({{ $acc->id }})" wire:confirm="{{ __('Are you sure you want to remove this email account?') }}" class="btn-ghost btn-xs text-error hover:bg-error/10" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <x-modal wire:model="accountModal" title="{{ $editingAccountId ? __('Edit Email Account') : __('Add Email Account') }}" class="backdrop-blur">
        <form wire:submit="save" class="space-y-4">
            <div class="flex items-center justify-between border-b pb-3 border-base-200 dark:border-zinc-800">
                <span class="text-xs font-semibold text-base-content/80">{{ __('Preset Configuration:') }}</span>
                <div class="join bg-base-200 dark:bg-zinc-800 p-0.5 rounded-lg">
                    <button type="button" wire:click="applyPreset('custom')" class="btn btn-xs join-item border-0 {{ $preset === 'custom' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'btn-ghost text-base-content/60' }}">{{ __('Custom') }}</button>
                    <button type="button" wire:click="applyPreset('gmail')" class="btn btn-xs join-item border-0 {{ $preset === 'gmail' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'btn-ghost text-base-content/60' }}">{{ __('Gmail') }}</button>
                    <button type="button" wire:click="applyPreset('outlook')" class="btn btn-xs join-item border-0 {{ $preset === 'outlook' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'btn-ghost text-base-content/60' }}">{{ __('Outlook 365') }}</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <x-input label="{{ __('Account Name') }}" wire:model="name" placeholder="e.g. Work Email" required class="input-sm" />
                <x-input label="{{ __('Email Address') }}" wire:model="email" type="email" placeholder="user@company.com" required class="input-sm" />
            </div>

            <!-- Outgoing SMTP Settings -->
            <div class="p-3 bg-base-200/50 dark:bg-zinc-900 rounded-xl space-y-3 border border-base-200 dark:border-zinc-800">
                <h4 class="text-xs font-bold uppercase tracking-wider text-primary">{{ __('Outgoing SMTP Server') }}</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <x-input label="{{ __('SMTP Host') }}" wire:model="smtp_host" placeholder="smtp.domain.com" required class="input-sm" />
                    <x-input label="{{ __('Port') }}" wire:model="smtp_port" type="number" required class="input-sm" />
                    <x-select label="{{ __('Encryption') }}" wire:model="smtp_encryption" :options="[
                        ['id' => 'tls', 'name' => 'TLS (STARTTLS)'],
                        ['id' => 'ssl', 'name' => 'SSL / Direct TLS'],
                        ['id' => 'none', 'name' => 'None']
                    ]" class="select-sm" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <x-input label="{{ __('SMTP Username') }}" wire:model="smtp_username" required class="input-sm" />
                    <x-input label="{{ __('SMTP Password') }}" wire:model="smtp_password" type="password" required class="input-sm" />
                </div>
            </div>

            <!-- Incoming Mail Settings (IMAP / POP3) -->
            <div class="p-3 bg-base-200/50 dark:bg-zinc-900 rounded-xl space-y-3 border border-base-200 dark:border-zinc-800">
                <div class="flex justify-between items-center">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-secondary">{{ __('Incoming Mail Server') }}</h4>
                    <div class="flex gap-2">
                        <label class="label cursor-pointer text-xs gap-1 py-0">
                            <input type="radio" wire:model.live="protocol" value="imap" class="radio radio-xs radio-secondary" /> IMAP
                        </label>
                        <label class="label cursor-pointer text-xs gap-1 py-0">
                            <input type="radio" wire:model.live="protocol" value="pop3" class="radio radio-xs radio-secondary" /> POP3
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <x-input label="{{ __('Incoming Host') }}" wire:model="incoming_host" placeholder="imap.domain.com" required class="input-sm" />
                    <x-input label="{{ __('Port') }}" wire:model="incoming_port" type="number" required class="input-sm" />
                    <x-select label="{{ __('Encryption') }}" wire:model="incoming_encryption" :options="[
                        ['id' => 'ssl', 'name' => 'SSL / Direct TLS'],
                        ['id' => 'tls', 'name' => 'TLS (STARTTLS)'],
                        ['id' => 'none', 'name' => 'None']
                    ]" class="select-sm" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <x-input label="{{ __('Incoming Username') }}" wire:model="incoming_username" required class="input-sm" />
                    <x-input label="{{ __('Incoming Password') }}" wire:model="incoming_password" type="password" required class="input-sm" />
                </div>
            </div>

            <div class="flex items-center gap-4 pt-1">
                <label class="label cursor-pointer gap-2 py-0">
                    <input type="checkbox" wire:model="is_active" class="checkbox checkbox-sm checkbox-primary" />
                    <span class="label-text text-xs font-semibold text-base-content/80">{{ __('Active') }}</span>
                </label>
                <label class="label cursor-pointer gap-2 py-0">
                    <input type="checkbox" wire:model="is_default" class="checkbox checkbox-sm checkbox-secondary" />
                    <span class="label-text text-xs font-semibold text-base-content/80">{{ __('Set as Default Account') }}</span>
                </label>
            </div>

            @if ($testingStatus)
                <div class="alert alert-success text-xs py-2">
                    <x-icon name="o-check-circle" class="w-4 h-4 shrink-0" />
                    <span>{{ $testingStatus }}</span>
                </div>
            @endif

            @if ($testingError)
                <div class="alert alert-error text-xs py-2">
                    <x-icon name="o-exclamation-triangle" class="w-4 h-4 shrink-0" />
                    <span>{{ $testingError }}</span>
                </div>
            @endif

            <div class="flex justify-between items-center pt-3 border-t border-base-200 dark:border-zinc-800">
                <x-button type="button" label="{{ __('Test Connection') }}" icon="o-signal" wire:click="testConnections" class="btn-ghost btn-sm text-info text-xs" wire:loading.attr="disabled" />
                <div class="flex gap-2">
                    <x-button label="{{ __('Cancel') }}" wire:click="$set('accountModal', false)" class="btn-ghost btn-sm text-xs" />
                    <x-button type="submit" label="{{ __('Save Account') }}" icon="o-check" class="btn-primary btn-sm text-xs" />
                </div>
            </div>
        </form>
    </x-modal>
</div>
