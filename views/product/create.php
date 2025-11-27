<?php

/** @var yii\web\View $this */
/** @var app\models\Product $model */

use yii\helpers\Html;        // Helper para gerar HTML.
use yii\widgets\ActiveForm;  // Widget de formulário ativo.

$this->title = 'Criar Produto';
// Define a "breadcrumb" simples, opcional.
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="product-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        Preencha o formulário abaixo para cadastrar um novo produto.
    </p>

    <?php
    // Exibe mensagens flash de sucesso, se existirem.
    // Yii::$app->session->getFlash('success') retorna a mensagem ou null.
    if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success">
            <?= Html::encode(Yii::$app->session->getFlash('success')) ?>
        </div>
    <?php endif; ?>

    <?php
    // Inicia o formulário ativo associado ao modelo Product.
    // $form será um objeto yii\widgets\ActiveForm.
    // Conteúdo de retorno: instância de ActiveForm.
    $form = ActiveForm::begin();
    ?>

    <!-- Campo: Product name (input text) -->
    <?= $form->field($model, 'name')->textInput([
        'maxlength' => true,           // Define o atributo maxlength baseado na regra.
        'placeholder' => 'ex.: Vestido de Verão', // Placeholder amigável.
    ]) ?>

    <!-- Campo: Product type (dropdown) -->
    <?= $form->field($model, 'type_id')->dropDownList(
        // Lista de tipos obtida do método estático Product::getTypeOptions().
        // Conteúdo de retorno: array [1 => 'Dress', 2 => 'Skirt', ...].
        \app\models\Product::getTypeOptions(),
        [
            'prompt' => 'Selecione o tipo de produto', // Primeiro item vazio no dropdown.
        ]
    ) ?>

    <!-- Campo: Price (input text) -->
    <?= $form->field($model, 'price')->textInput([
        'placeholder' => 'ex.: 99,90', // Exemplo de preço.
    ]) ?>

    <!-- Campo opcional: Description (textarea) -->
    <?= $form->field($model, 'description')->textarea([
        'rows' => 4,
        'placeholder' => 'Descrição opcional do produto...',
    ]) ?>

    <div class="form-group">
        <!-- Botão de submissão do formulário.
             Html::submitButton retorna a string HTML do botão. -->
        <?= Html::submitButton(
            'Salvar',
            ['class' => 'btn btn-success']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
