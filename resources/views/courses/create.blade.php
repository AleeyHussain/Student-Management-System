@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Courses Page</div>
  <div class="card-body">
      
      <!-- CHANGE FROM /student TO /students -->
<form action="{{ url('courses') }}" method="post">
    {!! csrf_field() !!}
    
    <label>Name</label><br/>
    <input type="text" name="name" id="name" class="form-control"><br/>
    
    <label>Syllabus</label><br/>
    <input type="text" name="syllabus" id="syllabus" class="form-control"><br/>
    
    <label>Duration</label><br/>
    <input type="text" name="duration" id="duration" class="form-control"><br/>
    
    <label>Fee (Rs)</label>
        <input type="number" name="fee" min="1" value="{{ old('fee') }}" class="form-control" required><br>
        @error('fee')<div class="text-danger">{{ $message }}</div>@enderror
        <input type="submit" value="Save" class="btn btn-success"><br/>
</form>

   
  </div>
</div>
 
@stop 