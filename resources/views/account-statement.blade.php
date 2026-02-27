@extends('layouts/admin')
@section('title','View Statement')
@section('m3','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-bank" aria-hidden="true"></i> View Statement</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/accounts">Accounts</a></li>
            <li class="breadcrumb-item"><a href="/account/view/{{$client->id}}">{{$client->id}} - {{$client->name}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Statement</li>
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
                <label for="rtype">RELEASE : </label>
                <select class="w-75 float-end" name="rtype" id="rtype">
                    <option value="{{ request('rtype') }}">{{ request('rtype') }}</option>
                    <option value="Pending">Pending</option>
                    <option value="Release-Clear">Release-Clear</option>
                    <option value="Release-Approval">Release-Approval</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="pay">Payment : </label>
                <select class="w-75 float-end" name="pay" id="pay">
                    <option value="{{ request('pay') }}">{{ request('pay') }}</option>
                    <option value="Due">Due</option>
                    <option value="Paid">Paid</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-sm btn-primary p-0 px-3 fw-bold" onclick="submitForm('/account/statement')"><i class="fa fa-search" aria-hidden="true"></i> Search</button>
                <button type="button" class="btn btn-sm btn-success p-0 px-3 fw-bold" onclick="submitForm('/account/statement/preview')"><i class="fa fa-print" aria-hidden="true"></i> Print</button>
                <a href="/account/statement/{{$client->id}}" class="btn btn-sm btn-danger p-0 px-3 fw-bold"><i class="fa fa-times" aria-hidden="true"></i> Reset</a>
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
                            <th>BL</th>
                            <th>SHIPPER</th>
                            <th>CONSIGNEE</th>
                            <th>NOTIFY</th>
                            <th>VESSEL<br>CONT</th>
                            <th>RECEIPT<br>POL</th>
                            <th>POD<br>DELIVERY</th>
                            <th>ETD<br>ETA</th>
                            <th>RELEASE</th>
                            <th>INVOICE<br>DUE SINCE</th>
                            <th>DAYS</th>
                            <th>TOTAL</th>
                            <th>PAID</th>
                            <th>DUE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($houses as $house)
                        <tr>
                            <td>{{$house->id}}</td>
                            <td><a href="/house/view/{{$house->id}}">{{$house->bl}}</a></td>
                            <td>{{$house->shipper}}</td>
                            <td>{{$house->clientrd->name}}</td>
                            <td>{{$house->notify}}</td>
                            <td>{{$house->masterrd->vvoy}}<br>{{$house->containers_count}} X {{$house->masterrd->etype}}</td>
                            <td>{{$house->por}}<br>{{$house->pol}}</td>
                            <td>{{$house->pod}}<br>{{$house->podel}}</td>
                            <td>{{ \Carbon\Carbon::parse($house->etd)->format('d M Y')}}<br>{{ \Carbon\Carbon::parse($house->eta)->format('d M Y')}}</td>
                            <td>
                                @if($house->rtype=='Pending')
                                <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                @elseif($house->rtype=='Release-Clear')
                                <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Release-Clear</span>
                                @elseif($house->rtype=='Release-Approval')
                                <span class="text-primary"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Release-Approval</span>
                                @endif
                            </td>
                            @php
                            $approvedDate = $house->invs->where('approved_by', '<>', null)->where('type', '=', 'Primary')->first();
                                @endphp
                                <td>@if ($approvedDate)
                                    INV # {{$approvedDate->no}}<br>
                                    {{ \Carbon\Carbon::parse($approvedDate->approved_at)->format('d M Y') }}
                                    @else
                                    No Invoice
                                    @endif
                                </td>
                                <td>
                                    @if ($approvedDate)
                                    @php
                                    $daysSinceApproval = \Carbon\Carbon::parse($approvedDate->approved_at)->diffInDays(\Carbon\Carbon::now());
                                    @endphp

                                    @if ($daysSinceApproval > 30)
                                    <span class="text-danger fw-bold">{{ $daysSinceApproval }} days</span>
                                    @else
                                    {{ $daysSinceApproval }} days
                                    @endif
                                    @else
                                    N/A
                                    @endif
                                </td>
                                <td>MZN {{$house->invs->where('approved_by','<>', null)->sum('total') ?? 0}}</td>
                                <td>MZN {{$house->invs->where('approved_by','<>', null)->sum('paid') ?? 0}}</td>
                                <td>MZN {{$house->invs->where('approved_by','<>', null)->sum('due') ?? 0}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>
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
        console.log("View Statement Loaded!");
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