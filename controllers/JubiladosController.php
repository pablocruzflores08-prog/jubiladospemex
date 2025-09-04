<?php

namespace app\controllers;

use app\models\Jubilados;
use app\models\JubiladosSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * JubiladosController implements the CRUD actions for Jubilados model.
 */
class JubiladosController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Jubilados models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new JubiladosSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Jubilados model.
     * @param int $ficha Ficha
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($ficha)
    {
        return $this->render('view', [
            'model' => $this->findModel($ficha),
        ]);
    }

    /**
     * Creates a new Jubilados model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Jubilados();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'ficha' => $model->ficha]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Jubilados model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $ficha Ficha
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($ficha)
    {
        $model = $this->findModel($ficha);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'ficha' => $model->ficha]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Jubilados model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $ficha Ficha
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($ficha)
    {
        $this->findModel($ficha)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Jubilados model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $ficha Ficha
     * @return Jubilados the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($ficha)
    {
        if (($model = Jubilados::findOne(['ficha' => $ficha])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
