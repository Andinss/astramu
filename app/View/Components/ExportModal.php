<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ExportModal extends Component
{
    /**
     * Create a new component instance.
     *
     * `uiOnly` dipakai halaman yang modal export-nya belum disambungkan
     * ke route/controller — form akan diblokir supaya tidak submit.
     */
    public function __construct(
        public string $id = 'modal-export',
        public string $exportAction = '',
        public ?string $printAction = null,
        public bool $uiOnly = false,
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.export-modal');
    }
}
