@extends('admin.pages.home')

@section('main-content')

<form method="POST" action="{{ route('admin.pages.about.store') }}" enctype="multipart/form-data">
    @csrf
  <div class="form-group">
    <label for="exampleInputEmail1">@lang('Heading')</label>
    <input type="text" name="heading" class="form-control" id="heading" placeholder="Enter heading" value="{{ $about->heading ?? '' }}">
  </div>
  <div class="form-group">
    <label for="description">@lang('Description')</label>
    <textarea name="description" class="form-control" id="description" rows="5" placeholder="Enter description">{{ old('description', $about->description ?? '') }}</textarea>
  </div>
  
   <div class="form-group">
        <label for="image">@lang('Upload Image')</label>
        <input type="file" name="image" class="form-control" id="image" accept="image/*">
        @if(!empty($about->image))
            <small>Current Image:</small>
            <br>
            <img src="{{ asset('storage/'.$about->image) }}" alt="About Image" width="150">
        @endif
    </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>

@endsection