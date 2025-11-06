@extends('layout')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-semibold mb-4">{{ $title }}</h2>
        <div class="prose max-w-none">
            {!! nl2br(e($content)) !!}
        </div>
    </div>
</div>
@endsection
