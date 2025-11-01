<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UsersIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public int $perPage = 10;

    public ?int $editingId = null;
    public string $name = '';
    public string $email = '';
    public ?string $password = null;
    public array $selectedRoles = [];

    protected $queryString = ['search','roleFilter'];

    protected function rules(): array
    {
        return [
            'name' => ['required','string','min:3'],
            'email' => ['required','email', Rule::unique('users','email')->ignore($this->editingId)],
            'password' => [$this->editingId ? 'nullable' : 'required','min:6'],
            'selectedRoles' => ['array'],
        ];
    }

    public function updatingSearch(){ $this->resetPage(); }
    public function updatingRoleFilter(){ $this->resetPage(); }

    public function create()
    {
        $this->reset(['editingId','name','email','password','selectedRoles']);
        $this->dispatch('open-user-modal');
    }

    public function edit(int $id)
    {
        $u = User::with('roles')->findOrFail($id);
        $this->editingId = $u->id;
        $this->name = $u->name;
        $this->email = $u->email;
        $this->password = null;
        $this->selectedRoles = $u->roles()->pluck('name')->toArray();
        $this->dispatch('open-user-modal');
    }

    public function save()
    {
        abort_unless(auth()->user()->can($this->editingId ? 'users.update' : 'users.create'), 403);
        $data = $this->validate();

        $u = $this->editingId ? User::findOrFail($this->editingId) : new User();
        $u->name = $data['name'];
        $u->email = $data['email'];
        if (!empty($data['password'])) $u->password = bcrypt($data['password']);
        $u->save();

        $u->syncRoles($this->selectedRoles);

        session()->flash('message', $this->editingId ? 'Usuario actualizado.' : 'Usuario creado.');
        $this->dispatch('close-user-modal');
        $this->reset(['editingId','name','email','password','selectedRoles']);
    }

    public function delete(int $id)
    {
        abort_unless(auth()->user()->can('users.delete'), 403);
        $u = User::findOrFail($id);
        if (auth()->id() === $u->id) {
            $this->addError('delete','No puedes eliminar tu propio usuario.');
            return;
        }
        $u->delete();
        session()->flash('message','Usuario eliminado.');
    }

    public function render()
    {
        $roles = Role::orderBy('name')->pluck('name');
        $query = User::query()
            ->with('roles')
            ->when($this->search, fn($q) =>
                $q->where(fn($qq) =>
                    $qq->where('name','like',"%{$this->search}%")
                       ->orWhere('email','like',"%{$this->search}%")
                )
            )
            ->when($this->roleFilter, fn($q) =>
                $q->whereHas('roles', fn($r)=>$r->where('name',$this->roleFilter))
            )
            ->latest('id');

        return view('livewire.admin.users-index', [
            'users' => $query->paginate($this->perPage),
            'roles' => $roles,
        ]);
    }
}
