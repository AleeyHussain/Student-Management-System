@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Courses Page</div>
  <div class="card-body">
      
      <form action="{{ url('courses/' .$courses->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        <input type="hidden" name="id" id="id" value="{{$courses->id}}" id="id" />
        <label>Name</label></br>
        <input type="text" name="name" id="name" value="{{$courses->name}}" class="form-control"></br>
        <label>Syllabus</label></br>
        <input type="text" name="syllabus" id="syllabus" value="{{$courses->syllabus}}" class="form-control"></br>
        <label>Duration</label></br>
        <input type="text" name="duration" id="duration" value="{{$courses->duration}}" class="form-control"></br>
        <label>Fee (Rs)</label>
        <input type="number" name="fee" min="1" value="{{ old('fee', $courses->fee) }}" class="form-control" required><br>
        @error('fee')<div class="text-danger">{{ $message }}</div>@enderror
        <label>Teacher</label>
        <select name="teacher_id" class="custom-select mb-3">
            <option value="">Not assigned</option>
            @foreach($teachers as $t)<option value="{{ $t->id }}" @if(old('teacher_id', $courses->teacher_id) == $t->id) selected @endif>{{ $t->name }}</option>@endforeach
        </select>
        <input type="submit" value="Update" class="btn btn-success"></br>
    </form>
   
  </div>
</div>
 
@stop