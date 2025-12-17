@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-semibold mb-4">Upload Marksheet / Document</h1>

    <form action="{{ route('analyze.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <input type="file" name="document" required class="border p-2 rounded">

        <button class="bg-sky-600 text-white px-4 py-2 rounded">
            Scan & Analyze
        </button>
    </form>
</div>
@endsection
