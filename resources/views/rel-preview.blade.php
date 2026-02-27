<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="NS_SHIPRO_V1.3_ALIRAZA_{{date('dmYhi')}}">
    <meta name="description" content="RELEASE_BY_alirazamustafa.com">
    <meta name="keywords" content="release,ns,forwarding,logistics">
    <title>RELEASE_BL_{{$house->bl}}_{{$house->clientrd->name}}</title>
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

        .parties {
            width: 100%;
            border-collapse: collapse;
        }

        .parties td {
            border: 1px solid black;
            padding: 3px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            border: 1px solid black;
            padding: 5px 3px 5px 3px;
        }

        .party {
            border: 0;
            height: 4.3rem;
            font-family: Verdana, Helvetica, sans-serif;
        }

        .fw-bold {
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
            /* background-color: #e8e8e8; */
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
                <h1>RELEASE ADVICE</h1>
                <h3>CONSELHOS DE LANÇAMENTO</h3>
            </td>
            <td style="width:33%;">
                <img src="{{ url('/assets/images/ns_maputo_logo.png') }}" />
            </td>
        </tr>
    </table>
    <hr style="border:0px;border-top:1px solid #3169c0;">
    <table style="width:100%;margin-top:1rem;">
        <tr>
            <td style="width:50%;text-align:left;">
                <strong>TO / para : </strong>{{$house->masterrd->line}}
            </td>
            <td style="width:50%;text-align:right;">
                <strong>DATE / data : </strong>{{$house->released_at ?? 'NAN'}}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="width:50%;text-align:left;">
                <strong>OBL : </strong>{{$house->masterrd->bl}} / <strong>BK : </strong>{{$house->masterrd->bk}}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="width:50%;text-align:left;">
                <strong>VESSEL VOYAGE NO / viagem de navio não : </strong>{{$house->masterrd->vvoy}}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="width:50%;text-align:left;">
                <strong>RELEASE PARTY / festa de lançamento : </strong>{{$house->release}}
            </td>
        </tr>
    </table>
    <table style="width:100%;margin-top:1rem;">
        <tr>
            <td style="font-weight:bold;">Dear Ocean Carrier ({{$house->masterrd->line}})</td>
        </tr>
        <tr>
            <td>
                Kindly Release cargo to the named release party upon collection of all charges payable to yourselves.
                Note that all penalty charges including but not limited to detention, demurrage, port charges etc will be for the
                account of the release party.
            </td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td style="font-weight:bold;">Caro transportador marítimo ({{$house->masterrd->line}})</td>
        </tr>
        <tr>
            <td>
                Por favor, libere a carga para a parte de liberação nomeada após a cobrança de todos os encargos devidos a vocês mesmos.
                Observe que todas as penalidades, incluindo, entre outras, detenção, sobreestadia, taxas portuárias, etc., serão para o
                conta da parte libertadora.
            </td>
        </tr>
        <tr>
            <td style="font-weight:bold;">Container numbers to be released / Números dos contêineres a serem liberados:</td>
        </tr>
    </table>
    <table class="cont" style="margin-top:0.2rem;">
        <tr>
            <th>Container No.<br>Nº do recipiente</th>
            <th>Seal No.<br>selo nº.</th>
            <th>Type<br>tipo</th>
        </tr>
        @foreach($conts as $cont)
        <tr>
            <td>{{$cont->cont}}</td>
            <td>{{$cont->seal}}</td>
            <td>{{$house->masterrd->etype}}</td>
        </tr>
        @endforeach
        <tr style="font-weight:bold;">
            <td colspan="3">
                {{$contno}} - Containers / Contentors
            </td>
        </tr>
    </table>
    <table style="width:100%;margin-top:0.8rem;">
        <tr>
            <td style="width:40%;">
                <span class="fw-bold">For Any Query Contact:- <br> Para qualquer consulta entre em
                    contato:-</span><br><br>
                NS LOGISTICS & FORWARDING LDA</br>
                Av. Cahora Bassa N.236 - 2 and are - Flat 5<br>Bairro da Sommerschield, Maputo, Mocambique<br>
                TEL : +258 84 234 0019<br>
                EMAIL : maputo@nsforwarding.com <br>
            </td>
            <td style="width:30%;"></td>
            <td style="width:30%;">
                <div style="border:1px solid black;text-align:center;padding:0px 0px 5px 0px;">
                    <h5>Approved By / Aprovado por</h5>
                   @if($house->released_by==1)
                    <img src="{{ url('/assets/images/sign/1.png') }}" style="width:10rem;padding:5px;" />
                    @endif
                    @if($house->released_by==2)
                    <img src="{{ url('/assets/images/sign/2.png') }}" style="width:10rem;padding:5px;" />
                    @endif
                    <br>
                    <span style="text-decoration:underline;">{{$house->releasedrd->name ?? 'NOT-APPROVED'}}</span>
                </div>
            </td>
        </tr>
    </table>


    <table class="cont" style="margin-top:2rem;">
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