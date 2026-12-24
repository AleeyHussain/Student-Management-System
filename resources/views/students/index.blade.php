@extends('layout')

@section('content')
@include('partials.import', ['type' => 'students'])
<div class="container-fluid p-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h3 class="m-0 font-weight-bold text-dark">Student Application</h3>
        </div>
        <div class="card-body">
            <!-- Hide "Add New" from Students -->
            @if(Auth::user()->role == 'admin' || Auth::user()->role == 'teacher')
            <a href="{{ url('/students/create') }}" class="btn btn-success btn-sm mb-4" title="Add New Student">
                <i class="fa fa-plus" aria-hidden="true"></i> Add New Student
            </a>
            @endif
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Mobile</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($students as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->address }}</td>
                            <td>{{ $item->mobile }}</td>
                            <td class="text-center">
                                <!-- VIEW (Everyone can see) -->
                                <a href="{{ url('/students/' . $item->id) }}" class="btn btn-info btn-sm shadow-sm">
                                    <i class="fa fa-eye"></i> View
                                </a>

                                <!-- Hide Edit and Delete from Students -->
                                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'teacher')
                                    <!-- EDIT -->
                                    <a href="{{ url('/students/' . $item->id . '/edit') }}" class="btn btn-primary btn-sm shadow-sm">
                                        <i class="fa fa-pencil-square-o"></i> Edit
                                    </a>

                                    <!-- DELETE -->
                                    <form method="POST" action="{{ url('/students/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                        {{ method_field('DELETE') }}
                                        {{ csrf_field() }}
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Confirm delete?')">
                                            <i class="fa fa-trash-o"></i> Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
