<div class="container mt-5">
    <h2>Posts</h2>

    {{-- Button to show/hide form --}}
    <button onclick="toggleForm()" class="btn btn-primary mb-3">New Post</button>

    {{-- Hidden form --}}
    <div id="postForm" style="display:none; border: 1px solid #ccc; padding: 20px; border-radius: 10px;">
        <h3>Create Post</h3>
        @livewire('posts.create')
    </div>

    {{-- Table --}}
    <hr>
    @livewire('posts.table')
</div>

{{-- Simple script to show/hide the form --}}
<script>
    function toggleForm() {
        const form = document.getElementById('postForm');
        form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
    }
</script>

{{-- Add a bit of styling --}}
<style>
    .btn {
        background-color: #3490dc;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
    }
    .btn:hover {
        background-color: #2779bd;
    }
</style>
