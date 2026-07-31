@extends('layouts.admin')

@section('content')

<div class="p-8">

    <h1 class="text-3xl font-bold mb-8">
        Add Blog
    </h1>

    <form
        method="POST"
        action="/admin/blogs"
        enctype="multipart/form-data"
        class="bg-white p-8 rounded-xl border space-y-6">

        @csrf

        <input
            name="title"
            placeholder="Blog title"
            class="w-full border p-3 rounded"
            required>

        <input
            type="file"
            name="image"
            accept="image/*"
            class="w-full border p-3 rounded"
            required>

        <input
            name="category"
            placeholder="Category"
            class="w-full border p-3 rounded"
            required>

        <textarea
            name="content"
            rows="8"
            placeholder="Content"
            class="w-full border p-3 rounded"
            required></textarea>

        <button
            class="bg-[#FA8232] text-white px-8 py-3 rounded">

            Save Blog

        </button>

    </form>

</div>

@endsection