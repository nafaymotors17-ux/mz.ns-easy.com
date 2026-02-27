<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="NS_SHIPRO_V1.3_ALIRAZA_{{date('dmYhi')}}">
    <meta name="description" content="RECEIPT_BY_alirazamustafa.com">
    <meta name="keywords" content="receipt,ns,forwarding,logistics">
    <title>RECEIPT_{{$rcpt->id ?? 'TBA'}}_INV_{{$rcpt->invrd->no ?? 'TBA'}}_BL_{{$rcpt->houserd->bl}}_{{$inv->clientrd->name}}</title>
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

        .cont {
            width: 100%;
            border-collapse: collapse;
        }

        .cont th,
        .cont td {
            border: 1px solid black;
            text-align: center;
            padding: 5px;
        }

        .cont th {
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
                <h1>RECEIPT</h1>
                <h3>RECIBO</h3>
            </td>
            <td style="width:33%;">
                <img src="{{ url('/assets/images/ns_maputo_logo.png') }}" />
            </td>
        </tr>
    </table>
    <hr style="border:0px;border-top:1px solid #3169c0;">
    <h2>Receipt</h2>
    <table class="cont" style="width:100%;">
        <tr>
            <th>Receipt #</th>
            <td>{{$rcpt->id}}</td>
            <th>Date</th>
            <td>{{$rcpt->created_at}}</td>
            <th>Mode</th>
            <td>{{$rcpt->mode}}</td>
        </tr>
        <tr>
            <th>Ref:</th>
            <td>{{$rcpt->ref}}</td>
            <th>Narrate</th>
            <td>{{$rcpt->narrate}}</td>
            <th>Amount</th>
            <td style="font-weight:bold;">MZN {{$rcpt->amount}}</td>
        </tr>
    </table>
    <h2>Invoice</h2>
    <table class="cont" style="width:100%;">
        <tr>
            <th>Date</th>
            <td>{{$inv->approved_at}}</td>
            <th>Invoice No</th>
            <td>{{$inv->no}}</td>
            <th>Customer</th>
            <td>{{$inv->clientrd->id}} - {{$inv->clientrd->name}}</td>
        </tr>
        <tr>
            <th>Total</th>
            <td>MZN {{round($inv->total,2)}}</td>
            <th>Paid</th>
            <td>MZN {{round($inv->paid,2)}}</td>
            <th>Due</th>
            <td><span style="background-color:yellow;">MZN {{round($inv->due,2)}}</span></td>
        </tr>
        <tr>
            <th>Status</th>
            <td colspan="5" style="padding:0px;">
                @if($inv->paid>=$inv->total)
                <h2 style="color:green;font-weight:bold;">PAID</h2>
                @else
                <h2 style="color:red;font-weight:bold;">PARTIAL-PAID</h2>
                @endif
            </td>
        </tr>
        <tr>
            <th>System Message</th>
            <td colspan="5" style="padding:0px;font-family:courier;padding:5px 2px 5px 2px;">
                *RECEIPT* {{$rcpt->id ?? 'ERR'}} *INVOICE NO* {{$rcpt->invrd->no ?? 'ERR'}} *BL* {{$rcpt->houserd->bl ?? 'ERR'}}<br>
                *CLIENT* {{$rcpt->clientrd->name ?? 'ERR'}}<br>
                *@if($inv->paid>=$inv->total)FULL PAID @else PARTIAL-PAID @endif / REFLECTED / @if($rcpt->houserd->surrender=='Done') SURRENDERED* @else NOT-SURRENDERED* @endif
            </td>
        </tr>
    </table>
    <hr style="border:1px dotted black;margin-top:2rem;">
    <table  style="margin-top:0.2rem;width:100%;">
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