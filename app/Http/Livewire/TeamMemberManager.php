<?php

namespace App\Http\Livewire;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class TeamMemberManager extends Component
{
    public $name;
    public $email;
    public $phone_number;
    public $password;
    public $username;
    public $role_id;
    public $merchant_id;
    public $roles;
    public $isEditing = false;
    public $user;
    public $isMasterAdmin = false;

    protected $listeners = [
        'toggleMaster' => 'toggleIsMasterAdmin',
    ];
    public function mount($userId = null)
    {
        if ($userId) {
            $this->user = User::find($userId);
            $this->name = $this->user->name;
            $this->email = $this->user->email;
            $this->phone_number = $this->user->phone_number;
            $this->username = $this->user->username;
            $this->password = null;
            $this->role_id = $this->user->role_id;
            $this->isMasterAdmin = $this->user->isMasterAdmin;
            $this->isEditing = true;
        } else {
            $this->user = new User();
        }
    }
    public function render()
    {
        $this->roles = Role::where('slug', '!=', 'developer')->get();
        return view('livewire.team-member-manager');
    }

    public function addTeamMember()
    {
        $data = $this->validate([
            'name' => 'required|string',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->user->id ?? null),],
            'phone_number' => 'nullable|string',
            'password' => ($this->isEditing ? 'nullable' : 'required') . '|string|min:8',
            'username' => ['required', Rule::unique('users')->ignore($this->user->id ?? null),],
            'role_id' => 'required',
            'isMasterAdmin' => 'boolean', // Validate as boolean
        ]);
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'username' => $this->username,
            'role_id' => $this->role_id,
            'merchant_id' => Auth::user()->merchant_id,
            'isMasterAdmin' => $this->isMasterAdmin, // Save value
        ];

        // Hash password only if it's provided
        if (!empty($this->password)) {
            $data['password'] = bcrypt($this->password);
        }

        if ($this->isEditing) {
            $data['updated_by'] = Auth::user()->id;
            $this->user->update($data);
        } else {
            $data['created_by'] = Auth::user()->id;
            $data['updated_by'] = Auth::user()->id;
            $this->user->create($data);
            // $this->reset(['user']);
        }

        session()->flash('success', 'User has been successfully saved.');
        // $this->reset();
        return redirect('/users');
    }

    public function toggleIsMasterAdmin()
    {
        $this->isMasterAdmin = !$this->isMasterAdmin;
    }
}
