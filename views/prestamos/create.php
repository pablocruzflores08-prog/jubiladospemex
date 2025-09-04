<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Prestamos $model */

$this->title = 'Crear Prestamos';
$this->params['breadcrumbs'][] = ['label' => 'Prestamos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="prestamos-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
