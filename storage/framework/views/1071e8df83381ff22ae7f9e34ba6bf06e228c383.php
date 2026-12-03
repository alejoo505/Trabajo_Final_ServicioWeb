

<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4"><i class="bi bi-boxes me-2 text-primary"></i>Control de Artículos e Inventario</h4>

<div class="row g-4">
    <!-- Registro de Nuevo Artículo -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-plus-square me-2"></i>Registrar Artículo
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('articulos.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Descripción (máx. 30 car.)</label>
                        <input type="text" name="descripcion" class="form-control form-control-sm" maxlength="30" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Categoría / Tipo Artículo</label>
                        <select name="cod_tipo_articulo" class="form-select form-select-sm" required>
                            <?php $__currentLoopData = $tiposArticulo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ta->id_tipoarticulo); ?>"><?php echo e($ta->descripcion_articulo); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Proveedor</label>
                        <select name="cod_proveedor" class="form-select form-select-sm" required>
                            <option value="">-- Seleccione Proveedor --</option>
                            <?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($prov->No_documento); ?>"><?php echo e($prov->Nombre_comercial); ?> (<?php echo e($prov->No_documento); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Precio Costo (S/)</label>
                            <input type="number" name="precio_costo" class="form-control form-control-sm" min="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Precio Venta (S/)</label>
                            <input type="number" name="precio_venta" class="form-control form-control-sm" min="1" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Stock Inicial</label>
                            <input type="number" name="stock" class="form-control form-control-sm" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Fecha Ingreso</label>
                            <input type="date" name="fecha_ingreso" class="form-control form-control-sm" value="<?php echo e(date('Y-m-d')); ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                        <i class="bi bi-save me-1"></i>Guardar Artículo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Lista de Artículos y Actualización de Stock -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Inventario Actual en Almacén</div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Artículo</th>
                            <th>Categoría</th>
                            <th>P. Venta</th>
                            <th>Stock Actual</th>
                            <th style="width: 190px;">Ingresar Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $articulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $art): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($art->id_articulo); ?></td>
                                <td>
                                    <strong><?php echo e($art->descripcion); ?></strong><br>
                                    <small class="text-muted">Prov: <?php echo e($art->proveedor->Nombre_comercial ?? $art->cod_proveedor); ?></small>
                                </td>
                                <td><?php echo e($art->tipoArticulo->descripcion_articulo ?? '-'); ?></td>
                                <td>S/ <?php echo e(number_format($art->precio_venta, 2)); ?></td>
                                <td>
                                    <span class="badge <?php echo e($art->stock <= 5 ? 'bg-danger' : 'bg-success'); ?> fs-6">
                                        <?php echo e($art->stock); ?>

                                    </span>
                                </td>
                                <td>
                                    <form action="<?php echo e(route('articulos.stock', $art->id_articulo)); ?>" method="POST" class="d-flex gap-1">
                                        <?php echo csrf_field(); ?>
                                        <input type="number" name="cantidad_ingreso" class="form-control form-control-sm" min="1" placeholder="+Cant." required>
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Sumar al inventario">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Aún no hay artículos registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema-facturacion\resources\views/articulos/index.blade.php ENDPATH**/ ?>