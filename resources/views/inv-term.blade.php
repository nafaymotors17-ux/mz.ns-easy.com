@extends('layouts/admin')
@section('title','Invoice Terminal')
@section('m2','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-shield" aria-hidden="true"></i> Invoice Terminal</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/shipments">Shipments</a></li>
            <li class="breadcrumb-item"><a href="/shipments/view/{{$inv->master}}">Master</a></li>
            <li class="breadcrumb-item"><a href="/house/view/{{$inv->house}}">House</a></li>
            <li class="breadcrumb-item active" aria-current="page">Invoice</li>
        </ol>
    </nav>
</div>
<!-- Section for Invoice -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Invoice</legend>
        <div class="row">
            <div class="col-md-3">
                <fieldset class="bg-light" style="height:14rem;">
                    <legend class="fw-bold"><i class="fa fa-user" aria-hidden="true"></i> Invoice Party</legend>
                    <table class="w-100">
                        <tr>
                            <th>ID</th>
                            <td>:</td>
                            <td>
                                <input type="txt" class="w-100" value="{{$inv->clientrd->id}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>:</td>
                            <td><input type="txt" class="w-100" value="{{$inv->clientrd->name}}" disabled></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>:</td>
                            <td>
                                <textarea class="w-100" rows="8" disabled>{{$inv->houserd->caddress}}</textarea>
                            </td>
                        </tr>
                    </table>
                </fieldset>
            </div>
            <div class="col-md-3">
                <fieldset class="bg-light" style="height:14rem;">
                    <legend class="fw-bold"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Invoice Details</legend>
                    <table class="w-100">
                        <tr>
                            <th>ID</th>
                            <td>:</td>
                            <td>
                                <input type="txt" class="w-100" value="{{$inv->id}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Created_by:</th>
                            <td>:</td>
                            <td>
                                <input type="txt" class="w-100" value="{{$inv->createrd->name ?? ''}} - {{$inv->createrd->username ?? ''}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Created_at:</th>
                            <td>:</td>
                            <td>
                                <input type="txt" class="w-100" value="{{$inv->created_at}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Invoice No.</th>
                            <td>:</td>
                            <td>
                                <input type="txt" class="w-100" value="{{$inv->no ?? ''}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Date:</th>
                            <td>:</td>
                            <td>
                                <input type="txt" class="w-100" value="{{$inv->approved_at ?? ''}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Approval By</th>
                            <td>:</td>
                            <td>
                                <input type="txt" class="w-100" value="{{$inv->approvedrd->name ?? ''}} - {{$inv->approvedrd->username ?? ''}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Approval Status</th>
                            <td>:</td>
                            <td>
                                @if($inv->approved_by==null)
                                <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span> Pending
                                @else
                                <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span> Approved
                                @endif
                            </td>
                        </tr>
                    </table>
                </fieldset>
            </div>
            <div class="col-md-3">
                <fieldset class="bg-light" style="height:14rem;">
                    <legend class="fw-bold"><i class="fa fa-calculator" aria-hidden="true"></i> Calculations</legend>
                    <table class="w-100">
                        <tr>
                            <th>Without Tax Amount</th>
                            <th>:</th>
                            <td>
                                <input type="txt" class="w-100" value="M {{round($total-$tax,2)}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Tax Amount</th>
                            <th>:</th>
                            <td>
                                <input type="txt" class="w-100" value="M {{$tax}}" disabled>
                            </td>
                        </tr>
                        <tr>
                            <th>Total Amount</th>
                            <th>:</th>
                            <td><input type="txt" class="w-100" value="M {{round($total,2)}}" disabled></td>
                        </tr>
                    </table>
                    <hr>
                    <table class="w-100">
                        <form method="post" action="/inv/roe/update">
                            <input type="hidden" name="inv_id" value="{{$inv->id}}">
                            @csrf
                            <tr>
                                <th>USD ROE</th>
                                <th>:</th>
                                <td><input type="txt" class="w-100" value="{{$inv->roe ?? '0'}}" name="roe" id="roe"></td>
                            </tr>
                            @if($inv->approved_by==null)
                            <tr>
                                <td colspan="3">
                                    <button type="submit" class="btn btn-sm btn-primary w-100 mt-2"><i class="fa fa-dollar" aria-hidden="true"></i> Update ROE</button>
                                </td>
                            </tr>
                            @endif
                        </form>
                    </table>
                </fieldset>
            </div>
            <div class="col-md-3">
                <fieldset class="bg-light" style="height:14rem;">
                    <legend class="fw-bold"><i class="fa fa-cogs" aria-hidden="true"></i> Controls</legend>
                    <a href="/inv/approve/{{$inv->id}}" class="btn btn-sm btn-primary w-100 mb-1 text-uppercase font-13px @if($inv->approved_by!=null) disabled @endif"><i class="fa fa-check-circle" aria-hidden="true"></i> Approve Invoice</a>
                    <a href="/inv/preview/{{$inv->id}}" class="btn btn-sm btn-info w-100 mb-1 text-uppercase font-13px"><i class="fa fa-eye" aria-hidden="true"></i> View Invoice</a>
                    <a href="#" class="btn btn-sm btn-primary w-100 mb-1 text-uppercase font-13px"><i class="fa fa-download" aria-hidden="true"></i> Download Invoice</a>
                    <button type="button" class="btn btn-sm btn-warning w-100 mb-1 text-uppercase font-13px @if($inv->approved_by==null) disabled @endif"><i class="fa fa-envelope" aria-hidden="true"></i> Send Email</button>
                    <button type="button" class="btn btn-sm btn-success w-100 mb-1 text-uppercase font-13px @if($inv->approved_by==null) disabled @endif"><i class="fa fa-whatsapp" aria-hidden="true"></i> Send Whatsapp</button>
                    <a href="/inv/amend/{{$inv->id}}" class="btn btn-sm btn-danger w-100 mb-1 text-uppercase font-13px @if($inv->approved_by==null) disabled @endif"><i class="fa fa-edit" aria-hidden="true"></i> Amend Invoice</a>
                </fieldset>
            </div>
        </div>
    </fieldset>
</div>
<!-- Section for Invoice End -->
<!-- Section for Charges -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Charges</legend>
        @if($inv->approved_by==null)
        <form method="post" action="/inv/item/new">
            @csrf
            <input type="hidden" name="inv_id" value="{{$inv->id}}">
            <input type="hidden" name="contno" id="contno" value="{{$contno}}">
            <input type="hidden" name="unitno" id="unitno" value="{{$unitno}}">
            <div class="row">
                <div class="col-md-12">
                    <table class="w-100 text-center table table-striped">
                        <tr>
                            <th>ITEM</th>
                            <th>BASE</th>
                            <th>QTY</th>
                            <th>CRY</th>
                            <th>ROE</th>
                            <th>UNIT PRICE</th>
                            <th>TAX %</th>
                            <th>TAX</th>
                            <th>SUBTOTAL</th>
                            <th></th>
                        </tr>
                        <tr>
                            <td>
                                <input type="text" style="width:14rem;" list="item_list" name="item" id="item">
                                <datalist id="item_list">
                                    <option value="BASIC OCEAN FREIGHT"></option>
                                    <option value="ORIGIN THC CHARGES"></option>
                                    <option value="DOCUMENTATION CHARGES"></option>
                                    <option value="IMPORT SERVICE"></option>
                                    <option value="TERMINAL HANDELING CHARGES - DESTINATION"></option>
                                    <option value="PORT MANAGMENT"></option>
                                </datalist>
                            </td>
                            <td>
                                <select name="base" id="base">
                                    <option value="BOL">BOL</option>
                                    <option value="CTR">CTR</option>
                                    <option value="UNT">UNT</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" style="width:3.5rem;" name="qty" id="qty" value="1">
                            </td>
                            <td>
                                <select name="cry" id="cry">
                                    <option value="MZN">MZN</option>
                                    <option value="USD">USD</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" style="width:4rem;" name="roeg" id="roeg" value="1">
                            </td>
                            <td>
                                <input type="text" style="width:4.5rem;" name="price" id="price" value="0">
                            </td>
                            <td>
                                <input type="number" style="width:3.5rem;" name="taxrate" id="taxrate" value="0">
                            </td>
                            <td>
                                <input type="number" style="width:4.5rem;" name="tax" id="tax" value="0" readonly>
                            </td>
                            <td>
                                <input type="text" style="width:4.5rem;" name="subtotal" id="subtotal">
                            </td>
                            <td><button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-plus" aria-hidden="true"></i></button></td>
                        </tr>
                    </table>
                </div>
            </div>
        </form>
        @endif
        <div class="row">
            <div class="col-md-12">
                <table class="w-100 text-center table table-striped">
                    <tr>
                        <th>ITEM</th>
                        <th>BASE</th>
                        <th>QTY</th>
                        <th>CRY</th>
                        <th>ROE</th>
                        <th>UNIT PRICE</th>
                        <th>TAX %</th>
                        <th>TAX</th>
                        <th>SUBTOTAL</th>
                        @if($inv->approved_by==null)<th></th>@endif
                    </tr>
                    @foreach($items as $item)
                    <tr>
                        <td>{{$item->item}}</td>
                        <td>{{$item->base}}</td>
                        <td>{{$item->qty}}</td>
                        <td>{{$item->cry}}</td>
                        <td>{{$item->roe}}</td>
                        <td>{{$item->price}}</td>
                        <td>{{$item->taxrate}}</td>
                        <td>{{round($item->tax,2)}}</td>
                        <td>M {{round($item->subtotal,2)}}</td>
                        @if($inv->approved_by==null)
                        <td>
                            <a href="/inv/item/view/{{$item->id}}" class="btn btn-sm btn-primary"><i class="fa fa-edit" aria-hidden="true"></i></a>
                            <a href="/inv/item/delete/{{$item->id}}" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </fieldset>
</div>
<!-- Section for Charges End -->
<div class="container mb-5"></div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("Invoice Loaded!");
    });
</script>
@endsection
@section('exJS')
<script>
    $("#base").change(function() {
        var got = $("#base").val();
        if (got == 'BOL') {
            $("#qty").val(1);
        } else if (got == 'CTR') {
            var ctr = $("#contno").val();
            $("#qty").val(ctr);
        } else if (got == 'UNT') {
            var unt = $("#unitno").val();
            $("#qty").val(unt);
        }
        subtotal();
    });
    $("#cry").change(function() {
        var got = $("#cry").val();
        if (got == 'MZN') {
            $("#roeg").val(1);
        } else if (got == 'USD') {
            var roe = $("#roe").val();
            $("#roeg").val(roe);
        }
        subtotal();
    });
    $("#price").change(function() {
        subtotal();
    });
    $("#taxrate").change(function() {
        subtotal();
    });
    $("#qty").change(function() {
        subtotal();
    });

    function subtotal() {
        var taxRate = $("#taxrate").val();
        var qty = $("#qty").val();
        var roe = $("#roeg").val();
        var price = $("#price").val();
        var st = (qty * price) * roe;
        var tax = (taxRate / 100) * st;
        $("#tax").val(tax);
        var sto = +st + +tax;
        $("#subtotal").val(sto);
    }
</script>
@endsection