<div class="container mt-4">
    <h2 class="mb-3">Posts</h2>

    <!-- New Post Button -->
    <button class="btn btn-primary mb-3" wire:click="$toggle('showForm')">
        {{ $showForm ? 'Close' : 'New Post' }}
    </button>

    <!-- Create Form (hidden by default) -->
    @if ($showForm)
        <div class="card border-primary mb-4">
            <div class="card-header bg-primary text-white">
                Create New Post
            </div>
            <div class="card-body">
                <form wire:submit.prevent="createPost">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" id="title" wire:model="title" class="form-control" placeholder="Enter post title">
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea id="content" wire:model="content" class="form-control" placeholder="Enter post content"></textarea>
                        @error('content') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn btn-success">Save</button>
                </form>
            </div>
        </div>
    @endif

    <!-- Posts Table -->
    <table class="table table-bordered border-dark">
        <thead class="table-primary text-center">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Author</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->content }}</td>
                    <td>{{ $post->author }}</td>
                    <td>{{ $post->created_at->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
