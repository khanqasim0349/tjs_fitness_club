@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Edit Member</h1>

    <form action="{{ route('members.update', $member->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="text-gray-300">Name</label>
            <input type="text" name="name" value="{{ old('name', $member->name) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('name') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('phone') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Address</label>
            <input type="text" name="address" value="{{ old('address', $member->address) }}" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
            @error('address') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Status</label>
            <select name="status" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
                <option value="active" {{ $member->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $member->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-gray-300">Payment Status</label>
            <select name="payment_status" class="w-full px-3 py-2 rounded bg-gray-800 text-white">
                <option value="paid" {{ $member->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="unpaid" {{ $member->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
            </select>
            @error('payment_status') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-green-500 px-4 py-2 text-white rounded hover:bg-green-600">Update Member</button>
    </form>
</div>
@endsection
