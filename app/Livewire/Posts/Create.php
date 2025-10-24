<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Create extends Component
{
    public $title = '';
    public $content = '';

    protected $rules = [
        'title' => 'required|min:3',
        'content' => 'required|min:5',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => 'Admin',
        ]);

        $this->dispatch('postAdded');
        $this->reset(['title', 'content']);
        session()->flash('message', '✅ Post created successfully!');
    }

    public function render()
    {
        return view('livewire.posts.create');
    }
}
