
<?php $__env->startSection('title', 'Cleanup Services'); ?>
<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">SweepForge runs final construction sweeps, rough debris hauling, slurry recovery, post-demo lot clearing, progressive cleans, and recycle sorting across Dallas–Fort Worth.</p>
        <div class="grid-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                ['final-construction-sweep','Final Construction Sweep','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80'],
                ['rough-debris-hauling','Rough Debris Hauling','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80'],
                ['concrete-slurry-mud-removal','Concrete Slurry & Mud Removal','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80'],
                ['post-demolition-lot-clearing','Post-Demolition Lot Clearing','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
                ['daily-progressive-clean','Daily Progressive Clean','https://images.unsplash.com/photo-1590642916438-c380ca4d3c0e?auto=format&fit=crop&w=1200&q=80'],
                ['recycle-scrap-sort','Recycle & Scrap Sort','https://images.unsplash.com/photo-1532996122724-e3c354a0b4bd?auto=format&fit=crop&w=1200&q=80'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$slug,$title,$img]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="service-tile" href="<?php echo e(route('services.show', $slug)); ?>">
                    <img src="<?php echo e($img); ?>" alt="<?php echo e($title); ?>">
                    <div class="pad"><h3><?php echo e($title); ?></h3></div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\25\site-cleanup-service\resources\views/pages/services.blade.php ENDPATH**/ ?>