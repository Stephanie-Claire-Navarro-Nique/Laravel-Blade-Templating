@extends('layouts.app')

@section('title', 'Student Page')

@section('content')

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Student Page</h2>

    <div class="space-y-3 mb-6">
        <p class="text-gray-600">
            <span class="font-medium text-gray-800">Name:</span>
            {{ $name }}
        </p>
        <p class="text-gray-600">
            <span class="font-medium text-gray-800">Course:</span>
            {{ $course }}
        </p>
    </div>

    @if($isEnrolled)
        <div class="border border-gray-200 rounded-lg p-4">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Enrolled Subjects</h2>
            <ul class="space-y-2">
                @foreach($subjects as $subject)
                    <li class="flex items-center gap-2 text-gray-600">
                        <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                        {{ $subject }}
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="text-red-600 font-medium">You are not enrolled.</p>
        </div>
    @endif

    <div class="mt-6 space-y-2">
        <p class="text-gray-600">@upper('hello student')</p>
        <p class="text-gray-600">@lower('HELLO STUDENT')</p>

    </div>

@endsection