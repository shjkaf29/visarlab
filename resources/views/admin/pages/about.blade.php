@extends('admin.pages.home')

@section('main-content')

<form class="px-5 my-5" action="{{ route('about.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="form-group">
    <label for="exampleInputEmail1"><h1>Section Heading</h1></label>
    <input name="heading" class="form-control form-control-lg" type="text" placeholder=".form-control-lg" value="{{ $section->heading ?? '' }}" >
  </div>
  <div class="form-group">
    <label for="exampleFormControlTextarea1">Content Paragraph</label>
    <textarea name="paragraph" class="form-control" id="exampleFormControlTextarea1" rows="3">{{ $section->paragraph ?? '' }}</textarea>
  </div>
   <div class="form-group">
    <label for="exampleFormControlFile1">Upload Image</label>
    <input name="image" type="file" class="form-control-file" id="exampleFormControlFile1">
    @if(!empty($section->image)){
      <img src="{{ asset($section->image) }}" alt="" width="150" class="mt-2">
    }
    @endif
  </div>
  <button type="submit" class="btn btn-primary">Submission for change</button>
</form>
    
@endsection