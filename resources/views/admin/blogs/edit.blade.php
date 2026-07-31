@extends('layouts.admin')

@section('content')

<div class="p-8">

    <h1 class="text-3xl font-bold mb-8">
        Edit Blog
    </h1>

    <form
        method="POST"
        action="/admin/blogs/{{ $blog->id }}"
        enctype="multipart/form-data"
        class="bg-white p-8 rounded-xl border space-y-6">

        @csrf
        @method('PUT')

        <input
            name="title"
            value="{{ $blog->title }}"
            class="w-full border p-3 rounded"
            required>

        <div>

            <img
                src="{{ asset('storage/'.$blog->image) }}"
                class="w-40 mb-4 rounded border">

            <input
                type="file"
                name="image"
                accept="image/*"
                class="w-full border p-3 rounded">

        </div>

        <input
            name="category"
            value="{{ $blog->category }}"
            class="w-full border p-3 rounded"
            required>

        <textarea
            name="content"
            rows="8"
            class="w-full border p-3 rounded"
            required>{{ $blog->content }}</textarea>

        <button
            class="bg-[#FA8232] text-white px-8 py-3 rounded">

            Update Blog

        </button>

    </form>

</div>

@endsection