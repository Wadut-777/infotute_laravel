<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Excel as ExcelType; 

class ChartExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    use Exportable;

    private $labels;
    private $datasets;

    public function __construct($labels,$datasets)
    {
        $this->labels = $labels;
        $this->datasets = $datasets;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {       
        $datasets1=[]; 
        foreach($this->datasets as $key=>$dataset)
        {
            $datasets1[] = $dataset;
        }
       
        //dd(collect($datasets1));
        return collect($datasets1);
        
    }

    public function headings(): array{
        $myHeaders  =  [];
        $label = collect($this->labels);
        foreach($label as $val)
        {
            $myHeaders[]  =  $val;
        }        
    
       // dd($myHeaders);
        return $myHeaders;
    }
}
