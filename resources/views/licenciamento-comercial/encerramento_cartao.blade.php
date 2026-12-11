@extends('licenciamento-comercial.layout')

{{--
    LICO_ECVA - Declaração negativa (não existe Alvará/licença comercial)
      juridica = SIM -> declaração para a entidade judicial (destinatário, N. Ref., Assunto, ofício)
      senão          -> modelo Certidão
--}}
@php
    // ---- Parâmetros de formatação ----
    $fonte        = 'times'; // Times New Roman
    $tamanhoFonte = '1.2rem'; // 20px
    $alturaLinha  = 1.4;       // espaço entre as linhas de um parágrafo
    $corTexto     = '#333333';
    view()->share(compact('fonte', 'tamanhoFonte')); // o <x-linha-preenchida> mede com a mesma fonte

    /** @var \App\Models\CertidaoLicenciamentoDto $dados */
    $dataEmissao = \App\Models\CertidaoLicenciamentoDto::dataEmissaoExtenso();
    $juridica    = $dados->isJuridica();
@endphp

@section('title', ($juridica ? 'Declaração Nº ' : 'Certidão Nº ') . $dados->nrCertidao)

@section('content')
    @if($juridica)
        <style>
            .destinatario {
                text-align: right;
                font-weight: bold;
                font-size: 16px;
                line-height: 1.25;
                margin: 0 0 40px 0;
            }
            .destinatario .entidade { text-decoration: underline; }

            table.ref-data {
                width: 100%;
                border-collapse: collapse;
                margin: 0 0 30px 0;
            }
            table.ref-data td { padding: 0; vertical-align: top; }
            table.ref-data td.data { text-align: right; }
        </style>

        {{-- Destinatário --}}
        <div class="destinatario">
            <div class="entidade">DIRECÇÃO CENTRAL DE INVESTIGAÇÃO CRIMINAL</div>
            <div>Secção Central de Investigação do Tráfico</div>
            <div>de Estupefacientes e Criminalidade</div>
            <div>Organizada</div>
        </div>

        <table class="ref-data">
            <tr>
                <td>N. Ref. {{ trim(explode('/', (string) $dados->nrCertidao)[0]) }}/CMP/DAF/LC/{{ now()->year }}</td>
                <td class="data">Praia, {{ $dataEmissao }}</td>
            </tr>
        </table>

        <p style="margin-bottom: 30px;">ASSUNTO: Informação</p>

        <p>
            Em resposta a vossa nota referente ao ofício nº <strong>{{ $dados->referenteAoOficio }}</strong>,
            informamos que ao consultar o cadastro comercial existente neste serviço,
            em nome do Sr. {!! $dados->titularesNomesTexto() !!}, não se encontra registado nenhum
            Alvará/licença comercial, licenciado em nome da mesma.@preencher
        </p>

        <p>
            Por ser verdade, mandei passar a presente declaração, que dato e assino e faço autenticar
            com carimbo a óleo em uso neste serviço.
        </p>

        <div class="espaco"></div>

        <x-linha-preenchida :fonte="$fonte">Válida para fins {{ $dados->finsTexto() ?: 'JUDICIAIS' }}.</x-linha-preenchida>
    @else
        <div class="titulo-documento">CERTIDÃO Nº {{ $dados->nrCertidao }}</div>

        <p>
            @iguais Certifico, de harmonia com o requerimento de {!! $dados->titularesTexto() !!},
            e em cumprimento do despacho no mesmo exarado que, compulsando o cadastro comercial existente
            neste serviço,  <span  class="italico">não se encontra registado nenhum Alvará/licença comercial</span>,
            <span style="font-style: normal;" >licenciado em nome da mesma.</span>@preencher
        </p>

        <p>
            Por ser verdade, mandei passar a presente certidão, que dato e assino e faço autenticar com
            carimbo a óleo em uso neste serviço. @preencher
        </p>

        <div class="espaco"></div>

        @if($dados->finsTexto())
            <p class="italico negrito">Válido para {{ $dados->finsTexto() }}@preencher</p>
        @endif

        @if($dados->validadeTexto())
            <p class="italico negrito">Valida por um período de {{ $dados->validadeTexto() }} meses.@preencher</p>
        @endif

        <div class="espaco"></div>

        <p class="italico">Praia, <span class="data-emissao">{{ $dataEmissao }}.</span></p>
    @endif
@endsection
