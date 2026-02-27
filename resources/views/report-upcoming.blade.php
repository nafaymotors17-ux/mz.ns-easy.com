<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="NS_SHIPRO_V1.3_ALIRAZA_{{date('dmYhi')}}">
    <meta name="description" content="REPORT_BY_alirazamustafa.com">
    <meta name="keywords" content="report,ns,forwarding,logistics">
    <title>UPCOMING_SHIPMENTS_{{$client->name}}</title>
    <style>
        @page {
            margin: 13px;
        }

        body {
            margin: 13px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        }

        .cont th {
            background-color: #d9e8ff;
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
                <h1>UPCOMING SHIPMENTS</h1>
                <h3>REPORT</h3>
            </td>
            <td style="width:33%;">
                <img src="{{ url('/assets/images/ns_maputo_logo.png') }}" />
            </td>
        </tr>
    </table>
    <hr style="border:0px;border-top:1px solid #3169c0;">

    <table style="width:100%;">
        <tr>
            <td style="width:49%;text-align:left;">
                <strong>ATTN:</strong><br>
                @if($client->contact!=null)
                Dear <strong>{{$client->contact}}</strong><br>
                @endif
                {{$client->id}} - {{$client->name}}<br>
                {{$client->address}}<br>
                {{$client->country}}<br>
                @if($client->tel!=null)
                Tel: {{$client->tel}}<br>
                @endif
            </td>
            <td style="width:49%;text-align:right;vertical-align:top;">
                <strong>Date:</strong> {{date('d M Y')}}
            </td>
        </tr>
    </table>

    <table class="cont" style="margin-top:0.5rem;">
        <thead>
            <tr>
                <th>BL</th>
                <th>Shipper</th>
                <th>Consignee</th>
                <th>Notify</th>
                <th>Vessel<br>Cont</th>
                <th>Receipt<br>POL</th>
                <th>POD<br>Delivery</th>
                <th>ETD<br>ETA</th>
                <th>Arriving</th>
            </tr>
        </thead>
        <tbody>
            @foreach($houses as $house)
            <tr>
                <td>{{$house->bl}}</td>
                <td>{{$house->shipper}}</td>
                <td>{{$house->clientrd->name}}</td>
                <td>{{$house->notify}}</td>
                <td>{{$house->masterrd->vvoy}}<br>{{$house->containers_count}} X {{$house->masterrd->etype}}</td>
                <td>{{$house->por}}<br>{{$house->pol}}</td>
                <td>{{$house->pod}}<br>{{$house->podel}}</td>
                <td>{{ \Carbon\Carbon::parse($house->etd)->format('d M Y')}}<br>{{ \Carbon\Carbon::parse($house->eta)->format('d M Y')}}</td>
                <td><strong style="font-size:14px;">{{ $house->daysUntilEta() }}</strong> Days</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top: 20px;line-height:0.6;">
        <strong>Important Notes:</strong>
        <p>
            The estimated time of arrival (ETA) provided above is just an estimate and is subject to change.
            Please verify the ETA with our office by contacting us via email at <a href="mailto:maputo@nsforwarding.com">maputo@nsforwarding.com</a>
            or WhatsApp at <a href="https://wa.me/258842340019">+258 84 234 0019</a>.
        </p>

        <p>
            Documents submission deadline: <span style="background-color:yellow;">48 hours before the ETA</span>. If the customer fails to take release
            and submit documents to the shipping line within 48 hours, the customer will be responsible for
            storage or demurrage charges.
        </p>

        <p>
            This report has been sent to your registered email and WhatsApp. If you want to change or add any new
            email or WhatsApp contact, please contact our office.
        </p>
    </div>
    <table class="cont" style="margin-top:2rem;">
        <tr>
            <th>Printed by</th>
            <td>{{session('usernaam') ?? 'SYSTEM_AI_BOT'}}</td>
            <th>Printed On</th>
            <td>{{date('d M Y h:i a')}}</td>
            <th>System Security</th>
            <td>{{base64_encode(date('dmYhi'))}}</td>
        </tr>
    </table>
</body>

</html>