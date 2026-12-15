<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ExportImportModal extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $exportAction,
        public string $importAction,
        public string $id = 'modal-export-import',
        public ?string $printAction = null,
        public ?string $validateAction = null,
        public bool $uiOnly = false,
        public bool $canExport = true,
        public bool $canImport = true,
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.export-import-modal');
    }
}
