<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Role as RoleModel;


class Role extends Component
{
    public $roles, $role, $showForm = false, $editMode = false;

    protected $rules = [
        'role.name' => 'required|string|max:255',
        'role.description' => 'nullable|string|max:255',
    ];

    public function mount()
    {
        $this->resetForm();
        $this->loadRoles();
    }

    public function loadRoles()
    {
        $this->roles = Role::all();
    }

    public function create()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->editMode = false;
    }

    public function store()
    {
        $this->validate();
        Role::create($this->role);
        $this->closeForm();
        $this->loadRoles();
    }

    public function edit($id)
    {
        $this->role = Role::findOrFail($id)->toArray();
        $this->showForm = true;
        $this->editMode = true;
    }

    public function update()
    {
        $this->validate();
        Role::findOrFail($this->role['id'])->update($this->role);
        $this->closeForm();
        $this->loadRoles();
    }

    public function delete($id)
    {
        Role::findOrFail($id)->delete();
        $this->loadRoles();
    }

    public function closeForm()
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm()
    {
        $this->role = ['name' => '', 'description' => ''];
        $this->editMode = false;
    }

    public function render()
    {
        $model = RoleModel::all();
        return view('livewire.role', ['roles' => $model]);
    }
}
