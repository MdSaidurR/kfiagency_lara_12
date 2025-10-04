@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW NEWS</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('news.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{ route('media.update', $media->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{$media->id}}" />
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Image Field -->
                        <div class="col-md-3">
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

                            @if(!empty($media->image))
                            <div>
                                <img width="150" src="{{ asset('/admin-assets/uploads/advertisement/'.$media->image)}}"
                                    alt="">
                            </div>
                            @endif
                        </div>

                        <!-- Title Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="title">Title <span class="tf-color-1">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder="Input Title"
                                    value="{{$media->title}}">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="subtitle">Url</label>
                                <textarea name="url" id="url" rows="3"
                                    class="form-control @error('url') is-invalid @enderror"
                                    placeholder="Input Url">{{$media->url}}</textarea>
                                @error('url')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Category Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                            <label for="category">Category <span class="tf-color-1">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="">Select</option>
                                <option value="Media Partner" @selected(old('category', $media->category) == 'Media Partner')>Media Partner</option>
                                <option value="Header Ads" @selected(old('category', $media->category) == 'Header Ads')>Header Ads</option>
                                <option value="Big Ads" @selected(old('category', $media->category) == 'Big Ads')>Big Ads</option>
                                <option value="Conference" @selected(old('category', $media->category) == 'Conference')>Conference</option>
                            </select>
                            @error('category')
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
                                    class="form-select @error('status') is-invalid @enderror">
                                    <option value="..">Select</option>
                                    <option value="Publish"
                                        {{ old('status', $media->status) == 'Publish' ? 'selected' : '' }}>Publish
                                    </option>
                                    <option value="Draft"
                                        {{ old('status', $media->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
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
                <a href="{{ route('media.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
            // Remove punctuation marks and special characters except letters, digits, and spaces
            .replace(/[^a-zA-Z0-9\u0980-\u09FF\s]+/g, "")
            // Replace spaces between words with a hyphen
            .replace(/\s+/g, "-")
            // Remove leading hyphens if any
            .replace(/^-+/, "")
            // Remove trailing hyphens if any
            .replace(/-+$/, "")
            // Convert to lowercase (doesn't affect Bangla but handles English)
            .toLowerCase();
    }
</script>
@endsection
