@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">UPDATE SERVICE</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('service.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{ route('service.update', $service->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{$service->id}}" />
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

                            @if(!empty($service->image))
                            <div>
                                <img width="150" src="{{ asset('/admin-assets/uploads/service/'.$service->image)}}" alt="">
                            </div>
                            @endif
                        </div>
                         <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category">Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="category"
                                class="form-select form-control @error('category') is-invalid @enderror">
                                    <option value="">Select</option>
                                    <option value="Core_value" @if(old('category',$service->category)=='Core_value') selected @endif>Core Value</option>
                                    <option value="Service" @if(old('category',$service->category)=='Service') selected @endif>Service</option>
                                    <option value="Manpower" @if(old('category',$service->category)=='Manpower') selected @endif>Man Power</option>

                               </select>
                                @error('category')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>





                        <!-- Status Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                    <option value="..">Select</option>
                                    <option value="publish" {{ old('status', $service->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="draft" {{ old('status', $service->status) == 'draft' ? 'selected' : '' }}>Draft</option>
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
                                    value="{{$service->title}}">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Subtitle Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="subtitle">Subtitle</label>
                                <textarea name="subtitle" id="subtitle" rows="3"
                                    class="form-control @error('subtitle') is-invalid @enderror"
                                    placeholder="Input Subtitle">{{$service->subtitle}}</textarea>
                                @error('subtitle')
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
                <a href="{{ route('service.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>

    </div>
    <!-- /.card -->
</section>
@endsection
