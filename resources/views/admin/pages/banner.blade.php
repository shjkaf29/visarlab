@extends('admin.pages.home')

@section('main-content')

<form class="px-5 my-5" action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="form-group">
    <label for="exampleInputEmail1"><h1>Section Heading</h1></label>
    <input name="heading" class="form-control form-control-lg" type="text" placeholder=".form-control-lg" value="{{ $banner->heading ?? '' }}">
  </div><div class="form-group">
    <label for="exampleInputEmail1"><h4>@lang('Subheading Heading')/h4></label>
    <input name="subheading" class="form-control form-control-lg" type="text" placeholder=".form-control-lg" value="{{ $banner->subheading ?? '' }}">
  </div>
  <div class="form-group">
    <label for="exampleFormControlTextarea1">Content Paragraph</label>
    <textarea name="paragraph" class="form-control" id="exampleFormControlTextarea1" rows="3">{{ $banner->paragraph ?? '' }}</textarea>
  </div>
   <div class="form-group">
    <label for="exampleFormControlFile1">Upload Image</label>
    <input name="image" type="file" class="form-control-file" id="exampleFormControlFile1">
    @if(!empty($banner->image))
       <img src="{{ asset($banner->image) }}" alt="image" height="150" width="150" class="my-3 mx-3">
    @endif
  </div>
  <button type="submit" class="btn btn-primary">Submission for change</button>
</form>
    
@endsection