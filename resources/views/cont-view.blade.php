@extends('layouts/admin')
@section('title','View Container')
@section('m2','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-shield" aria-hidden="true"></i> {{$cont->cont}} - View</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/shipments">Shipments</a></li>
            <li class="breadcrumb-item"><a href="/shipments/view/{{$cont->master}}">Master</a></li>
            <li class="breadcrumb-item"><a href="/house/view/{{$cont->house}}">House</a></li>
            <li class="breadcrumb-item active" aria-current="page">Container</li>
        </ol>
    </nav>
</div>
<!-- Section for Shipments -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► House Shipments</legend>
        <form action="/cont/update" method="post">
            @csrf
            <input type="hidden" name="edit_id" id="edit_id" value="{{$cont->id}}">
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="cont">CONT</label>
                    <input type="text" class="float-end w-75" name="cont" id="cont" value="{{$cont->cont}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="seal">SEAL</label>
                    <input type="text" class="float-end w-75" name="seal" id="seal" value="{{$cont->seal}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="goods">GOODS</label>
                    <input type="text" class="float-end w-75" name="goods" id="goods" value="{{$cont->goods}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="pkg">Unit / Pkg</label>
                    <input type="number" class="float-end w-25" name="pkg" id="pkg" value="{{$cont->pkg}}">
                    <input type="number" class="float-end w-25" name="unit" id="unit" value="{{$cont->unit}}">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="weight">WEIGHT</label>
                    <input type="text" class="float-end w-75" name="weight" id="weight" value="{{$cont->weight}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="cbm">MEASURE</label>
                    <input type="text" class="float-end w-75" name="cbm" id="cbm" value="{{$cont->cbm}}">
                </div>
                <div class="col-md-3 bg-light">
                </div>
                <div class="col-md-3 bg-light">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="fa fa-edit" aria-hidden="true"></i> Update Container</button>
                </div>
            </div>
        </form>
    </fieldset>
</div>
<!-- Section for Shipments End -->
<!-- Section for Containers -->
<div class="container mb-5"></div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("Container Loaded!");
    });
</script>
@endsection
@section('exJS')
@endsection