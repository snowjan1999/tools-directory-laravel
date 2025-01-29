<?php

namespace FaceSeekWidgets;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class WidgetServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/faceseek.php', 'faceseek');
    }

    public function boot(): void
    {
        Blade::directive('faceSearchWidget', fn () => "<?php echo \\FaceSeekWidgets\\Widget::render('face'); ?>");
        Blade::directive('aiDetectorWidget', fn () => "<?php echo \\FaceSeekWidgets\\Widget::render('ai'); ?>");
    }
}
