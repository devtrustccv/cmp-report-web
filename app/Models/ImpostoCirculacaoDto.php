<?php

namespace App\Models;

/**
 * Recibo do Imposto de Circulação Automóvel (ICA).
 * Construído a partir da resposta de GET reports/ica-automovel/{duc}.
 */
class ImpostoCirculacaoDto
{
    public ?int $duc = null;
    public ?string $numero = null;
    public ?string $estado = null;

    // Características do veículo
    public ?string $especie = null;        // AUTOMOVEL | MOTOCICLOS
    public ?string $cilindrada = null;     // chave de uma das faixas fixas (ver view)
    public ?string $matricula = null;
    public ?string $anoMatricula = null;

    // Marca do veículo
    public ?string $marcaCategoria = null; // AUTOMOVEL | MOTOCICLOS
    public ?string $marca = null;

    // Proprietário do veículo
    public ?string $proprietarioNome = null;
    public ?string $proprietarioResidencia = null;

    // Elementos sobre o imposto
    public ?string $ano = null;
    public ?string $disticoSerie = null;
    public ?string $disticoNumero = null;
    public float $taxaValor = 0;
    public float $taxaImpresso = 0;
    public float $taxaJuros = 0;
    public float $taxaTotal = 0;

    public ?string $registoNumero = null;
    public ?string $dataRegisto = null;

    // Rodapé (igual aos recibos de IUP)
    public ?string $dataEmissao = null;
    public ?string $emitidoPor = null;
    public ?string $dataPagamento = null;
    public ?string $cobradoPor = null;
    public ?string $meioPagamento = null;

    // Dados de pagamento / validação
    public ?string $referencia = null;
    public ?string $entidade = '112';
    public ?string $codigoBarra = null;

    /** Faixas de cilindrada usadas na view: chave => [mínimo exclusivo, máximo inclusivo] */
    public const FAIXAS_CILINDRADA = [
        '50-180'    => [49, 180],
        '180-350'   => [180, 350],
        '350-750'   => [350, 750],
        '750-1000'  => [750, 1000],
        '1000-1300' => [1000, 1300],
        '1300-1750' => [1300, 1750],
        '1750-2600' => [1750, 2600],
        '2600-3500' => [2600, 3500],
        '3500+'     => [3500, PHP_INT_MAX],
    ];

    public function __construct(array $data = [])
    {
        $this->duc = isset($data['duc']) ? (int) $data['duc'] : null;
        $this->numero = isset($data['duc']) ? (string) $data['duc'] : null;
        $this->estado = $data['estado'] ?? null;

        $this->especie = self::normalizarEspecie($data['especie'] ?? null);
        $this->cilindrada = self::faixaCilindrada($data['cilindrada'] ?? null);
        $this->matricula = $data['matricula'] ?? null;
        $this->anoMatricula = isset($data['ano']) ? (string) $data['ano'] : null;

        $this->marcaCategoria = $this->especie;
        $this->marca = $data['marca'] ?? null;

        $this->proprietarioNome = self::nomesUnicos($data['nome'] ?? null);
        $this->proprietarioResidencia = $data['residencia'] ?? null;

        // Ano do imposto: ano do pagamento (ou da emissão, se ainda não pago)
        $this->ano = self::extrairAno($data['data_pagamento'] ?? $data['data_emissao'] ?? null);
        // Dístico: a API devolve "serie" (Série) e "escalao" (Número)
        $serie = $data['serie'] ?? $data['disticoSerie'] ?? null;
        $numero = $data['escalao'] ?? $data['disticoNumero'] ?? null;
        $this->disticoSerie = $serie !== null ? (string) $serie : null;
        $this->disticoNumero = $numero !== null ? (string) $numero : null;
        $this->taxaValor = (float) ($data['valor'] ?? 0);
        $this->taxaImpresso = (float) ($data['impresso'] ?? 0);
        $this->taxaJuros = (float) ($data['juros'] ?? 0);
        $this->taxaTotal = (float) ($data['total_pago'] ?? 0);

        $this->registoNumero = $this->numero;
        $this->dataRegisto = self::soData($data['data_pagamento'] ?? null);

        $this->dataEmissao = $data['data_emissao'] ?? null;
        $this->emitidoPor = $data['emitido_por'] ?? null;
        $this->dataPagamento = $data['data_pagamento'] ?? null;
        $this->cobradoPor = $data['cobrado_por'] ?? null;
        $this->meioPagamento = $data['meioPagamento'] ?? null;

        $this->referencia = $this->numero;
        $this->codigoBarra = $data['codigoBarra'] ?? null;
    }

    /** "AUTOMÓVEL" / "Automovel" => AUTOMOVEL; "MOTOCICLO(S)" => MOTOCICLOS */
    private static function normalizarEspecie(?string $especie): ?string
    {
        if ($especie === null || trim($especie) === '') {
            return null;
        }

        $valor = strtoupper(strtr(trim($especie), ['Ó' => 'O', 'ó' => 'O']));

        return str_starts_with($valor, 'MOTO') ? 'MOTOCICLOS' : (str_starts_with($valor, 'AUTO') ? 'AUTOMOVEL' : $valor);
    }

    /** 1975 => "1750-2600" */
    private static function faixaCilindrada(mixed $cilindrada): ?string
    {
        if (!is_numeric($cilindrada)) {
            return null;
        }

        $cc = (float) $cilindrada;

        foreach (self::FAIXAS_CILINDRADA as $chave => [$min, $max]) {
            if ($cc > $min && $cc <= $max) {
                return $chave;
            }
        }

        return null;
    }

    /** "A; B; B; B" => "A; B" */
    private static function nomesUnicos(?string $nomes): ?string
    {
        if ($nomes === null) {
            return null;
        }

        $lista = array_filter(array_map('trim', explode(';', $nomes)), fn ($n) => $n !== '');

        return implode('; ', array_unique($lista));
    }

    /** "22/11/2006 00:00" => "2006" */
    private static function extrairAno(?string $data): ?string
    {
        return ($data && preg_match('/\b(\d{4})\b/', $data, $m)) ? $m[1] : null;
    }

    /** "22/11/2006 00:00" => "22/11/2006" */
    private static function soData(?string $data): ?string
    {
        return $data ? trim(explode(' ', trim($data))[0]) : null;
    }
}
