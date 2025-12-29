<x-app-layout>
    <!-- Header with User Name and Logout -->
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Welcome, {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
            </h2>

            <div class="mt-3 flex gap-3">
                @if($isAdmin)
                <a href="{{ route('boardgames.index') }}" class="action-btn nav-btn">
                Boardgames
                </a>

                <a href="{{ route('inventories.index') }}" class="action-btn nav-btn">
                Inventories
                </a>

                <a href="{{ route('borrowings.index') }}" class="action-btn nav-btn">
                Borrowings
                </a>

                <a href="{{ route('users.index') }}" class="action-btn nav-btn">
                Users
                </a>

                <a href="{{ route('usertypes.index') }}" class="action-btn nav-btn">
                User Types
                </a>
            @endif
        </div>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}" style="display:inline-block;">
                @csrf
                <button type="submit"
                    style="padding:10px 20px; font-size:1rem; border-radius:0.5rem; 
                        background-color:#f3f4f6; color:#1f2937; font-weight:bold; 
                        border:none; cursor:pointer; transition:0.3s;"
                    onmouseover="this.style.backgroundColor='#e5e7eb'; this.style.color='#111827';"
                    onmouseout="this.style.backgroundColor='#f3f4f6'; this.style.color='#1f2937';">
                    Logout
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($isAdmin)
                {{-- ========================= ADMIN VIEW ========================= --}}
                <div class="flex flex-col lg:flex-row gap-6">

                    <!-- Borrowings Collapsible -->
                    <div class="flex-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-2">Borrowings</h3>
                        @php
                            $sections = [
                                'Pending Requests' => $borrowings->where('approval_status', 'Pending'),
                                'Currently Borrowed Boardgames' => $borrowings->where('approval_status', 'Approved')->whereNull('return_date'),
                                'Returned Boardgames' => $borrowings->whereNotNull('return_date'),
                                'Rejected Requests' => $borrowings->where('approval_status', 'Rejected'),
                            ];
                        @endphp
                        @foreach($sections as $title => $data)
                            <div class="border rounded">
                                <button type="button" 
                                    class="w-full text-left px-6 py-3 font-semibold bg-gray-100 hover:bg-gray-200 flex justify-between items-center"
                                    onclick="toggleCollapse(this)">
                                    {{ $title }}
                                    <span class="text-gray-500">▼</span>
                                </button>
                                <div class="collapse-content {{ $title === 'Pending Requests' ? 'block' : 'hidden' }} overflow-x-auto">
                                    <table class="min-w-full border mt-2">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th class="border px-4 py-2">ID</th>
                                                <th class="border px-4 py-2">User</th>
                                                <th class="border px-4 py-2">Boardgame</th>
                                                @if(in_array($title, ['Pending Requests', 'Rejected Requests']))
                                                    <th class="border px-4 py-2">Date Requested</th>
                                                @else
                                                    <th class="border px-4 py-2">Date Borrowed</th>
                                                @endif
                                                @if($title === 'Returned Boardgames')
                                                    <th class="border px-4 py-2">Date Returned</th>
                                                @endif
                                                <th class="border px-4 py-2">Approved By</th>
                                                <th class="border px-4 py-2">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($data as $b)
                                                <tr class="even:bg-gray-50 hover:bg-gray-100 transition">
                                                    <td class="border px-4 py-3">{{ $b->id }}</td>
                                                    <td class="border px-4 py-3">{{ $b->user?->first_name }} {{ $b->user?->last_name }}</td>
                                                    <td class="border px-4 py-3">{{ $b->inventory?->boardgame?->title ?? 'N/A' }}</td>

                                                    @if(in_array($title, ['Pending Requests', 'Rejected Requests']))
                                                        <td class="border px-4 py-3">{{ $b->created_at ? date('Y-m-d', strtotime($b->created_at)) : '-' }}</td>
                                                    @else
                                                        <td class="border px-4 py-3">{{ $b->borrow_date ? date('Y-m-d', strtotime($b->borrow_date)) : '-' }}</td>
                                                    @endif

                                                    @if($title === 'Returned Boardgames')
                                                        <td class="border px-4 py-3">{{ $b->return_date ? date('Y-m-d', strtotime($b->return_date)) : '-' }}</td>
                                                    @endif

                                                    <td class="border px-4 py-3">{{ $b->approver?->first_name.' '.$b->approver?->last_name ?? '-' }}</td>
                                                    <td class="border px-4 py-3 space-x-2">
                                                        <a href="{{ route('borrowings.show', $b->id) }}" 
                                                        style="color:#2563eb;">
                                                        View
                                                        </a>
                                                    
                                                        @if($b->approval_status === 'Pending')
                                                            <form action="{{ route('borrowings.approve', $b->id) }}" method="POST" style="display:inline-block;" onsubmit="return showConfirmation(this, 'Approve this borrowing?');">
                                                                @csrf
                                                                <button type="submit" class="action-btn approve">Approve</button>
                                                            </form>
                                                            <form action="{{ route('borrowings.reject', $b->id) }}" method="POST" style="display:inline-block;" onsubmit="return showConfirmation(this, 'Reject this borrowing?');">
                                                                @csrf
                                                                <button type="submit" class="action-btn reject">Reject</button>
                                                            </form>
                                                        @elseif($b->approval_status === 'Approved' && !$b->return_date)
                                                            <form action="{{ route('borrowings.return', $b->id) }}" method="POST" style="display:inline-block;" onsubmit="return showConfirmation(this, 'Mark as returned?');">
                                                                @csrf
                                                                <button type="submit" class="action-btn return">Return</button>
                                                            </form>
                                                        @endif

                                                        <form action="{{ route('borrowings.destroy', $b->id) }}" method="POST" style="display:inline-block;" onsubmit="return showConfirmation(this, 'Delete this borrowing?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="action-btn delete">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="border px-4 py-3 text-center text-gray-500">No records found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div> {{-- End flex row for admin --}}
            @else
                {{-- ========================= MEMBER VIEW ========================= --}}
                <div class="flex flex-row gap-6">

                    <!-- Available Boardgames -->
                    <div class="flex-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">Our Boardgames</h3>

                        <p class="text-sm text-gray-500 mb-3">
                        <span class="text-yellow-500 font-semibold">★</span> = currently borrowed &nbsp;|&nbsp;
                        <span class="text-orange-500 font-semibold">▲</span> = pending request
                        </p>

                        <ul class="space-y-2">
                            @forelse($boardgames as $game)

                                @php
                                    $availableInventory = $game->inventories
                                        ->firstWhere('availability_status', 'Available');

                                    $gameBorrowings = $borrowings->filter(
                                        fn ($b) => $b->inventory->boardgame_id === $game->id
                                    );

                                    $hasPending = $gameBorrowings->contains(
                                        fn ($b) => $b->approval_status === 'Pending'
                                    );

                                    $hasActive = $gameBorrowings->contains(
                                        fn ($b) =>
                                            $b->approval_status === 'Approved' &&
                                            is_null($b->return_date)
                                    );
                                @endphp

                                <li class="flex justify-between items-center p-2 rounded shadow-sm transition
                                    {{ $availableInventory ? 'bg-gray-50 hover:bg-gray-100' : 'bg-gray-200 text-gray-500 italic cursor-not-allowed' }}
                                    h-14">

                                    <!-- Boardgame title + status icon -->
                                    <div class="flex items-center space-x-2">
                                        @if($hasPending)
                                            <span class="status-icon pending" title="Pending request">▲</span>
                                        @elseif($hasActive)
                                            <span class="status-icon active" title="Currently borrowed">★</span>
                                        @endif

                                        <span class="self-center">{{ $game->title }}</span>
                                    </div>

                                    <div class="flex-shrink-0 w-36 text-right">
                                        @if($availableInventory)
                                            <form action="{{ route('borrowings.request', $availableInventory->id) }}"
                                                  method="POST"
                                                  onsubmit="return showConfirmation(this, 'Are you sure you want to borrow {{ $game->title }}?');">
                                                @csrf
                                                <button type="submit" class="action-btn borrow w-full">
                                                    Request Borrow
                                                </button>
                                            </form>
                                        @else
                                            <span class="italic">Unavailable</span>
                                        @endif
                                    </div>
                                </li>

                            @empty
                                <li class="text-gray-400 italic">No boardgames currently available.</li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- My Borrowings Collapsible -->
                    <div class="flex-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-2">My Borrowings</h3>
                        @php
                            $sections = [
                                'Pending Requests' => $borrowings->where('approval_status', 'Pending'),
                                'Currently Borrowed Boardgames' => $borrowings->where('approval_status', 'Approved')->whereNull('return_date'),
                                'Returned Boardgames' => $borrowings->whereNotNull('return_date'),
                                'Rejected Requests' => $borrowings->where('approval_status', 'Rejected'),
                            ];
                        @endphp
                        @foreach($sections as $title => $data)
                            <div class="border rounded">
                                <button type="button" 
                                    class="w-full text-left px-6 py-3 font-semibold bg-gray-100 hover:bg-gray-200 flex justify-between items-center"
                                    onclick="toggleCollapse(this)">
                                    {{ $title }}
                                    <span class="text-gray-500">▼</span>
                                </button>
                                <div class="collapse-content {{ $title === 'Pending Requests' ? 'block' : 'hidden' }} overflow-x-auto">
                                    <table class="min-w-full border mt-2">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th class="border px-4 py-2">Boardgame</th>
                                                @if(in_array($title, ['Pending Requests', 'Rejected Requests']))
                                                    <th class="border px-4 py-2">Date Requested</th>
                                                @else
                                                    <th class="border px-4 py-2">Date Borrowed</th>
                                                @endif
                                                @if($title === 'Returned Boardgames')
                                                    <th class="border px-4 py-2">Date Returned</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($data as $b)
                                                <tr class="even:bg-gray-50 hover:bg-gray-100 transition">
                                                    <td class="border px-4 py-3">{{ $b->inventory->boardgame->title }}</td>
                                                    @if(in_array($title, ['Pending Requests', 'Rejected Requests']))
                                                        <td class="border px-4 py-3">{{ $b->created_at ? date('Y-m-d', strtotime($b->created_at)) : '-' }}</td>
                                                    @else
                                                        <td class="border px-4 py-3">{{ $b->borrow_date ? date('Y-m-d', strtotime($b->borrow_date)) : '-' }}</td>
                                                    @endif
                                                    @if($title === 'Returned Boardgames')
                                                        <td class="border px-4 py-3">{{ $b->return_date ? date('Y-m-d', strtotime($b->return_date)) : '-' }}</td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ $title === 'Returned Boardgames' ? 3 : 2 }}" class="border px-4 py-3 text-center text-gray-500">
                                                        @switch($title)
                                                            @case('Pending Requests')
                                                                No pending requests.
                                                                @break
                                                            @case('Currently Borrowed Boardgames')
                                                                No currently borrowed boardgames.
                                                                @break
                                                            @case('Returned Boardgames')
                                                                No returned boardgames.
                                                                @break
                                                            @case('Rejected Requests')
                                                                No rejected requests.
                                                                @break
                                                            @default
                                                                No records.
                                                        @endswitch
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div> {{-- End flex row for member --}}
            @endif
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmation-modal" class="fixed inset-0 hidden z-50">
        <div class="absolute inset-0" style="background-color: rgba(0, 0, 0, 0.33);"></div>
        <div class="fixed inset-0 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl p-6 z-50 w-96 text-center">
                <h3 id="modal-title" class="text-lg font-semibold mb-4">Confirm Action</h3>
                <p id="modal-message" class="mb-6">Are you sure?</p>
                <div class="flex justify-center space-x-4">
                    <form id="modal-form" method="POST">
                        <button type="submit" class="action-btn borrow">Yes</button>
                    </form>
                    <button id="modal-no" class="action-btn reject">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleCollapse(button) {
            const content = button.nextElementSibling;
            content.classList.toggle('hidden');
        }

        function showConfirmation(form, message) {
            const modal = document.getElementById('confirmation-modal');
            const modalMessage = document.getElementById('modal-message');
            const modalForm = document.getElementById('modal-form');

            modalMessage.textContent = message;

            // Clear previous inputs
            modalForm.innerHTML = '';

            // Add CSRF token dynamically
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            modalForm.appendChild(csrfInput);

            // Add method override if needed
            const method = form.querySelector('input[name="_method"]');
            if(method) {
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = method.value;
                modalForm.appendChild(methodInput);
            }

            // Add submit button
            const submitBtn = document.createElement('button');
            submitBtn.type = 'submit';
            submitBtn.className = 'action-btn borrow';
            submitBtn.textContent = 'Yes';
            modalForm.appendChild(submitBtn);

            modalForm.action = form.action;
            modalForm.method = 'POST';

            modal.classList.remove('hidden');

            return false; // prevent default submit
        }

        document.getElementById('modal-no').addEventListener('click', () => {
            document.getElementById('confirmation-modal').classList.add('hidden');
        });
    </script>

    <style>
        .action-btn {
            padding:10px 20px; font-size:1rem; border-radius:50px; font-weight:bold; border:none; cursor:pointer; transition:0.3s;
        }
        .action-btn.approve { background-color:#16a34a; color:white; }
        .action-btn.approve:hover { background-color:#22c55e; }
        .action-btn.reject { background-color:#dc2626; color:white; }
        .action-btn.reject:hover { background-color:#f87171; }
        .action-btn.return { background-color:#1D4ED8; color:white; }
        .action-btn.return:hover { background-color:#2563EB; }
        .action-btn.delete { background-color:#4B0082; color:white; }
        .action-btn.delete:hover { background-color:#6A0DAD; }
        .action-btn.borrow { background-color:#1D4ED8; color:white; }
        .action-btn.borrow:hover { background-color:#2563EB; }

        
        /* STATUS ICONS */
        .status-icon {
            font-size: 1.1rem;
            line-height: 1;
            display: inline-block;
        }

        .status-icon.pending {
            color: #f0601dff;
        }

        .status-icon.active {
            color: #facc15;
            text-shadow: 0 0 6px rgba(250, 204, 21, 0.8);
        }

        /* NAV BTN */
        .nav-btn {
        background-color: #425470ff;   /* dark gray */
        color: #f9fafb;
        }

        .nav-btn:hover {
        background-color: #1f2937;
        }

    </style>
</x-app-layout>