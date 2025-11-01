<div class="space-y-4">
    @if(session()->has('message'))
        <div class="rounded-md bg-green-50 p-3 text-sm text-green-800">
            {{ session('message') }}
        </div>
    @endif

    <div class="flex justify-between items-center gap-3">
        <div class="flex gap-2">
            <input type="text" wire:model.debounce.400ms="search" placeholder="Buscar rol"
                   class="border rounded px-3 py-2 w-60">
            <select wire:model="perPage" class="border rounded px-3 py-2">
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
        </div>

       {{-- @can('roles.create') --}}
            <button wire:click="create"
                    class="bg-indigo-600 text-black px-3 py-2 rounded hover:bg-indigo-700">
                Nuevo rol
            </button>
       {{-- @endcan --}}
    </div>

    <div class="overflow-x-auto bg-black  rounded shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Rol</th>
                    <th class="px-4 py-2">Permisos</th>
                    <th class="px-4 py-2 w-32"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($roles as $r)
                    <tr>
                        <td class="px-4 py-2 font-medium">{{ $r->name }}</td>
                        <td class="px-4 py-2">
                            @php $names = $r->permissions()->pluck('name')->toArray(); @endphp
                            @forelse($names as $p)
                                <span class="inline-block bg-gray-100 px-2 py-1 rounded mr-1">{{ $p }}</span>
                            @empty
                                <span class="text-gray-400">Sin permisos</span>
                            @endforelse
                        </td>
                        <td class="px-4 py-2 text-right">
                           {{-- @can('roles.update')--}}
                                <button wire:click="edit({{ $r->id }})" class="px-3 py-1 rounded border hover:bg-gray-50 mr-2">Editar</button>
                            {{--@endcan --}}
                           {{-- @can('roles.delete')--}}
                                <button wire:click="delete({{ $r->id }})" class="px-3 py-1 rounded bg-red-600 text-black hover:bg-red-700">Eliminar</button>
                           {{-- @endcan --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-gray-500">No se encontraron roles</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $roles->links() }}</div>
    </div>

    {{-- Modal --}}
    <div x-data="{ open: false }" x-on:open-role-modal.window="open=true" x-on:close-role-modal.window="open=false">
        <div x-show="open" class="fixed inset-0 bg-black/40"></div>
        <div x-show="open" class="fixed inset-0 flex justify-center items-center p-4">
            <div class="bg-white rounded-lg shadow w-full max-w-3xl p-5">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold">{{ $editingId ? 'Editar rol' : 'Nuevo rol' }}</h3>
                    <button x-on:click="open=false" class="text-gray-500">✕</button>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium">Nombre del rol</label>
                    <input type="text" wire:model.defer="name" class="mt-1 block w-full border rounded px-3 py-2">
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

                    <label class="block text-sm font-medium mt-4">Permisos</label>
                    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-2 max-h-72 overflow-auto border rounded p-2 mt-1">
                        @foreach($permissions as $perm)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" wire:model.defer="selectedPerms" value="{{ $perm }}">
                                <span>{{ $perm }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button x-on:click="open=false" class="px-4 py-2 border rounded hover:bg-gray-50">Cancelar</button>
                    <button wire:click="save" class="px-4 py-2 bg-indigo-600 text-black rounded hover:bg-indigo-700">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>
