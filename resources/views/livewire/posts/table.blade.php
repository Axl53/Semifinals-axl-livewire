<div class="container mt-4">
    <div class="card border-primary">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Posts</h2>
        </div>
        <div class="card-body">
            @if (session()->has('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @elseif (session()->has('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <button class="btn btn-primary mb-3 w-100" wire:click="$toggle('showForm')">
                        {{ $showForm ? 'Hide Form' : 'New Post' }}
                    </button>
                    @if ($showForm)
                        <div class="card border-info mb-3">
                            <div class="card-header bg-info text-white">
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

                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-secondary flex-fill" wire:click="$set('showForm', false)">Cancel</button>
                                        <button type="submit" class="btn btn-success flex-fill">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <table class="table table-bordered border-dark">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>Author</th>
                                <th>Date</th>
                                <th>Action</th>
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
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm" wire:click="deletePost({{ $post->id }})"
                                            onclick="return confirm('Are you sure you want to delete this post?')">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
