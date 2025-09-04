<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PrestamosSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="prestamos-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'ficha') ?>

    <?= $form->field($model, 'nombre') ?>

    <?= $form->field($model, 'apaterno') ?>

    <?= $form->field($model, 'amaterno') ?>

    <?php // echo $form->field($model, 'fecha') ?>

    <?php // echo $form->field($model, 'cantidad_solicitada') ?>

    <?php // echo $form->field($model, 'plazo_a_pagar') ?>

    <?php // echo $form->field($model, 'catorcenas') ?>

    <?php // echo $form->field($model, 'descuento_por_catorcenas') ?>

    <?php // echo $form->field($model, 'adeudo_anterior') ?>

    <?php // echo $form->field($model, 'telefono') ?>

    <?php // echo $form->field($model, 'banco') ?>

    <?php // echo $form->field($model, 'prestamo') ?>

    <?php // echo $form->field($model, 'recuperacion') ?>

    <?php // echo $form->field($model, 'saldo') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
