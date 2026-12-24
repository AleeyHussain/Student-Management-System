@extends('layout')

@section('content')
<div class="container-fluid p-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h3 class="m-0 font-weight-bold text-dark">Course Application</h3>
        </div>
        <div class="card-body">
            <a href="{{ url('/courses/create') }}" class="btn btn-success btn-sm mb-4" title="Add New Course">
                <i class="fa fa-plus" aria-hidden="true"></i> Add New Course
            </a>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Syllabus</th>
                            <th>Duration</th>
                            <th>Teacher</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($courses as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->syllabus }}</td>
                            <td>{{ $item->duration() }}</td>
                            <td>{{ $item->teacher?->name ?? 'Not assigned' }}</td>
                          <td class="text-center">
    <!-- VIEW: Visible to Everyone -->
    <a href="{{ url('/courses/' . $item->id) }}" class="btn btn-info btn-sm shadow-sm">
        <i class="fa fa-eye"></i> View
    </a>

    <!-- EDIT & DELETE: Only visible to Admin -->
    @if(Auth::user()->role == 'admin')
        <a href="{{ url('/courses/' . $item->id . '/edit') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fa fa-pencil-square-o"></i> Edit
        </a>

        <form method="POST" action="{{ url('/courses/' . $item->id) }}" style="display:inline">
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
