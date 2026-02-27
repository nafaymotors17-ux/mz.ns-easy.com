@extends('layouts/admin')
@section('title','Item View')
@section('m2','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-shield" aria-hidden="true"></i> Item View</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/shipments">Shipments</a></li>
            <li class="breadcrumb-item"><a href="/shipments/view/{{$inv->master}}">Master</a></li>
            <li class="breadcrumb-item"><a href="/house/view/{{$inv->house}}">House</a></li>
            <li class="breadcrumb-item"><a href="/inv/term/{{$inv->id}}">Invoice</a></li>
            <li class="breadcrumb-item active" aria-current="page">Item</li>
        </ol>
    </nav>
</div>
<!-- Section for Charges -->
<div class="container font-12px mt-2">
    <fieldset>
        <legend class="fw-bold">► Charges</legend>
        <form method="post" action="/inv/item/update">
            @csrf
            <input type="hidden" name="item_id" value="{{$item->id}}">
            <input type="hidden" name="inv_id" value="{{$inv->id}}">
            <input type="hidden" name="roe" id="roe" value="{{$inv->roe}}">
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
                                <input type="text" style="width:14rem;" list="item_list" name="item" id="item" value="{{$item->item}}">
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
                                    <option value="{{$item->base}}">{{$item->base}}</option>
                                    <option value="BOL">BOL</option>
                                    <option value="CTR">CTR</option>
                                    <option value="UNT">UNT</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" style="width:3.5rem;" name="qty" id="qty" value="{{$item->qty}}">
                            </td>
                            <td>
                                <select name="cry" id="cry">
                                    <option value="{{$item->cry}}">{{$item->cry}}</option>
                                    <option value="MZN">MZN</option>
                                    <option value="USD">USD</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" style="width:4rem;" name="roeg" id="roeg" value="{{$item->roe}}">
                            </td>
                            <td>
                                <input type="text" style="width:4.5rem;" name="price" id="price" value="{{$item->price}}">
                            </td>
                            <td>
                                <input type="number" style="width:3.5rem;" name="taxrate" id="taxrate" value="{{$item->taxrate}}">
                            </td>
                            <td>
                                <input type="text" style="width:4.5rem;" name="tax" id="tax" value="{{$item->tax}}" readonly>
                            </td>
                            <td>
                                <input type="text" style="width:4.5rem;" name="subtotal" id="subtotal" value="{{$item->subtotal}}">
                            </td>
                            <td><button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-check" aria-hidden="true"></i></button></td>
                        </tr>
                    </table>
                </div>
            </div>
        </form>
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