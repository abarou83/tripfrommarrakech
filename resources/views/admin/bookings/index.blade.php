@extends('admin.layout')

@section('title', 'Réservations')

@section('content')
<div class="mb-4 md:mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 md:p-6 rounded-lg shadow-sm border border-gray-200">
    <div>
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-1">Réservations</h2>
        <p class="text-xs md:text-sm text-gray-500">Suivez les réservations clients et mettez à jour leur statut.</p>
    </div>
    <div class="flex items-center gap-3 text-xs md:text-sm text-gray-500">
        <span class="inline-flex items-center gap-2 px-3 py-1 bg-gray-100 rounded-full">
            <i class="fas fa-ticket text-indigo-500"></i>
            {{ $bookings->total() }} réservations
        </span>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-visible">
    <div class="overflow-x-auto -mx-4 md:mx-0">
        <div class="inline-block min-w-full align-middle">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-3 md:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Réf.</th>
                        <th class="px-3 md:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Client</th>
                        <th class="px-3 md:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase hidden sm:table-cell">Tour</th>
                        <th class="px-3 md:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase hidden md:table-cell">Date</th>
                        <th class="px-3 md:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Montant</th>
                        <th class="px-3 md:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Statut</th>
                        <th class="px-3 md:px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 md:px-6 py-3 md:py-4 text-xs md:text-sm text-gray-600">#{{ $booking->id }}</td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-xs md:text-sm text-gray-900">
                        <div class="font-semibold truncate max-w-[150px] md:max-w-none">{{ $booking->guest_name ?? $booking->user?->name ?? 'Invité' }}</div>
                        <div class="text-xs text-gray-500 truncate max-w-[150px] md:max-w-none">{{ $booking->guest_email ?? $booking->user?->email }}</div>
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-xs md:text-sm text-gray-600 hidden sm:table-cell">
                        <div class="font-semibold text-gray-900 truncate max-w-xs">{{ $booking->tour?->title }}</div>
                        <div class="text-xs text-gray-500">{{ $booking->tourDate?->start_at?->format('d/m/Y') ?? 'Date libre' }}</div>
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-xs md:text-sm text-gray-600 hidden md:table-cell">
                        {{ $booking->preferred_date ? \Carbon\Carbon::parse($booking->preferred_date)->format('d/m/Y') : '—' }}
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-xs md:text-sm font-semibold text-gray-900">
                        @php
                            $amount = (float)$booking->total_amount;
                            $fmt = \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert($amount));
                        @endphp
                        {{ $fmt }}
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'confirmed' => 'bg-green-100 text-green-800',
                                'canceled' => 'bg-red-100 text-red-700',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2 md:px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-right">
                        <x-admin.action-menu>
                            <form method="POST" action="{{ route('admin.bookings.updateStatus', $booking) }}" class="px-4 py-2">
                                @csrf
                                @method('PATCH')
                                <div class="text-xs font-semibold text-gray-400 uppercase mb-2">Changer le statut</div>
                                <div class="space-y-2">
                                    @foreach(['pending' => 'En attente', 'confirmed' => 'Confirmée', 'canceled' => 'Annulée'] as $statusValue => $label)
                                        <button type="submit" name="status" value="{{ $statusValue }}" class="flex w-full items-center gap-2 px-3 py-2 rounded hover:bg-gray-50 {{ $booking->status === $statusValue ? 'text-indigo-600 font-semibold' : '' }}">
                                            <i class="fas fa-circle text-xs"></i>
                                            {{ $label }}
                                        </button>
                                    @endforeach
                                </div>
                            </form>
                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Supprimer cette réservation ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50">
                                    <i class="fas fa-trash"></i>
                                    Supprimer
                                </button>
                            </form>
                        </x-admin.action-menu>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 md:px-6 py-12 text-center text-gray-500">Aucune réservation trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
        </div>
    </div>

    @if($bookings->hasPages())
        <div class="px-4 md:px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
