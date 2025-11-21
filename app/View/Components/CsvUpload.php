<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;

class CsvUpload extends Component
{
    public $action;

    public function __construct($action = '/family-data/import')
    {
        $this->action = $action;
    }

    public function render(): \Illuminate\View\View|Closure|string
    {
        return view('components.csv-upload');
    }
}
