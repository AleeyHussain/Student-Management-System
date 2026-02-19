@extends('layout')
@section('content')
<div class="card">
  <div class="card-header">Edit Batch</div>
  <div class="card-body">
      
      <form action="{{ url('batches/' . $batches->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        
        <label>Batch Name</label><br/>
        <input type="text" name="name" value="{{ $batches->name }}" class="form-control"><br/>

        <label>Course Name</label><br/>
        <select name="course_id" class="form-control">
            @foreach($courses as $id => $name)
                <option value="{{ $id }}" {{ $batches->course_id == $id ? 'selected' : '' }}>
                    {{ $name }}
                </option>
            @endforeach
        </select><br/>

        <label>Start Date</label><br/>
        <!-- type="date" adds the calendar and value ensures the saved date shows up -->
        <input type="date" name="start_date" value="{{ $batches->start_date }}" class="form-control"><br/>

        <input type="submit" value="Update" class="btn btn-success"><br/>
      </form>
   
  </div>
</div>
@stop
