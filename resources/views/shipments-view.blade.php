@extends('layouts/admin')
@section('title','View Shipment')
@section('m2','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-ship" aria-hidden="true"></i> View Shipments</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/shipments">Shipments</a></li>
            <li class="breadcrumb-item active" aria-current="page">View Shipment</li>
        </ol>
    </nav>
</div>
<!-- Section for Shipments -->
<div class="container font-12px">
    <fieldset>
        <form action="/shipments/master/update" method="post">
            @csrf
            <input type="hidden" name="edit_id" id="edit_id" value="{{$master->id}}">
            <legend class="fw-bold">► Master Shipment</legend>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="id">ID</label>
                    <input type="text" class="float-end w-75" name="id" id="id" value="{{$master->id}}" disabled>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="created_by">Updated_By</label>
                    <input type="text" class="float-end w-75" name="created_by" id="created_by" value="{{$master->created_by}}" disabled>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="created_at">Created_At</label>
                    <input type="text" class="float-end w-75" name="created_at" id="created_at" value="{{$master->created_at}}" disabled>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="updated_at">Updated_At</label>
                    <input type="text" class="float-end w-75" name="updated_at" id="updated_at" value="{{$master->updated_at}}" disabled>
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="bk">BK #</label>
                    <input type="text" class="float-end w-75" name="bk" id="bk" value="{{$master->bk}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="bl">BL #</label>
                    <input type="text" class="float-end w-75" name="bl" id="bl" value="{{$master->bl}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="line">LINE</label>
                    <input type="text" class="float-end w-75" name="line" id="line" value="{{$master->line}}" list="line_list" autocomplete="off">
                    <datalist id="line_list">
                        <option value="MAERSK"></option>
                        <option value="ONE-LINE"></option>
                        <option value="MSC"></option>
                        <option value="COSCO"></option>
                        <option value="CMA CMG"></option>
                        <option value="OOCL"></option>
                    </datalist>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="freight">FREIGHT</label>
                    <select class="float-end w-75" name="freight" id="freight">
                        <option value="{{$master->freight}}">{{$master->freight}}</option>
                        <option value="COLLECT">COLLECT</option>
                        <option value="PREPAID">PREPAID</option>
                    </select>
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="btype">BL TYPE</label>
                    <select class="float-end w-75" name="btype" id="btype">
                        <option value="{{$master->btype}}">{{$master->btype}}</option>
                        <option value="ORIGINAL">ORIGINAL</option>
                        <option value="WAYBILL">WAYBILL</option>
                        <option value="SURRENDER">SURRENDER</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="surrender">SURRENDER</label>
                    <select class="float-end w-75" name="surrender" id="surrender">
                        <option value="{{$master->surrender}}">{{$master->surrender}}</option>
                        <option value="Pending">Pending</option>
                        <option value="Done">Done</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="stype">TYPE</label>
                    <select class="float-end w-75" name="stype" id="stype">
                        <option value="{{$master->stype}}">{{$master->stype}}</option>
                        <option value="FCL">FCL</option>
                        <option value="LCL">LCL</option>
                        <option value="RoRo">RoRo</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="dtype">DELIVERY</label>
                    <select class="float-end w-75" name="dtype" id="dtype">
                        <option value="{{$master->dtype}}">{{$master->dtype}}</option>
                        <option value="PORT">PORT</option>
                        <option value="RAIL">RAIL</option>
                        <option value="CARRIER">CARRIER</option>
                    </select>
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="por">PLACE <br>OF RECIPT</label>
                    <input type="text" class="float-end w-75" name="por" id="por" value="{{$master->por}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="pol">PORT <br>OF LOADING</label>
                    <input type="text" class="float-end w-75" name="pol" id="pol" value="{{$master->pol}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="pod">PORT OF<br>DISCHARGE</label>
                    <input type="text" class="float-end w-75" name="pod" id="pod" value="{{$master->pod}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="podel">PLACE OF<br> DELIVERY</label>
                    <input type="text" class="float-end w-75" name="podel" id="podel" value="{{$master->podel}}">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="anf">ANF</label>
                    <select class="float-end w-75" name="anf" id="anf">
                        <option value="{{$master->anf}}">{{$master->anf}}</option>
                        <option value="Pending">Pending</option>
                        <option value="Received">Received</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="inv">INV</label>
                    <input type="txt" class="float-end w-75" name="inv" id="inv" value="{{$master->inv}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="amount">Amount</label>
                    <input type="txt" class="float-end w-75" name="amount" id="amount" value="{{$master->amount}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="recipt">Recipt</label>
                    <input type="txt" class="float-end w-75" name="recipt" id="recipt" value="{{$master->recipt}}">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="vvoy">VESSEL</label>
                    <input type="text" class="float-end w-75" name="vvoy" id="vvoy" value="{{$master->vvoy}}" list="vvoy_list" autocomplete="off">
                    <datalist id="vvoy_list">
                        <option value="MAERSK"></option>
                        <option value="ONE-LINE"></option>
                        <option value="MSC"></option>
                        <option value="COSCO"></option>
                        <option value="CMA CMG"></option>
                        <option value="OOCL"></option>
                    </datalist>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="etd">ETD</label>
                    <input type="date" class="float-end w-75" name="etd" id="etd" value="{{$master->etd}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="eta">ETA</label>
                    <input type="date" class="float-end w-75" name="eta" id="eta" value="{{$master->eta}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="etype">E Type</label>
                    <input type="text" class="float-end w-75" name="etype" id="etype" value="{{$master->etype}}" list="etype_list" autocomplete="off">
                    <datalist id="etype_list">
                        <option value="20DRY">20DRY</option>
                        <option value="20REF">20REF</option>
                        <option value="40DRY">40DRY</option>
                        <option value="40REF">40REF</option>
                        <option value="40HC">40HC</option>
                    </datalist>
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                </div>
                <div class="col-md-3 bg-light">
                </div>
                <div class="col-md-3 bg-light">
                </div>
                <div class="col-md-3 bg-light text-center">
                    <button type="submit" class="btn btn-sm btn-primary" style="width:49%;"><i class="fa fa-check" aria-hidden="true"></i> Update</button>
                    <a class="btn btn-sm btn-danger" style="width:49%;" href="/shipments/master/delete/{{$master->id}}" role="button"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                </div>
            </div>
        </form>
    </fieldset>
</div>
<!-- Section for Shipments End -->

<!-- Section for Shipments -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► House Shipments</legend>
        <form action="/shipments/house/new" method="post">
            @csrf
            <input type="hidden" name="edit_id" id="edit_id" value="{{$master->id}}">
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="bl">HBL #</label>
                    <input type="text" class="float-end w-75" name="bl" id="bl" value="{{$master->bl}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="etd">ETD</label>
                    <input type="date" class="float-end w-75" name="etd" id="etd" value="{{$master->etd}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="eta">ETA</label>
                    <input type="date" class="float-end w-75" name="eta" id="eta" value="{{$master->eta}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="freight">FREIGHT</label>
                    <select class="float-end w-75" name="freight" id="freight">
                        <option value="{{$master->freight}}">{{$master->freight}}</option>
                        <option value="COLLECT">COLLECT</option>
                        <option value="PREPAID">PREPAID</option>
                    </select>
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="btype">BL TYPE</label>
                    <select class="float-end w-75" name="btype" id="btype">
                        <option value="SURRENDER">SURRENDER</option>
                        <option value="ORIGINAL">ORIGINAL</option>
                        <option value="WAYBILL">WAYBILL</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="surrender">SURRENDER</label>
                    <select class="float-end w-75" name="surrender" id="surrender">
                        <option value="Pending">Pending</option>
                        <option value="Done">Done</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="dtype">DELIVERY</label>
                    <select class="float-end w-75" name="dtype" id="dtype">
                        <option value="PORT">PORT</option>
                        <option value="RAIL">RAIL</option>
                        <option value="CARRIER">CARRIER</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="release">RELEASE TO</label>
                    <input type="text" class="float-end w-75" name="release" id="release">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="por">PLACE <br>OF RECIPT</label>
                    <input type="text" class="float-end w-75" name="por" id="por" value="{{$master->por}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="pol">PORT <br>OF LOADING</label>
                    <input type="text" class="float-end w-75" name="pol" id="pol" value="{{$master->pol}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="pod">PORT OF<br>DISCHARGE</label>
                    <input type="text" class="float-end w-75" name="pod" id="pod" value="{{$master->pod}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="podel">PLACE OF<br> DELIVERY</label>
                    <input type="text" class="float-end w-75" name="podel" id="podel" value="{{$master->podel}}">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="shipper">SHIPPER</label>
                    <input type="text" class="float-end w-75" name="shipper" id="shipper">
                    <textarea class="float-end w-75" name="saddress" id="saddress" rows="5"></textarea>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="consignee">CONSIGNEE</label>
                    <input type="text" class="float-end w-75" name="consignee" id="consignee" list="con_list" autocomplete="off">
                    <datalist id="con_list">
                        @foreach($clients as $client)
                        <option value="{{$client->id}}">{{$client->name}}</option>
                        @endforeach
                    </datalist>
                    <textarea class="float-end w-75" name="caddress" id="caddress" rows="5"></textarea>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="notify">NOTIFY</label>
                    <input type="text" class="float-end w-75" name="notify" id="notify" value="SAME AS CONSIGNEE">
                    <textarea class="float-end w-75" name="naddress" id="naddress" rows="5"></textarea>
                </div>
                <div class="col-md-3 bg-light text-center">
                    <button type="submit" class="btn btn-sm btn-success w-100"><i class="fa fa-check" aria-hidden="true"></i> Add House BL</button>
                </div>
            </div>
        </form>
        <div class="row text-start mt-2 px-2">
            <div class="table-responsive">
                <table class="table table-striped table-hover border">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>HBL</th>
                            <th>SHIPPER</th>
                            <th>CONSIGNEE</th>
                            <th>NOTIFY</th>
                            <th>FREIGHT</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($houses as $house)
                        <tr>
                            <td>{{$house->id}}</td>
                            <td>{{$house->bl}}</td>
                            <td>{{$house->shipper}}</td>
                            <td>{{$house->consignee}} - {{$house->clientrd->name ?? ''}}</td>
                            <td>{{$house->notify}}</td>
                            <td>{{$house->freight}}</td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="/house/view/{{$house->id}}" role="button"><i class="fa fa-edit" aria-hidden="true"></i></a>
                                <a class="btn btn-sm btn-danger" href="/shipments/house/delete/{{$house->id}}/{{$master->id}}" role="button"><i class="fa fa-trash" aria-hidden="true"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>
</div>
<!-- Section for Shipments End -->
<!-- Section for Containers -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Containers</legend>
        <form action="/shipments/cont/new" method="post">
            @csrf
            <input type="hidden" name="edit_id" id="edit_id" value="{{$master->id}}">
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="house">HBL №</label>
                    <select class="float-end w-75" name="house" id="house">
                        @foreach($houses as $house)
                        <option value="{{$house->id}}">{{$house->bl}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="cont">Container No</label>
                    <input type="text" class="float-end w-75" name="cont" id="cont">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="seal">Seal No</label>
                    <input type="text" class="float-end w-75" name="seal" id="seal">
                </div>
                <div class="col-md-3 bg-light">
                <label for="seal">Unit / Pkg</label>
                    <input type="number" class="float-end w-25" name="pkg" id="pkg" value="0">
                    <input type="number" class="float-end w-25" name="unit" id="unit" value="0">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="goods">Goods</label>
                    <input type="text" class="float-end w-75" name="goods" id="goods">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="weight">Weight</label>
                    <input type="text" class="float-end w-75" name="weight" id="weight">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="cbm">Measurement</label>
                    <input type="text" class="float-end w-75" name="cbm" id="cbm">
                </div>
                <div class="col-md-3 bg-light text-center">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="fa fa-check" aria-hidden="true"></i> Add Container</button>
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="table-responsive">
                    <table class="table table-striped table-hover border">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>HBL</th>
                                <th>CONT</th>
                                <th>SEAL</th>
                                <th>TYPE</th>
                                <th>GOODS</th>
                                <th>QTY</th>
                                <th>WEIGHT</th>
                                <th>MEASURE</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($conts as $cont)
                            <tr>
                                <td>{{$cont->id}}</td>
                                <td>{{$cont->houserd->bl}}</td>
                                <td>{{$cont->cont}}</td>
                                <td>{{$cont->seal}}</td>
                                <td>{{$master->etype}}</td>
                                <td>{{$cont->goods}}</td>
                                <td>{{$cont->unit}} (Units)<br>{{$cont->pkg}} (Packages)</td>
                                <td>{{$cont->weight}} kg</td>
                                <td>{{$cont->cbm}} ㎥</td>
                                <td>
                                    <a class="btn btn-sm btn-danger" href="/shipments/cont/delete/{{$cont->id}}/{{$master->id}}" role="button"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </fieldset>
</div>
<!-- Section for Containers -->
<div class="container mb-5"></div>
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
<script>
    $("#consignee").change(function() {
        let id = $("#consignee").val();
        $("#caddress").empty();
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "/get/client/address/" + id,
            type: 'GET',
            dataType: 'json',
            success: function(result) {
                $("#caddress").html(result.name + "\n" + result.address + "\n" + result.country + "\n Tel:" + result.tel + "\n Email:" + result.email)
            }
        });
    });
</script>
@endsection