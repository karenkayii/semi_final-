<div class="p-4">
    <!-- Header section with title and New Post button -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Posts</h2>

        <!-- Button for creating a new post -->
        <a href="{{ route('posts.create') }}"
           class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
            + New Post
        </a>
    </div>

    <!-- Posts Table -->
    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">ID</th>
                <th class="p-2">Title</th>
                <th class="p-2">Content</th>
                <th class="p-2">Author</th>
                <th class="p-2">Status</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                {{-- Use wire:key for dynamic Livewire children in loops --}}
                <livewire:posts.table-row :post="$post" :wire:key="$post->id" />
            @empty
                <tr>
                    <td colspan="5" class="text-center p-4">No posts found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
