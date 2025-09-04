<?php
namespace app\models;

use Yii;
use yii\web\IdentityInterface;

class Usuarios extends \yii\db\ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'usuarios';
    }

    public function getJubilado()
    {
        return $this->hasOne(Jubilados::class, ['ficha' => 'ficha']);
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['usuario' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return '';
    }

    public function validateAuthKey($authKey)
    {
        return true;
    }

    public function validatePassword($password)
    {
        return password_verify($password, $this->contrasena);
    }
}
