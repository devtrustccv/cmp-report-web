<?php

namespace App\Models;

/**
 * Dados da Guia de Entrega do Cartão.
 * API: GET {URL_API}/impressao?impressaoId={id}
 */
class GuiaEntregaDto
{
    public ?string $codigoCartao = null;      // ex.: "VA"
    public ?string $descricao = null;         // tipo de cartão, ex.: "Identificação de Vendedor Ambulante"
    public ?string $nomeTitular = null;
    public ?string $nrProcesso = null;
    public ?string $referenciaNegocio = null; // nº da licença
    public ?string $via = null;               // nº da via do cartão

    public function __construct(array $data = [])
    {
        $this->codigoCartao = $data['codigoCartao'] ?? null;
        $this->descricao = $data['descricao'] ?? null;
        $this->nomeTitular = $data['nomeTitular'] ?? null;
        $this->nrProcesso = $data['nrProcesso'] ?? null;
        $this->referenciaNegocio = $data['referenciaNegocio'] ?? null;
        $this->via = isset($data['via']) ? (string) $data['via'] : null;
    }
}
