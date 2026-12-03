

<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4"><i class="bi bi-arrow-return-left me-2 text-primary"></i>Gestión de Devoluciones</h4>

<div class="row g-4">
    <!-- Formulario de Devolución -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark fw-bold">
                <i class="bi bi-arrow-counterclockwise me-2"></i>Registrar Devolución
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('devoluciones.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">N° Factura</label>
                        <select name="cod_detallefactura" id="selectFactura" class="form-select form-select-sm" required onchange="cargarArticulosFactura()">
                            <option value="">-- Seleccione Factura --</option>
                            <?php $__currentLoopData = $facturas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($fac->Nnm_factura); ?>"><?php echo e($fac->Nnm_factura); ?> (<?php echo e($fac->Fecha_facturacion); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Artículo Facturado</label>
                        <select name="cod_detallearticulo" id="selectArticuloFactura" class="form-select form-select-sm" required>
                            <option value="">-- Primero elija una factura --</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Cantidad a Devolver</label>
                        <input type="number" name="cantidad" class="form-control form-control-sm" min="1" value="1" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Motivo (máx. 15 car.)</label>
                        <input type="text" name="Motivo" class="form-control form-control-sm" maxlength="15" required placeholder="Ej: Producto dañado">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Fecha Devolución</label>
                        <input type="date" name="Fecha_devolucion" class="form-control form-control-sm" value="<?php echo e(date('Y-m-d')); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">
                        <i class="bi bi-check2-circle me-1"></i>Procesar Devolución
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Historial de Devoluciones -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Historial de Devoluciones Realizadas</div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Factura</th>
                            <th>Artículo Devuelto</th>
                            <th>Cantidad</th>
                            <th>Motivo</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $devoluciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-bold"><?php echo e($dev->cod_detallefactura); ?></td>
                                <td><?php echo e($dev->articulo->descripcion ?? 'ID '.$dev->cod_detallearticulo); ?></td>
                                <td><span class="badge bg-info text-dark">+<?php echo e($dev->cantidad); ?> unid.</span></td>
                                <td><?php echo e($dev->Motivo); ?></td>
                                <td><?php echo e($dev->Fecha_devolucion); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No hay devoluciones registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const facturasData = <?php echo json_encode($facturas, 15, 512) ?>;

function cargarArticulosFactura() {
    const numFactura = document.getElementById('selectFactura').value;
    const selectArt = document.getElementById('selectArticuloFactura');
    selectArt.innerHTML = '<option value="">-- Seleccione Artículo --</option>';

    const factura = facturasData.find(f => f.Nnm_factura === numFactura);
    if (factura && factura.detalles) {
        factura.detalles.forEach(det => {
            const nombreArt = det.articulo ? det.articulo.descripcion : ('Artículo #' + det.cod_articulo);
            const option = document.createElement('option');
            option.value = det.cod_articulo;
            option.textContent = `${nombreArt} (Facturado: ${det.cantidad})`;
            selectArt.appendChild(option);
        });
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema-facturacion\resources\views/devoluciones/index.blade.php ENDPATH**/ ?>