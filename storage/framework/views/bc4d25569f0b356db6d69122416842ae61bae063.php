

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Historial de Facturas Emitidas</h4>
    <a href="<?php echo e(route('facturas.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Emitir Nueva Factura
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>N° Factura</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Cajero</th>
                    <th>Forma Pago</th>
                    <th class="text-end">IVA (18%)</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Detalle</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $facturas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold text-primary"><?php echo e($fac->Nnm_factura); ?></td>
                        <td><?php echo e($fac->Fecha_facturacion); ?></td>
                        <td><?php echo e($fac->cliente->Nombres ?? ''); ?> <?php echo e($fac->cliente->Apellidos ?? $fac->cod_cliente); ?></td>
                        <td><?php echo e($fac->Nombre_empleado); ?></td>
                        <td><?php echo e($fac->formaPago->Descripcion_formapago ?? '-'); ?></td>
                        <td class="text-end">S/ <?php echo e(number_format($fac->IVA, 2)); ?></td>
                        <td class="text-end fw-bold">S/ <?php echo e(number_format($fac->total_factura, 2)); ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalDetalle<?php echo e($loop->index); ?>">
                                <i class="bi bi-eye"></i> Ver
                            </button>

                            <!-- Modal de Detalle de Factura -->
                            <div class="modal fade text-start" id="modalDetalle<?php echo e($loop->index); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h6 class="modal-title fw-bold">Detalle de Factura <?php echo e($fac->Nnm_factura); ?></h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-1"><strong>Cliente:</strong> <?php echo e($fac->cliente->Nombres ?? ''); ?> <?php echo e($fac->cliente->Apellidos ?? $fac->cod_cliente); ?></p>
                                            <p class="mb-3"><strong>Fecha:</strong> <?php echo e($fac->Fecha_facturacion); ?> | <strong>Atendido por:</strong> <?php echo e($fac->Nombre_empleado); ?></p>
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Artículo</th>
                                                        <th class="text-center">Cant.</th>
                                                        <th class="text-end">Total Línea</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $fac->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $det): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td><?php echo e($det->articulo->descripcion ?? 'ID '.$det->cod_articulo); ?></td>
                                                            <td class="text-center"><?php echo e($det->cantidad); ?></td>
                                                            <td class="text-end">S/ <?php echo e(number_format($det->total, 2)); ?></td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                            <div class="text-end">
                                                <div><strong>IVA:</strong> S/ <?php echo e(number_format($fac->IVA, 2)); ?></div>
                                                <div class="fs-5 fw-bold text-success">Total: S/ <?php echo e(number_format($fac->total_factura, 2)); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-3">Aún no se han emitido facturas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema-facturacion\resources\views/facturas/index.blade.php ENDPATH**/ ?>