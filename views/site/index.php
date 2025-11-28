<?php
/** @var yii\web\View $this */

use yii\helpers\Html;

// Define o título da página no layout.
// Conteúdo de retorno: string 'Dashboard'.
$this->title = 'Dashboard';
?>

<div class="site-index">
    <div class="jumbotron">
        <!-- Título simples da página, sem conteúdo adicional.
             Não há retorno aqui; apenas saída de HTML para o navegador. -->
        <h1>Bem-vindo!</h1>

        <!-- Parágrafo explicando que esta é a tela vazia pós-login.
             Apenas gera HTML, sem retorno de valor. -->
        <p class="lead">
            Você está logado. Use o link abaixo para criar um produto.
        </p>

        <!-- Link para a rota 'product/create'. Quando clicado, o navegador
             fará uma requisição HTTP GET para /index.php?r=product/create
             (ou URL amigável equivalente).
             O conteúdo exibido aqui é um elemento <a> com o texto 'Create product'. -->
        <p>
            <?= Html::a(
                // Primeiro parâmetro: texto do link. Conteúdo de retorno: string 'Create product'.
                'Crie um produto',
                // Segundo parâmetro: rota. Conteúdo de retorno: array ['product/create'].
                ['product/create'],
                // Terceiro parâmetro: opções HTML. Conteúdo de retorno: array ['class' => 'btn btn-primary'].
                ['class' => 'btn btn-primary']
            ) ?>
            <?= Html::a(
                'Ver clientes e pessoas relacionadas', // Texto do botão para a lista de customers.
                ['customer/index'],                    // Rota para CustomerController::actionIndex().
                [
                    'class' => 'btn btn-primary',      // Classe CSS do botão (azul).
                    'style' => 'margin-left: 10px;',   // Espaço à esquerda, para não colar no outro botão.
                ]
            ) ?>
        </p>
    </div>
</div>
