<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

$this->title = 'Iniciar Sesión';
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
    body {
        background: linear-gradient(135deg, #fcfcfcff, #fcfcfcff);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .login-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.99);
        padding: 30px;
        width: 400px;
        text-align: center;
    }
    .login-card img {
        width: 80px;
        margin-bottom: 15px;
    }
    .login-card h2 {
        margin-bottom: 20px;
        color: #429757ff;
    }
    .btn-primary {
        background-color: #0c6359ff;
        border: none;
    }
    .btn-primary:hover {
        background-color: #004d40;
    }
</style>

<div class="login-card">
    <img src="images/stprm.png" alt="Logo PEMEX">
    <h2>Iniciar Sesión</h2>
    <p>Ingrese su número de ficha y sus iniciales para acceder</p>

    <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'username')->textInput(['placeholder' => 'Número de ficha'])->label(false) ?>
        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Iniciales'])->label(false) ?>

        <?= Html::submitButton('Ingresar', ['class' => 'btn btn-primary w-100']) ?>

    <?php ActiveForm::end(); ?>
</div>

