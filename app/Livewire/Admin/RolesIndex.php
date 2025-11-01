<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rule;

class RolesIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public ?int $editingId = null;
    public string $name = '';
    public array $selectedPerms = [];

    protected function rules(): array
    {
        return [
            'name' => ['required','string','min:3', Rule::unique('roles','name')->ignore($this->editingId)],
            'selectedPerms' => ['array']
        ];
    }

    public function updatingSearch(){ $this->resetPage(); }

    public function create()
    {
        $this->reset(['editingId','name','selectedPerms']);
        $this->dispatch('open-role-modal');
    }

    public function edit(int $id)
    {
        $r = Role::with('permissions')->findOrFail($id);
        $this->editingId = $r->id;
        $this->name = $r->name;
        $this->selectedPerms = $r->permissions()->pluck('name')->toArray();
        $this->dispatch('open-role-modal');
    }

    public function save()
    {
        $this->authorizeAction($this->editingId ? 'roles.update' : 'roles.create');
        $data = $this->validate();

        $r = $this->editingId ? Role::findOrFail($this->editingId) : new Role();
        $r->name = $data['name'];
        $r->guard_name = $r->guard_name ?? 'web';
        $r->save();

        $r->syncPermissions($this->selectedPerms);

        session()->flash('message', $this->editingId ? 'Rol actualizado.' : 'Rol creado.');
        $this->dispatch('close-role-modal');
        $this->reset(['editingId','name','selectedPerms']);
    }

    public function delete(int $id)
    {
        $this->authorizeAction('roles.delete');
        $r = Role::findOrFail($id);
        if ($r->name === 'admin') {
            $this->addError('delete','No puedes eliminar el rol admin.');
            return;
        }
        $r->delete();
        session()->flash('message','Rol eliminado.');
    }

    private function authorizeAction(string $perm): void
    {
        abort_unless(auth()->user()->can($perm), 403);
    }

    public function render()
    {
        $perms = Permission::orderBy('name')->pluck('name')->toArray();
        $roles = Role::query()
            ->when($this->search, fn($q) => $q->where('name','like',"%{$this->search}%"))
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.admin.roles-index', [
            'roles' => $roles,
            'permissions' => $perms,
        ]);
    }
}
