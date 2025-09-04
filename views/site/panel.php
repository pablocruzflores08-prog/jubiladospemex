<?php
use yii\helpers\Html;

$this->title = 'Panel Principal';
?>

<h1>Bienvenido <?= Html::encode(Yii::$app->user->identity->usuario) ?></h1>

<ul>
    <li><?= Html::a('Jubilados', ['jubilados/index']) ?></li>
    <li><?= Html::a('Préstamos', ['prestamos/index']) ?></li>
    <li><?= Html::a('Caja de Ahorros', ['retiros/index']) ?></li>
</ul>

<p><?= Html::a('Cerrar sesión', ['site/logout'], ['class' => 'btn btn-danger']) ?></p>
