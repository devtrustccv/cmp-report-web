<?php

namespace App\Http\Controllers;

use App\Exceptions\DocumentoNaoEncontradoException;
use App\Http\Helpers\BasicMethods;
use App\Http\Helpers\QrCodeHelper;
use App\Services\AppService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GuiaEntregaController extends Controller
{
    private AppService $appService;

    public function __construct(AppService $appService)
    {
        $this->appService = $appService;
    }

    /**
     * GET reports/guia-entrega?idImpressao=123&userName=joao.silva
     * Guia de Entrega do Cartão.
     *
     *   idImpressao -> id da impressão do cartão (obrigatório)
     *   userName    -> utilizador que imprime (aparece no rodapé "Util.:")
     */
    public function gerar(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'idImpressao' => ['required', 'integer', 'min:1'],
            'userName'    => ['nullable', 'string', 'max:255'],
        ]);

        // link de PDF: mostra o erro em vez de redirecionar (comportamento do $request->validate())
        if ($validator->fails()) {
            return response()->view('errors.500', [
                'message' => $validator->errors()->first()
            ], 400);
        }

        $params = $validator->validated();

        $idImpressao = (int) $params['idImpressao'];
        $userName    = $params['userName'] ?? '';

        try {

            $qrcode_base64 = QrCodeHelper::generateReportQrCode(
                'reports/guia-entrega',
                $idImpressao,
                true
            );

            $dados = $this->appService->getGuiaEntrega($idImpressao);

            return BasicMethods::generateReport(
                'guia-entrega.guia_entrega_cartao',
                [
                    'dados' => $dados,
                    'dataAtual' => now()->format('d/m/Y'),
                    'dataImpressao' => now()->format('d-m-Y H:i'),
                    'userName' => $userName,
                    'qrcode_base64' => $qrcode_base64,
                    'isVerificacao' => 3,
                ],
                'guia_entrega_cartao_' . $idImpressao . '.pdf',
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
