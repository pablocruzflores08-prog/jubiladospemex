<?php

use app\models\Retiros;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RetirosSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Retiros De Caja De Ahorro';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="retiros-index">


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

            'id',
            'ficha',
            'nombre',
            'apaterno',
            'amaterno',
            //'saldo_anterior',
            //'solicita',
            //'saldo_actual',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Retiros $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
