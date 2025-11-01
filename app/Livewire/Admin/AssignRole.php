<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;


class AssignRole extends Component
{
    public $users;
    public $roles;
    public $selectedUser = '';
    public $selectedRole = '';

    public function mount()
    {
        $this->users = User::all();
        $this->roles = Role::all();
    }

    public function assignRole()
    {
        $user = User::find($this->selectedUser);
        if ($user && $this->selectedRole) {
            $user->syncRoles([$this->selectedRole]);
            session()->flash('message', 'Rol asignado correctamente al usuario.');
        }
    }

    public function render()
    {
        return view('livewire.admin.assign-role');
    }
}
