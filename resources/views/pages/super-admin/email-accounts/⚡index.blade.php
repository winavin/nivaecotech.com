<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\WithMediaSync;
use Modules\Webmail\Models\EmailAccount;
use Modules\Webmail\Services\EmailService;

new #[Layout('layouts.app.sidebar')] #[Title('Email Account Settings')] class extends Component {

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
        } else {
            // Set first account as default if none exist
            if (EmailAccount::where('user_id', auth()->id())->count() === 0) {
                $data['is_default'] = true;
            }
            EmailAccount::create($data);
        }

        $this->accountModal = false;
        session()->flash('success', 'Email account saved successfully.');
    }

    public function setDefault(int $id): void
    {
        EmailAccount::where('user_id', auth()->id())->update(['is_default' => false]);
        EmailAccount::where('user_id', auth()->id())->where('id', $id)->update(['is_default' => true]);
        session()->flash('success', 'Default email account updated.');
    }

    public function deleteAccount(int $id): void
    {
        EmailAccount::where('user_id', auth()->id())->where('id', $id)->delete();
        session()->flash('success', 'Email account deleted.');
    }

    public function with(): array
    {
        return [
            'accounts' => EmailAccount::where('user_id', auth()->id())->get(),
        ];
    }
}; ?>

<div class="p-6 space-y-6">
    <x-header title="Email Accounts" subtitle="Manage your SMTP and IMAP/POP3 email settings for in-app webmail operations." separator>
        <x-slot:actions>
            <x-button label="Back to Webmail" icon="o-envelope" link="{{ route('emails.index') }}" wire:navigate class="btn-ghost" />
            <x-button label="Add Account" icon="o-plus" wire:click="openCreateModal" class="btn-primary" />
        </x-slot:actions>
    </x-header>

    @if (session()->has('success'))
        <div class="alert alert-success shadow-sm">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <x-card class="bg-base-100 dark:bg-zinc-800 border border-base-200 dark:border-zinc-700">
        @if ($accounts->isEmpty())
            <div class="text-center py-12 text-zinc-500">
                <x-icon name="o-envelope-open" class="w-12 h-12 mx-auto mb-3 opacity-40" />
                <h3 class="text-lg font-semibold mb-1">No Email Accounts Configured</h3>
                <p class="text-sm max-w-md mx-auto mb-4">Add your SMTP and IMAP/POP3 email server credentials to send and receive emails within the application.</p>
                <x-button label="Add First Account" icon="o-plus" wire:click="openCreateModal" class="btn-primary btn-sm" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead>
                        <tr>
                            <th>Account Name</th>
                            <th>Email Address</th>
                            <th>SMTP Host</th>
                            <th>Incoming (IMAP/POP3)</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accounts as $acc)
                            <tr class="hover:bg-base-200/40 dark:hover:bg-zinc-700/40">
                                <td class="font-medium">
                                    {{ $acc->name }}
                                    @if ($acc->is_default)
                                        <span class="badge badge-success badge-sm ml-2">Default</span>
                                    @endif
                                </td>
                                <td>{{ $acc->email }}</td>
                                <td class="text-xs font-mono">{{ $acc->smtp_host }}:{{ $acc->smtp_port }} ({{ strtoupper($acc->smtp_encryption) }})</td>
                                <td class="text-xs font-mono">{{ strtoupper($acc->protocol) }} - {{ $acc->incoming_host }}:{{ $acc->incoming_port }} ({{ strtoupper($acc->incoming_encryption) }})</td>
                                <td>
                                    @if ($acc->is_active)
                                        <span class="badge badge-info badge-sm">Active</span>
                                    @else
                                        <span class="badge badge-ghost badge-sm">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-right space-x-1">
                                    @if (!$acc->is_default)
                                        <x-button icon="o-star" wire:click="setDefault({{ $acc->id }})" tooltip="Make Default" class="btn-ghost btn-xs text-amber-500" />
                                    @endif
                                    <x-button icon="o-pencil-square" wire:click="openEditModal({{ $acc->id }})" class="btn-ghost btn-xs" />
                                    <x-button icon="o-trash" wire:click="deleteAccount({{ $acc->id }})" wire:confirm="Are you sure you want to remove this account?" class="btn-ghost btn-xs text-error" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    {{-- Account Modal --}}
    <x-modal wire:model="accountModal" title="{{ $editingAccountId ? 'Edit Email Account' : 'Add Email Account' }}" class="backdrop-blur">
        <form wire:submit="save" class="space-y-4">
            <div class="flex items-center justify-between border-b pb-3 border-base-200 dark:border-zinc-700">
                <span class="text-sm font-semibold">Configuration Preset:</span>
                <div class="join">
                    <button type="button" wire:click="applyPreset('custom')" class="btn btn-xs join-item {{ $preset === 'custom' ? 'btn-primary' : 'btn-ghost' }}">Custom</button>
                    <button type="button" wire:click="applyPreset('gmail')" class="btn btn-xs join-item {{ $preset === 'gmail' ? 'btn-primary' : 'btn-ghost' }}">Gmail</button>
                    <button type="button" wire:click="applyPreset('outlook')" class="btn btn-xs join-item {{ $preset === 'outlook' ? 'btn-primary' : 'btn-ghost' }}">Outlook 365</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <x-input label="Account Name" wire:model="name" placeholder="e.g. Work Email" required />
                <x-input label="Email Address" wire:model="email" type="email" placeholder="user@company.com" required />
            </div>

            {{-- Outgoing SMTP Settings --}}
            <div class="p-3 bg-base-200/50 dark:bg-zinc-900 rounded-lg space-y-3 border border-base-200 dark:border-zinc-700">
                <h4 class="text-xs font-bold uppercase tracking-wider text-primary">Outgoing SMTP Server</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <x-input label="SMTP Host" wire:model="smtp_host" placeholder="smtp.domain.com" required />
                    <x-input label="Port" wire:model="smtp_port" type="number" required />
                    <x-select label="Encryption" wire:model="smtp_encryption" :options="[
                        ['id' => 'tls', 'name' => 'TLS (STARTTLS)'],
                        ['id' => 'ssl', 'name' => 'SSL / Direct TLS'],
                        ['id' => 'none', 'name' => 'None']
                    ]" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <x-input label="SMTP Username" wire:model="smtp_username" required />
                    <x-input label="SMTP Password" wire:model="smtp_password" type="password" required />
                </div>
            </div>

            {{-- Incoming Mail Settings (IMAP / POP3) --}}
            <div class="p-3 bg-base-200/50 dark:bg-zinc-900 rounded-lg space-y-3 border border-base-200 dark:border-zinc-700">
                <div class="flex justify-between items-center">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-secondary">Incoming Mail Server</h4>
                    <div class="flex gap-2">
                        <label class="label cursor-pointer text-xs gap-1">
                            <input type="radio" wire:model.live="protocol" value="imap" class="radio radio-xs radio-secondary" /> IMAP
                        </label>
                        <label class="label cursor-pointer text-xs gap-1">
                            <input type="radio" wire:model.live="protocol" value="pop3" class="radio radio-xs radio-secondary" /> POP3
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <x-input label="Incoming Host" wire:model="incoming_host" placeholder="imap.domain.com" required />
                    <x-input label="Port" wire:model="incoming_port" type="number" required />
                    <x-select label="Encryption" wire:model="incoming_encryption" :options="[
                        ['id' => 'ssl', 'name' => 'SSL / Direct TLS'],
                        ['id' => 'tls', 'name' => 'TLS (STARTTLS)'],
                        ['id' => 'none', 'name' => 'None']
                    ]" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <x-input label="Incoming Username" wire:model="incoming_username" required />
                    <x-input label="Incoming Password" wire:model="incoming_password" type="password" required />
                </div>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <label class="label cursor-pointer gap-2">
                    <input type="checkbox" wire:model="is_active" class="checkbox checkbox-sm checkbox-primary" />
                    <span class="label-text text-xs font-semibold">Active</span>
                </label>
                <label class="label cursor-pointer gap-2">
                    <input type="checkbox" wire:model="is_default" class="checkbox checkbox-sm checkbox-secondary" />
                    <span class="label-text text-xs font-semibold">Set as Default Account</span>
                </label>
            </div>

            @if ($testingStatus)
                <div class="alert alert-success text-xs py-2">
                    <x-icon name="o-check-circle" class="w-4 h-4" />
                    <span>{{ $testingStatus }}</span>
                </div>
            @endif

            @if ($testingError)
                <div class="alert alert-error text-xs py-2">
                    <x-icon name="o-exclamation-triangle" class="w-4 h-4" />
                    <span>{{ $testingError }}</span>
                </div>
            @endif

            <div class="flex justify-between items-center pt-4 border-t border-base-200 dark:border-zinc-700">
                <x-button type="button" label="Test Connection" icon="o-signal" wire:click="testConnections" class="btn-ghost btn-sm text-info" wire:loading.attr="disabled" />
                <div class="flex gap-2">
                    <x-button label="Cancel" wire:click="$set('accountModal', false)" class="btn-ghost btn-sm" />
                    <x-button type="submit" label="Save Account" icon="o-check" class="btn-primary btn-sm" />
                </div>
            </div>
        </form>
    </x-modal>
</div>
