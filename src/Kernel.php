<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function boot(): void
    {
        parent::boot();
        date_default_timezone_set('Africa/Casablanca');
        $uploads = $this->getProjectDir().'/var/uploads';
        if (!is_dir($uploads)) {
            mkdir($uploads, 0775, true);
        }
    }
}
