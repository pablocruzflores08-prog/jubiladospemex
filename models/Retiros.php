<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "retiros".
 *
 * @property int $id
 * @property int|null $ficha
 * @property string|null $nombre
 * @property string|null $apaterno
 * @property string|null $amaterno
 * @property float|null $saldo_anterior
 * @property float|null $solicita
 * @property float|null $saldo_actual
 *
 * @property Jubilados $ficha0
 */
class Retiros extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'retiros';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ficha', 'nombre', 'apaterno', 'amaterno', 'saldo_anterior', 'solicita', 'saldo_actual'], 'default', 'value' => null],
            [['ficha'], 'integer'],
            [['saldo_anterior', 'solicita', 'saldo_actual'], 'number'],
            [['nombre', 'apaterno', 'amaterno'], 'string', 'max' => 100],
            [['ficha'], 'exist', 'skipOnError' => true, 'targetClass' => Jubilados::class, 'targetAttribute' => ['ficha' => 'ficha']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ficha' => 'Ficha',
            'nombre' => 'Nombre',
            'apaterno' => 'Apaterno',
            'amaterno' => 'Amaterno',
            'saldo_anterior' => 'Saldo Anterior',
            'solicita' => 'Solicita',
            'saldo_actual' => 'Saldo Actual',
        ];
    }
    public function getJubilado()
    {
        return $this->hasOne(Jubilados::class, ['ficha' => 'ficha']);
    }
    /**
     * Gets query for [[Ficha0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFicha0()
    {
        return $this->hasOne(Jubilados::class, ['ficha' => 'ficha']);
    }

}
