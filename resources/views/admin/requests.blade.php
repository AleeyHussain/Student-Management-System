@extends('layout')
@section('content')
<h2 class="h4 mb-3">Registration requests</h2>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table mb-0">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>School</th><th>Role</th><th></th></tr></thead>
        <tbody>
            @forelse($requests as $r)
                <tr>
                    <td>{{ $r->name }}</td><td>{{ $r->email }}</td><td>{{ $r->phone }}</td><td>{{ $r->school }}</td><td>{{ ucfirst($r->role) }}</td>
                    <td>
                        <form method="POST" action="{{ route('requests.approve', $r) }}">
                            @csrf
                            <button class="btn btn-sm btn-success">Approve</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">No pending requests.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
