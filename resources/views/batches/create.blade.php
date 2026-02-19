@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Add New Batch</div>
  <div class="card-body">
      
<form action="{{ url('batches') }}" method="post">
    {!! csrf_field() !!}
    
    <label>Batch Name</label><br/>
    <input type="text" name="name" class="form-control" placeholder="e.g. Laravel007" required><br/>
    
    <label>Course Name</label><br/>
    <!-- UPDATED: This dropdown sends the ID (number) to satisfy the database -->
    <select name="course_id" id="course_id" class="form-control" required>
        <option value="">-- Select Course --</option>
        @foreach($courses as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
        @endforeach
    </select><br/>
    
    <label>Start Date</label><br/>
    <!-- UPDATED: type="date" adds the calendar picker -->
    <input type="date" name="start_date" id="start_date" class="form-control" required><br/>
    
    <input type="submit" value="Save" class="btn btn-success"><br/>
</form>

  </div>
</div>
 
@stop
