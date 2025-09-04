<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Jubilados $model */

$this->title = $model->ficha;
$this->params['breadcrumbs'][] = ['label' => 'Prestamos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="jubilados-view">
<div class="jumbotron text-center bg-transparent mt-10 mb-10">
_____________________________________________________________________________________________________________________________________________________________________________________________________
    
        <h1 class="display-4">Trabajadores Petroleros Jubilados De La Sección No. 13 Del S.T.P.R.M., A.C.</h1>
_____________________________________________________________________________________________________________________________________________________________________________________________________ 
    

        <p class="lead"></p>
  
    </div>
    <h1><?= Html::encode($this->title) ?></h1>

     <p>
        <?= Html::a('Actualizar', ['update', 'ficha' => $model->ficha], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Borrar', ['delete', 'ficha' => $model->ficha], [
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
            'ficha',
            'nombre',
            'apaterno',
            'amaterno',
            'curp',
            'rfc',
            'no_de_socio',
            'telefono',
            'direccion',
        ],
    ]) ?>

</div>
