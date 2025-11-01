<div class="p-6 max-w-xl mx-auto bg-white rounded shadow">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <h2 class="text-xl font-bold mb-4">Asignar Rol a Usuario</h2>

    <form wire:submit.prevent="assignRole">
        <div class="mb-4">
            <label for="selectedUser" class="block mb-1 font-semibold">Usuario</label>
            <select wire:model="selectedUser" id="selectedUser" class="w-full border border-gray-300 rounded p-2">
                <option value="">-- Seleccione un usuario --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="selectedRole" class="block mb-1 font-semibold">Rol</label>
            <select wire:model="selectedRole" id="selectedRole" class="w-full border border-gray-300 rounded p-2">
                <option value="">-- Seleccione un rol --</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Asignar Rol
        </button>
    </form>
</div>
