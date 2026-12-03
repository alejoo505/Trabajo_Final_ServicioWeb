

<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4"><i class="bi bi-people me-2 text-primary"></i>Gestión de Clientes</h4>

<div class="row g-4">
    <!-- Formulario de Registro -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-person-plus me-2"></i>Registrar Nuevo Cliente
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('clientes.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tipo de Documento</label>
                        <select name="cod_tipo_documento" class="form-select form-select-sm" required>
                            <?php $__currentLoopData = $tiposDocumento; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $td): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($td->id_tipo_documento); ?>"><?php echo e($td->Descripcion); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">N° Documento</label>
                        <input type="text" name="Documento" class="form-control form-control-sm" maxlength="15" required placeholder="Ej: 71234567">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nombres</label>
                        <input type="text" name="Nombres" class="form-control form-control-sm" maxlength="30" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Apellidos</label>
                        <input type="text" name="Apellidos" class="form-control form-control-sm" maxlength="30" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Dirección (máx. 20 car.)</label>
                        <input type="text" name="Direccion" class="form-control form-control-sm" maxlength="20" required>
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
                        <input type="text" name="Telefono" class="form-control form-control-sm" maxlength="20" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                        <i class="bi bi-save me-1"></i>Guardar Cliente
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Buscador y Listado -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Listado de Clientes</h6>
                <form action="<?php echo e(route('clientes.index')); ?>" method="GET" class="d-flex gap-2">
                    <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Buscar DNI o nombre..." value="<?php echo e($buscar ?? ''); ?>">
                    <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
                    <?php if(!empty($buscar)): ?>
                        <a href="<?php echo e(route('clientes.index')); ?>" class="btn btn-sm btn-outline-secondary">Todos</a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Documento</th>
                            <th>Nombres y Apellidos</th>
                            <th>Dirección</th>
                            <th>Ciudad</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cli): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary"><?php echo e($cli->tipoDocumento->Descripcion ?? ''); ?></span>
                                    <strong><?php echo e($cli->Documento); ?></strong>
                                </td>
                                <td><?php echo e($cli->Nombres); ?> <?php echo e($cli->Apellidos); ?></td>
                                <td><?php echo e($cli->Direccion); ?></td>
                                <td><?php echo e($cli->ciudad->Nombre_ciudad ?? '-'); ?></td>
                                <td><?php echo e($cli->Telefono); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No hay clientes registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema-facturacion\resources\views/clientes/index.blade.php ENDPATH**/ ?>