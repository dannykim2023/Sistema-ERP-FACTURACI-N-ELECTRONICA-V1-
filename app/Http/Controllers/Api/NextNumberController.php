<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\SalesNote;
use App\Models\CreditNote;
use App\Models\DispatchGuide;

class NextNumberController extends Controller
{
    public function __invoke(Request $request)
    {
        $type = $request->get('type', 'factura');
        
        $seriesConfig = $this->getSeriesConfig($type);
        
        $model = $this->getModel($type);
        
        $lastRecord = $model::where('series', $seriesConfig['series'])
            ->orderBy('number', 'desc')
            ->first();
        
        $nextNumber = $lastRecord 
            ? str_pad($lastRecord->number + 1, $seriesConfig['padding'], '0', STR_PAD_LEFT)
            : str_pad(1, $seriesConfig['padding'], '0', STR_PAD_LEFT);
        
        return response()->json([
            'series' => $seriesConfig['series'],
            'number' => $nextNumber,
            'full' => $seriesConfig['series'] . '-' . $nextNumber,
            'type' => $type
        ]);
    }
    
    private function getSeriesConfig($type)
    {
        $configs = [
            'factura' => ['series' => 'F001', 'padding' => 8],
            'boleta' => ['series' => 'B001', 'padding' => 8],
            'cotizacion' => ['series' => 'COT', 'padding' => 6],
            'notaventa' => ['series' => 'NV', 'padding' => 6],
            'notacredito' => ['series' => 'NC01', 'padding' => 8],
            'notadebito' => ['series' => 'ND01', 'padding' => 8],
            'guiaremision' => ['series' => 'T001', 'padding' => 8],
        ];
        
        return $configs[$type] ?? ['series' => 'DOC', 'padding' => 8];
    }
    
    private function getModel($type)
    {
        $models = [
            'factura' => Invoice::class,
            'boleta' => Invoice::class,
            'cotizacion' => Quotation::class,
            'notaventa' => SalesNote::class,
            'notacredito' => CreditNote::class,
            'notadebito' => CreditNote::class,
            'guiaremision' => DispatchGuide::class,
        ];
        
        return $models[$type] ?? Invoice::class;
    }
}
