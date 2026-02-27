<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="NS_SHIPRO_V1.3_ALIRAZA_{{date('dmYhi')}}">
    <meta name="description" content="INVOICE_BY_alirazamustafa.com">
    <meta name="keywords" content="invoice,ns,forwarding,logistics">
    <title>INVOICE_{{$inv->no ?? 'TBA'}}_BL_{{$inv->houserd->bl}}_{{$inv->clientrd->name}}</title>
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
                <h1>INVOICE</h1>
                <h3>FATURA</h3>
            </td>
            <td style="width:33%;">
                <img src="{{ url('/assets/images/ns_maputo_logo.png') }}" />
            </td>
        </tr>
    </table>
    <hr style="border:0px;border-top:1px solid #3169c0;">
    <table style="width:100%">
        <tr>
            <td style="width:50%;">
                <h3 style="vertical-align: text-top;">INVOICE TO / fatura para</h3>
                <div style="border:1px solid black;width:100%;padding:0px;">
                    <span style="font-weight:bold;padding:10px;">Client / Cliente</span> : <span>{{$inv->clientrd->id}} - {{$inv->clientrd->name}}</span>
                    <textarea style="border:0px;padding:10px;font-size:10px;height:7rem;font-family:Verdana, Geneva, Tahoma, sans-serif;">{{$inv->houserd->caddress}}</textarea>
                </div>
            </td>
            <td style="width:50%;">
                <table class="details" style="margin-top:2.3rem;">
                    <tr>
                        <th>Invoice No<br>número da fatura</th>
                        <td>{{$inv->no ?? 'TBA'}}</td>
                        <th>Invoice Date<br>data da fatura</th>
                        <td>{{ \Carbon\Carbon::parse($inv->approved_at)->format('d M Y')}}</td>
                    </tr>
                    <tr>
                        <th>BL<br>número bl</th>
                        <td>{{$inv->houserd->bl}}</td>
                        <th>Vessel<br>navio</th>
                        <td>{{$inv->masterrd->vvoy}}</td>
                    </tr>
                    <tr>
                        <th>Place of Recipt<br>local de recepção</th>
                        <td>{{$inv->houserd->por}}</td>
                        <th>Port of Loading<br>porto de carregamento</th>
                        <td>{{$inv->houserd->pol}}</td>
                    </tr>
                    <tr>
                        <th>Port of Discharge<br>porto de descarga</th>
                        <td>{{$inv->houserd->pod}}</td>
                        <th>Place of Delivery<br>local de entrega</th>
                        <td>{{$inv->houserd->podel}}</td>
                    </tr>
                    <tr>
                        <th>ETD<br>data de partida</th>
                        <td>{{ \Carbon\Carbon::parse($inv->houserd->etd)->format('d M Y')}}</td>
                        <th>ETA<br>data de chegada</th>
                        <td>{{ \Carbon\Carbon::parse($inv->houserd->eta)->format('d M Y')}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table style="width:100%;text-align:center;">
        <tr>
            <td style="font-weight:bold;">Containers / Contentors</td>
        </tr>
    </table>
    <table class="cont" style="margin-top:0.2rem;">
        <tr>
            <th>Container No.<br>Nº do recipiente</th>
            <th>Seal No.<br>selo nº.</th>
            <th>Type<br>tipo</th>
            <th>Goods<br>Bens</th>
        </tr>
        @foreach($conts as $cont)
        <tr>
            <td>{{$cont->cont}}</td>
            <td>{{$cont->seal}}</td>
            <td>{{$inv->masterrd->etype}}</td>
            <td>{{$cont->goods}}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="4" style="font-weight:bold;">
                {{$contno}} - Containers / Contentors
            </td>
        </tr>
    </table>
    <table style="width:100%;text-align:center;margin-top:0.2rem;">
        <tr>
            <td style="font-weight:bold;">Charges / Cobranças</td>
        </tr>
    </table>
    <div style="height:20rem;">
        <table class="items" style="margin-top:0.2rem;">
            <tr>
                <th>Details<br>detalhes</th>
                <th>Qty<br>Quantidade</th>
                <th>Currency<br>Moeda</th>
                <th>Rate<br>taxa de câmbio</th>
                <th>Unit Price<br>preço unitário</th>
                <th>Tax<br>Imposto</th>
                <th>Subtotal<br>subtotal</th>
            </tr>
            @foreach($items as $item)
            <tr>
                <td>{{$item->item}}</td>
                <td>
                    @if($item->base=='BOL')
                    {{$item->qty}} X {{$item->base}}
                    @elseif($item->base=='CTR')
                    {{$item->qty}} X Contentor
                    @elseif($item->base=='UNT')
                    {{$item->qty}} X Unidade
                    @endif
                </td>
                <td>{{$item->cry}}</td>
                <td>{{$item->roe}}</td>
                <td>{{$item->price}}</td>
                <td>{{$item->taxrate}}% = {{$item->tax}}</td>
                <td>{{round($item->subtotal,2)}}</td>
            </tr>
            @endforeach
            <tr>
                <td>.</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5" style="text-align:right;font-weight:bold;padding-right:5px;">Total Payable <br>total a pagar </td>
                <td style="font-weight:bold;font-size:14px;">MZN</td>
                <td style="font-weight:bold;font-size:14px;">{{round($subtotal,2)}}</td>
            </tr>
        </table>
    </div>
    <table class="cont">
        <tr>
            <th>
                Without Tax Amount<br>
                Sem valor de imposto
            </th>
            <th>
                Tax Amount<br>
                valor do imposto
            </th>
            <th>
                Total Amount<br>
                montante total
            </th>
        </tr>
        <tr>
            <td>MZN {{round($subtotal-$tax,2)}}</td>
            <td>MZN {{round($tax,2)}}</td>
            <td>MZN {{round($subtotal,2)}}</td>
        </tr>
    </table>
    <table style="width:100%;margin-top:0.8rem;">
        <tr>
            <td style="width:35%;">
                <span style="font-weight:bold">Banking Details / nossos dados bancários</span><br>
                <span style="font-weight:bold">Name / nome : </span> NS LOGISTICS & FORWARDING LDA<br>
                <span style="font-weight:bold">Bank / banco : </span> FIRST NATIONAL BANK - FNB<br>
                <span style="font-weight:bold">Account Number / Número de conta : </span> 4412771610001<br>
                <span style="font-weight:bold">NIB : </span> 0014 0000 44127716101 73<br>
                <span style="font-weight:bold">IBAN : </span> MZ59 0014 0000 44127716101 73<br>
                <span style="font-weight:bold">SWIFT : </span> FIRNMZMX<br>

            </td>
            <td style="width:35%;">
                <span style="font-weight:bold">Banking Details / nossos dados bancários</span><br>
                <span style="font-weight:bold">Name / nome : </span> NS LOGISTICS & FORWARDING LDA<br>
                <span style="font-weight:bold">Bank / banco : </span> STANDARD BANK<br>
                <span style="font-weight:bold">Account Number / Número de conta : </span> 1019523411008<br>
                <span style="font-weight:bold">NIB : </span> 000301010952341100842<br>
                <span style="font-weight:bold">IBAN : </span> MZ59000301010952341100842<br>
                <span style="font-weight:bold">SWIFT : </span> SBICMZMX<br>
            </td>
            <td style="width:30%;">
                <div style="border:1px solid black;text-align:center;padding:0px 0px 5px 0px;">
                    <h5>Approved By / Aprovado por</h5>
                    @if($inv->approved_by==1)
                    <img src="{{ url('/assets/images/sign/1.png') }}" style="width:10rem;padding:5px;" />
                    @endif
                    @if($inv->approved_by==2)
                    <img src="{{ url('/assets/images/sign/2.png') }}" style="width:10rem;padding:5px;" />
                    @endif
                    <br>
                    <span style="text-decoration:underline;">{{$inv->approvedrd->name ?? 'NOT-APPROVED'}}</span>
                </div>
            </td>
        </tr>
    </table>
    <table style="width:100%;">
        <tr>
            <td>
                <span style="font-weight:bold;">Notas:-</span><br>
                <span>All Business undertaking according to rules and regulations of NS Logistics & Forwarding LDA a copy of which can be requested from our office also available on <a href="nsforwarding.com/maputo">nsforwarding.com/maputo</a></span><br>
                <span>Use invoice number as a reference while making payment & after making payment make sure to send Proof of Payment to <a href="mailto:maputo@nsforwarding.com">maputo@nsforwarding.com</a> to get receipt otherwise your payment will not be receipted.</span><br>
                <span>Todos os negócios são realizados de acordo com as regras e regulamentos da NS Logistics & Forwarding LDA, cuja cópia pode ser solicitada ao nosso escritório também disponível em <a href="nsforwarding.com/maputo">nsforwarding.com/maputo</a></span><br>
                <span>Use o número da fatura como referência ao efetuar o pagamento e após efetuar o pagamento certifique-se de enviar o Comprovante de Pagamento para <a href="mailto:maputo@nsforwarding.com">maputo@nsforwarding.com</a> para obter o recibo, caso contrário seu pagamento não será recebido.</span>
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
            <td>{{base64_encode(date('dmY'))}}</td>
        </tr>
    </table>
</body>

</html>