@extends('layout')

@section('content')
@include('partials.import', ['type' => 'enrollments'])
<div class="container-fluid p-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h3 class="m-0 font-weight-bold text-dark">Enrollment Application</h3>
        </div>
        <div class="card-body">
            <a href="{{ url('/enrollments/create') }}" class="btn btn-success btn-sm mb-4" title="Add New Enrollment">
                <i class="fa fa-plus" aria-hidden="true"></i> Add New Enrollment
            </a>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Enroll no</th>
                            <th>Batch</th>
                            <th>Student</th>
                            <th>Join Date</th>
                            <th>Discount</th>
                            <th>Fee</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($enrollments as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->enroll_no }}</td>
                            <td>{{ $item->batch?->name }}</td>
                            <td>{{ $item->student?->name }}</td>
                            <td>{{ $item->join_date }}</td>
                            <td>{{ $item->discount }}</td>
                            <td>{{ $item->fee }}</td>
                            <td class="text-center">
                                <!-- VIEW -->
                                <a href="{{ url('/enrollments/' . $item->id) }}" class="btn btn-info btn-sm shadow-sm">
                                    <i class="fa fa-eye"></i> View
                                </a>

                                <!-- EDIT -->
                                <a href="{{ url('/enrollments/' . $item->id . '/edit') }}" class="btn btn-primary btn-sm shadow-sm">
                                    <i class="fa fa-pencil-square-o"></i> Edit
                                </a>

                                <!-- DELETE -->
                                <form method="POST" action="{{ url('/enrollments/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                    {{ method_field('DELETE') }}
                                    {{ csrf_field() }}
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Confirm delete?')">
                                        <i class="fa fa-trash-o"></i> Delete
                                    </button>
                                </form>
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
