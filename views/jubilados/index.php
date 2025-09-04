<?php

use app\models\Jubilados;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\JubiladosSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'JUBILADOS ACTIVOS';

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jubilados-index">

  
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('AGREGAR NUEVO', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'ficha',
            'nombre',
            'apaterno',
            'amaterno',
            'curp',
            //'rfc',
            //'no_de_socio',
            //'telefono',
            //'direccion',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Jubilados $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'ficha' => $model->ficha]);
                 }
            ],
        ],
    ]); ?>


</div>
