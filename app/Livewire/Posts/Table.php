<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Table extends Component
{
    public $posts;

    public function mount()
    {
        $this->refreshPosts();
    }

    public function refreshPosts()
    {
        // Load posts in ascending order (oldest first)
        $this->posts = Post::latest()
        ->with('user')->get();
    }

    public function render()
    {
        return view('livewire.posts.table', [
            'posts' => $this->posts,
        ]);
    }
}
