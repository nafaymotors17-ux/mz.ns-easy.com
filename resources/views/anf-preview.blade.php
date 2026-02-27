<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="NS_SHIPRO_V1.3_ALIRAZA_{{date('dmYhi')}}">
    <meta name="description" content="ANF_BY_alirazamustafa.com">
    <meta name="keywords" content="anf,ns,forwarding,logistics">
    <title>ANF_BL_{{$house->bl}}_{{$house->clientrd->name}}</title>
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
                <h1>ARRIVAL NOTICE</h1>
                <h3>AVISO DE CHEGADA</h3>
            </td>
            <td style="width:33%;">
                <img src="{{ url('/assets/images/ns_maputo_logo.png') }}" />
            </td>
        </tr>
    </table>
    <hr style="border:0px;border-top:1px solid #3169c0;">
    <table style="width:100%;">
        <tr>
            <td style="width:40%;">
                <table class="parties">
                    <tr>
                        <td>
                            <span class="fw-bold">Shipper / expedidor</span><br>
                            <textarea class="party">{{$house->saddress}}</textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fw-bold">Consignee / destinatário</span><br>
                            <textarea class="party">{{$house->caddress}}</textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fw-bold">Notify Party / notificar a parte</span><br>
                            <textarea class="party">{{$house->naddress}}</textarea>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width:60%;">
                <table class="details">
                    <tr>
                        <td>
                            <span class="fw-bold">OBL Nº</span><br><br>
                            {{$house->masterrd->bl}}
                        </td>
                        <td>
                            <span class="fw-bold">HBL Nº</span><br><br>
                            {{$house->bl}}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fw-bold">Vessel Voyage / Viagem de navio</span><br><br>
                            {{$house->masterrd->vvoy}}
                        </td>
                        <td>
                            <span class="fw-bold">Ocean Carrier / transportador marítimo</span><br><br>
                            {{$house->masterrd->line}}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fw-bold">Place of Receipt / local de recepção</span><br><br>
                            {{$house->por}}
                        </td>
                        <td>
                            <span class="fw-bold">BL Type / tipo bl</span><br><br>
                            {{$house->btype}}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fw-bold">Port of Loading / porto de carregamento</span><br><br>
                            {{$house->pol}}
                        </td>
                        <td>
                            <span class="fw-bold">SOB Date / data de sob</span><br><br>
                            {{ \Carbon\Carbon::parse($house->etd)->format('d M Y')}}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fw-bold">Port of Discharge / porto de descarga</span><br><br>
                            {{$house->pod}}
                        </td>
                        <td>
                            <span class="fw-bold">Shipping Type / tipo de envio</span><br><br>
                            {{$house->masterrd->stype}}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fw-bold">Place of Delivery / local de entrega</span><br><br>
                            {{$house->podel}}
                        </td>
                        <td>
                            <span class="fw-bold">Delivery Mode / Modo de entrega</span><br><br>
                            {{$house->dtype}}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table class="cont" style="margin-top:0.2rem;">
        <tr>
            <th>Container No.<br>Nº do recipiente</th>
            <th>Seal No.<br>selo nº.</th>
            <th>Type<br>tipo</th>
            <th>Units / Packages<br>Unidades / Pacotes</th>
            <th>Goods<br>Bens</th>
            <th>Weight<br>peso</th>
            <th>Measurement<br>Medição</th>
        </tr>
        @foreach($conts as $cont)
        <tr>
            <td>{{$cont->cont}}</td>
            <td>{{$cont->seal}}</td>
            <td>{{$house->masterrd->etype}}</td>
            <td>
                {{$cont->unit}}
                @if($cont->pkg=='0')
                @else
                / {{$cont->pkg}}
                @endif
            </td>
            <td>{{$cont->goods}}</td>
            <td>{{$cont->weight}} kg</td>
            <td>{{$cont->cbm}} m³</td>
        </tr>
        @endforeach
        <tr style="font-weight:bold;">
            <td colspan="2">
                {{$contno}} - Containers / Contentors
            </td>
            <td></td>
            <td>
                {{$unitno}} - Units / Unidades<br>
                @if($pkgno=='0')
                @else
                {{$pkgno}} - Packages / Pacotes
                @endif
            </td>
            <td></td>
            <td>{{$wno}} kg</td>
            <td>{{$mno}} m³</td>
        </tr>
    </table>
    <table style="width:100%;">
        <tr>
            <td style="width:50%;">
                <span class="fw-bold">Agent Name / Nome do agente:-</span><br><br>
                NS LOGISTICS & FORWARDING LDA</br>
                Av. Cahora Bassa N.236 - 2 and are - Flat 5<br>Bairro da Sommerschield, Maputo, Mocambique<br>
                TEL : +258 84 234 0019<br>
                EMAIL : maputo@nsforwarding.com <br>

            </td>
            <td>
                <span>Estimated Arrival for Above Cargo<br>Chegada estimada para carga acima</span>
            </td>
            <td style="padding:10px;">
                <div style="border:1px solid black;padding:10px;text-align:center;font-weight:bold;">
                    Date / Data<br><br>
                    <span style="font-size:12px;background-color:yellow;">{{ \Carbon\Carbon::parse($house->eta)->format('d M Y')}}</span>
                </div>
            </td>
        </tr>
    </table>



    <table class="cont" style="margin-top:0.2rem;">
        <tr>
            <th>Printed by</th>
            <td>{{session('usernaam')}}</td>
            <th>Printed On</th>
            <td>{{date('d M Y h:i a')}}</td>
            <th>System Security</th>
            <td>{{base64_encode(date('dmYhi'))}}</td>
        </tr>
    </table>
    <table style="width:100%;margin-top:0.5rem;">
        <tr>
            <td>
                <span class="fw-bold">CONTAINER TARE WEIGHT / PESO DE TARA DO RECIPIENTE</span><br>
                20DRY = 2400KGS; 40DRY = 3900KGS; 20REF = 3400KGS; 40REF = 5230KGS;<br>
                20FLATRACK = 2100KGS, 40FLATRACK = 4100KGS; 20OPENTOP = 2200KGS; 40OPENTOP = 4200KGS
            </td>
        </tr>
    </table>
    <table style="width:100%;margin-top:0.5rem;">
        <tr>
            <td>
                <span class="fw-bold">NOTES</span><br>
                This Arrival Notification is provided as a courtesy document and serves solely as an advisory. <span style="background-color:yellow;">It is the responsibility of the client/agent to verify Estimated Time of Arrival (ETA) with NS Logistics & Forwarding LDA as it is subject to change due to delay of ship sailing.</span><br>
                All business transactions are conducted in accordance with the standard trading terms and conditions of NS Logistics & Forwarding LDA. A copy of these terms is available on our website www.nsforwarding.com/maputo or upon request.<br>
                Please note that this document may be used for customs clearance. However, it is essential for the consignee and/or agent to cross-verify the actual arrival date and vessel/voyage details.<br>
                For the latest updates, please refer to our website www.nsforwarding.com/maputo. NS Logistics & Forwarding LDA will not be held liable for any storage and/or detention charges incurred due to delayed clearance.<br>
                <span class="fw-bold">EMPTY TURN-IN DEPOT</span><br>
                The responsibility of acquiring the correct Empty Turn-In depot from the relevant ocean carrier rests solely with the release party and/or their designated agent/transporter. NS Logistics & Forwarding LDA and its agents will not be held liable for any claims related to this matter.<br>
                <br>For any further inquiries or assistance, please do not hesitate to contact us through<br>
                <span class="fw-bold">Tel:</span> +258 84 234 0019 or <span class="fw-bold">Email:</span> maputo@nsforwarding.com
            </td>
        </tr>
    </table>
</body>

</html>