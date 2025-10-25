<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Table extends Component
{
    public $title, $content;
    public $showForm = false;
    public $posts;

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::orderBy('created_at', 'asc')->get();
    }

    public function createPost()
    {
        $this->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:5',
        ]);

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => fake()->name(),
        ]);

        // refresh and reset
        $this->reset(['title', 'content', 'showForm']);
        $this->loadPosts();
    }

    public function deletePost($id)
    {
        $post = Post::find($id);

        if ($post) {
            $post->delete();
            session()->flash('message', 'Post deleted successfully.');
            $this->loadPosts();
        } else {
            session()->flash('error', 'Post not found.');
        }
    }

    public function render()
    {
        return view('livewire.posts.table');
    }
}
