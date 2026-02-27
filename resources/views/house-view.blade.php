@extends('layouts/admin')
@section('title','View House Shipment')
@section('m2','active')
@section('content')
<input type="hidden" name="hui" id="hui" value="{{$house->id}}">
<div class="container mt-2">
    <h5><i class="fa fa-ship" aria-hidden="true"></i> House Shipment</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/shipments">Shipments</a></li>
            <li class="breadcrumb-item"><a href="/shipments/view/{{$house->master}}">Master</a></li>
            <li class="breadcrumb-item active" aria-current="page">House</li>
        </ol>
    </nav>
</div>
<!-- Section for Shipments -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► House Shipments</legend>
        <form action="/house/update" method="post">
            @csrf
            <input type="hidden" name="edit_id" id="edit_id" value="{{$house->id}}">
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="bl">HBL #</label>
                    <input type="text" class="float-end w-75" name="bl" id="bl" value="{{$house->bl}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="etd">ETD</label>
                    <input type="date" class="float-end w-75" name="etd" id="etd" value="{{$house->etd}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="eta">ETA</label>
                    <input type="date" class="float-end w-75" name="eta" id="eta" value="{{$house->eta}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="freight">FREIGHT</label>
                    <select class="float-end w-75" name="freight" id="freight">
                        <option value="{{$house->freight}}">{{$house->freight}}</option>
                        <option value="COLLECT">COLLECT</option>
                        <option value="PREPAID">PREPAID</option>
                    </select>
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="btype">BL TYPE</label>
                    <select class="float-end w-75" name="btype" id="btype">
                        <option value="{{$house->btype}}">{{$house->btype}}</option>
                        <option value="SURRENDER">SURRENDER</option>
                        <option value="ORIGINAL">ORIGINAL</option>
                        <option value="WAYBILL">WAYBILL</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="surrender">SURRENDER</label>
                    <select class="float-end w-75" name="surrender" id="surrender">
                        <option value="{{$house->surrender}}">{{$house->surrender}}</option>
                        <option value="Pending">Pending</option>
                        <option value="Done">Done</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="dtype">DELIVERY</label>
                    <select class="float-end w-75" name="dtype" id="dtype">
                        <option value="{{$house->dtype}}">{{$house->dtype}}</option>
                        <option value="PORT">PORT</option>
                        <option value="RAIL">RAIL</option>
                        <option value="CARRIER">CARRIER</option>
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="release">RELEASE TO</label>
                    <input type="text" class="float-end w-75" name="release" id="release" value="{{$house->release}}">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="por">PLACE <br>OF RECIPT</label>
                    <input type="text" class="float-end w-75" name="por" id="por" value="{{$house->por}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="pol">PORT <br>OF LOADING</label>
                    <input type="text" class="float-end w-75" name="pol" id="pol" value="{{$house->pol}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="pod">PORT OF<br>DISCHARGE</label>
                    <input type="text" class="float-end w-75" name="pod" id="pod" value="{{$house->pod}}">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="podel">PLACE OF<br> DELIVERY</label>
                    <input type="text" class="float-end w-75" name="podel" id="podel" value="{{$house->podel}}">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="shipper">SHIPPER</label>
                    <input type="text" class="float-end w-75" name="shipper" id="shipper" value="{{$house->shipper}}">
                    <textarea class="float-end w-75" name="saddress" id="saddress" rows="5">{{$house->saddress}}</textarea>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="consignee">CONSIGNEE</label>
                    <input type="text" class="float-end w-75" name="consignee" id="consignee" list="con_list" autocomplete="off" value="{{$house->consignee}}">
                    <datalist id="con_list">
                        @foreach($clients as $client)
                        <option value="{{$client->id}}">{{$client->name}}</option>
                        @endforeach
                    </datalist>
                    <textarea class="float-end w-75" name="caddress" id="caddress" rows="5">{{$house->caddress}}</textarea>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="notify">NOTIFY</label>
                    <input type="text" class="float-end w-75" name="notify" id="notify" value="{{$house->notify}}">
                    <textarea class="float-end w-75" name="naddress" id="naddress" rows="5">{{$house->naddress}}</textarea>
                </div>
                <div class="col-md-3 bg-light text-center">
                    <button type="submit" class="btn btn-sm btn-success w-100"><i class="fa fa-check" aria-hidden="true"></i> Update House BL</button>
                    <button type="button" onclick="changeConsign()" class="btn btn-sm btn-primary w-100 mt-1"><i class="fa fa-check" aria-hidden="true"></i> Change Consignee</button>
                </div>
            </div>
        </form>
    </fieldset>
</div>
<!-- Section for Shipments End -->
<!-- Section for Containers -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Containers</legend>
        <div class="row text-start mt-2 px-2">
            <div class="table-responsive">
                <table class="table table-striped table-hover border text-center">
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
                            <td>{{$house->masterrd->etype}}</td>
                            <td>{{$cont->goods}}</td>
                            <td>{{$cont->unit}} (Units)<br>{{$cont->pkg}} (Packages)</td>
                            <td>{{$cont->weight}} kg</td>
                            <td>{{$cont->cbm}} ㎥</td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="/cont/view/{{$cont->id}}" role="button"><i class="fa fa-edit" aria-hidden="true"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>
</div>
<!--Section for Containers -->
<!-- Section for Documents -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Documents</legend>
        <div class="row text-start mt-2 px-2">
            <div class="table-responsive">
                <table class="table table-striped table-hover border">
                    <thead>
                        <tr>
                            <th>ANF</th>
                            <th>INVOICE</th>
                            <th>RELEASE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="card" style="width: 18rem;">
                                    <div class="card-body">
                                        <h5 class="card-title">Arrival Notice</h5>
                                        <p class="card-text">
                                            @if($house->anf=='Pending')
                                            <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                            @else
                                            <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Sent</span>
                                            @endif
                                        </p>
                                        <div class="btn-group">
                                            <a href="/anf/preview/{{$house->id}}" class="btn btn-sm btn-primary"><i class="fa fa-eye" aria-hidden="true"></i> View</a>
                                            <a href="/anf/send/{{$house->id}}" class="btn btn-sm btn-primary"><i class="fa fa-envelope" aria-hidden="true"></i> Send</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @foreach($invs as $inv)
                                <div class="card" style="width: 18rem;">
                                    <div class="card-body">
                                        <h5 class="card-title">Invoice # @if($inv->no==null) TBA @else {{$inv->no}} @endif</h5>
                                        <p class="card-text">
                                            {{$inv->type}} <br>
                                            @if($inv->approved_by==null)
                                            <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                            @else
                                            <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Approved</span>
                                            @endif<br>
                                            {{$inv->narrate ?? ''}}
                                        </p>
                                        <div class="btn-group">
                                            <a href="/inv/preview/{{$inv->id}}" class="btn btn-sm btn-primary"><i class="fa fa-eye" aria-hidden="true"></i> View</a>
                                            <a href="/inv/send/{{$inv->id}}" class="btn btn-sm btn-primary @if($inv->approved_by==null) disabled @endif"><i class="fa fa-envelope" aria-hidden="true"></i> Send</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </td>
                            <td>
                                <div class="card" style="width: 20rem;">
                                    <div class="card-body">
                                        <h5 class="card-title">Release Letter</h5>
                                        <p class="card-text">


                                            Release Party: {{$house->release}}<br>
                                            Approval: 
                                            @if($house->rtype=='Pending')
                                            <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span> Pending<br>
                                            @endif
                                            @if($house->rtype=='Release-Clear')
                                            <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span> Release-Clear<br>
                                            @endif
                                            @if($house->rtype=='Release-Approval')
                                            <span class="text-primary"><i class="fa fa-circle" aria-hidden="true"></i></span> Release-Approval<br>
                                            @endif
                                            @if($house->surrender=='Pending')
                                            Surrender : <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span> Pending<br>
                                            @endif
                                            @if($house->surrender=='Done')
                                            Surrender : <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span> Done<br>
                                            @endif
                                            @if($due>=1)
                                            Payment : <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span> Due<br>
                                            @else
                                            Payment : <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span> Paid<br>
                                            @endif
                                            
                                        </p>
                                        <div class="btn-group">
                                            @if($house->rtype=='Pending')
                                            <a href="/rel/preview/{{$house->id}}" class="btn btn-sm btn-primary disabled"><i class="fa fa-eye" aria-hidden="true"></i> View</a>
                                            @else
                                            <a href="/rel/preview/{{$house->id}}" class="btn btn-sm btn-primary"><i class="fa fa-eye" aria-hidden="true"></i> View</a>
                                            @endif
                                            <a href="/rel/clear/{{$house->id}}" class="btn btn-sm btn-primary"><i class="fa fa-check" aria-hidden="true"></i> Clear</a>
                                            <a href="/rel/approval/{{$house->id}}" class="btn btn-sm btn-primary"><i class="fa fa-bank" aria-hidden="true"></i> Approval</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>
</div>
<!--Section for Documents -->
<!-- Section for Invoices -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Invoices</legend>
        <div class="row text-start mt-2 px-2">
            <div class="col-md-3 bg-light">
                <a href="/inv/insert/{{$house->id}}/Primary" class="btn btn-sm btn-primary w-100"><i class="fa fa-plus" aria-hidden="true"></i> New Primary Invoice</a>
            </div>
            <div class="col-md-3 bg-light">
                <a href="/inv/insert/{{$house->id}}/Secondary" class="btn btn-sm btn-info w-100"><i class="fa fa-plus" aria-hidden="true"></i> New Secondary Invoice</a>
            </div>
            <div class="col-md-3 bg-light">
                <a href="/inv/insert/{{$house->id}}/Demurrage" class="btn btn-sm btn-primary w-100"><i class="fa fa-plus" aria-hidden="true"></i> New Demurrage Invoice</a>
            </div>
            <div class="col-md-3 bg-light">
                <a href="/inv/insert/{{$house->id}}/Detention" class="btn btn-sm btn-info w-100"><i class="fa fa-plus" aria-hidden="true"></i> New Detention Invoice</a>
            </div>
        </div>
        <div class="row text-start mt-2 px-2">
            <div class="table-responsive">
                <table class="table table-striped table-hover border text-center">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>INV NO</th>
                            <th>TYPE</th>
                            <th>APPROVAL</th>
                            <th>TOTAL</th>
                            <th>PAID</th>
                            <th>DUE</th>
                            <th>STATUS</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invs as $inv)
                        <tr>
                            <td>{{$inv->id}}</td>
                            <td>
                                @if($inv->no==null)
                                TBA
                                @else
                                {{$inv->no}}
                                @endif
                            </td>
                            <td>{{$inv->type}}</td>
                            <td>
                                @if($inv->approved_by==null)
                                <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <span> Pending</span>
                                @else
                                <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <span> Approved</span>
                                @endif
                            </td>
                            <td>M {{round($inv->total,2)}}</td>
                            <td>M {{round($inv->paid,2)}}</td>
                            <td>M {{round($inv->due,2)}}</td>
                            <td>{{$inv->status}}</td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="/inv/term/{{$inv->id}}" role="button"><i class="fa fa-edit" aria-hidden="true"></i></a>
                                <a class="btn btn-sm btn-danger" href="/inv/delete/{{$inv->id}}/{{$house->id}}" role="button"><i class="fa fa-trash" aria-hidden="true"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>
</div>
<!--Section for Invoices -->
<!-- Section for Containers -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Recipts</legend>
        <form action="/rcpt/new" method="post">
            @csrf
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="bl">INV NO</label>
                    <select class="float-end w-75" name="inv" id="inv">
                        @foreach($invs as $inv)
                        <option value="{{$inv->id}}">{{$inv->no}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 bg-light">
                    <label for="etd">MODE</label>
                    <input type="txt" class="float-end w-75" name="mode" id="mode" value="FNB">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="eta">REFERENCE</label>
                    <input type="txt" class="float-end w-75" name="ref" id="ref" value="">
                </div>
                <div class="col-md-3 bg-light">
                    <label for="freight">AMOUNT</label>
                    <input type="txt" class="float-end w-75" name="amount" id="amount" value="">
                </div>
            </div>
            <div class="row text-start mt-2 px-2">
                <div class="col-md-3 bg-light">
                    <label for="etd">Narrate</label>
                    <textarea type="txt" class="float-end w-75" name="narrate" id="narrate" rows="2"></textarea>
                </div>
                <div class="col-md-3 bg-light">

                </div>
                <div class="col-md-3 bg-light">

                </div>
                <div class="col-md-3 bg-light">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="fa fa-dollar" aria-hidden="true"></i> Create Receipt</button>
                </div>
            </div>
        </form>
        <div class="row text-start mt-2 px-2">
            <div class="table-responsive">
                <table class="table table-striped table-hover border text-center">
                    <thead>
                        <tr>
                            <th>Recipt No</th>
                            <th>INV NO</th>
                            <th>MODE</th>
                            <th>REF</th>
                            <th>AMOUNT</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rcpts as $rcpt)
                        <tr>
                            <td>{{$rcpt->id}}</td>
                            <td>
                                @if($rcpt->invrd->no==null)
                                TBA
                                @else
                                {{$rcpt->invrd->no}}
                                @endif
                            </td>
                            <td>{{$rcpt->mode}}</td>
                            <td>{{$rcpt->ref}}</td>
                            <td>M {{$rcpt->amount}}</td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="/rcpt/preview/{{$rcpt->id}}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>
</div>
<!--Section for Containers -->
<!-- Section for Containers -->
<div class="container mb-5"></div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("House Shipment Loaded!");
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
    function changeConsign(){
        let hui = $("#hui").val();
        let id = $("#consignee").val();
        window.location.href = 'cc/'+hui+'/'+id;
    }
</script>
@endsection