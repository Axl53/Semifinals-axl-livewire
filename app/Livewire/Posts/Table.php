<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;
class Table extends Component
{
    public $posts;
    
    protected $listeners = ['postAdded' => 'refreshPosts'];
    public function mount()
    {
        $this->posts = Post::latest()->get();
    }
    public function render()
    {
        $this->posts = Post::latest()->get();
        return view('livewire.posts.table');
    }
}
