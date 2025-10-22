<div>
  

    @if (session()->has('message'))
        <div class="bg-green-200 text-green-800 p-2 mb-3">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <label>Title:</label>
            <input type="text" wire:model="title" class="border p-1 w-full">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Content:</label>
            <textarea wire:model="content" class="border p-1 w-full"></textarea>
            @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Submit</button>

    </form>
</div>
