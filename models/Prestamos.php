<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "prestamos".
 *
 * @property int $id
 * @property int|null $ficha
 * @property string|null $nombre
 * @property string|null $apaterno
 * @property string|null $amaterno
 * @property string|null $fecha
 * @property float|null $cantidad_solicitada
 * @property int|null $plazo_a_pagar
 * @property int|null $catorcenas
 * @property float|null $descuento_por_catorcenas
 * @property float|null $adeudo_anterior
 * @property string|null $telefono
 * @property string|null $banco
 * @property float|null $prestamo
 * @property float|null $recuperacion
 * @property float|null $saldo
 *
 * @property Jubilados $ficha0
 */
class Prestamos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'prestamos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ficha', 'nombre', 'apaterno', 'amaterno', 'fecha', 'cantidad_solicitada', 'plazo_a_pagar', 'catorcenas', 'descuento_por_catorcenas', 'adeudo_anterior', 'telefono', 'banco', 'prestamo', 'recuperacion', 'saldo'], 'default', 'value' => null],
            [['ficha', 'plazo_a_pagar', 'catorcenas'], 'integer'],
            [['fecha'], 'safe'],
            [['cantidad_solicitada', 'descuento_por_catorcenas', 'adeudo_anterior', 'prestamo', 'recuperacion', 'saldo'], 'number'],
            [['nombre', 'apaterno', 'amaterno', 'banco'], 'string', 'max' => 100],
            [['telefono'], 'string', 'max' => 15],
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
            'fecha' => 'Fecha',
            'cantidad_solicitada' => 'Cantidad Solicitada',
            'plazo_a_pagar' => 'Plazo A Pagar',
            'catorcenas' => 'Catorcenas',
            'descuento_por_catorcenas' => 'Descuento Por Catorcenas',
            'adeudo_anterior' => 'Adeudo Anterior',
            'telefono' => 'Telefono',
            'banco' => 'Banco',
            'prestamo' => 'Prestamo',
            'recuperacion' => 'Recuperacion',
            'saldo' => 'Saldo',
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
