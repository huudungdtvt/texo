@props(['project'])

<a href="{{ route('projects.show', $project->slug) }}"
   class="group block overflow-hidden rounded-xl bg-white shadow-sm transition hover:shadow-lg">
    <div class="aspect-[4/3] overflow-hidden bg-gray-100">
        @if($project->featured_image)
            <img src="{{ media($project->featured_image) }}" alt="{{ $project->name }}"
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @endif
    </div>
    <div class="p-5">
        <h3 class="font-bold text-gray-900 group-hover:text-[var(--brand)] line-clamp-2">{{ $project->name }}</h3>
        <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-500">
            @if($project->location)<span>📍 {{ $project->location }}</span>@endif
            @if($project->year)<span>📅 {{ $project->year }}</span>@endif
        </div>
    </div>
</a>
