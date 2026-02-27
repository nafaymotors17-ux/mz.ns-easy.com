@extends('layouts/admin')
@section('title','View Ledger')
@section('m3','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-bank" aria-hidden="true"></i> View Ledger</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/accounts">Accounts</a></li>
            <li class="breadcrumb-item"><a href="/account/view/{{$client->id}}">{{$client->id}} - {{$client->name}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ledger</li>
        </ol>
    </nav>
</div>
<div class="container bg-light p-2 mt-2 mb-2 font-12px">
    <form id="myForm" method="post">
        @csrf
        <input type="hidden" name="id" value="{{$client->id}}">
        <div class="row">
            <div class="col-md-3">
                <label for="">DATE : </label>
                <div class="w-75 float-end d-inline-flex">
                    <input type="date" name="fromDate" value="{{ request('fromDate') }}"> ~ <input type="date" name="toDate" value="{{ request('toDate') }}">
                </div>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-sm btn-primary p-0 w-100 fw-bold" onclick="submitForm('/account/ledger')"><i class="fa fa-search" aria-hidden="true"></i> Search</button>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-sm btn-success p-0 w-100 fw-bold" onclick="submitForm('/account/ledger/preview')"><i class="fa fa-print" aria-hidden="true"></i> Print</button>
            </div>
            <div class="col-md-3">
                <a href="/account/ledger/{{$client->id}}" class="btn btn-sm btn-danger p-0 w-100 fw-bold"><i class="fa fa-times" aria-hidden="true"></i> Reset</a>
            </div>
        </div>
    </form>
</div>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table id="example" class="table table-hover table-striped dtbox text-left border" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Details</th>
                            <th>Type</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ledgers as $ledger)
                        <tr>
                            <td>{{$ledger->id}}</td>
                            <td>{{$ledger->created_at}}</td>
                            <td>{{$ledger->narrate}}</td>
                            <td>{{$ledger->type}}</td>
                            <td>{{$ledger->debit}}</td>
                            <td>{{$ledger->credit}}</td>
                            <td>{{$ledger->balance}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>
                            <th>OPENING BALANCE: {{$open->balance ?? 0}}</th>
                            <th>CLOSING BALANCE: {{$close->balance ?? 0}}</th>
                            <th colspan="4">
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("View Ledger Loaded!");
        new DataTable('#example');
    });
</script>
@endsection
@section('exJS')
<script>
    function submitForm(action) {
        $('#myForm').attr('action', action);
        $('#myForm').submit();
    }
</script>
@endsection