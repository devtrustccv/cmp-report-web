<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AtestadoController,
    DeclaracaoController,
    ExpedientesIntervenienteController,
    GuiaEntregaController,
    ImpostoCirculacaoController,
    DocumentController,
    CertidaoMatricialController,
    IupController,
    LicenciamentoComercialController,
    ValidadorController
};


/**
 * essas são reports para iup ou iti
 */
Route::prefix('/')->group(function () {

    Route::get('compra-venda/{token}', [IupController::class, 'compraVenda']);
    Route::get('dacao-cumprimento/{token}', [IupController::class, 'dacaoCumprimento']);
    Route::get('iupremforo/{token}', [IupController::class, 'remForo']);
    Route::get('iuppartilha/{token}', [IupController::class, 'partilha']);
    Route::get('iupdoacao/{token}', [IupController::class, 'doacao']);
    Route::get('iupterreno/{token}', [IupController::class, 'terreno']);
    Route::get('iupsucessorio/{token}', [IupController::class, 'sucessorio']);
    Route::get('iuppermuta/{token}', [IupController::class, 'permuta']);
    Route::get('document-link-public/{id}', [DocumentController::class, 'loadDocument']);
    Route::get('reports/certidao-matricial/{token}', [CertidaoMatricialController::class, 'gerarCertidaoMatricial']);
    Route::get('reports/declaracao/{tipo}/{token}', [DeclaracaoController::class, 'gerar']);
    Route::get('reports/licenciamento-comercial/{certidaoId}', [LicenciamentoComercialController::class, 'gerar'])->whereNumber('certidaoId');
    Route::get('reports/imposto-circulacao/{token}', [ImpostoCirculacaoController::class, 'gerar']);
    Route::get('reports/expedientes-interveniente/{token}', [ExpedientesIntervenienteController::class, 'gerar']);
    Route::get('reports/lista-pedido/{token}', [ExpedientesIntervenienteController::class, 'listaPedido']);
    Route::get('reports/guia-entrega', [GuiaEntregaController::class, 'gerar']);

});


Route::get('/', [ValidadorController::class, 'index'])->name('home');

Route::post('validar', [ValidadorController::class, 'validar'])->name('validar.submit');


Route::get('/atestado/{token}', [AtestadoController::class, 'gerarPdf'])
    ->name('atestado.gerarPdf');


