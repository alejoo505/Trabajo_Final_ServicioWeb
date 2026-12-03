

<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4"><i class="bi bi-truck me-2 text-primary"></i>Gestión de Proveedores</h4>

<div class="row g-4">
    <!-- Formulario de Registro -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-building-add me-2"></i>Registrar Proveedor
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('proveedores.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tipo de Documento</label>
                        <select name="cod_tipo_documento" class="form-select form-select-sm" required>
                            <?php $__currentLoopData = $tiposDocumento; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $td): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($td->id_tipo_documento); ?>" <?php echo e($td->Descripcion == 'RUC' ? 'selected' : ''); ?>>
                                    <?php echo e($td->Descripcion); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">N° Documento (RUC/DNI)</label>
                        <input type="text" name="No_documento" class="form-control form-control-sm" maxlength="20" required placeholder="Ej: 20456789012">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nombre Comercial (máx. 20)</label>
                        <input type="text" name="Nombre_comercial" class="form-control form-control-sm" maxlength="20" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Nombre Contacto</label>
                            <input type="text" name="Nombre" class="form-control form-control-sm" maxlength="20" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Apellido Contacto</label>
                            <input type="text" name="Apellido" class="form-control form-control-sm" maxlength="20" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Dirección (máx. 20 car.)</label>
                        <input type="text" name="direccion" class="form-control form-control-sm" maxlength="20" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Ciudad</label>
                        <select name="cod_ciudad" class="form-select form-select-sm" required>
                            <?php $__currentLoopData = $ciudades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->Codigo_ciudad); ?>"><?php echo e($c->Nombre_ciudad); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Teléfono</label>
                        <input type="text" name="Telefono" class="form-control form-control-sm" maxlength="15" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                        <i class="bi bi-save me-1"></i>Guardar Proveedor
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Lista de Proveedores -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Listado de Proveedores Registrados</div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Documento</th>
                            <th>Nombre Comercial</th>
                            <th>Contacto</th>
                            <th>Ciudad</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary"><?php echo e($prov->tipoDocumento->Descripcion ?? ''); ?></span>
                                    <strong><?php echo e($prov->No_documento); ?></strong>
                                </td>
                                <td class="fw-bold text-primary"><?php echo e($prov->Nombre_comercial); ?></td>
                                <td><?php echo e($prov->Nombre); ?> <?php echo e($prov->Apellido); ?></td>
                                <td><?php echo e($prov->ciudad->Nombre_ciudad ?? '-'); ?></td>
                                <td><?php echo e($prov->Telefono); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No hay proveedores registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema-facturacion\resources\views/proveedores/index.blade.php ENDPATH**/ ?>