<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Prestamos $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Prestamos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="prestamos-view">
<div class="jumbotron text-center bg-transparent mt-10 mb-10">
_____________________________________________________________________________________________________________________________________________________________________________________________________
    
        <h1 class="display-4">Caja De Ahorros De La Asociación Del Depto. De Trabajadores Petroleros Jubilados De La Sección No. 13 Del S.T.P.R.M., A.C.</h1>
_____________________________________________________________________________________________________________________________________________________________________________________________________ 
    

        <p class="lead"></p>
  
    </div>
    <h1><?= Html::encode($this->title) ?></h1>

     <p>
        <?= Html::a('Actualizar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Borrar', ['delete', 'id' => $model->id], [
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
            'fecha',
            'cantidad_solicitada',
            'plazo_a_pagar',
            'catorcenas',
            'descuento_por_catorcenas',
            'adeudo_anterior',
            'telefono',
            'banco',
            'prestamo',
            'recuperacion',
            'saldo',
        ],
    ]) ?>

</div>
