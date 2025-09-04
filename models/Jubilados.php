<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "jubilados".
 *
 * @property int $ficha
 * @property string|null $nombre
 * @property string|null $apaterno
 * @property string|null $amaterno
 * @property string|null $curp
 * @property string|null $rfc
 * @property string|null $no_de_socio
 * @property string|null $telefono
 * @property string|null $direccion
 *
 * @property Prestamos[] $prestamos
 * @property Retiros[] $retiros
 */
class Jubilados extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jubilados';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'apaterno', 'amaterno', 'curp', 'rfc', 'no_de_socio', 'telefono','direccion'], 'default', 'value' => null],
            [['ficha'], 'required'],
            [['ficha'], 'integer'],
            [['nombre', 'apaterno', 'amaterno'], 'string', 'max' => 100],
            [['curp'], 'string', 'max' => 18],
            [['rfc'], 'string', 'max' => 13],
            [['no_de_socio'], 'string', 'max' => 20],
            [['telefono'], 'string', 'max' => 15],
            [['direccion'], 'string', 'max' => 200],
            [['ficha'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ficha' => 'Ficha',
            'nombre' => 'Nombre',
            'apaterno' => 'Apaterno',
            'amaterno' => 'Amaterno',
            'curp' => 'Curp',
            'rfc' => 'Rfc',
            'no_de_socio' => 'No De Socio',
            'telefono' => 'Telefono',
            'direccion' => 'Direccion',
        ];
    }

    /**
     * Gets query for [[Prestamos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPrestamos()
    {
        return $this->hasMany(Prestamos::class, ['ficha' => 'ficha']);
    }

    /**
     * Gets query for [[Retiros]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRetiros()
    {
        return $this->hasMany(Retiros::class, ['ficha' => 'ficha']);
    }
public function getUsuario()
{
    return $this->hasOne(Usuarios::class, ['ficha' => 'ficha']);
}

}
