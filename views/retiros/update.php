<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Retiros $model */

$this->title = 'Acualizar Retiros: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Retiros', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="retiros-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
