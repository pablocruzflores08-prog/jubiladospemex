<?php

use app\models\Prestamos;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PrestamosSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'PRESTAMOS';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="prestamos-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Crear Nuevo Prestamos', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'ficha',
            'nombre',
            'apaterno',
            'amaterno',
            //'fecha',
            //'cantidad_solicitada',
            //'plazo_a_pagar',
            //'catorcenas',
            //'descuento_por_catorcenas',
            //'adeudo_anterior',
            //'telefono',
            //'banco',
            //'prestamo',
            //'recuperacion',
            //'saldo',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Prestamos $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
