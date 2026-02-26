@extends('admin.pages.home')

@section('main-content')

<form method="POST" action="{{ route('admin.pages.banner.store') }}" enctype="multipart/form-data">
    @csrf
    
  <div class="form-group">
    <label for="heading">@lang('Small Heading')</label>
    <input type="heading" name="small_heading" class="form-control" id="heading" placeholder="Enter SmallHeading" value="{{ @$banner->small_heading }}">
  </div>
  <div class="form-group">
    <label for="heading">@lang('Heading')</label>
    <input type="heading" name="heading" class="form-control" id="heading" placeholder="Enter Heading" value="{{ @$banner->heading }}">
  </div>
  <div class="form-group">
    <label for="description">@lang('Description')</label>
    <textarea name="description" class="form-control" id="description" rows="5" placeholder="Enter description">{{ @$banner->description }}</textarea>
  </div>

   <div class="mb-3">
        <label for="image" class="form-label">@lang('Image Upload')</label>
        <input type="file" name="image" id="image" class="form-control">

        @if(!empty($banner?->image))
            <div class="mt-2">
                <p class="text-muted mb-1">@lang('Current Image:')</p>
                <img src="{{ asset('storage/'.@$banner->image) }}" width="120" class="rounded">
            </div>
        @endif
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>

</form>

@endsection