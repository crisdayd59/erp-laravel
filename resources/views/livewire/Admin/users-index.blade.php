<!-- filepath: resources/views/livewire/Admin/users-index.blade.php -->
<div class="space-y-4">
    @if(session()->has('message'))
        <div class="bg-green-50 p-3 text-green-800 rounded shadow">{{ session('message') }}</div>
    @endif

    <div class="flex justify-between items-center gap-3">
        <div class="flex gap-2">
            <input type="text" wire:model.debounce.400ms="search" placeholder="Buscar usuario" class="border rounded px-3 py-2 w-60">
            <select wire:model="perPage" class="border rounded px-3 py-2">
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
        </div>
        <button wire:click="create" class="bg-indigo-600 text-white px-3 py-2 rounded hover:bg-indigo-700 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nuevo usuario
        </button>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Rol</th>
                    <th class="px-4 py-2 w-32">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($users as $user)
                    <tr>
                        <td class="px-4 py-2 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2">{{ $user->roles->pluck('name')->join(', ') }}</td>
                        <td class="px-4 py-2 text-right flex gap-2">
                            <button wire:click="edit({{ $user->id }})" class="px-3 py-1 rounded border hover:bg-gray-50 text-indigo-600">Editar</button>
                            <button wire:click="delete({{ $user->id }})" class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-500">No se encontraron usuarios</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $users->links() }}</div>
    </div>

    {{-- Modal para crear/editar usuario --}}
    <div x-data="{ open: @entangle('showModal') }">
        <div x-show="open" class="fixed inset-0 bg-black/40"></div>
        <div x-show="open" class="fixed inset-0 flex justify-center items-center p-4">
            <div class="bg-white rounded-lg shadow w-full max-w-3xl p-5">
                <h3 class="text-lg font-semibold mb-4">{{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Nombre</label>
                        <input type="text" wire:model.defer="name" class="w-full border rounded px-3 py-2">
                        @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" wire:model.defer="email" class="w-full border rounded px-3 py-2">
                        @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mt-2">Rol</label>
                        <select wire:model.defer="role" class="w-full border rounded px-3 py-2">
                            @foreach($roles as $r)
                                <option value="{{ $r }}">{{ $r }}</option>
                            @endforeach
                        </select>
                        @error('role') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mt-4 flex justify-end gap-2">
                    <button x-on:click="open=false" class="px-4 py-2 border rounded hover:bg-gray-50">Cancelar</button>
                    <button wire:click="save" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>