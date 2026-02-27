@extends('layouts/admin')
@section('title','Reports')
@section('m5','active')
@section('content')
<div class="container">
    <h5><i class="fa fa-bar-chart" aria-hidden="true"></i> Reports</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Reports</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12">
            <a class="btn btn-sm btn-warning p-0 px-2 mb-2" href="/report/upcoming/sendall" role="button"><i class="fa fa-envelope" aria-hidden="true"></i> Send All</a>
            <div class="table-responsive">
                <table id="example" class="table table-hover table-striped dtbox text-left border" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>EMAIL CC</th>
                        <th>NOTES</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <td>{{$client->id}}</td>
                        <td>{{$client->name}}</td>
                        <td>{{$client->email}}</td>
                        @php
                        $dataArray = explode(',', $client->emailcc);
                        @endphp
                        <td>
                            @foreach($dataArray as $value)
                            <span class="badge rounded-pill text-bg-warning font-12px">{{$value}}</span>
                            @endforeach
                        </td>
                        <td>{{$client->notes}}</td>
                        <td class="text-center">
                            <a href="/report/upcoming/preview/{{$client->id}}" class="btn btn-sm btn-primary p-0 px-2" role="button"><i class="fa fa-eye" aria-hidden="true"></i> View</a>
                            <a href="/report/upcoming/send/{{$client->id}}/single" class="btn btn-sm btn-warning p-0 px-2" role="button"><i class="fa fa-envelope" aria-hidden="true"></i> Send</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("Reports Loaded!");
        new DataTable('#example');
    });
</script>
@endsection
@section('exJS')
@endsection