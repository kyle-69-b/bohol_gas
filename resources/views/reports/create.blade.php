{{-- resources/views/reports/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Report Fuel Price')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold mb-6">Report Fuel Price</h1>

    {{-- Show validation errors --}}
    @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fca5a5;border-radius:8px;padding:14px 16px;margin-bottom:20px">
            <div style="font-size:14px;font-weight:600;color:#dc2626;margin-bottom:6px">Please fix the following:</div>
            <ul style="margin:0;padding-left:18px">
                @foreach($errors->all() as $error)
                    <li style="font-size:13px;color:#dc2626">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Gas Station</label>
            <select name="station_id" class="w-full border rounded px-3 py-2 @error('station_id') border-red-500 @enderror" required>
                <option value="">Select Station</option>
                @foreach($stations as $station)
                    <option value="{{ $station->id }}" {{ request('station') == $station->id ? 'selected' : '' }}>
                        {{ $station->name }} - {{ $station->brand }} ({{ $station->municipality }})
                    </option>
                @endforeach
            </select>
            @error('station_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Fuel Type</label>
            <select name="fuel_type" class="w-full border rounded px-3 py-2" required>
                <option value="Regular">Regular (Gasoline)</option>
                <option value="Premium">Premium (Gasoline)</option>
                <option value="Diesel">Diesel</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Price per Liter (₱)</label>
            <input type="number" name="price" step="0.01" min="0" max="200"
                   value="{{ old('price') }}"
                   class="w-full border rounded px-3 py-2 @error('price') border-red-500 @enderror" required>
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Photo of Pump Display</label>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/jpg"
                   class="w-full border rounded px-3 py-2 @error('photo') border-red-500 @enderror" required>
            <p class="text-sm text-gray-500 mt-1">Take a clear photo showing the pump display and price (JPEG or PNG, max 2MB)</p>
            @error('photo')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Submit Report
        </button>
    </form>
</div>
@endsection
