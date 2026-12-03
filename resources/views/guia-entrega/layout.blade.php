{{--
    Layout base dos reports "Guia de Entrega" (adaptado do template IGRP default_report.css).

    Parâmetros (podem ser definidos no topo de cada view filha com @php ... @endphp):
      $fonte          -> 'lora' | 'arial' | 'times' | 'courier' | ou um font-family CSS completo
      $tamanhoFonte   -> tamanho do texto do corpo (ex.: '11pt')
      $alturaLinha    -> line-height do corpo (ex.: 1.6)
      $corTexto       -> cor do texto do corpo

    Variáveis esperadas do controller:
      $dados          -> App\Models\GuiaEntregaDto
      $dataImpressao  -> data/hora de impressão (rodapé "Imp.:")
      $userName       -> utilizador que imprime (rodapé "Util.:")
      $qrcode_base64  -> (opcional) PNG do QR code em base64
--}}
@php
    $fonte        = $fonte ?? 'arial';
    $fontFamily   = \App\Http\Helpers\LinhaPreenchida::fontFamilyCss($fonte);
    $tamanhoFonte = $tamanhoFonte ?? '11pt';
    $alturaLinha  = $alturaLinha ?? 1.6;
    $corTexto     = $corTexto ?? '#18161b';
@endphp
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        {!! \App\Http\Helpers\LinhaPreenchida::fontFaceCss() !!}

        @page {
            margin: 1cm 1cm 140px 1cm;
        }

        body {
            font-family: {!! $fontFamily !!};
            font-size: {{ $tamanhoFonte }};
            line-height: {{ $alturaLinha }};
            color: {{ $corTexto }};
            letter-spacing: 0.5pt;
        }

        /* ---------- Fundo (moldura): ocupa a página A4 inteira ----------
           Os valores negativos anulam as margens do @page (1cm em cima e à esquerda). */
        .fundo {
            position: fixed;
            top: -1cm;
            left: -1cm;
            width: 21cm;
            height: 29.7cm;
            z-index: -1;
        }

        /* ---------- Cabeçalho: logo + entidade à esquerda, caixa da licença/QR à direita ---------- */
        /* dompdf não suporta flex: usa-se tabela */
        table.cabecalho {
            width: 100%;
            border-collapse: collapse;
        }

        table.cabecalho td {
            vertical-align: top;
            padding: 0;
        }

        .header-left {
            width: 60%;
            padding-left: 80px !important;
        }

        .header-left img.logo {
            width: 100px;
            height: 104px;
        }

        .desc-title {
            text-transform: uppercase;
            font-size: 11pt;
            margin-top: 2mm;
        }

        .header-right {
            width: 40%;
            text-align: right;
        }

        .holder-qrcode {
            display: inline-block;
            width: 45mm;
            padding: 2mm;
            border: 1.5px solid #d1d2d4;
            border-radius: 4mm;
            text-align: center;
        }

        .qr-title {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10pt;
        }

        .qr-sub-title {
            font-size: 10pt;
            font-weight: bold;
            margin: 2mm 2mm 3mm 2mm;
            border-bottom: 1px solid #757b7c;
        }

        .qr-size {
            width: 80px;
            height: 80px;
            margin: 0 auto;
        }

        /* ---------- Corpo ---------- */
        main {
            padding-top: 120px;
        }

        p {
            margin: 0 0 12px 0;
        }

        .centro   { text-align: center; }
        .negrito  { font-weight: bold; }

        .titulo-documento {
            text-align: center;
            font-size: 18px;
            margin: 0 0 6px 0;
        }

        .subtitulo-documento {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 80px 0;
        }

        .texto {
            text-align: center;
            margin: 0 0 100px 0;
        }

        .assinatura {
            text-align: center;
        }

        /* espaço entre "Assinatura do Titular do Cartão" e a linha (o dompdf ignora a margin-top da .linha) */
        .assinatura .rotulo {
            padding-bottom: 60px;
        }

        .assinatura .linha {
            width: 420px;
            margin: 0 auto;
            border-top: 1px solid #000;
        }

        /* ---------- Rodapé ---------- */
        /* fica dentro da faixa cinzenta do fundo (~108px no fundo da página) */
        footer {
            position: fixed;
            bottom: -115px; /* 25px acima do fim da página (margem de baixo = 140px) */
            left: 0;
            right: 0;
            height: 80px;
            padding: 0 1.2cm 0 0.5cm; /* à direita: não pisar os quadrados da moldura */
            font-size: 6pt;
        }

        footer table {
            width: 100%;
            height: 80px;
            border-collapse: collapse;
        }

        footer td {
            width: 50%;
            vertical-align: middle;
            padding: 0;
        }

        footer .direita { text-align: right; }
    </style>
</head>
<body>

    <img class="fundo" src="{{ public_path('images/fundo_guia_entrega.jpg') }}" alt="">

    <footer>
        <table>
            <tr>
                <td>OBS: Documento processado pelo computador</td>
                <td class="direita">
                    Imp.: {{ $dataImpressao ?? now()->format('d-m-Y H:i') }}<br>
                    Util.: {{ $userName ?? '' }}
                </td>
            </tr>
        </table>
    </footer>

    <table class="cabecalho">
        <tr>
            <td class="header-left">
                <img class="logo" src="{{ public_path('images/logo_CMPRAIA.png') }}" alt="Logo">
                <div class="desc-title">Câmara Municipal da Praia</div>
            </td>
            <td class="header-right">
                <div class="holder-qrcode">
                    <div class="qr-title">Nº Licença / Via</div>
                    <div class="qr-sub-title">@yield('licenca_via')</div>
                    <div class="qr-size">
                        @if(!empty($qrcode_base64))
                            <img src="data:image/png;base64,{{ $qrcode_base64 }}" style="width:80px; height:80px;">
                        @endif
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <main>
        @yield('content')
    </main>

</body>
</html>
