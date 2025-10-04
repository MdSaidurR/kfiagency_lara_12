@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Post Details</h1>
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

        <div>
            @if(!empty($singlePost->image))
            <div>
                <img class="img-fluid" src="{{ asset('admin-assets/uploads/about/'.$singlePost->image)}}" alt="">
            </div>
            @endif
        </div>

        <div class="topTitle mb-20">
            {{$singlePost->name}}
        </div>

        <div class="topTitle mb-20">
            {{$singlePost->title}}
        </div>


        <div class="PostDescription">
            {!! $singlePost->description !!}
        </div>

    </div>
    <!-- /.card -->
</section>

@endsection
