<tr class="{{ $post->is_archived ? 'bg-gray-200 text-gray-500' : '' }}">
    <td class="p-2">{{ $post->id }}</td>
    <td class="p-2">{{ $post->title }}</td>
    <td class="p-2">{{ $post->content }}</td>
     <td class="border px-4 py-2">
            {{ $post->user?->name ?? 'Unknown' }}
    <td class="p-2">
        {{ $post->is_archived ? 'Archived' : 'Active' }}
    </td>
    <td class="p-2">
        @if(!$post->is_archived)
            <button
                wire:click="archive"
                wire:loading.attr="disabled"
                class="bg-red-500 text-white px-2 py-1 rounded">
                Archive
            </button>
        @endif

         @if($post->is_archived)
            <button
                wire:click="unarchive"
                wire:loading.attr="disabled"
                class="bg-green-500 text-white px-2 py-1 rounded">
                Unarchive
            </button>
        @endif
    </td>
</tr>
