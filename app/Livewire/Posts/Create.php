<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Create extends Component
{
    public $title, $content, $author = 'Admin';

    protected $rules = [
        'title' => 'required|min:3',
        'content' => 'required|min:5',
        
    ];
    public function save()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $this->author,
        ]);

            $this->reset(['title', 'content']);
            $this->emit('postAdded');
            session()->flash('message', 'Post created successfully!');

        // Reset form fields
        $this->title = '';
        $this->content = '';
        $this->author = 'Admin';

        // Emit event to notify other components
        $this->emit('postAdded');
    }
    public function render()
    {
        return view('livewire.posts.create');
    }
}
