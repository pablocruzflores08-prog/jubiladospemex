<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\User;
use app\models\Jubilados;   // <-- Agrega esta línea
use app\models\Prestamos;   // <-- Y esta si usas Prestamos
use app\models\Retiros;     // <-- Y esta si usas Retiros

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'perfil'],
                'rules' => [
                    [
                        'actions' => ['logout', 'perfil'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(['perfil']);
        }

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    public function actionPerfil()
    {
      $usuario = Yii::$app->user->identity;

    $jubilado = Jubilados::find()
        ->where(['ficha' => $usuario->ficha])
        ->with(['prestamos', 'retiros'])
        ->one();

    return $this->render('perfil', [
        'jubilado' => $jubilado
    ]);
}
}
