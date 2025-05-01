<?php

namespace App\Exports;

use App\models\Asset\Vendor;
use App\models\Book\Author;
use App\models\Book\Book;
use App\models\Book\BookAuthor;
use App\models\Book\BookCategory;
use App\models\Book\Publisher;
use App\models\Library\BookStock;
use App\models\Library\BookStockHistory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Exportlibrary implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($type)
    {
        $this->type = $type;
    }
    public function collection()
    {
        if ($this->type=="sample"){
            $library = [];
            $library[1] = [
                "SL NO"          => 1,
                "CATEGORY"       => "Mathematics",
                "NAME OF BOOKS"  => "pincocchio",
                "PUBLISHER"      => "IBD Publishing",
                "ISBN"           => 9780143334125.00,
                "QUANTITY"       => 1,
                "AUTHOR"         => "",
                "VENDOR"         => "",
                "UNIT PRICE"     => "",
                "TOTAL PRICE"    => "",
            ];
            $library[2] = [
                "SL NO"          => 2,
                "CATEGORY"       => "Play",
                "NAME OF BOOKS"  => "rumpelstiltskin",
                "PUBLISHER"      => "IBD Publishing",
                "ISBN"           => 9780127334125.00,
                "QUANTITY"       => 1,
                "AUTHOR"         => "",
                "VENDOR"         => "",
                "UNIT PRICE"     => "",
                "TOTAL PRICE"    => "",
            ];

        //      dd($library);
            return collect($library);
        }
        else{
            /*$book_category = BookCategory::select('id','book_cat_name')->get();*/
            $array=[];

                $books = Book::/*where(['book_category_id' => $cat->id])*/
                    /*->select('book_title','book_type','book_isbn')*/
                    get();

                foreach ($books as $book){
                    $book_category = BookCategory::where(['id' => $book->book_category_id])
                        ->select('book_cat_name')
                        ->first();

                    $BookAuthor = BookAuthor::where(['book_id' => $book->book_id])->first();
                    if($BookAuthor !== null){
                        $Author     = Author::where(['id' => $BookAuthor->author_id])->first();
                    }
                    $Publisher  = Publisher::where(['id' => $book->publisher_id])->first();

                    $bookStock =  BookStock::where(['book_id' => $book->book_id])->first();

                    $bookStockHistory = null;
                    if($bookStock !== null) {
                        $bookStockHistory = BookStockHistory::where(['book_stock_id' => $bookStock->book_stock_id])->first();
                    }
                    //dd($bookStockHistory);
                    if($bookStockHistory !== null) {
                            $Vendor = Vendor::where(['id' => $bookStockHistory->vendor_id])->orderBy('vendor_name', 'ASC')->first();
                        }
                        $arr["CATEGORY"] = $book_category->book_cat_name;
                        $arr["NAME OF BOOKS"] = $book->book_title;
                        $arr["PUBLISHER"] = $Publisher->p_name;
                        $arr["ISBN"] = $book->book_isbn;
                    if($bookStockHistory !== null) {
                        $arr["QUANTITY"] = $bookStockHistory->bsh_quantity;
                    }
                    else{
                        $arr["QUANTITY"] = "0" ;
                    }
                        $arr["AUTHOR"] = $Author->a_name;
                    if($bookStockHistory !== null) {
                        $arr["VENDOR"] = $Vendor->vendor_name;
                    }
                    else{
                        $arr["VENDOR"] = "";
                    }
                    if($bookStockHistory !== null) {
                        $arr["UNIT PRICE"] = $bookStockHistory->book_unit_price;
                        $arr["TOTAL PRICE"] = $bookStockHistory->bsh_total_price;
                    }
                    else{
                        $arr["UNIT PRICE"] = "";
                        $arr["TOTAL PRICE"] = "";
                    }
                        $array[] = $arr;
                }

           // dd($array);
            return collect($array);
        }
    }

    public function headings(): array{
        if ($this->type=="sample"){
            $myHeaders  =  ["SL NO","CATEGORY",	"NAME OF BOOKS", "PUBLISHER", "ISBN", "QUANTITY", "AUTHOR", "VENDOR", "UNIT PRICE", "TOTAL PRICE"];
        }
        else{
            $myHeaders  =  ["CATEGORY",	"NAME OF BOOKS", "PUBLISHER", "ISBN", "QUANTITY", "AUTHOR", "VENDOR", "UNIT PRICE", "TOTAL PRICE"];
        }
        return $myHeaders;
    }
}
