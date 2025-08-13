<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class MathExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('round', function ($v) {
                return 'v = ' . round($v);
            }),
            new TwigFunction('alex', function () {
                return 'Hello Alex!';
            })
        ];
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('alex', function ($v) {
                return 'Alex filter ' . $v;
            })
        ];
    }
}
