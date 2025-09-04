<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Jubilados $model */

$this->title = 'Agregar Datos Personales Del Jubilado';
$this->params['breadcrumbs'][] = ['label' => 'Jubilados', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jubilados-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
