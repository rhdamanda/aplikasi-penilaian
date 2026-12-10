

<?php $__env->startSection('title', 'Edit Mata Pelajaran'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .mapel-banner-ncp {
        background-color: #123458;
        color: #F7F6E5;
        border: 1.5px solid #0b223a;
        border-bottom: 4px solid #F472B6;
        border-radius: 18px;
        padding: 18px 22px;
        box-shadow: 0 12px 26px rgba(18, 52, 88, 0.1);
    }

    .mapel-pill-ncp {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #FCE7F3;
        color: #9D174D;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.35px;
    }

    .mapel-card-ncp {
        background-color: #FFFDF7;
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(18, 52, 88, 0.06);
    }

    .mapel-card-header-navy {
        background-color: #123458 !important;
        color: #F7F6E5 !important;
        border-bottom: 3px solid #F472B6 !important;
        padding: 13px 20px;
        font-weight: 700;
        font-size: 0.96rem;
    }

    .mapel-label-ncp {
        color: #123458;
        font-weight: 700;
        font-size: 0.88rem;
        margin-bottom: 6px;
    }

    .mapel-input-ncp {
        background-color: #FFFFFF;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        padding: 10px 14px;
        color: #123458;
        font-size: 0.95rem;
    }

    .mapel-input-ncp:focus {
        border-color: #DB2777;
        box-shadow: 0 0 0 0.22rem rgba(219, 39, 119, 0.14);
    }

    .btn-batal-mapel {
        background-color: #F7F6E5;
        color: #123458;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 18px;
        transition: all 0.15s ease;
    }

    .btn-batal-mapel:hover {
        background-color: #FCE7F3;
        color: #9D174D;
        border-color: #F472B6;
    }

    .btn-update-mapel {
        background-color: #123458;
        color: #F7F6E5;
        border: none;
        border-bottom: 3px solid #F472B6;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 20px;
        transition: all 0.15s ease;
    }

    .btn-update-mapel:hover {
        background-color: #1d4975;
        color: #FFFFFF;
        transform: translateY(-1px);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="mapel-banner-ncp d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <span class="mapel-pill-ncp mb-2">
            <i class="bi bi-pencil-square"></i>
            Mata Pelajaran
        </span>
        <h4 class="mb-0 fw-bold text-white">Edit Mata Pelajaran</h4>
        <small style="color: rgba(247, 246, 229, 0.84);">
            Perbarui kode mapel, nama mata pelajaran, dan batas KKM
        </small>
    </div>

    <a href="<?php echo e(route('mata-pelajarans.index')); ?>" class="btn btn-outline-light btn-sm fw-semibold rounded-3 px-3 py-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="mapel-card-ncp">
    <div class="mapel-card-header-navy">
        Edit Mata Pelajaran
    </div>

    <div class="p-4">
        <form method="POST" action="<?php echo e(route('mata-pelajarans.update', $mataPelajaran->id ?? $mapel->id)); ?>" autocomplete="off">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label for="kode_mapel" class="form-label mapel-label-ncp">Kode Mapel</label>
                <input
                    id="kode_mapel"
                    type="text"
                    name="kode_mapel"
                    value="<?php echo e(old('kode_mapel', $mataPelajaran->kode_mapel ?? $mapel->kode_mapel)); ?>"
                    class="form-control mapel-input-ncp <?php $__errorArgs = ['kode_mapel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    autocomplete="off"
                    required
                >
                <?php $__errorArgs = ['kode_mapel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-3">
                <label for="nama_mapel" class="form-label mapel-label-ncp">Nama Mata Pelajaran</label>
                <input
                    id="nama_mapel"
                    type="text"
                    name="nama_mapel"
                    value="<?php echo e(old('nama_mapel', $mataPelajaran->nama_mapel ?? $mapel->nama_mapel)); ?>"
                    class="form-control mapel-input-ncp <?php $__errorArgs = ['nama_mapel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    autocomplete="off"
                    required
                >
                <?php $__errorArgs = ['nama_mapel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-4">
                <label for="kkm" class="form-label mapel-label-ncp">KKM</label>
                <input
                    id="kkm"
                    type="number"
                    step="0.01"
                    min="0"
                    max="100"
                    name="kkm"
                    value="<?php echo e(old('kkm', $mataPelajaran->kkm ?? $mapel->kkm)); ?>"
                    class="form-control mapel-input-ncp <?php $__errorArgs = ['kkm'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    autocomplete="off"
                    required
                >
                <?php $__errorArgs = ['kkm'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?php echo e(route('mata-pelajarans.index')); ?>" class="btn btn-batal-mapel">Batal</a>
                <button type="submit" class="btn btn-update-mapel">Update</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nilai\resources\views/mata_pelajarans/edit.blade.php ENDPATH**/ ?>