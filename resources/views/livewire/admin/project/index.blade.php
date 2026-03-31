<div>
    <a href="/admin/projects/create"
        class="bg-blue-500 text-white px-4 py-2 rounded">
        + Add Project
    </a>

    <div class="mt-4 bg-white rounded-xl shadow p-4">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b">
                    <th>Title</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($projects as $project)
                    <tr class="border-b">
                        <td>{{ $project->title }}</td>

                        <td>
                            <img src="{{ asset('storage/'.$project->image) }}"
                                class="w-16 h-16 object-cover rounded">
                        </td>

                        <td class="space-x-2">
                            <a href="/admin/projects/edit/{{ $project->id }}"
                                class="text-blue-500">Edit</a>

                            <button wire:click="delete({{ $project->id }})"
                                class="text-red-500">
                                Delete
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $projects->links() }}
        </div>
    </div>
</div>