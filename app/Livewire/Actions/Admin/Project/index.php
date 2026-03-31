<?php

namespace App\Livewire\Admin\Project;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Project;

class Index extends Component
{
    use WithPagination;

    public function delete($id)
    {
        Project::find($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.project.index', [
            'projects' => Project::latest()->paginate(5)
        ]);
    }
}