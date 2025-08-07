@foreach($Onrequested as $request)
    <tr>
        <td>{{ $request->id }}</td>
        <td>{{ $request->user->name ?? 'N/A' }}</td>
        <td>{{ $request->user->email ?? 'N/A' }}</td>
        <td>{{ $request->WithdrawelAmount }}</td>
        <td>{{ ucfirst($request->status) }}</td>
        <td>{{ $request->created_at->format('d M Y') }}</td>
        <td>
        
                <span class="badge bg-secondary">---</span>
           
        </td>
    </tr>
@endforeach
