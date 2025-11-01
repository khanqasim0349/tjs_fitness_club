<tr class="border-b border-gray-700">
<td class="py-2 px-3">{{ $name }}</td>
<td class="py-2 px-3">{{ $email }}</td>
<td class="py-2 px-3">{{ $age }}</td>
<td class="py-2 px-3">
<span class="px-2 py-1 rounded text-xs {{ $status === 'Active' ? 'bg-green-800 text-green-300' : 'bg-red-800 text-red-300' }}">{{ $status }}</span>
</td>
<td class="py-2 px-3">{{ $phone }}</td>
</tr>
