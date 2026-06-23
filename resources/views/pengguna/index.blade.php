@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Pengguna</h4>
    <div class="card p-4">
        <table class="table table-hover">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th></tr></thead>
            <tbody>
                @foreach($users as $user)
                    @php
                        $emailMap = [
                            'purchase@1.com' => 'Purchase',
                            'kasir@1.com' => 'Kasir',
                            'owner@1.com' => 'Owner',
                        ];
                        $displayName = $emailMap[$user->email] ?? $user->name;
                        // Calculate row number across pagination
                        $rowNo = (isset($users) && method_exists($users, 'currentPage')) ? (($users->currentPage()-1) * $users->perPage()) + $loop->iteration : $loop->iteration;
                    @endphp
                    <tr>
                        <td>{{ $rowNo }}</td>
                        <td>{{ $displayName }}</td>
                        <td>{{ $user->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $users->links() }}
    </div>
</div>
@endsection
