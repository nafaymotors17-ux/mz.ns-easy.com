<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="NS_SHIPRO_V1.3_ALIRAZA_{{date('dmYhi')}}">
    <meta name="description" content="LEDGER_BY_alirazamustafa.com">
    <meta name="keywords" content="ledger,ns,forwarding,logistics">
    <title>LEDGER_{{$client->name}}</title>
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
                <h1>ACCOUNT LEDGER</h1>
                <h3>LIVRO DE CONTA</h3>
            </td>
            <td style="width:33%;">
                <img src="{{ url('/assets/images/ns_maputo_logo.png') }}" />
            </td>
        </tr>
    </table>
    <hr style="border:0px;border-top:1px solid #3169c0;">
    <table class="cont" style="width:100%">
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
    <table class="cont" style="margin-top:3rem;">
        <tr>
            <th>Printed by</th>
            <td>{{session('usernaam')}}</td>
            <th>Printed On</th>
            <td>{{date('d M Y h:i a')}}</td>
            <th>System Security</th>
            <td>{{base64_encode(date('dmY'))}}</td>
        </tr>
    </table>
</body>

</html>