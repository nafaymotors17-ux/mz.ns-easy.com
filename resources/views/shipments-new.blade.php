@extends('layouts/admin')
@section('title','Add Shipment')
@section('m2','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-ship" aria-hidden="true"></i> Add Shipments</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/shipments">Shipments</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Shipment</li>
        </ol>
    </nav>
</div>
<!-- Section for Shipments -->
<div class="container font-12px">
    <fieldset>
        <form action="/shipments/new" method="POST">
            @csrf
            <legend class="fw-bold">Master Shipment</legend>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="bk">BK #</label>
                    <input type="text" class="float-end w-75" name="bk" id="bk" autocomplete="off">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="bl">BL #</label>
                    <input type="text" class="float-end w-75" name="bl" id="bl" autocomplete="off">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="line">LINE</label>
                    <input type="text" class="float-end w-75" name="line" id="line" list="line_list" autocomplete="off">
                    <datalist id="line_list">
                        <option value="MAERSK"></option>
                        <option value="ONE-LINE"></option>
                        <option value="MSC"></option>
                        <option value="COSCO"></option>
                        <option value="CMA CMG"></option>
                        <option value="OOCL"></option>
                    </datalist>
                </div>
                <div class="col-md-3 bg-light text-center">
                    <button type="submit" name="submit" class="btn btn-sm btn-primary"><i class="fa fa-check" aria-hidden="true"></i> Save</button>
                </div>
            </div>
        </form>
    </fieldset>
</div>
<!-- Section for Shipments End -->
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("New Shipment Loaded!");
        new DataTable('#example');
    });
</script>
@endsection
@section('exJS')
@endsection