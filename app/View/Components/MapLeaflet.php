<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MapLeaflet extends Component
{
    public $mapData;
    public $height;

    /**
     * Create a new component instance.
     *
     * @param array $mapData
     * @param string $height
     */
    public function __construct($mapData, $height = '600px')
    {
        $this->mapData = $mapData;
        $this->height = $height;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.map-leaflet');
    }
}
