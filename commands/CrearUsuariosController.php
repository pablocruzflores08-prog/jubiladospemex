<?php
namespace app\commands;

use yii\console\Controller;
use Yii;

class CrearUsuariosController extends Controller
{
    public function actionIndex()
    {
        $jubilados = Yii::$app->db->createCommand('SELECT ficha, nombre, apaterno, amaterno FROM jubilados')->queryAll();

        foreach ($jubilados as $j) {
            $initials = strtoupper(substr($j['nombre'], 0, 1) . substr($j['apaterno'], 0, 1) . substr($j['amaterno'], 0, 1));
            $hash = password_hash($initials, PASSWORD_DEFAULT);
            Yii::$app->db->createCommand()->insert('usuarios', [
                'ficha' => $j['ficha'],
                'password' => $hash
            ])->execute();
        }

        echo "Usuarios creados con éxito.\n";
    }
}
