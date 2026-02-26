@extends('admin.pages.home')

@section('main-content')

{{-- {{ route('faq.store') }} --}}
<div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <h3 class="text-center mb-4">Add FAQ</h3>

                <form action="{{ route('admin.pages.faq.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <input type="text" name="question" class="form-control" placeholder="Enter question" value="{{ @$faq->question }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Answer</label>
                        <textarea name="answer" class="form-control" rows="4" placeholder="Enter answer">{{ @$faq->answer }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">

                        @if(!empty(@$faq->image))
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$faq->image) }}" alt="">
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-25 align-center">
                        Save FAQ
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection