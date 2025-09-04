<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'usuarios';
    }

   public function getJubilado()
{
    return $this->hasOne(Jubilados::class, ['ficha' => 'username']);
}

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // no usaremos tokens en este caso
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null; // no lo usamos
    }

    public function validateAuthKey($authKey)
    {
        return true; // no lo usamos
    }

    public function validatePassword($password)
    {
        // El hash en la BD es SHA-256 de las iniciales
        return hash('sha256', $password) === $this->password_hash;
    }
}
