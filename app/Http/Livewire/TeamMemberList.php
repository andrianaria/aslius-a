<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class TeamMemberList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $currentPage = 1;

    public $search = '';

    public $sortBy = 'name'; // Default sorting column

    public $sortDirection = 'asc'; // Default sorting direction

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $users = User::query()
            ->with('role')
            ->whereHas('role', function ($query) {
                $query->where('slug', '!=', 'developer');
            })
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%')
                    ->orWhere('username', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        return view('livewire.team-member-list', ['users' => $users]);
    }
}
