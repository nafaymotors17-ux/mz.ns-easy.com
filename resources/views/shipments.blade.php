@extends('layouts/admin')
@section('title','Shipments')
@section('m2','active')
@section('content')
<div class="container mt-2">
    <h5><i class="fa fa-ship" aria-hidden="true"></i> Shipments</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Shipments</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-tabs mb-3" id="ex1" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link tabi {{$master_active ?? ''}}" id="ex1-tab-1" data-bs-toggle="tab" href="#ex1-tabs-1" role="tab" aria-controls="ex1-tabs-1" aria-selected="true">Master Shipments</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link tabi {{$house_active ?? ''}}" id="ex1-tab-2" data-bs-toggle="tab" href="#ex1-tabs-2" role="tab" aria-controls="ex1-tabs-2" aria-selected="false">House Shipments</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link tabi {{$cont_active ?? ''}}" id="ex1-tab-3" data-bs-toggle="tab" href="#ex1-tabs-3" role="tab" aria-controls="ex1-tabs-3" aria-selected="false">Containers</a>
                </li>
            </ul>
            <div class="tab-content" id="ex1-content">
                <div class="tab-pane fade {{$master_show ?? ''}} {{$master_active ?? ''}}" id="ex1-tabs-1" role="tabpanel" aria-labelledby="ex1-tab-1">
                    <div class="container p-2 bg-light mb-3 font-12px">
                        <form action="/shipments/master/filter" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="">ETD : </label>
                                    <div class="w-75 float-end d-inline-flex">
                                        <input type="date" name="MetdFrom" value="{{ request('MetdFrom') }}"> ~ <input type="date" name="MetdTo" value="{{ request('MetdTo') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="">ETA : </label>
                                    <div class="w-75 float-end d-inline-flex">
                                        <input type="date" name="MetaFrom" value="{{ request('MetaFrom') }}"> ~ <input type="date" name="MetaTo" value="{{ request('MetaTo') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="Mvvoy">VESSEL : </label>
                                    <input type="txt" list="Mvvoy_list" name="Mvvoy" value="{{ request('Mvvoy') }}" class="w-75 float-end">
                                    <datalist id="Mvvoy_list">
                                        @foreach($vessels as $vessel)
                                        <option value="{{$vessel}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Mbtype">BL TYPE : </label>
                                    <select name="Mbtype" id="Mbtype" class="w-75 float-end">
                                        <option value="{{ request('Mbtype') }}">{{ request('Mbtype') }}</option>
                                        <option value="WAYBILL">WAYBILL</option>
                                        <option value="ORIGINAL">ORIGINAL</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-3">
                                    <label for="Msurrender">SURRENDER : </label>
                                    <select name="Msurrender" id="Msurrender" class="w-75 float-end">
                                        <option value="{{ request('Msurrender') }}">{{ request('Msurrender') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Done">Done</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Manf">ANF : </label>
                                    <select name="Manf" id="Manf" class="w-75 float-end">
                                        <option value="{{ request('Manf') }}">{{ request('Manf') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Received">Received</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Minv">INV : </label>
                                    <select name="Minv" id="Minv" class="w-75 float-end">
                                        <option value="{{ request('Minv') }}">{{ request('Minv') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Received">Received</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Mpay">PAYMENT : </label>
                                    <select name="Mpay" id="Mpay" class="w-75 float-end">
                                        <option value="{{ request('Mpay') }}">{{ request('Mpay') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Paid">Paid</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-3">
                                    <label for="Mpor">RECEIPT : </label>
                                    <input type="txt" list="Mpor_list" id="Mpor" name="Mpor" value="{{ request('Mpor') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Mpor_list">
                                        @foreach($pors as $por)
                                        <option value="{{$por}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Mpol">LOAD : </label>
                                    <input type="txt" list="Mpol_list" id="Mpol" name="Mpol" value="{{ request('Mpol') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Mpol_list">
                                        @foreach($pols as $pol)
                                        <option value="{{$pol}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Mpod">DISCHARGE : </label>
                                    <input type="txt" list="Mpod_list" id="Mpod" name="Mpod" value="{{ request('Mpod') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Mpod_list">
                                        @foreach($pods as $pod)
                                        <option value="{{$pod}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Mpodel">DELIVERY : </label>
                                    <input type="txt" list="Mpodel_list" id="Mpodel" name="Mpodel" value="{{ request('Mpodel') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Mpodel_list">
                                        @foreach($podels as $podel)
                                        <option value="{{$podel}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-3">
                                    <label for="Mdtype">THROUGH : </label>
                                    <select name="Mdtype" id="Mdtype" class="w-75 float-end">
                                        <option value="{{ request('Mdtype') }}">{{ request('Mdtype') }}</option>
                                        <option value="PORT">PORT</option>
                                        <option value="RAIL">RAIL</option>
                                        <option value="CARRIER">CARRIER</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Mline">LINE : </label>
                                    <input type="txt" list="Mline_list" id="Mline" name="Mline" value="{{ request('Mline') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Mline_list">
                                        @foreach($lines as $line)
                                        <option value="{{$line}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Metype">CONT TYPE : </label>
                                    <input type="txt" list="Metype_list" id="Metype" name="Metype" value="{{ request('Metype') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Metype_list">
                                        @foreach($etypes as $etype)
                                        <option value="{{$etype}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-search" aria-hidden="true"></i> Search</button>
                                    <a class="btn btn-sm btn-danger" href="/shipments" role="button"><i class="fa fa-refresh" aria-hidden="true"></i> Reset</a>
                                    <a class="btn btn-sm btn-success" href="/shipments/new" role="button"><i class="fa fa-plus" aria-hidden="true"></i> Add New Shipment</a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table id="example" class="table table-hover table-striped dtbox text-left border" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>BK<br>BL</th>
                                    <th>House<br>Container</th>
                                    <th>TYPE</th>
                                    <th>VESSEL / VOYAGE<br>LINE</th>
                                    <th>POR<br>POL</th>
                                    <th>POD<br>DEL</th>
                                    <th>BL TYPE<br>SURRENDER<br>DELIVERY</th>
                                    <th>ETD<br>ETA</th>
                                    <th>ANF</th>
                                    <th>INVOICE / PAYMENT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($masters as $master)
                                <tr>
                                    <td>{{$master->id}}</td>
                                    <td><a href="/shipments/view/{{$master->id}}">{{$master->bk}}<br>{{$master->bl}}</a></td>
                                    <td>{{$master->houses_count}}<br>{{$master->containers_count}}</td>
                                    <td>{{$master->etype}}</td>
                                    <td>{{$master->vvoy}}<br>{{$master->line}}</td>
                                    <td>{{$master->por}}<br>{{$master->pol}}</td>
                                    <td>{{$master->pod}}<br>{{$master->podel}}</td>
                                    <td>{{$master->btype}}<br>{{$master->surrender}}<br>{{$master->dtype}}</td>
                                    <td>{{ \Carbon\Carbon::parse($master->etd)->format('d M Y')}}<br>{{ \Carbon\Carbon::parse($master->eta)->format('d M Y')}}</td>
                                    <td>
                                        @if($master->anf=='Pending')
                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                        @else
                                        <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Recieved</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($master->inv==null)
                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                        @else
                                        @if($master->recipt==null)
                                        <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Recieved</span>
                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                        @else
                                        <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Recieved</span>
                                        <span class="text-primary"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Paid</span>
                                        @endif
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade {{$house_show ?? ''}} {{$house_active ?? ''}}" id="ex1-tabs-2" role="tabpanel" aria-labelledby="ex1-tab-2">
                    <div class="container p-2 bg-light mb-3 font-12px">
                        <form action="/shipments/house/filter" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="HetdFrom">ETD : </label>
                                    <div class="w-75 float-end d-inline-flex">
                                        <input type="date" name="HetdFrom" value="{{ request('HetdFrom') }}"> ~ <input type="date" name="HetdTo" value="{{ request('HetdTo') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="HetaFrom">ETA : </label>
                                    <div class="w-75 float-end d-inline-flex">
                                        <input type="date" name="HetaFrom" value="{{ request('HetaFrom') }}"> ~ <input type="date" name="HetaTo" value="{{ request('HetaTo') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hvvoy">VESSEL : </label>
                                    <input type="txt" list="Hvvoy_list" name="Hvvoy" value="{{ request('Hvvoy') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hvvoy_list">
                                        @foreach($vessels as $vessel)
                                        <option value="{{$vessel}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hbtype">BL TYPE : </label>
                                    <select name="Hbtype" id="Hbtype" class="w-75 float-end">
                                        <option value="{{ request('Hbtype') }}">{{ request('Hbtype') }}</option>
                                        <option value="WAYBILL">WAYBILL</option>
                                        <option value="ORIGINAL">ORIGINAL</option>
                                        <option value="SURRENDER">SURRENDER</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-3">
                                    <label for="Hsurrender">SURRENDER : </label>
                                    <select name="Hsurrender" id="Hsurrender" class="w-75 float-end">
                                        <option value="{{ request('Hsurrender') }}">{{ request('Hsurrender') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Done">Done</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hanf">ANF : </label>
                                    <select name="Hanf" id="Hanf" class="w-75 float-end">
                                        <option value="{{ request('Hanf') }}">{{ request('Hanf') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Sent">Sent</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hinv">INV : </label>
                                    <select name="Hinv" id="Hinv" class="w-75 float-end">
                                        <option value="{{ request('Hinv') }}">{{ request('Hinv') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Approved">Approved</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hpay">PAYMENT : </label>
                                    <select name="Hpay" id="Hpay" class="w-75 float-end">
                                        <option value="{{ request('Hpay') }}">{{ request('Hpay') }}</option>
                                        <option value="Due">Due</option>
                                        <option value="Paid">Paid</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-3">
                                    <label for="Hshipper">SHIPPER : </label>
                                    <input type="txt" list="Hshipper_list" id="Hshipper" name="Hshipper" value="{{ request('Hshipper') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hshipper_list">
                                        @foreach($hshippers as $hshipper)
                                        <option value="{{$hshipper}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hconsignee">CONSIGNEE : </label>
                                    <input type="txt" list="Hconsignee_list" id="Hconsignee" name="Hconsignee" value="{{ request('Hconsignee') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hconsignee_list">
                                        @foreach($clients as $client)
                                        <option value="{{$client->id}}">{{$client->name}}</option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hnotify">NOTIFY : </label>
                                    <input type="txt" list="Hnotify_list" id="Hnotify" name="Hnotify" value="{{ request('Hnotify') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hnotify_list">
                                        @foreach($hnotifys as $hnotify)
                                        <option value="{{$hnotify}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hrtype">RELEASE : </label>
                                    <select name="Hrtype" id="Hrtype" class="w-75 float-end">
                                        <option value="{{ request('Hrtype') }}">{{ request('Hrtype') }}</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Release-Clear">Release-Clear</option>
                                        <option value="Release-Approval">Release-Approval</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-3">
                                    <label for="Hpor">RECEIPT : </label>
                                    <input type="txt" list="Hpor_list" id="Hpor" name="Hpor" value="{{ request('Hpor') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hpor_list">
                                        @foreach($hpors as $hpor)
                                        <option value="{{$hpor}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hpol">LOAD : </label>
                                    <input type="txt" list="Hpol_list" id="Hpol" name="Hpol" value="{{ request('Hpol') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hpol_list">
                                        @foreach($hpols as $hpol)
                                        <option value="{{$hpol}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hpod">DISCHARGE : </label>
                                    <input type="txt" list="Hpod_list" id="Hpod" name="Hpod" value="{{ request('Hpod') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hpod_list">
                                        @foreach($hpods as $hpod)
                                        <option value="{{$hpod}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hpodel">DELIVERY : </label>
                                    <input type="txt" list="Hpodel_list" id="Hpodel" name="Hpodel" value="{{ request('Hpodel') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hpodel_list">
                                        @foreach($hpodels as $hpodel)
                                        <option value="{{$hpodel}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-3">
                                    <label for="Hdtype">THROUGH : </label>
                                    <select name="Hdtype" id="Hdtype" class="w-75 float-end">
                                        <option value="{{ request('Hdtype') }}">{{ request('Hdtype') }}</option>
                                        <option value="PORT">PORT</option>
                                        <option value="RAIL">RAIL</option>
                                        <option value="CARRIER">CARRIER</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hline">LINE : </label>
                                    <input type="txt" list="Hline_list" id="Hline" name="Hline" value="{{ request('Hline') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hline_list">
                                        @foreach($lines as $line)
                                        <option value="{{$line}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label for="Hetype">CONT TYPE : </label>
                                    <input type="txt" list="Hetype_list" id="Hetype" name="Hetype" value="{{ request('Hetype') }}" class="w-75 float-end" autocomplete="off">
                                    <datalist id="Hetype_list">
                                        @foreach($etypes as $etype)
                                        <option value="{{$etype}}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3 text-center">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-search" aria-hidden="true"></i> Search</button>
                                    <a class="btn btn-sm btn-danger" href="/houses" role="button"><i class="fa fa-refresh" aria-hidden="true"></i> Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table id="housetb" class="table table-hover table-striped dtbox text-left border" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>HBL<br>VESSEL</th>
                                    <th>SHIPPER</th>
                                    <th>CONSIGNEE</th>
                                    <th>NOTIFY</th>
                                    <th>POR<br>POL</th>
                                    <th>POD<br>DEL</th>
                                    <th>ETD<br>ETA</th>
                                    <th>BL TYPE (DELIVERY) <br>SURRENDER</th>
                                    <th>ANF<br>INV</th>
                                    <th>PAYMENT<br>RELEASE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($houses as $house)
                                <tr>
                                    <td>{{$house->id}}</td>
                                    <td><a href="/house/view/{{$house->id}}">{{$house->bl}}</a><br>{{$house->masterrd->vvoy}}</td>
                                    <td>{{$house->shipper}}</td>
                                    <td>{{$house->clientrd->id ?? ''}} - {{$house->clientrd->name ?? ''}}</td>
                                    <td>{{$house->notify}}</td>
                                    <td>{{$house->por}}<br>{{$house->pol}}</td>
                                    <td>{{$house->pod}}<br>{{$house->podel}}</td>
                                    <td>{{ \Carbon\Carbon::parse($house->etd)->format('d M Y')}}<br>{{ \Carbon\Carbon::parse($house->eta)->format('d M Y')}}</td>
                                    <td>
                                        {{$house->btype}} ({{$house->dtype}})<br>
                                        @if($house->surrender=='Pending')
                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                        @else
                                        <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Done</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($house->anf=='Pending')
                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                        @else
                                        <span class="text-primary"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Sent</span>
                                        @endif
                                        <br>
                                        @if($house->invs->where('type', 'Primary')->where('approved_by','<>', null)->isNotEmpty())
                                            <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Approved</span>
                                            @else
                                            <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                            @endif
                                    </td>
                                    <td>
                                        @if($house->invs->where('approved_by','<>', null)->isNotEmpty())
                                            @if($house->invs->where('approved_by','<>', null)->sum('due')>=1)
                                                <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Due</span>
                                                @elseif($house->invs->where('approved_by','<>', null)->sum('due')<=0) <span class="text-primary"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Paid</span>
                                                        @endif
                                                        @else
                                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                                        @endif
                                                        <br>
                                                        @if($house->rtype=='Pending')
                                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                                        @elseif($house->rtype=='Release-Clear')
                                                        <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Release-Clear</span>
                                                        @elseif($house->rtype=='Release-Approval')
                                                        <span class="text-primary"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Release-Approval</span>
                                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade {{$cont_show ?? ''}} {{$cont_active ?? ''}}" id="ex1-tabs-3" role="tabpanel" aria-labelledby="ex1-tab-3">
                    <div class="table-responsive">
                        <table id="conttb" class="table table-hover table-striped dtbox text-left border" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>MBL</th>
                                    <th>HBL</th>
                                    <th>ETA</th>
                                    <th>STATUS</th>
                                    <th>CONSIGNEE</th>
                                    <th>CONT</th>
                                    <th>SEAL</th>
                                    <th>GOODS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($conts as $cont)
                                <tr>
                                    <td>{{$cont->id}}</td>
                                    <td><a href="/shipments/view/{{$cont->master}}">{{$cont->houserd->masterrd->bl}}</td>
                                    <td><a href="/house/view/{{$cont->house}}">{{$cont->houserd->bl}}</td>
                                    <td>{{$cont->houserd->eta}}</td>
                                    <td>
                                        @if($cont->houserd->rtype=='Pending')
                                                        <span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Pending</span>
                                                        @elseif($cont->houserd->rtype=='Release-Clear')
                                                        <span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Release-Clear</span>
                                                        @elseif($cont->houserd->rtype=='Release-Approval')
                                                        <span class="text-primary"><i class="fa fa-circle" aria-hidden="true"></i></span><span> Release-Approval</span>
                                                        @endif
                                    </td>
                                    <td>{{$cont->houserd->clientrd->id ?? ''}} - {{$cont->houserd->clientrd->name ?? ''}}</td>
                                    <td><a href="/cont/view/{{$cont->id}}">{{$cont->cont}}</a></td>
                                    <td>{{$cont->seal}}</td>
                                    <td>{{$cont->goods}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("Shipments Loaded!");
        new DataTable('#example');
        new DataTable('#housetb');
        new DataTable('#conttb');
    });
</script>
@endsection
@section('exJS')
@endsection