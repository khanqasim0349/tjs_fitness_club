@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-gray-900 rounded-2xl p-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-semibold text-white mb-6">Add New Member</h2>

        <form action="{{ route('members.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-gray-300 mb-1">Name</label>
                <input type="text" name="name" class="w-full bg-gray-800 text-white rounded-lg px-3 py-2" required>
            </div>

            <div>
                <label class="block text-gray-300 mb-1">Phone</label>
                <input type="text" name="phone" class="w-full bg-gray-800 text-white rounded-lg px-3 py-2" required>
            </div>

            <div>
                <label class="block text-gray-300 mb-1">Address</label>
                <textarea name="address" rows="3" class="w-full bg-gray-800 text-white rounded-lg px-3 py-2"></textarea>
            </div>

            <div>
                <label class="block text-gray-300 mb-1">Status</label>
                <select name="status" class="w-full bg-gray-800 text-white rounded-lg px-3 py-2">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-300 mb-1">Payment Status</label>
                <select name="payment_status" class="w-full bg-gray-800 text-white rounded-lg px-3 py-2">
                    <option value="paid">Paid</option>
                    <option value="unpaid">Unpaid</option>
                </select>
            </div>

            {{-- ✅ New Admission Fee Checkbox --}}
            <div class="flex items-center gap-2 mt-2">
                <input type="checkbox" name="admission_fee_applicable" id="admission_fee_applicable" checked class="w-4 h-4 text-green-500 bg-gray-800 border-gray-600 rounded focus:ring-green-500">
                <label for="admission_fee_applicable" class="text-gray-300 text-sm">
                    Admission fee applicable (₨500)
                </label>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('members.index') }}" class="px-4 py-2 bg-gray-700 text-gray-200 rounded-lg hover:bg-gray-600">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                    Save Member
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
