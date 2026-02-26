@extends('admin.pages.home')

@section('main-content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h3 class="text-center mb-4">Update Benefits Section</h3>

                    <form action="{{ route('benefit.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Main Title</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="What is Benefits of AppointLab Software" value="{{ @$benefit->title }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Short description about software">{{ @$benefit->description }}</textarea>
                        </div>

                        <hr>

                        <h5 class="mb-3">Benefit Item 1</h5>

                        <div class="mb-3">
                            <label class="form-label">Item 1 Title</label>
                            <input type="text" name="item1_title" class="form-control"
                                   placeholder="Time Efficiency" value="{{ @$benefit->item1_title }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Item 1 Description</label>
                            <textarea name="item1_desc" class="form-control" rows="2"
                                      placeholder="Description for item 1">{{ @$benefit->item1_desc }}</textarea>
                        </div>

                        <hr>

                        <h5 class="mb-3">Benefit Item 2</h5>

                        <div class="mb-3">
                            <label class="form-label">Item 2 Title</label>
                            <input type="text" name="item2_title" class="form-control"
                                   placeholder="Improved Customer Experience" value="{{ @$benefit->item2_title }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Item 2 Description</label>
                            <textarea name="item2_desc" class="form-control" rows="2"
                                      placeholder="Description for item 2">{{ @$benefit->item2_desc }}</textarea>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Upload Image 1</label>
                            <input type="file" name="image1" class="form-control" accept="image/*">

                            @if(!empty($benefit->image1))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$benefit->image1) }}" alt="" width="120">
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Image 2</label>
                            <input type="file" name="image2" class="form-control" accept="image/*">

                            @if(!empty($benefit->image2))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$benefit->image2) }}" alt="" width="120">
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Button Link</label>
                            <input type="text" name="button_link" class="form-control"
                                   placeholder="See More Benefits URL" value="{{ @$benefit->button_link }}">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Save Benefits Section
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
