<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Jubilados $model */

$this->title = 'Actualizar Jubilado: ' . $model->ficha;
$this->params['breadcrumbs'][] = ['label' => 'Jubilados', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ficha, 'url' => ['view', 'ficha' => $model->ficha]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="jubilados-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
