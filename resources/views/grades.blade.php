@extends('layouts.app')

@section('title', 'Grades')

@section('content')

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Grades</h2>

    <div class="space-y-3">
        @foreach($grades as $subject => $grade)
            <div class="flex items-center justify-between border border-gray-200 rounded-lg px-4 py-3">
                <span class="text-gray-700 font-medium">{{ $subject }}</span>
                <span class="text-green-600 font-bold">{{ $grade }}</span>
            </div>
        @endforeach
    </div>

@endsection