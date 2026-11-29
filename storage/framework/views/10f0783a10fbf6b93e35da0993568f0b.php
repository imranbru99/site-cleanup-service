
<?php $__env->startSection('title', $service['title']); ?>
<?php $__env->startSection('content'); ?>
<section class="hero" style="min-height:52vh;background:linear-gradient(108deg,rgba(15,28,36,.92),rgba(15,28,36,.35)),url('<?php echo e($service['image']); ?>') center/cover no-repeat;">
    <div class="wrap hero-inner">
        <h1><?php echo e($service['title']); ?></h1>
        <p><?php echo e($service['summary']); ?></p>
        <a class="btn btn-primary" href="<?php echo e(route('contact')); ?>">Request this service</a>
    </div>
</section>
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Scope</h2>
            <p class="lede"><?php echo e($service['body']); ?></p>
            <a class="btn btn-dark" href="<?php echo e(route('services')); ?>">All services</a>
        </div>
        <div class="panel">
            <h3>Related services</h3>
            <ul style="line-height:1.9;padding-left:1.1rem">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($key !== $slug): ?>
                        <li><a href="<?php echo e(route('services.show', $key)); ?>"><?php echo e($item['title']); ?></a></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\25\site-cleanup-service\resources\views/services/show.blade.php ENDPATH**/ ?>