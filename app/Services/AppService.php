<?php

namespace App\Services;

use App\Exceptions\DocumentoNaoEncontradoException;
use App\Models\AssinaturaDto;
use App\Models\CertidaoLicenciamentoDto;
use App\Models\CertidaoMatricialDto;
use App\Models\CompraVenda;
use App\Models\DacaoCumprimentoDto;
use App\Models\DeclaracaoPrediosRegistadosDto;
use App\Models\DoacaoDto;
use App\Models\ExpedienteEncaminhadoDto;
use App\Models\GuiaEntregaDto;
use App\Models\ImpostoCirculacaoDto;
use App\Models\ListaPedidoItemDto;
use App\Models\PartilhaDto;
use App\Models\PermutaDto;
use App\Models\SucessorioDto;
use App\Models\RemForoDto;
use App\Models\TerrenoDto;
use App\Services\Traits\GatewayClientTrait;
use Exception;
use Illuminate\Support\Facades\Log;


class AppService extends BaseApiService
{

     use GatewayClientTrait;

    private function getDto(string $endpoint, string $dtoClass , array $params = [], array $headers = []): object
    {
        $response = $this->get($endpoint,  $params, $headers);



        if ($response->status() === 404) {
            Log::warning('getDto: API devolveu 404', [
                'endpoint' => $endpoint,
                'body' => $response->body(),
            ]);

            throw new DocumentoNaoEncontradoException('Documento não encontrado.');
        }

        if ($response->failed()) {
            $erroApi = $response->json('message') ?? $response->json('error') ?? $response->body();

            throw new Exception($erroApi ?: 'Erro ao consumir API.');
        }

        $dadosApi = $response->json();

        if (!isset($dadosApi['data'])) {
            Log::warning('getDto: resposta sem chave "data"', [
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new DocumentoNaoEncontradoException('Documento não encontrado.');
        }

        return new $dtoClass($dadosApi['data']);
    }

    private function getDtoList(string $endpoint, string $dtoClass, array $params = [], array $headers = []): array
    {
        $response = $this->get($endpoint, $params, $headers);

        if ($response->failed()) {
            $erroApi = $response->json('message') ?? $response->json('error') ?? $response->body();

            throw new Exception($erroApi ?: 'Erro ao consumir API.');
        }

        $dadosApi = $response->json();

        return array_map(
            fn (array $item) => new $dtoClass($item),
            $dadosApi['data'] ?? []
        );
    }

    public function getDadosCertidaoMatricial(int $id): CertidaoMatricialDto
    {
        return $this->getDto(
            "reports/certidao_matricial/{$id}",
            CertidaoMatricialDto::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getCompraVenda(int $id): CompraVenda
    {
        return $this->getDto(
            "reports/compra-venda/{$id}",
            CompraVenda::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getDacaoCumprimento(int $id): DacaoCumprimentoDto
    {
        return $this->getDto(
            "reports/dacao-cumprimento/{$id}",
            DacaoCumprimentoDto::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getDoacao(int $id): DoacaoDto
    {
        return $this->getDto(
            "reports/iup-doacao/{$id}",
            DoacaoDto::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getSucessorio(int $id): SucessorioDto
    {
        return $this->getDto(
            "reports/iup-sucessorio/{$id}",
            SucessorioDto::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getPartilha(int $id): PartilhaDto
    {
        return $this->getDto(
            "reports/iup-partilha/{$id}",
            PartilhaDto::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getRemForo(int $id): RemForoDto
    {
        return $this->getDto(
            "reports/iup-remicao-foro/{$id}",
            RemForoDto::class,
            [],
            $this->reportHeaders()
        );
    }

    /**
     * A API devolve uma lista (CMP_V_RECIBO_PERMUTA) com um registo por lado da permuta.
     */
    public function getPermuta(int $duc): PermutaDto
    {
        $response = $this->get("reports/iup-permuta/{$duc}", [], $this->reportHeaders());

        if ($response->status() === 404) {
            throw new DocumentoNaoEncontradoException('Documento não encontrado.');
        }

        if ($response->failed()) {
            $erroApi = $response->json('message') ?? $response->json('error') ?? $response->body();

            throw new Exception($erroApi ?: 'Erro ao consumir API.');
        }

        $itens = $response->json('data') ?? [];

        if (empty($itens)) {
            Log::warning('getPermuta: lista vazia', ['duc' => $duc, 'body' => $response->body()]);

            throw new DocumentoNaoEncontradoException('Documento não encontrado.');
        }

        return PermutaDto::fromRecibos($itens, $duc);
    }

    public function getTerreno(int $id): TerrenoDto
    {
        return $this->getDto(
            "reports/iup-terreno/{$id}",
            TerrenoDto::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getImpostoCirculacao(int $duc): ImpostoCirculacaoDto
    {
        return $this->getDto(
            "reports/ica-automovel/{$duc}",
            ImpostoCirculacaoDto::class,
            [],
            $this->reportHeaders()
        );
    }

    public function getDocumentData(int $id){

        $response = $this->get("/documento/{$id}");

        if ($response->failed()) {
            throw new \Exception('Erro ao obter documento.');
        }

        return $response->json();
    }

    /**
     * Busca um documento (PDF, imagem, etc.) pelo ID e devolve o conteúdo binário já descodificado.
     */
    public function getDocumentBinary(int $id): array
    {
        $dadosApi = $this->getDocumentData($id);

        $base64 = $dadosApi['data']['blobContent'] ?? null;
        $mimeType = $dadosApi['data']['mimeType'] ?? null;

        if (!$base64) {
            throw new Exception("Documento {$id} não encontrado ou sem conteúdo.");
        }

        $content = base64_decode($base64, true);

        if ($content === false) {
            throw new Exception("Erro ao descodificar o documento {$id}.");
        }

        return ['content' => $content, 'mimeType' => $mimeType];
    }

    /**
     * Envia o conteúdo binário de um documento (ex: PDF assinado) para a API de documentos.
     */
    public function uploadDocument(string $contents, string $filename, string $mimeType = 'application/pdf'): array
    {
        $response = $this->postFile('/documento', 'file', $contents, $filename, $mimeType);

        if ($response->failed()) {
            \Illuminate\Support\Facades\Log::error('Erro ao enviar documento assinado', [
                'filename' => $filename,
                'tamanho_bytes' => strlen($contents),
                'status_http' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new Exception(
                "Erro ao enviar documento assinado (HTTP {$response->status()}, "
                . round(strlen($contents) / 1024) . " KB): " . mb_substr($response->body(), 0, 500)
            );
        }

        return $response->json();
    }


    public function getAtestado(string $userName, string $email, string $idProcesso): AssinaturaDto
    {
        return $this->getDto(
            '/assinatura',
            AssinaturaDto::class,
            [
                'userName'   => $userName,
                'email'      => $email,
                'idProcesso' => $idProcesso,
            ]
        );
    }

    public function getDeclaracaoPrediosRegistados(int $id): DeclaracaoPrediosRegistadosDto
    {
        return $this->getDto(
            "reports/declaracao-predios-registados/{$id}",
            DeclaracaoPrediosRegistadosDto::class,
            [],
            $this->reportHeaders()
        );
    }

    /**
     * GET {URL_API}/certidao-licenciamento?certidaoId={id}
     */
    public function getCertidaoLicenciamento(int $certidaoId): CertidaoLicenciamentoDto
    {
        return $this->getDto(
            'certidao-licenciamento',
            CertidaoLicenciamentoDto::class,
            ['certidaoId' => $certidaoId]
        );
    }

    /**
     * A API devolve um objeto (ListaPedidoReportDTO) com o utilizador e a lista de pedidos.
     *
     * @return array{nmUtilizador: ?string, dtActual: ?string, pedidos: ListaPedidoItemDto[]}
     */
    public function getListaPedido(array $params = []): array
    {
        $response = $this->get('reports/lista-pedido', $params, $this->reportHeaders());

        if ($response->failed()) {
            $erroApi = $response->json('message') ?? $response->json('error') ?? $response->body();

            throw new Exception($erroApi ?: 'Erro ao consumir API.');
        }

        if ($response->json('status') === false) {
            throw new Exception($response->json('msg') ?: 'Erro ao consumir API.');
        }

        $dados = $response->json('data') ?? [];

        return [
            'nmUtilizador' => $dados['nmUtilizador'] ?? null,
            'dtActual' => $dados['dtActual'] ?? null,
            'pedidos' => array_map(
                fn (array $item) => new ListaPedidoItemDto($item),
                $dados['pedidos'] ?? []
            ),
        ];
    }

    /**
     * GET {URL_API}/impressao?impressaoId={id}
     */
    public function getGuiaEntrega(int $impressaoId): GuiaEntregaDto
    {
        $response = $this->get('impressao', ['impressaoId' => $impressaoId]);

        if ($response->status() === 404) {
            throw new DocumentoNaoEncontradoException('Documento não encontrado.');
        }

        if ($response->failed()) {
            $erroApi = $response->json('msg') ?? $response->json('message') ?? $response->json('error') ?? $response->body();

            throw new Exception($erroApi ?: 'Erro ao consumir API.');
        }

        if ($response->json('status') === false) {
            throw new Exception($response->json('msg') ?: 'Erro ao consumir API.');
        }

        $dados = $response->json('data');

        if (empty($dados)) {
            Log::warning('getGuiaEntrega: resposta sem dados', ['impressaoId' => $impressaoId, 'body' => $response->body()]);

            throw new DocumentoNaoEncontradoException('Documento não encontrado.');
        }

        return new GuiaEntregaDto($dados);
    }

    /**
     * @return ExpedienteEncaminhadoDto[]
     */
    public function getExpedientesEncaminhadosPorInterveniente(array $params = []): array
    {
        return $this->getDtoList(
            'fase-actual-pedido',
            ExpedienteEncaminhadoDto::class,
            $params,
            $this->reportHeaders()
        );
    }

}