<?php
/** @var $this yii\web\View */
/** @var $jubilado app\models\Jubilados */

use yii\helpers\Html;

$this->title = 'Perfil del Jubilado';
$this->params['breadcrumbs'][] = $this->title;

function formatCurrency($value) {
    return '$' . number_format($value, 2);
}
?>

<div class="site-perfil container mt-4">

    <div class="card shadow-lg mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="card-body">
            <h4 class="text-secondary mb-3">Datos Generales</h4>
            <table class="table table-bordered table-striped">
                <tr><th>Ficha</th><td><?= Html::encode($jubilado->ficha) ?></td></tr>
                <tr><th>Nombre</th><td><?= Html::encode($jubilado->nombre . ' ' . $jubilado->apaterno . ' ' . $jubilado->amaterno) ?></td></tr>
                <tr><th>CURP</th><td><?= Html::encode($jubilado->curp) ?></td></tr>
                <tr><th>RFC</th><td><?= Html::encode($jubilado->rfc) ?></td></tr>
                <tr><th>No. de Socio</th><td><?= Html::encode($jubilado->no_de_socio) ?></td></tr>
                <tr><th>Teléfono</th><td><?= Html::encode($jubilado->telefono) ?></td></tr>
                <tr><th>Dirección</th><td><?= Html::encode($jubilado->direccion) ?></td></tr>
            </table>
        </div>
    </div>

    <!-- Prestamos -->
    <div class="card shadow-lg mb-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Solicitudes de Préstamos</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($jubilado->prestamos)): ?>
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Cantidad Solicitada</th>
                            <th>Plazo a Pagar</th>
                            <th>Catorcenas</th>
                            <th>Banco</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jubilado->prestamos as $prestamo): ?>
                            <tr>
                                <td><?= Html::encode($prestamo->fecha) ?></td>
                                <td><?= formatCurrency($prestamo->cantidad_solicitada) ?></td>
                                <td><?= Html::encode($prestamo->plazo_a_pagar) ?> meses</td>
                                <td><?= Html::encode($prestamo->catorcenas) ?></td>
                                <td><?= Html::encode($prestamo->banco) ?></td>
                                <td><?= formatCurrency($prestamo->saldo) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-warning">No tiene solicitudes de préstamos registradas.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Retiros -->
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Retiros de Caja de Ahorros</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($jubilado->retiros)): ?>
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Saldo Anterior</th>
                            <th>Solicita</th>
                            <th>Saldo Actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jubilado->retiros as $retiro): ?>
                            <tr>
                                <td><?= formatCurrency($retiro->saldo_anterior) ?></td>
                                <td><?= formatCurrency($retiro->solicita) ?></td>
                                <td><?= formatCurrency($retiro->saldo_actual) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No tiene retiros registrados.</div>
            <?php endif; ?>
        </div>
    </div>

</div>
