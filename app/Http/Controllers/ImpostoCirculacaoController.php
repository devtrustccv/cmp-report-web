<?php

namespace App\Http\Controllers;

use App\Exceptions\DocumentoNaoEncontradoException;
use App\Http\Helpers\BasicMethods;
use App\Http\Helpers\QrCodeHelper;
use App\Services\AppService;
use App\Services\UrlCryptoService;
use Exception;

class ImpostoCirculacaoController extends Controller
{
    private UrlCryptoService $cryptoService;
    private AppService $appService;

    public function __construct(UrlCryptoService $cryptoService, AppService $appService)
    {
        $this->cryptoService = $cryptoService;
        $this->appService = $appService;
    }

    public function gerar(string $token)
    {
        try {

            $values = $this->cryptoService->decrypt($token);

            $id = (int) ($values['id'] ?? 0);

            $isVerificacao = (int) ($values['verificacao'] ?? 3);

            $dados = $this->appService->getImpostoCirculacao($id);

            $qrcode_base64 = QrCodeHelper::generateReportQrCode(
                'reports/imposto-circulacao',
                $id,
                true
            );

            return BasicMethods::generateReport(
                'imposto_circulacao.registo_distico',
                [
                    'dados' => $dados,
                    'qrcode_base64' => $qrcode_base64,
                    'isVerificacao' => $isVerificacao,
                ],
                'declaracao_imposto_circulacao.pdf',
                'portrait'
            );

        } catch (DocumentoNaoEncontradoException $e) {

            return response()->view('errors.documento-nao-encontrado', [], 404);

        } catch (Exception $e) {

            return response()->view('errors.500', [
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
