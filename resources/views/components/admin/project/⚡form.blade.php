<?php

namespace App\Livewire\Admin\Project;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Project;

class Form extends Component
{
    use WithFileUploads;

    public $projectId;
    public $title, $description, $link, $image, $oldImage;

    public function mount($id = null)
    {
        if ($id) {
            $project = Project::find($id);
            $this->projectId = $project->id;
            $this->title = $project->title;
            $this->description = $project->description;
            $this->link = $project->link;
            $this->oldImage = $project->image;
        }
    }

    public function save()
    {
        $this->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => $this->projectId ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ]);

        if ($this->image) {
            $imagePath = $this->image->store('projects', 'public');
        } else {
            $imagePath = $this->oldImage;
        }

        Project::updateOrCreate(
            ['id' => $this->projectId],
            [
                'title' => $this->title,
                'description' => $this->description,
                'link' => $this->link,
                'image' => $imagePath
            ]
        );

        return redirect('/admin/projects');
    }

    public function render()
    {
        return view('livewire.admin.project.form');
    }
}