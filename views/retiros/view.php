<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Retiros $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Retiros', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="retiros-view">
<div class="jumbotron text-center bg-transparent mt-10 mb-10">
_____________________________________________________________________________________________________________________________________________________________________________________________________
    
        <h1 class="display-4">Caja De Ahorros De La Asociación Del Depto. De Trabajadores Petroleros Jubilados De La Sección No. 13 Del S.T.P.R.M., A.C.</h1>
_____________________________________________________________________________________________________________________________________________________________________________________________________ 
    

        <p class="lead"></p>
  
    </div>
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Actualizar', ['actualizar', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Eliminar', ['eliminar', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ficha',
            'nombre',
            'apaterno',
            'amaterno',
            'saldo_anterior',
            'solicita',
            'saldo_actual',
        ],
    ]) ?>

</div>
