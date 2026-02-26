@extends('admin.pages.home')

@section('main-content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h3 class="text-center mb-4">Manage Client Section</h3>

                    <form action="{{ route('client.store') }}" method="POST" class="card p-4 shadow-sm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Trusted by" value="{{ $coverage->title }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Highlight</label>
                            <input type="text" name="highlight" class="form-control" placeholder="95,000+" value="{{ $coverage->highlight }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" placeholder="businesses" value="{{ $coverage->subtitle }}">
                        </div>

                        <button type="submit" class="btn btn-primary w-25">Save</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
