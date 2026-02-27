@extends('layouts/admin')
@section('title','View Account')
@section('m3','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-bank" aria-hidden="true"></i> View Accounts</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/accounts">Accounts</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{$client->id}} - {{$client->name}}</li>
        </ol>
    </nav>
    <a href="/account/ledger/{{$client->id}}" class="btn btn-sm btn-primary px-2 fw-bold"><i class="fa fa-address-book" aria-hidden="true"></i> Ledger</a>
    <a href="/account/statement/{{$client->id}}" class="btn btn-sm btn-primary px-2 fw-bold"><i class="fa fa-save" aria-hidden="true"></i> Statement</a>
</div>
<div class="container mt-1">
    <fieldset class="w-100">
        <legend><i class="fa fa-bank" aria-hidden="true"></i> Client</legend>
        <div class="container font-12px">
            <form method="POST" action="/account/update">
                @csrf
                <input type="hidden" name="id" value="{{$client->id}}">
                <div class="row">
                    <div class="col-md-3">
                        <label for="name">NAME</label>
                        <input type="text" id="name" name="name" value="{{$client->name}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">
                        <label for="address">ADDRESS</label>
                        <input type="text" id="address" name="address" value="{{$client->address}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">
                        <label for="country">COUNTRY</label>
                        <input type="text" id="country" name="country" value="{{$client->country}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">
                        <label for="email">EMAIL</label>
                        <input type="text" id="email" name="email" value="{{$client->email}}" class="w-75 float-end">
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col-md-3">
                        <label for="reg">REG</label>
                        <input type="text" id="reg" name="reg" value="{{$client->reg}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">
                        <label for="tel">TEL</label>
                        <input type="text" id="tel" name="tel" value="{{$client->tel}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">
                        <label for="whatsapp">WHATSAPP</label>
                        <input type="text" id="whatsapp" name="whatsapp" value="{{$client->whatsapp}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">
                        <label for="emailcc">EMAIL CC</label>
                        <input type="text" id="emailcc" name="emailcc" value="{{$client->emailcc}}" class="w-75 float-end">
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col-md-3">
                        <label for="contact">CONTACT</label>
                        <input type="text" id="contact" name="contact" value="{{$client->contact}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">
                        <label for="notes">NOTES</label>
                        <input type="text" id="notes" name="notes" value="{{$client->notes}}" class="w-75 float-end">
                    </div>
                    <div class="col-md-3">

                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-sm btn-primary w-100 p-0 fw-bold"><i class="fa fa-check-circle" aria-hidden="true"></i> Update</button>
                    </div>
                </div>
            </form>
        </div>
    </fieldset>
</div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("View Account Loaded!");
    });
</script>
@endsection
@section('exJS')
@endsection