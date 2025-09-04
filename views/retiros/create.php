<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Retiros $model */

$this->title = 'Agregar Datos De Retiros';
$this->params['breadcrumbs'][] = ['label' => 'Retiros', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="retiros-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
