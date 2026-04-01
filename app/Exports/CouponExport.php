<?php

namespace App\Exports;

use App\Models\Coupon;
//use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

//class CouponExport implements FromCollection
class CouponExport implements FromArray,WithHeadings

{
    // /**
    // * @return \Illuminate\Support\Collection
    // */
    // public function collection()
    // {
    //     return Coupon::all();
    // }
    protected $couponList;
      
    public function __construct(array $couponList){
        $this->couponlist=$couponList;
    }
    public function array(): array{
        return $this->couponlist;
    }
    public function headings(): array{
        return [
            ['Coupon Code'],
        ];
    }
}
