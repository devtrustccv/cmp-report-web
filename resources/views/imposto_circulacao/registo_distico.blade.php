<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 25px 25px 175px 25px;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
        }

        table, th, td {
            font-family: 'Courier New', Courier, monospace;
        }

        footer {
            position: fixed;
            bottom: -155px;
            left: 0;
            right: 0;
            height: 165px;
        }

        .top-bar {
            width: 100%;
            margin-bottom: 6px;
        }

        .top-bar td {
            vertical-align: top;
        }

        .top-bar .republica {
            text-align: center;
            font-size: 14px;
        }

        .top-bar .modelo {
            text-align: right;
            font-size: 10px;
            white-space: nowrap;
        }

        .cabecalho {
            text-align: center;
            margin-bottom: 10px;
        }

        .cabecalho img {
            width: 60px;
            height: 60px;
            display: block;
            margin: 0 auto 4px auto;
        }

        .cabecalho .camara {
            font-size: 16px;
            font-weight: bold;
        }

        .quadro {
            border: 1px solid #000;
            width: 100%;
        }

        .quadro-titulo {
            text-align: center;
            padding: 10px 6px;
            border-bottom: 1px solid #000;
        }

        .quadro-titulo .linha1,
        .quadro-titulo .linha2 {
            font-size: 13px;
            line-height: 1.5;
        }

        .quadro-titulo .numero {
            text-align: right;
            font-size: 11px;
            text-decoration: underline;
            white-space: nowrap;
        }

        .colunas {
            width: 100%;
        }

        .colunas td {
            vertical-align: top;
            padding: 14px 8px;
        }

        /* Prolonga o rectângulo maior até junto do rodapé */
        tr.colunas > td {
            padding-bottom: 170px;
        }

        .col-caracteristicas {
            width: 30%;
            border-right: 1px solid #000;
        }

        .col-marca {
            width: 32%;
            border-right: 1px solid #000;
        }

        .col-proprietario {
            width: 38%;
        }

        .subtitulo {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            margin-top: 8px;
            margin-bottom: 8px;
        }

        .opcao {
            width: 100%;
            table-layout: fixed;
            font-size: 9.5px;
        }

        .opcao td {
            padding: 4px 0;
            overflow: hidden;
        }

        .opcao .label {
            width: 66%;
            white-space: nowrap;
        }

        .opcao .pontos {
            width: 20%;
            white-space: nowrap;
        }

        .opcao .caixa {
            width: 14%;
            text-align: right;
        }

        .checkbox {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #000;
            text-align: center;
            line-height: 9px;
            font-size: 8px;
            font-weight: bold;
        }

        .separador {
            border-top: 1px solid #000;
            margin: 16px 0;
        }

        .campo-linha {
            margin-top: 10px;
        }

        .campo-valor {
            font-weight: bold;
        }

        .declarante {
            margin-top: 26px;
        }

        .pontilhado {
            border-bottom: 1px dotted #000;
            display: block;
            min-height: 22px;
            margin-top: 14px;
        }

        table.imposto {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 9px;
        }

        table.imposto th, table.imposto td {
            border: 1px solid #000;
            padding: 2px 4px;
            text-align: center;
        }

        table.imposto td.taxa {
            padding: 2px 3px;
        }

        table.imposto table.taxa-detalhe {
            width: 100%;
            border-collapse: collapse;
        }

        table.imposto table.taxa-detalhe td {
            border: none;
            padding: 1px 0;
            text-align: left;
            white-space: nowrap;
        }

        table.imposto table.taxa-detalhe td.valor {
            text-align: right;
            padding-left: 4px;
        }

        table.imposto table.taxa-detalhe tr.total td {
            border-top: 1px solid #000;
            font-weight: bold;
            padding-top: 2px;
        }

        .assinatura {
            margin-top: 28px;
        }

        /* Rodapé igual aos recibos de IUP (duc.footer) */
        footer, footer table, footer th, footer td {
            font-family: 'DejaVu Sans', sans-serif;
        }
    </style>
</head>
<body>

@include('components.watermark', ['estado' => $dados->estado ?? 'REQ_PAG'])

<table class="top-bar" cellspacing="0" cellpadding="0">
    <tr>
        <td style="width:28%;"></td>
        <td class="republica" style="width:40%;">República de Cabo Verde</td>
        <td class="modelo" style="width:32%;">MOD.5(art. 7º,nº5 do regulamento)</td>
    </tr>
</table>

<div class="cabecalho">
    <img src="{{ public_path('images/logo_CMPRAIA.png') }}" alt="Logo">
    <div class="camara">Câmara Municipal da Praia</div>
</div>

<table class="quadro" cellspacing="0" cellpadding="0">
    <tr>
        <td class="quadro-titulo" colspan="3">
            <table width="100%">
                <tr>
                    <td style="width:100%; text-align:center;">
                        <div class="linha1">IMPOSTO MUNICIPAL SOBRE VEÍCULOS AUTOMÓVEIS</div>
                        <div class="linha2">DECLARAÇÃO PARA REGISTO DO DÍSTICO</div>
                    </td>
                    <td style="width:0;">
                        <div class="numero">1ª Via</div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr class="colunas">
        {{-- CARACTERÍSTICAS DO VEÍCULO --}}
        <td class="col-caracteristicas">
            <div class="subtitulo">Características do veículo</div>

            <div class="subtitulo" style="margin-top:10px;">ESPÉCIE</div>
            <table class="opcao">
                @foreach(['AUTOMOVEL' => 'Automóvel', 'MOTOCICLOS' => 'Motociclos'] as $chave => $rotulo)
                    <tr>
                        <td class="label">{{ $rotulo }}</td>
                        <td class="pontos">.....................</td>
                        <td class="caixa"><span class="checkbox">{{ ($dados->especie ?? null) === $chave ? 'X' : '' }}</span></td>
                    </tr>
                @endforeach
            </table>

            <div class="subtitulo" style="margin-top:10px;">CILINDRADA</div>
            <div style="text-align:center; font-size:8.5px; margin-top:-4px;">(centímetros cúbicos)</div>
            <table class="opcao" style="margin-top:4px;">
                @foreach([
                    '50-180' => 'De 50 até 180',
                    '180-350' => 'Mais de 180 até 350',
                    '350-750' => 'Mais de 350 até 750',
                    '750-1000' => 'Mais de 750 até 1000',
                    '1000-1300' => 'Mais de 1000 até 1300',
                    '1300-1750' => 'Mais de 1300 até 1750',
                    '1750-2600' => 'Mais de 1750 até 2600',
                    '2600-3500' => 'Mais de 2600 até 3500',
                    '3500+' => 'Mais de 3500',
                ] as $chave => $rotulo)
                    <tr>
                        <td class="label">{{ $rotulo }}</td>
                        <td class="pontos">.....</td>
                        <td class="caixa"><span class="checkbox">{{ ($dados->cilindrada ?? null) === $chave ? 'X' : '' }}</span></td>
                    </tr>
                @endforeach
            </table>

            <div class="separador"></div>

            <div class="campo-linha">
                <div>MATRÍCULA:</div>
                <div class="campo-valor" style="text-align:center; font-size:11px; margin-top:2px;">{{ $dados->matricula ?? '' }}</div>
            </div>

            <div class="separador"></div>

            <div class="campo-linha">Ano de matrícula...<span class="campo-valor">{{ $dados->anoMatricula ?? '' }}</span></div>
        </td>

        {{-- MARCA DO VEÍCULO --}}
        <td class="col-marca">
            <div class="subtitulo">Marca do Veículo</div>
            @php
                $marcasAutomovel = ['Austin','BMW','Citroen','Datsun','Fiat','Ford','Mercedes','Morris','Opel','Peugeot','Renault','Sinca','Toyota','Vauxball','Volkswagen'];
                $marcasMotociclos = ['BMW Heiuel MZ','BSA','OZ Jawa','Honda, Suzuky','Yamaha, Kawasaky'];
                $categoria = $dados->marcaCategoria ?? null;
                $marcaUp = mb_strtoupper(trim($dados->marca ?? ''));
                $listaCategoria = $categoria === 'MOTOCICLOS' ? $marcasMotociclos : $marcasAutomovel;
                $outraMarca = $marcaUp !== '' && !in_array($marcaUp, array_map('mb_strtoupper', $listaCategoria), true);
            @endphp

            <div class="subtitulo" style="margin-top:10px;">AUTOMÓVEL</div>
            <table class="opcao">
                @foreach($marcasAutomovel as $marcaOpcao)
                    <tr>
                        <td class="label">{{ $marcaOpcao }}</td>
                        <td class="pontos">.....................</td>
                        <td class="caixa"><span class="checkbox">{{ $categoria === 'AUTOMOVEL' && $marcaUp === mb_strtoupper($marcaOpcao) ? 'X' : '' }}</span></td>
                    </tr>
                @endforeach
                <tr>
                    <td class="label">{{ $categoria === 'AUTOMOVEL' && $outraMarca ? $dados->marca : '' }}&nbsp;</td>
                    <td class="pontos">.....................</td>
                    <td class="caixa"><span class="checkbox">{{ $categoria === 'AUTOMOVEL' && $outraMarca ? 'X' : '' }}</span></td>
                </tr>
            </table>

            <div class="subtitulo" style="margin-top:12px;">MOTOCICLOS</div>
            <table class="opcao">
                @foreach($marcasMotociclos as $marcaOpcao)
                    <tr>
                        <td class="label">{{ $marcaOpcao }}</td>
                        <td class="pontos">.....................</td>
                        <td class="caixa"><span class="checkbox">{{ $categoria === 'MOTOCICLOS' && $marcaUp === mb_strtoupper($marcaOpcao) ? 'X' : '' }}</span></td>
                    </tr>
                @endforeach
                <tr>
                    <td class="label">{{ $categoria === 'MOTOCICLOS' && $outraMarca ? $dados->marca : '' }}&nbsp;</td>
                    <td class="pontos">.....................</td>
                    <td class="caixa"><span class="checkbox">{{ $categoria === 'MOTOCICLOS' && $outraMarca ? 'X' : '' }}</span></td>
                </tr>
            </table>
        </td>

        {{-- PROPRIETÁRIO DO VEÍCULO --}}
        <td class="col-proprietario">
            <div class="subtitulo">PROPRIETÁRIO DO VEÍCULO</div>

            <div class="campo-linha">
                Nome: <span class="campo-valor" style="text-decoration:underline;">{{ $dados->proprietarioNome ?? '' }}</span>
            </div>

            <div class="campo-linha" style="margin-top:10px;">
                Residência ou Sede
                <span class="pontilhado">{{ $dados->proprietarioResidencia ?? '' }}</span>
            </div>

            <div class="declarante">
                O declarante,
                <span class="pontilhado"></span>
            </div>

            <div class="separador"></div>

            <div class="subtitulo">ELEMENTOS SOBRE O IMPOSTO</div>

            <table class="imposto">
                <tr>
                    <th rowspan="2" style="width:16%;">Ano</th>
                    <th colspan="2">Dístico</th>
                    <th rowspan="2">Taxa</th>
                </tr>
                <tr>
                    <th style="width:14%;">Série</th>
                    <th style="width:16%;">Número</th>
                </tr>
                <tr>
                    <td style="vertical-align:middle;">{{ $dados->ano ?? '' }}</td>
                    <td style="vertical-align:middle;">{{ $dados->disticoSerie ?? '' }}</td>
                    <td style="vertical-align:middle;">{{ $dados->disticoNumero ?? '' }}</td>
                    <td class="taxa">
                        <table class="taxa-detalhe">
                            <tr>
                                <td>Valor:</td>
                                <td class="valor">{{ \App\Http\Utils::formatarComSeparador($dados->taxaValor ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Impresso:</td>
                                <td class="valor">{{ \App\Http\Utils::formatarComSeparador($dados->taxaImpresso ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Juros:</td>
                                <td class="valor">{{ \App\Http\Utils::formatarComSeparador($dados->taxaJuros ?? 0) }}</td>
                            </tr>
                            <tr class="total">
                                <td>Total:</td>
                                <td class="valor">{{ \App\Http\Utils::formatarComSeparador($dados->taxaTotal ?? 0) }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <div class="campo-linha" style="text-align:center; margin-top:10px;">
                Registo<br>
                Nº <span class="campo-valor">{{ $dados->registoNumero ?? '' }}</span>
            </div>

            <div class="campo-linha" style="text-align:center; margin-top:10px;">Câmara Municipal da Praia</div>

            <div class="campo-linha" style="text-align:center; margin-top:6px;">
                <span class="campo-valor" style="text-decoration:underline;">{{ $dados->dataRegisto ?? '' }}</span>
            </div>

            <div class="assinatura" style="text-align:center;">
                O Tesoureiro
                <span class="pontilhado"></span>
            </div>
        </td>
    </tr>
</table>

<footer>
    @include('duc.footer', [
        'dados' => (object) [
            'data_emissao'   => $dados->dataEmissao,
            'emitido_por'    => $dados->emitidoPor,
            'data_pagamento' => $dados->dataPagamento,
            'cobrado_por'    => $dados->cobradoPor,
            'meioPagamento'  => $dados->meioPagamento,
            'duc'            => $dados->referencia,
            'total_pago'     => $dados->taxaTotal,
            'codigoBarra'    => $dados->codigoBarra,
        ],
    ])
</footer>

</body>
</html>
