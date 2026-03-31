<?php
namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Project;

class ProjectList extends Component
{
    public $projects;

    public function mount()
    {
        $this->projects = Project::latest()->get();
    }

    public function render()
    {
        return view('livewire.user.project-list');
    }
}