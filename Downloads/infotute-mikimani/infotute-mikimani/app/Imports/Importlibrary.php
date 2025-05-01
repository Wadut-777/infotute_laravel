<?php

namespace App\Imports;

use App\models\Asset\Vendor;
use App\models\Book\Book;
use App\models\Book\BookAuthor;
use App\models\Book\BookCategory;
use App\models\Book\Publisher;
use App\models\Library\BookCopy;
use App\models\Library\BookStock;
use App\models\Library\BookStockHistory;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use phpDocumentor\Reflection\DocBlock\Tags\Author;
use Vinkla\Hashids\Facades\Hashids;

class Importlibrary implements ToCollection
{
    private $count     =  0;
    private $notSaved  =  [];
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
     //   dd($collection);
        foreach ($collection as $key=>$row){
           //  dd($row);
            if ($key<>0) {
               //  dd($row);
                $check = false;

                if (Book::where([
                    'book_isbn' => $row[4],
                ])->exists()) {
                    $check = true;
                }
                if (!$check) {
                    $bookCategory = BookCategory::where(['book_cat_name' => $row[1]])->first();
                    $bookCategorydummy = BookCategory::where(['book_cat_name' => "Institute Book Category"])->first();
                    $publisher = Publisher::where(['p_name' => $row[3]])->first();

                    $file = pathinfo(storage_path('/public/library/books/cover_photo/book issue.svg'), PATHINFO_EXTENSION);
                    $coverPhotoFileName = uniqid() . '.' . $file;
                    // dd($coverPhotoFileName);

                    $book = new Book();
                    $book->book_title = $row[2];
                    if ($row[1] == null) {
                        if (BookCategory::where(['book_cat_name' => "Institute Book Category"])->exists()) {
                            $book->book_category_id = $bookCategorydummy->id;
                        }
                        else {
                            $dummyCategory = new BookCategory();
                            $dummyCategory->book_cat_name = "Institute Book Category";
                            $dummyCategory->status = "active";
                            $dummyCategory->save();

                            $book->book_category_id = $dummyCategory->id;
                        }
                    }
                    else{
                        if ($bookCategory == null) {
                            $Category = new BookCategory();
                            $Category->book_cat_name = $row[1];
                            $Category->status = "active";
                            $Category->save();
                            $book->book_category_id = $Category->id;
                        }
                        else{
                            $book->book_category_id = $bookCategory->id;
                        }
                    }

                    $book->book_type = "hard_copy";
                    $book->book_cover = isset($coverPhotoFileName) ? $coverPhotoFileName : NULL;
                    $book->book_isbn = $row[4];
                    if ($publisher == null) {
                        $Pub = new Publisher();
                        $Pub->p_name = $row[3];
                        $Pub->save();
                        $book->publisher_id = $Pub->id;
                    }
                    else{
                        $book->publisher_id = $publisher->id;
                    }
                    /*  $book->book_soft_copy   = null;
                      $book->book_e_pub       = null;
                      $book->book_description = null;
                      $book->book_remarks     = null;*/
                    $book->book_status = "available";
                    //  dd($book);
                    $book->save();
                    ++$this->count;


                    $author = \App\models\Book\Author::where(['a_name' => "Institute Author"])->first();
                    $authorid = \App\models\Book\Author::where(['a_name' => $row[6]])->first();

                    $bookAuthorsToSave = new BookAuthor();
                    $bookAuthorsToSave->book_id = $book->book_id;
                    if ($row[6] == null) {
                        if (\App\models\Book\Author::where(['a_name' => "Institute Author"])->exists()) {
                            $bookAuthorsToSave->author_id = $author->id;
                        } else {
                            $dummyAuthorsToSave = new \App\models\Book\Author;
                            $dummyAuthorsToSave->a_name = "Institute Author";
                            $dummyAuthorsToSave->status = "active";
                            $dummyAuthorsToSave->save();

                            $bookAuthorsToSave->author_id = $dummyAuthorsToSave->id;
                        }
                    }
                    else {
                        $bookAuthorsToSave->author_id = $authorid->id;
                    }
                    // dd($bookAuthorsToSave);
                    $bookAuthorsToSave->save();


                    $bookStock = new BookStock();
                    $bookStock->book_id = $book->book_id;
                    //  $bookStock->book_stock_ref_id_prefix = $request->bookCopyUniqueIdPrefix;
                    //   dd($bookStock);
                    $bookStock->save();


                    $bookStockHistory = new BookStockHistory();
                    $bookStockHistory->book_stock_id = $bookStock->book_stock_id;

                    $vendorid = Vendor::where(['vendor_name' => $row[7]])->first();
                    if ($row[7] == null) {
                        $vendor = Vendor::where(['vendor_name' => "Institute vendor"])->first();
                        if (Vendor::where(['vendor_name' => "Institute vendor"])->exists()){
                            $bookStockHistory->vendor_id        = $vendor->id;
                        }
                        else{
                            $dummyVenor = new Vendor();
                            $dummyVenor->vendor_name = "Institute vendor";
                            $dummyVenor->status = "active";
                            $dummyVenor->save();
                            $bookStockHistory->vendor_id        = $dummyVenor->id;
                        }
                    } else {
                        $bookStockHistory->vendor_id = $vendorid->id;
                    }

                    $bookStockHistory->bsh_entry_date = Carbon::now()->format('Y-m-d');
                    if ($row[5] == null) {
                        $bookStockHistory->bsh_quantity = 1;
                    } else {
                        $bookStockHistory->bsh_quantity = $row[5];
                    }
                    if ($row[8] == null) {
                        $bookStockHistory->book_unit_price = 1;
                    } else {
                        $bookStockHistory->book_unit_price = $row[8];
                    }
                    /*if($request->bookDiscountInOption === 'percent')
                    {
                        $bookStockHistory->bsh_discount_in_percentage = $request->bookDiscount;
                    }
                    if($request->bookDiscountInOption === 'inr')
                    {
                        $bookStockHistory->bsh_discount_in_amount = $request->bookDiscount;
                    }*/
                    if ($row[9] == null) {
                        $bookStockHistory->bsh_total_price = 1;
                    } else {
                        $bookStockHistory->bsh_total_price = $bookStockHistory->bsh_quantity * $bookStockHistory->book_unit_price;
                    }
                    /*   $bookStockHistory->bsh_remarks     = $request->bookStockRemarks;

                       if($request->hasFile('invoiceCopy'))
                       {
                           $bookStockHistory->bsh_invoice_copy = $invoiceCopyFileName;
                       }*/
                    //    dd($bookStockHistory);
                    $bookStockHistory->save();


                    for ($i = 0; $i <= $row[5]; $i++) {
                        $newBookCopies = new BookCopy;
                        $newBookCopies->book_copy_unique_id = MyHelper::transactionId('book_copy', 5, $bookStock->book_stock_ref_id_prefix);
                        $newBookCopies->bsh_id = $bookStockHistory->bsh_id;
                        $newBookCopies->book_id = $book->book_id;
                        $newBookCopies->book_copy_status = 'available';
                        //    dd($newBookCopies);
                        $newBookCopies->save();
                    }

                }
                else{
                    $check2 = false;
                    if (Book::where([
                        'book_title' => $row[2],
                    ])->exists()) {
                        $check2 = true;
                    }
                    if (!$check2) {
                        $bookCategory = BookCategory::where(['book_cat_name' => $row[1]])->first();
                        $bookCategorydummy = BookCategory::where(['book_cat_name' => "Institute Book Category"])->first();
                        $publisher = Publisher::where(['p_name' => $row[3]])->first();

                        $file = pathinfo(storage_path('/public/library/books/cover_photo/book issue.svg'), PATHINFO_EXTENSION);
                        $coverPhotoFileName = uniqid() . '.' . $file;
                        // dd($coverPhotoFileName);

                        $book = new Book();
                        $book->book_title = $row[2];
                        if ($row[1] == null) {
                            if (BookCategory::where(['book_cat_name' => "Institute Book Category"])->exists()) {
                                $book->book_category_id = $bookCategorydummy->id;
                            }
                            else {
                                $dummyCategory = new BookCategory();
                                $dummyCategory->book_cat_name = "Institute Book Category";
                                $dummyCategory->status = "active";
                                $dummyCategory->save();

                                $book->book_category_id = $dummyCategory->id;
                            }
                        }
                        else{
                            if ($bookCategory == null) {
                                $Category = new BookCategory();
                                $Category->book_cat_name = $row[1];
                                $Category->status = "active";
                                $Category->save();
                                $book->book_category_id = $Category->id;
                            }
                            else{
                                $book->book_category_id = $bookCategory->id;
                            }
                        }

                        $book->book_type = "hard_copy";
                        $book->book_cover = isset($coverPhotoFileName) ? $coverPhotoFileName : NULL;
                        $book->book_isbn = $row[4];
                        if ($publisher == null) {
                            $Pub = new Publisher();
                            $Pub->p_name = $row[3];
                            $Pub->save();
                            $book->publisher_id = $Pub->id;
                        }
                        else{
                            $book->publisher_id = $publisher->id;
                        }
                        /*  $book->book_soft_copy   = null;
                          $book->book_e_pub       = null;
                          $book->book_description = null;
                          $book->book_remarks     = null;*/
                        $book->book_status = "available";
                        //  dd($book);
                        $book->save();
                        ++$this->count;


                        $author = \App\models\Book\Author::where(['a_name' => "Institute Author"])->first();
                        $authorid = \App\models\Book\Author::where(['a_name' => $row[6]])->first();

                        $bookAuthorsToSave = new BookAuthor();
                        $bookAuthorsToSave->book_id = $book->book_id;
                        if ($row[6] == null) {
                            if (\App\models\Book\Author::where(['a_name' => "Institute Author"])->exists()) {
                                $bookAuthorsToSave->author_id = $author->id;
                            } else {
                                $dummyAuthorsToSave = new \App\models\Book\Author;
                                $dummyAuthorsToSave->a_name = "Institute Author";
                                $dummyAuthorsToSave->status = "active";
                                $dummyAuthorsToSave->save();

                                $bookAuthorsToSave->author_id = $dummyAuthorsToSave->id;
                            }
                        }
                        else {
                            $bookAuthorsToSave->author_id = $authorid->id;
                        }
                        // dd($bookAuthorsToSave);
                        $bookAuthorsToSave->save();


                        $bookStock = new BookStock();
                        $bookStock->book_id = $book->book_id;
                        //  $bookStock->book_stock_ref_id_prefix = $request->bookCopyUniqueIdPrefix;
                        //   dd($bookStock);
                        $bookStock->save();


                        $bookStockHistory = new BookStockHistory();
                        $bookStockHistory->book_stock_id = $bookStock->book_stock_id;

                        $vendorid = Vendor::where(['vendor_name' => $row[7]])->first();
                        if ($row[7] == null) {
                            $vendor = Vendor::where(['vendor_name' => "Institute vendor"])->first();
                            if (Vendor::where(['vendor_name' => "Institute vendor"])->exists()){
                                $bookStockHistory->vendor_id        = $vendor->id;
                            }
                            else{
                                $dummyVenor = new Vendor();
                                $dummyVenor->vendor_name = "Institute vendor";
                                $dummyVenor->status = "active";
                                $dummyVenor->save();
                                $bookStockHistory->vendor_id        = $dummyVenor->id;
                            }
                        } else {
                            $bookStockHistory->vendor_id = $vendorid->id;
                        }

                        $bookStockHistory->bsh_entry_date = Carbon::now()->format('Y-m-d');
                        if ($row[5] == null) {
                            $bookStockHistory->bsh_quantity = 1;
                        } else {
                            $bookStockHistory->bsh_quantity = $row[5];
                        }
                        if ($row[8] == null) {
                            $bookStockHistory->book_unit_price = 1;
                        } else {
                            $bookStockHistory->book_unit_price = $row[8];
                        }
                        /*if($request->bookDiscountInOption === 'percent')
                        {
                            $bookStockHistory->bsh_discount_in_percentage = $request->bookDiscount;
                        }
                        if($request->bookDiscountInOption === 'inr')
                        {
                            $bookStockHistory->bsh_discount_in_amount = $request->bookDiscount;
                        }*/
                        if ($row[9] == null) {
                            $bookStockHistory->bsh_total_price = 1;
                        } else {
                            $bookStockHistory->bsh_total_price = $bookStockHistory->bsh_quantity * $bookStockHistory->book_unit_price;
                        }
                        /*   $bookStockHistory->bsh_remarks     = $request->bookStockRemarks;

                           if($request->hasFile('invoiceCopy'))
                           {
                               $bookStockHistory->bsh_invoice_copy = $invoiceCopyFileName;
                           }*/
                        //    dd($bookStockHistory);
                        $bookStockHistory->save();


                        for ($i = 0; $i <= $row[5]; $i++) {
                            $newBookCopies = new BookCopy;
                            $newBookCopies->book_copy_unique_id = MyHelper::transactionId('book_copy', 5, $bookStock->book_stock_ref_id_prefix);
                            $newBookCopies->bsh_id = $bookStockHistory->bsh_id;
                            $newBookCopies->book_id = $book->book_id;
                            $newBookCopies->book_copy_status = 'available';
                            //    dd($newBookCopies);
                            $newBookCopies->save();
                        }
                    }
                    else{
                        $this->notSaved[]  =  ++$key;
                    }
                }
            }

        }
    }
    public function getRowCount(): int{
        return $this->count;
    }

    public function getNotSavedCount(): array {
        return $this->notSaved;
    }
}
