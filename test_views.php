<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$views = [
    'layouts.landing',
    'landing.welcome',
    'landing.partials.navbar',
    'landing.partials.floating-whatsapp',
    'landing.partials.footer',
    'landing.sections.hero',
    'landing.sections.trust-marquee',
    'landing.sections.problem',
    'landing.sections.service',
    'landing.sections.value',
    'landing.sections.process',
    'landing.sections.gallery',
    'landing.sections.faq',
    'landing.sections.cta'
];

foreach ($views as $view) {
    try {
        $path = view($view)->getPath();
        $content = file_get_contents($path);
        $compiled = Illuminate\Support\Facades\Blade::compileString($content);
        
        $ifCount = substr_count($compiled, '<?php if');
        $endifCount = substr_count($compiled, '<?php endif;');
        
        if ($ifCount !== $endifCount) {
            echo "Mismatch in $view: if=$ifCount, endif=$endifCount\n";
        }
    } catch (\Throwable $e) {
        echo "Error in $view: " . $e->getMessage() . "\n";
    }
}
echo "Done.\n";
