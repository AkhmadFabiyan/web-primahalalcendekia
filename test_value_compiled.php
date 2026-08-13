<section id="manfaat" class="py-24 bg-primary text-primary-foreground relative overflow-hidden">
  <!-- Decorative Elements -->
  <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-accent/20 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-accent/10 rounded-full blur-[80px] translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>

  <div class="container mx-auto px-4 md:px-6 max-w-7xl relative z-10">
    <div class="flex flex-col lg:flex-row gap-16 items-center">
      
      <div class="flex-1 w-full lg:max-w-xl">
        <div data-aos="fade-up">
          <h2 class="text-3xl md:text-4xl lg:text-[2.5rem] font-extrabold leading-[1.2] mb-6">
            Anda Terima Beres, Kami yang Bekerja.
          </h2>
        </div>
        
        <div data-aos="fade-up" data-aos-delay="100">
          <p class="text-lg text-primary-foreground/80 leading-relaxed mb-10">
            Nilai kontrak bisnis besar tidak sebanding dengan risiko ditolak karena sistem belum siap. Tim ahli kami akan turun langsung membenahi sistem perusahaan Anda secara fisik dan administratif.
          </p>
        </div>
        
        <div data-aos="fade-up" data-aos-delay="200">
          <a href="https://wa.me/6287877951615" target="_blank" rel="noopener noreferrer">
            <button class="bg-accent text-accent-foreground hover:bg-accent/90 h-14 px-8 text-lg rounded-xl inline-flex items-center justify-center whitespace-nowrap font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">
              Cek Kebutuhan Sertifikasi Saya
            </button>
          </a>
        </div>
      </div>

      <div class="flex-1 w-full">
        <div class="flex flex-col gap-4">
          <?php
            $values = [
              "Analisis Gap & Pemetaan Kebutuhan Sertifikasi",
              "Pembuatan Seluruh Dokumen SOP & Manual",
              "Pelatihan Karyawan (In-House Training Terstruktur)",
              "Pendampingan Pra-Audit & Audit Resmi secara Langsung",
            ];
          ?>
          
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div data-aos="fade-left" data-aos-delay="<?php echo e(200 + ($index * 100)); ?>">
              <div class="flex items-start gap-4 bg-white/5 hover:bg-white/10 transition-colors p-5 md:p-6 rounded-2xl border border-white/10 backdrop-blur-sm">
                <div class="bg-accent rounded-full p-1.5 flex-shrink-0 mt-0.5">
                  <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-s-check'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-5 text-accent-foreground stroke-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                </div>
                <span class="text-lg font-medium text-white">
                  <?php echo e($value); ?>

                </span>
              </div>
            </div>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
      </div>
      
    </div>
  </div>
</section>
