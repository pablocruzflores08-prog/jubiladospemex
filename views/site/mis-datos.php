<?php
use yii\helpers\Html;

$this->title = 'Mis Datos';
?>

<h1><?= Html::encode($this->title) ?></h1>

<table class="table table-bordered">
    <tr><th>Ficha</th><td><?= Html::encode($jubilado->ficha) ?></td></tr>
    <tr><th>Nombre</th><td><?= Html::encode($jubilado->nombre . ' ' . $jubilado->apaterno . ' ' . $jubilado->amaterno) ?></td></tr>
    <tr><th>CURP</th><td><?= Html::encode($jubilado->curp) ?></td></tr>
    <tr><th>RFC</th><td><?= Html::encode($jubilado->rfc) ?></td></tr>
    <tr><th>No. de Socio</th><td><?= Html::encode($jubilado->no_de_socio) ?></td></tr>
    <tr><th>Teléfono</th><td><?= Html::encode($jubilado->telefono) ?></td></tr>
    <tr><th>Dirección</th><td><?= Html::encode($jubilado->direccion) ?></td></tr>
</table>

<p><?= Html::a('Cerrar sesión', ['site/logout'], ['class' => 'btn btn-danger']) ?></p>
