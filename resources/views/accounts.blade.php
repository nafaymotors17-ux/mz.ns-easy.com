@extends('layouts/admin')
@section('title','Accounts')
@section('m3','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-bank" aria-hidden="true"></i> Accounts</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Accounts</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12">
            <div class="container p-2 bg-light mb-3 font-12px">
                <form method="post" action="/accounts">
                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <label for="name">NAME : </label>
                            <input type="txt" name="name" id="name" class="w-75 float-end">
                        </div>
                        <div class="col-md-3">
                            <label for="address">ADDRESS : </label>
                            <input type="txt" name="address" id="address" class="w-75 float-end">
                        </div>
                        <div class="col-md-3">
                            <label for="country">COUNTRY : </label>
                            <input type="txt" name="country" id="country" class="w-75 float-end">
                        </div>
                        <div class="col-md-3">
                            <label for="email">EMAIL : </label>
                            <input type="txt" name="email" id="email" class="w-75 float-end">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3">
                            <label for="tel">TEL : </label>
                            <input type="txt" name="tel" id="tel" class="w-75 float-end">
                        </div>
                        <div class="col-md-3">
                            <label for="whatsapp">WHATSAPP : </label>
                            <input type="txt" name="whatsapp" id="whatsapp" class="w-75 float-end">
                        </div>
                        <div class="col-md-3">
                            <label for="contact">CONTACT : </label>
                            <input type="txt" name="contact" id="contact" class="w-75 float-end">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-sm btn-primary w-100 p-0"><i class="fa fa-check-circle" aria-hidden="true"></i> Add New Client</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover border font-12px w-100" id="example">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NAME</th>
                            <th>EMAIL</th>
                            <th>WHATSAPP</th>
                            <th>CONTACT</th>
                            <th>BALANCE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td>{{$client->id}}</td>
                            <td><a href="/account/view/{{$client->id}}">{{$client->name}}</a></td>
                            <td>{{$client->email}}</td>
                            <td>{{$client->tel}}</td>
                            <td>{{$client->contact}}</td>
                            <td>MZN {{$client->release}}</td>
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
        console.log("Accounts Loaded!");
        new DataTable('#example');
    });
</script>
@endsection
@section('exJS')
@endsection