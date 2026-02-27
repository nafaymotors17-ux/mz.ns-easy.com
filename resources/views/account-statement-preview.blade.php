<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="NS_SHIPRO_V1.3_ALIRAZA_{{date('dmYhi')}}">
    <meta name="description" content="STATEMENT_BY_alirazamustafa.com">
    <meta name="keywords" content="statement,ns,forwarding,logistics">
    <title>STATEMENT_{{$client->name}}</title>
    <style>
        @page {
            margin: 13px;
        }

        body {
            margin: 13px;
            font-family: Verdana, Helvetica, sans-serif;
            font-size: 10px;
        }

        .primary {
            color: #3169C0;
            font-weight: bold;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details th,
        .details td {
            border: 1px solid black;
            width: 50%;
            text-align: center;
        }

        .details th {
            background-color: #e8e8e8;
            font-size: 10px;
        }

        .cont {
            width: 100%;
            border-collapse: collapse;
        }

        .cont th,
        .cont td {
            border: 1px solid black;
            text-align: center;
        }

        .cont th {
            background-color: #e8e8e8;
            font-size: 10px;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
        }

        .items th,
        .items td {
            border: 1px solid black;
            text-align: center;
        }

        .items th {
            background-color: #e8e8e8;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <table style="width:100%;text-align:center;">
        <tr>
            <td style="width:33%;text-align:left;">
                <span style="font-weight:bold;font-size:12px;">NS LOGISTICS & FORWARDING LDA</span></br>
                Av. Cahora Bassa N.236 - 2 and are - Flat 5<br>Bairro da Sommerschield, Maputo, Mocambique<br>
                <span class="primary">TEL :</span> +258 84 234 0019<br>
                <span class="primary">EMAIL :</span> maputo@nsforwarding.com <br>
                <span class="primary">WEB :</span> www.nsforwarding.com/maputo<br>
            </td>
            <td style="width:33%;line-height:80%;">
                <h1>ACCOUNT STATEMENT</h1>
                <h3>EXTRATO DA CONTA</h3>
            </td>
            <td style="width:33%;">
                <img src="{{ url('/assets/images/ns_maputo_logo.png') }}" />
            </td>
        </tr>
    </table>
    <hr style="border:0px;border-top:1px solid #3169c0;">
    Date: {{date('d M Y')}}<br>Statement ID: <span style="text-transform:uppercase;font-weight:bold;">{{md5(date('h:i'))}}</span><br>
    <table class="cont" style="margin-top:0.2rem;">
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
        @php
        $tot = 0;
        @endphp
        @foreach($houses as $house)
        <tr>
            <td>{{$house->id}}</td>
            <td>{{$house->bl}}</td>
            <td>{{$house->shipper}}</td>
            <td>{{$house->clientrd->name}}</td>
            <td>{{$house->notify}}</td>
            <td>{{$house->masterrd->vvoy}}<br>{{$house->containers_count}} X {{$house->masterrd->etype}}</td>
            <td>{{$house->por}}<br>{{$house->pol}}</td>
            <td>{{$house->pod}}<br>{{$house->podel}}</td>
            <td>{{ \Carbon\Carbon::parse($house->etd)->format('d M Y')}}<br>{{ \Carbon\Carbon::parse($house->eta)->format('d M Y')}}</td>
            <td>
                @if($house->rtype=='Pending')
                <span style="color:red;font-weight:bold;"> Pending</span>
                @elseif($house->rtype=='Release-Clear')
                <span style="color:green;font-weight:bold;"> Release-Clear</span>
                @elseif($house->rtype=='Release-Approval')
                <span style="color:blue;font-weight:bold;"> Release-Approval</span>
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
                    <span style="color:red;font-weight:bold;">{{ $daysSinceApproval }} days</span>
                    @else
                    {{ $daysSinceApproval }} days
                    @endif
                    @else
                    N/A
                    @endif
                </td>
                <td>MZN <br> {{number_format($house->invs->where('approved_by','<>', null)->sum('total') ?? 0,2)}}</td>
                <td>MZN <br> {{number_format($house->invs->where('approved_by','<>', null)->sum('paid') ?? 0,2)}}</td>
                <td>MZN <br> {{number_format($house->invs->where('approved_by','<>', null)->sum('due') ?? 0,2)}}</td>
        </tr>
        @php
        $tot += $house->invs->where('approved_by','<>', null)->sum('due');
        @endphp
        @endforeach
        <tr><th colspan="14" style="text-align:right;">(<span style="color:red;">PAYABLE IMMEDIATLY</span>) TOTAL</th><th>MZN {{ number_format($tot, 2) }}</th></tr>
    </table>
    <table class="cont" style="margin-top:3rem;">
        <tr>
            <th>Printed by</th>
            <td>{{session('usernaam')}}</td>
            <th>Printed On</th>
            <td>{{date('d M Y h:i a')}}</td>
            <th>System Security</th>
            <td>{{base64_encode(date('dmYhi'))}}</td>
        </tr>
    </table>
</body>

</html>