@extends('admin.layout')

@section('title', 'Utilisateurs')

@section('content')
<div class="mb-6 flex justify-between items-center bg-white p-6 rounded-lg shadow-sm border border-gray-200">
    <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-1">Liste des utilisateurs</h2>
        <p class="text-sm text-gray-500">Gérez les comptes, rôles et activités.</p>
    </div>
    <div class="flex items-center gap-3 text-sm text-gray-500">
        <span class="inline-flex items-center gap-2 px-3 py-1 bg-gray-100 rounded-full">
            <i class="fas fa-users text-indigo-500"></i>
            {{ $users->total() }} utilisateurs
        </span>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-visible">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Utilisateur</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Rôle</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Réservations</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Créé le</th>
                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">#{{ $user->id }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($user->role ?? 'user') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->bookings_count }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <x-admin.action-menu>
                            <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" class="px-4 py-2">
                                @csrf
                                @method('PATCH')
                                <div class="text-xs font-semibold text-gray-400 uppercase mb-2">Changer de rôle</div>
                                <div class="space-y-2">
                                    <button type="submit" name="role" value="user" class="flex w-full items-center gap-2 px-3 py-2 rounded hover:bg-gray-50 {{ $user->role === 'user' ? 'text-indigo-600 font-semibold' : '' }}">
                                        <i class="fas fa-user"></i>
                                        Utilisateur
                                    </button>
                                    <button type="submit" name="role" value="admin" class="flex w-full items-center gap-2 px-3 py-2 rounded hover:bg-gray-50 {{ $user->role === 'admin' ? 'text-indigo-600 font-semibold' : '' }}">
                                        <i class="fas fa-shield-halved"></i>
                                        Administrateur
                                    </button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">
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
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">Aucun utilisateur enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
