@extends('guia-entrega.layout')

{{-- Guia de Entrega do Cartão --}}
@php
    // ---- Parâmetros de formatação ----
    $fonte        = 'arial';
    $tamanhoFonte = '11pt';
    $alturaLinha  = 1.6;

    /** @var \App\Models\GuiaEntregaDto $dados */
    $referenciaNegocio = $dados->referenciaNegocio ?? '';
    $via               = $dados->via ?? '';
    $tipoCartao        = $dados->descricao ?? '';
    $titular           = $dados->nomeTitular ?? '';
    $dataAtual         = $dataAtual ?? now()->format('d/m/Y');
@endphp

@section('title', 'Guia de Entrega do Cartão - ' . $referenciaNegocio)

@section('licenca_via')
    {{ $referenciaNegocio }} / {{ $via }}ª
@endsection

@section('processo')
    {!! filled($dados->nrProcesso ?? null) ? e($dados->nrProcesso) : '&nbsp;' !!}
@endsection


@section('content')
    <p class="titulo-documento">Guia de Entrega do Cartão</p>
    <p class="subtitulo-documento">{{ $tipoCartao }}</p>

    <p class="texto">
        Serve este documento para comprovar que o (a) utente <span class="negrito">{{ $titular }}</span>,
        veio no dia <span class="negrito">{{ $dataAtual }}</span> levantar o seu cartão de
        <span class="negrito">{{ $tipoCartao }}</span> cujo número de licença:
        <span class="negrito">{{ $referenciaNegocio }}</span> na
        <span class="negrito">{{ $via }}</span>ª via.
    </p>

    <div class="assinatura">
        <div class="rotulo">Assinatura do Titular do Cartão</div>
        <div class="linha"></div>
    </div>
@endsection
