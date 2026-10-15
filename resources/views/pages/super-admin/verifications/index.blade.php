<?php

use App\Enums\VerificationStatus;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new #[Title('User Verifications')] class extends Component {
    use Toast, WithPagination;

    public string $search = '';
    public string $selectedStatus = 'to_be_verified';

    // Verification View Modal State
    public bool $verificationModal = false;
    public ?int $selectedUserId = null;

    // Rejection Modal State
    public bool $rejectModal = false;
    public string $rejectionNote = '';

    // Full Image Modal State
    public bool $imageModal = false;
    public ?string $fullImageUrl = null;
    public string $fullImageTitle = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Unauthorized access. Only Super Admins can verify user details.');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedStatus(): void
    {
        $this->resetPage();
    }

    public function openVerificationModal(int $userId): void
    {
        $this->selectedUserId = $userId;
        $this->verificationModal = true;
    }

    public function openFullImage(?string $url, string $title): void
    {
        if ($url) {
            $this->fullImageUrl = $url;
            $this->fullImageTitle = $title;
            $this->imageModal = true;
        }
    }

    public function verifyUser(int $userId): void
    {
        $user = User::findOrFail($userId);

        $user->getOrCreateDetail()->fill([
            'verification_status' => VerificationStatus::Verified,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'verification_note' => null,
        ])->save();

        $this->verificationModal = false;
        $this->success("User '{$user->name}' details verified successfully.");
    }

    public function openRejectModal(int $userId): void
    {
        $this->selectedUserId = $userId;
        $this->rejectionNote = '';
        $this->rejectModal = true;
    }

    public function rejectUser(): void
    {
        $this->validate([
            'rejectionNote' => 'required|string|min:3|max:1000',
        ], [
            'rejectionNote.required' => 'Please provide a reason for rejecting the user verification.',
        ]);

        $user = User::findOrFail($this->selectedUserId);

        $user->getOrCreateDetail()->fill([
            'verification_status' => VerificationStatus::Rejected,
            'verification_note' => $this->rejectionNote,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ])->save();

        $this->rejectModal = false;
        $this->verificationModal = false;
        $this->success("User '{$user->name}' verification rejected.");
    }

    #[Computed]
    public function selectedUser(): ?User
    {
        if (! $this->selectedUserId) {
            return null;
        }

        return User::with(['detail.verifier', 'detail.media'])->find($this->selectedUserId);
    }

    #[Computed]
    public function selectedUserDetail(): ?\App\Models\UserDetail
    {
        return $this->selectedUser?->detail;
    }

    #[Computed]
    public function users()
    {
        return User::query()
            ->with(['detail.verifier', 'detail.media'])
            ->when($this->selectedStatus !== 'all', function ($query) {
                $query->whereHas('detail', fn ($q) => $q->where('verification_status', $this->selectedStatus));
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%')
                        ->orWhere('mobile', 'like', '%'.$this->search.'%')
                        ->orWhereHas('detail', function ($dq) {
                            $dq->where('pan_number', 'like', '%'.$this->search.'%')
                                ->orWhere('gst_number', 'like', '%'.$this->search.'%')
                                ->orWhere('aadhar_number', 'like', '%'.$this->search.'%')
                                ->orWhere('city', 'like', '%'.$this->search.'%')
                                ->orWhere('state', 'like', '%'.$this->search.'%');
                        });
                });
            })
            ->latest('updated_at')
            ->paginate(12);
    }

    #[Computed]
    public function counts(): array
    {
        return [
            'all' => User::count(),
            'to_be_verified' => \App\Models\UserDetail::where('verification_status', VerificationStatus::ToBeVerified)->count(),
            'verified' => \App\Models\UserDetail::where('verification_status', VerificationStatus::Verified)->count(),
            'rejected' => \App\Models\UserDetail::where('verification_status', VerificationStatus::Rejected)->count(),
        ];
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="User Verifications" subtitle="Review employee address, bank account information, PAN cards, and Aadhar details for approval." separator />

    <!-- Filter & Search Section -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <button wire:click="$set('selectedStatus', 'to_be_verified')" class="btn btn-sm {{ $selectedStatus === 'to_be_verified' ? 'btn-warning' : 'btn-ghost' }}">
                    <x-icon name="o-clock" class="w-4 h-4" />
                    To Be Verified
                    <span class="badge badge-sm bg-base-100/30">{{ $this->counts['to_be_verified'] }}</span>
                </button>
                <button wire:click="$set('selectedStatus', 'verified')" class="btn btn-sm {{ $selectedStatus === 'verified' ? 'btn-success text-white' : 'btn-ghost' }}">
                    <x-icon name="o-check-circle" class="w-4 h-4" />
                    Verified
                    <span class="badge badge-sm bg-base-100/30">{{ $this->counts['verified'] }}</span>
                </button>
                <button wire:click="$set('selectedStatus', 'rejected')" class="btn btn-sm {{ $selectedStatus === 'rejected' ? 'btn-error text-white' : 'btn-ghost' }}">
                    <x-icon name="o-x-circle" class="w-4 h-4" />
                    Rejected
                    <span class="badge badge-sm bg-base-100/30">{{ $this->counts['rejected'] }}</span>
                </button>
                <button wire:click="$set('selectedStatus', 'all')" class="btn btn-sm {{ $selectedStatus === 'all' ? 'btn-neutral' : 'btn-ghost' }}">
                    All Users
                    <span class="badge badge-sm bg-base-100/30">{{ $this->counts['all'] }}</span>
                </button>
            </div>

            <!-- Search -->
            <div class="w-full md:w-80">
                <x-input type="search" icon="o-magnifying-glass" placeholder="Search by name, PAN, Aadhar..." wire:model.live.debounce.300ms="search" clearable autocomplete="off" />
            </div>
        </div>
    </x-card>

    <!-- Users Verification Table Card -->
    <x-card class="bg-base-100 shadow-sm border border-neutral-200 dark:border-neutral-700 p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-hover w-full text-xs">
                <thead>
                    <tr class="bg-neutral-50 dark:bg-neutral-800/50 text-gray-500 uppercase text-[10px]">
                        <th>User</th>
                        <th>Address</th>
                        <th>PAN & Aadhar</th>
                        <th>Bank Info</th>
                        <th>Verification Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($this->users as $user)
                        <tr class="hover:bg-base-200/50 transition">
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $user->avatar_url }}" class="w-9 h-9 rounded-full object-cover border border-base-300" alt="{{ $user->name }}" />
                                    <div>
                                        <div class="font-bold text-sm text-base-content">{{ $user->name }}</div>
                                        <div class="text-gray-400 font-mono text-[11px]">{{ $user->email ?? 'No Email' }}</div>
                                        <div class="text-gray-400 text-[11px]">{{ $user->mobile ?? 'No Mobile' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($user->detail?->state || $user->detail?->city)
                                    <div class="font-medium text-base-content">{{ $user->detail->city ?? '-' }}, {{ $user->detail->state ?? '-' }}</div>
                                    <div class="text-gray-400 text-[11px]">PIN: {{ $user->detail->postal_code ?? '-' }}</div>
                                @else
                                    <span class="text-gray-400 italic">Not Provided</span>
                                @endif
                            </td>
                            <td>
                                <div class="space-y-0.5">
                                    <div><strong class="text-gray-500">PAN:</strong> <span class="font-mono text-base-content">{{ $user->detail?->pan_number ?? '-' }}</span></div>
                                    <div><strong class="text-gray-500">GST:</strong> <span class="font-mono text-base-content">{{ $user->detail?->gst_number ?? '-' }}</span></div>
                                    <div><strong class="text-gray-500">Aadhar:</strong> <span class="font-mono text-base-content">{{ $user->detail?->aadhar_number ?? '-' }}</span></div>
                                </div>
                            </td>
                            <td>
                                @if($user->detail?->bank_name || $user->detail?->account_number)
                                    <div class="font-medium text-base-content">{{ $user->detail->bank_name ?? '-' }}</div>
                                    <div class="text-gray-400 font-mono text-[11px]">Acc: {{ $user->detail->account_number ?? '-' }}</div>
                                @else
                                    <span class="text-gray-400 italic">Not Provided</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $user->detail?->verification_status?->badgeColor() ?? 'badge-warning' }} badge-sm font-semibold">
                                    {{ $user->detail?->verification_status?->label() ?? 'To Be Verified' }}
                                </span>
                                @if($user->detail?->verified_at)
                                    <div class="text-[10px] text-gray-400 mt-1">
                                        {{ $user->detail->verified_at->format('d M Y') }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-right">
                                <x-button label="Review & Verify" icon="o-eye" class="btn-xs btn-primary" wire:click="openVerificationModal({{ $user->id }})" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-500">
                                <x-icon name="o-shield-check" class="w-12 h-12 mx-auto mb-2 text-gray-400" />
                                <p class="text-lg font-semibold">No users found</p>
                                <p class="text-xs text-gray-400 mt-1">No user records matching the selected status and search term.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <div>
        {{ $this->users->links() }}
    </div>

    <!-- Review & Verification Modal -->
    <x-modal wire:model="verificationModal" title="User Details Verification" class="max-w-3xl">
        @if($this->selectedUser)
            <div class="space-y-6 text-sm">
                <!-- User Header -->
                <div class="flex items-center gap-4 bg-base-200/50 p-4 rounded-xl border border-base-300">
                    <img src="{{ $this->selectedUser->avatar_url }}" class="w-14 h-14 rounded-full object-cover border-2 border-primary/30 shadow" alt="{{ $this->selectedUser->name }}" />
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-base-content">{{ $this->selectedUser->name }}</h3>
                        <p class="text-xs text-gray-500 font-mono">{{ $this->selectedUser->email }} | {{ $this->selectedUser->mobile }}</p>
                        <div class="mt-1">
                            <span class="badge {{ $this->selectedUser->type?->badgeColor() ?? 'badge-ghost' }} badge-sm font-semibold">
                                {{ $this->selectedUser->type?->label() }}
                            </span>
                            <span class="badge {{ $this->selectedUserDetail?->verification_status?->badgeColor() ?? 'badge-warning' }} badge-sm ml-2">
                                {{ $this->selectedUserDetail?->verification_status?->label() ?? 'To Be Verified' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($this->selectedUserDetail?->isRejected() && $this->selectedUserDetail->verification_note)
                    <div class="p-3 bg-error/10 border border-error/30 text-error rounded-lg text-xs font-medium">
                        <strong>Previous Rejection Note:</strong> {{ $this->selectedUserDetail->verification_note }}
                    </div>
                @endif

                <!-- Address Information -->
                <div class="bg-base-100 border border-base-300 rounded-xl p-4 space-y-2">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                        <x-icon name="o-map-pin" class="w-4 h-4 text-primary" /> Address Details
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                        <div><strong>Address Line 1:</strong> {{ $this->selectedUserDetail?->address_line_1 ?? '-' }}</div>
                        <div><strong>Address Line 2:</strong> {{ $this->selectedUserDetail?->address_line_2 ?? '-' }}</div>
                        <div><strong>City:</strong> {{ $this->selectedUserDetail?->city ?? '-' }}</div>
                        <div><strong>State:</strong> {{ $this->selectedUserDetail?->state ?? '-' }}</div>
                        <div><strong>Postal Code (PIN):</strong> <span class="font-mono text-primary font-bold">{{ $this->selectedUserDetail?->postal_code ?? '-' }}</span></div>
                        <div><strong>Country:</strong> {{ $this->selectedUserDetail?->country ?? 'India' }}</div>
                    </div>
                </div>

                <!-- Bank Information & Proof Image -->
                <div class="bg-base-100 border border-base-300 rounded-xl p-4 space-y-3">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                        <x-icon name="o-building-library" class="w-4 h-4 text-primary" /> Bank Account Details
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                        <div><strong>Bank Name:</strong> {{ $this->selectedUserDetail?->bank_name ?? '-' }}</div>
                        <div><strong>Account Holder:</strong> {{ $this->selectedUserDetail?->account_holder_name ?? '-' }}</div>
                        <div><strong>Account Number:</strong> <span class="font-mono">{{ $this->selectedUserDetail?->account_number ?? '-' }}</span></div>
                        <div><strong>IFSC Code:</strong> <span class="font-mono">{{ $this->selectedUserDetail?->ifsc_code ?? '-' }}</span></div>
                        <div class="md:col-span-2"><strong>Branch:</strong> {{ $this->selectedUserDetail?->branch_name ?? '-' }}</div>
                    </div>

                    <div class="pt-2 border-t border-base-200">
                        <span class="block text-xs font-semibold text-gray-500 mb-2">Bank Proof Document:</span>
                        @if($this->selectedUserDetail?->bank_proof_url)
                            <div class="flex items-center gap-3">
                                <img src="{{ $this->selectedUserDetail->bank_proof_url }}" class="w-28 h-20 object-cover rounded-lg border border-base-300 cursor-pointer hover:opacity-85 shadow-sm" wire:click="openFullImage('{{ $this->selectedUserDetail->bank_proof_url }}', 'Bank Proof Document')" alt="Bank Proof" />
                                <button wire:click="openFullImage('{{ $this->selectedUserDetail->bank_proof_url }}', 'Bank Proof Document')" class="btn btn-ghost btn-xs text-primary">
                                    <x-icon name="o-arrows-pointing-out" class="w-4 h-4" /> View Full Image
                                </button>
                            </div>
                        @else
                            <span class="text-xs text-gray-400 italic">No document uploaded</span>
                        @endif
                    </div>
                </div>

                <!-- Tax Information (PAN & GST) Card -->
                <div class="bg-base-100 border border-base-300 rounded-xl p-4 space-y-3">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                        <x-icon name="o-document-text" class="w-4 h-4 text-primary" /> Tax Information (PAN & GST)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                        <div><strong>PAN Card Number:</strong> <span class="font-mono font-bold text-sm text-base-content ml-1">{{ $this->selectedUserDetail?->pan_number ?? '-' }}</span></div>
                        <div><strong>GST Number:</strong> <span class="font-mono font-bold text-sm text-base-content ml-1">{{ $this->selectedUserDetail?->gst_number ?? '-' }}</span></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-base-200">
                        <div>
                            <span class="block text-xs font-semibold text-gray-500 mb-2">PAN Card Image:</span>
                            @if($this->selectedUserDetail?->pan_card_url)
                                <div class="flex items-center gap-3">
                                    <img src="{{ $this->selectedUserDetail->pan_card_url }}" class="w-28 h-20 object-cover rounded-lg border border-base-300 cursor-pointer hover:opacity-85 shadow-sm" wire:click="openFullImage('{{ $this->selectedUserDetail->pan_card_url }}', 'PAN Card Image')" alt="PAN Card" />
                                    <button wire:click="openFullImage('{{ $this->selectedUserDetail->pan_card_url }}', 'PAN Card Image')" class="btn btn-ghost btn-xs text-primary">
                                        <x-icon name="o-arrows-pointing-out" class="w-4 h-4" /> View Image
                                    </button>
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic">No PAN card image uploaded</span>
                            @endif
                        </div>

                        <div>
                            <span class="block text-xs font-semibold text-gray-500 mb-2">GST Certificate:</span>
                            @if($this->selectedUserDetail?->gst_certificate_url)
                                <div class="flex items-center gap-3">
                                    <img src="{{ $this->selectedUserDetail->gst_certificate_url }}" class="w-28 h-20 object-cover rounded-lg border border-base-300 cursor-pointer hover:opacity-85 shadow-sm" wire:click="openFullImage('{{ $this->selectedUserDetail->gst_certificate_url }}', 'GST Certificate Image')" alt="GST Certificate" />
                                    <button wire:click="openFullImage('{{ $this->selectedUserDetail->gst_certificate_url }}', 'GST Certificate Image')" class="btn btn-ghost btn-xs text-primary">
                                        <x-icon name="o-arrows-pointing-out" class="w-4 h-4" /> View Image
                                    </button>
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic">No GST certificate uploaded</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Aadhar Card Information -->
                <div class="bg-base-100 border border-base-300 rounded-xl p-4 space-y-3">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                        <x-icon name="o-identification" class="w-4 h-4 text-primary" /> Aadhar Card Information
                    </h4>
                    <div class="text-xs">
                        <strong>Aadhar Card Number:</strong> <span class="font-mono font-bold text-sm text-base-content ml-2">{{ $this->selectedUserDetail?->aadhar_number ?? '-' }}</span>
                    </div>
                    <div class="pt-2 border-t border-base-200">
                        <span class="block text-xs font-semibold text-gray-500 mb-2">Aadhar Card Image:</span>
                        @if($this->selectedUserDetail?->aadhar_card_url)
                            <div class="flex items-center gap-3">
                                <img src="{{ $this->selectedUserDetail->aadhar_card_url }}" class="w-28 h-20 object-cover rounded-lg border border-base-300 cursor-pointer hover:opacity-85 shadow-sm" wire:click="openFullImage('{{ $this->selectedUserDetail->aadhar_card_url }}', 'Aadhar Card Image')" alt="Aadhar Card" />
                                <button wire:click="openFullImage('{{ $this->selectedUserDetail->aadhar_card_url }}', 'Aadhar Card Image')" class="btn btn-ghost btn-xs text-primary">
                                    <x-icon name="o-arrows-pointing-out" class="w-4 h-4" /> View Full Image
                                </button>
                            </div>
                        @else
                            <span class="text-xs text-gray-400 italic">No Aadhar card image uploaded</span>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <x-slot:actions>
            @if($this->selectedUser)
                <x-button label="Reject Verification" class="btn-error text-white" icon="o-x-mark" wire:click="openRejectModal({{ $this->selectedUser->id }})" />
                <x-button label="Approve & Verify" class="btn-success text-white" icon="o-check" wire:click="verifyUser({{ $this->selectedUser->id }})" />
            @endif
            <x-button label="Close" wire:click="$set('verificationModal', false)" />
        </x-slot:actions>
    </x-modal>

    <!-- Rejection Note Modal -->
    <x-modal wire:model="rejectModal" title="Reject User Verification" class="max-w-md">
        <div class="space-y-4">
            <p class="text-xs text-gray-500">Please provide a reason for rejecting this user's details. The user will be able to view this reason in their settings.</p>
            <x-textarea label="Rejection Reason" wire:model="rejectionNote" placeholder="e.g. Aadhar image is blurry, or bank account number is incomplete." rows="4" required />
        </div>

        <x-slot:actions>
            <x-button label="Cancel" wire:click="$set('rejectModal', false)" />
            <x-button label="Confirm Rejection" class="btn-error text-white" wire:click="rejectUser" />
        </x-slot:actions>
    </x-modal>

    <!-- Full Image Lightbox Modal -->
    <x-modal wire:model="imageModal" title="{{ $fullImageTitle }}" class="max-w-4xl">
        @if($fullImageUrl)
            <div class="flex justify-center items-center p-2">
                <img src="{{ $fullImageUrl }}" class="max-h-[75vh] w-auto object-contain rounded-lg shadow-lg border border-base-300" alt="{{ $fullImageTitle }}" />
            </div>
        @endif
        <x-slot:actions>
            <x-button label="Close Preview" wire:click="$set('imageModal', false)" />
        </x-slot:actions>
    </x-modal>
</div>
