<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Retiros $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="retiros-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'ficha')->textInput() ?>

    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'apaterno')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'amaterno')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'saldo_anterior')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'solicita')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'saldo_actual')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('GUARDAR', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
