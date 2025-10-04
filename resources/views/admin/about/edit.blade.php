@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW about</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('about.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{ route('about.update', $about->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{$about->id}}" />
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Image Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="image">Image <span class="tf-color-1">*</span></label>
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            @if(!empty($about->image))
                            <div>
                                <img width="100" src="{{ asset('/admin-assets/uploads/about/'.$about->image)}}" alt="">
                            </div>
                            @endif
                        </div>

                        <!-- Alt Field -->
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="alt">Alt <span class="tf-color-1">*</span></label>
                                <input type="text" name="alt" id="alt"
                                    class="form-control @error('alt') is-invalid @enderror"
                                    placeholder="Input Alt" value="{{$about->alt}}">
                                @error('alt')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="mb-3">
                                <label for="name">Name <span class="tf-color-1">*</span></label>
                                <input type="text" name="name" id="alt"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Input name" value="{{$about->name}}">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>



                        <!-- Status Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-select form-control @error('status') is-invalid @enderror">
                                    <option value="..">Select</option>
                                    <option value="Publish" {{ old('status', $about->status) == 'Publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="Draft" {{ old('status', $about->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Title Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title">Title <span class="tf-color-1">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder="Input Title"
                                    value="{{$about->title}}">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <!-- Slug Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="tf-color-1">*</span></label>
                                <input type="text" name="slug" id="slug"
                                    class="form-control @error('slug') is-invalid @enderror" placeholder="Slug"
                                    value="{{$about->slug}}">
                                @error('slug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Content Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description">Description <span class="tf-color-1">*</span></label>
                                <textarea name="description" id="summernote"
                                    class="summernote form-control @error('description') is-invalid @enderror"
                                    rows="20">{{$about->description}}</textarea>
                                @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('about.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>

    </div>
    <!-- /.card -->
</section>
@endsection

@section('customJs')
<script>
$(function() {
    $("input[name='title']").on("change", function() {
        $("input[name='slug']").val(StringToSlug($(this).val()));
    });
});

function StringToSlug(Text) {
    return Text

        .replace(/[^a-zA-Z0-9\u0980-\u09FF\s]+/g, "")
        .replace(/\s+/g, "-")
        .replace(/^-+/, "")
        .replace(/-+$/, "")
        .toLowerCase();
}
</script>
@endsection
