@extends('admin.pages.home')

@section('main-content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4 text-center">Video Section Settings</h4>

                    <form method="POST" action="{{ route('admin.pages.video.store') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- Heading --}}
                        <div class="mb-3">
                            <label for="heading" class="form-label">Heading</label>
                            <input type="text" name="heading" class="form-control" id="heading" placeholder="Enter heading" value="{{ $video->heading }}">
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" class="form-control" id="description" rows="4" placeholder="Enter description">
                                {{ $video->description }}
                            </textarea>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Thumbnail Image</label>
                            <input type="file" name="image" class="form-control" id="image" accept="image/*">

                            @if($video?->image)
                                <div class="mt-2">
                                    <p class="text-muted mb-1">Current Image:</p>
                                    <img src="{{ asset('storage/'.$video->image) }}" alt="Thumbnail" width="150" class="rounded">
                                </div>
                            @endif
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Save Video Section
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection