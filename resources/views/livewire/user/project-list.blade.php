<div class="grid md:grid-cols-3 gap-6">
    @foreach ($projects as $project)
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-4">
            
            <img src="{{ asset('storage/'.$project->image) }}"
                 class="rounded-lg mb-3 h-40 w-full object-cover">

            <h2 class="font-bold text-lg">{{ $project->title }}</h2>

            <p class="text-sm text-gray-600">
                {{ $project->description }}
            </p>

            @if($project->link)
                <a href="{{ $project->link }}"
                   class="text-blue-500 text-sm mt-2 inline-block">
                    View Project →
                </a>
            @endif
        </div>
    @endforeach
</div>