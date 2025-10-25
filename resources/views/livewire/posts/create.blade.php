<div class="max-w-2xl mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-semibold mb-6">Create New Post</h2>

    <form wire:submit.prevent="save">
        <!-- Title -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">Title</label>
            <input type="text" wire:model="title"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                   placeholder="Enter post title">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Content -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">Content</label>
            <textarea wire:model="content"
                      class="w-full border rounded px-3 py-2 h-32 focus:outline-none focus:ring"
                      placeholder="Enter post content"></textarea>
            @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        {{-- <div class="mb-4">
  <label for="author" class="block text-gray-700 font-semibold">Author</label>
  <input type="text" id="author" wire:model="author" class="border rounded w-full p-2" placeholder="Enter author name">
  @error('author') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div> --}}


        <!-- Buttons -->
        <div class="flex justify-between items-center">
            <a href="{{ route('posts.index') }}" class="text-gray-600 hover:underline">← Back</a>

            <button type="submit"
                    class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Save Post
            </button>
        </div>
    </form>
</div>
