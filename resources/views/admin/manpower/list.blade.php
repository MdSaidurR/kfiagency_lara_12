@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">MANPOWER INQUIRY LIST</h3>
            </div>
            <div class="col-sm-6 text-right">

            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">

        <div class="card">
            <form action="" method="get">
                <div class="card-header">
                    <div class="card-title">
                        <button type="button" onClick="window.location.href='{{ route('manpower.list') }}'"
                            class="btn btn-danger btn-sm">Reset</button>
                    </div>
                    <div class="card-tools">
                        <div class="input-group input-group" style="width: 250px;">
                            <input value="{{ Request::get('keyword')}}" type="text" name="keyword"
                                class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Company Name</th>
                            <th>Industry</th>
                            <th>Contact Person</th>
                            <th>Designation</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Type</th>
                            <th> Worker No</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($manpower->isNotEmpty())
                        @foreach($manpower as $power)
                        <tr>
                            <td>{{ $power->id }}</td>
                            <td>{{$power->company_name }}</td>
                            <td>{{ $power->industry }}</td>
                            <td>{{ $power->contact_name }}</td>
                            <td>{{ $power->designation }}</td>
                            <td>{{ $power->contact_email}}</td>
                            <td>{{ $power->contact_phone }}</td>
                            <td>{{ $power->manpower_type }}</td>
                            <td>{{ $power->number_workers }}</td>


                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="5"> Records Not Found</td>
                        </tr>
                        @endif

                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $manpower->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection
