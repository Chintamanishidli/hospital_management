@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-semibold mb-4">Search Patient</h1>
  <form action="{{ route('search.patient') }}" method="get" class="flex gap-2">
    <input name="q" required placeholder="Patient name / ID / Phone" class="flex-1 border rounded p-2" />
    <button class="px-4 py-2 rounded bg-blue-600 text-white">Search</button>
  </form>
</div>
@endsection