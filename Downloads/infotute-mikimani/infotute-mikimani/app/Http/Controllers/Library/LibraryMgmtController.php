<?php

namespace App\Http\Controllers\Library;

use App\Exports\Exportlibrary;
use App\Http\Controllers\Controller;
use App\Imports\Importlibrary;
use App\Login;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceModuleAccountFee;
use App\models\Library\BookIssue;
use App\models\Library\BookIssueCart;
use App\models\Library\BookIssueMaster;
use App\models\Library\BookWishList;
use App\models\Library\LibrarySettings;
use App\models\Asset\Vendor;
use App\models\Book\Author;
use App\models\Book\Book;
use App\models\Book\BookAuthor;
use App\models\Book\BookCategory;
use App\models\Book\Publisher;
use App\models\DynamicField;
use App\models\DynamicFieldGroupLink;
use App\models\DynamicFieldValues;
use App\models\DynamicGroup;
use App\models\FieldOption;
use App\models\FieldRule;
use App\models\FieldType;
use App\models\FieldValidation;
use App\models\GroupType;
use App\models\Library\BookCopy;
use App\models\Library\BookStock;
use App\models\Library\BookStockHistory;
use App\models\Library\BookCopyCondition;
use App\models\Library\LibraryMember;
use App\models\Students\AdmittedStudent;
use App\models\Students\StudentInsert;
use App\Services\MyHelper;
use Carbon\Carbon;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Milon\Barcode\DNS1D;
use Milon\Barcode\DNS2D;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class LibraryMgmtController extends Controller{

    private $currentSessionId;
    private $count;
    public function __construct(){
        $this->middleware(function ($request, $next) {
            $this->currentSessionId = Session::get('acc_session');
//            dd($this->currentSessionId,Session::get('acc_session'));
            if ( $this->currentSessionId==null){
//                dd('ss');
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
//            dd($this->currentSessionId);
            MyHelper::checkOnline($this->user);
            return $next($request);
        });
    }

    public function printBarcode(Request $request){
        //dd($request->all());
        if ($request->exists('book_copy')){
            $bookId = Hashids::decode($request->book_id)[0];
            $book_copies_ids    =   $request->book_copy;
            $bookCopyDetails = Book::join('book_copies','book_copies.book_id','books.book_id')
                ->join('book_stock_histories as bsh','bsh.bsh_id','book_copies.bsh_id')
                ->join('vendors','vendors.id','bsh.vendor_id')
                ->select('books.*','book_copies.book_copy_id','book_copies.book_copy_unique_id','bsh.book_unit_price')
                ->whereIn('book_copies.book_copy_id',$book_copies_ids)
                ->groupBy('book_copies.book_copy_id')
                ->get();
            $book_authors   =   Author::join('book_authors as book_auth','authors.id','=','book_auth.author_id')
                                ->where([
                                    'book_auth.book_id' =>$bookId
                                ])
                                ->select('authors.a_name')
                                ->get();
            //dd($book_authors);
            $data   =   [
                'bookCopyDetails'   =>  $bookCopyDetails,
                'book_authors'      =>  $book_authors
            ];
            return view('library.books.copies.print_barcode',$data);
        }
        else{
            return redirect()->back()->with('error','Please select atleast one book copy');
        }
    }

    public function saveVendorBookStockView(Request $request){
        //dd($request->all());
        $myValidator    =   Validator::make($request->all(),[
            'vendorName'     => 'required|unique:vendors,vendor_name',
            'vendorEmail'    => 'required|email',
            'vendorPhone'    => 'required|numeric',
            'vendorType'     => 'required',
            'vendorAddress'  => 'required',
        ]);
        if($myValidator->passes()) {
            $newVendor    =   new Vendor;
            $newVendor->vendor_name  =  $request->vendorName;
            $newVendor->email        =  $request->vendorEmail;
            $newVendor->phone        =  $request->vendorPhone;
            $newVendor->vendor_type  =  $request->vendorType;
            $newVendor->address      =  $request->vendorAddress;
            if ($newVendor->save()) {
                $vendor    =   [
                    'v_name'    => $newVendor->vendor_name,
                    'v_id'      => Hashids::encode($newVendor->id),
                ];
                return \response()->json([
                    'status'    => "success",
                    'message'   => "Vendor added successfully",
                    'vendor'    => $vendor
                ]);
            } else {
                return \response()->json([
                    'status'  => "error",
                    'message' => "unsuccessful"
                ]);
            }
        }
        else{
            return response()->json([
                'status' => "error",
                'message' => "validation fails",
                'errors'  => $myValidator->errors()->all()
            ]);
        }
    }

    public function saveAuthorBookView(Request $request){
        //dd($request->all());
        $myValidator    =   Validator::make($request->all(),[
            'author'            => 'required|unique:authors,a_name',
            /*'authorDetails'     => 'required',*/
        ]);
        if($myValidator->passes()) {
            $rand = "A-" . (int)mt_rand(100000, 999999);
            if (Author::where('a_code', $rand)->exists())
            {
                return \response()->json([
                    'status' => "error",
                    'message' => "Author code exists"
                ]);
            }
            else
            {
                $saveAuth = New Author();
                $saveAuth->a_name  = $request->author;
                $saveAuth->a_code  = $rand;
                $saveAuth->details = $request->authorDetails;
                $saveAuth->status  = 'active';
                if ($saveAuth->save()) {
                    $auth    =   [
                        'a_name'    => $saveAuth->a_name,
                        'a_id'      => Hashids::encode($saveAuth->id),
                    ];
                    return \response()->json([
                        'status'    => "success",
                        'message'   => "Author added successfully",
                        'author'    => $auth
                    ]);
                } else {
                    return \response()->json([
                        'status'    => "error",
                        'message'   => "unsuccessful"
                    ]);
                }
            }
        }
        else{
            return response()->json([
                'status' => "error",
                'message' => "validation fails",
                'errors'  => $myValidator->errors()->all()
            ]);
        }
    }

    public function saveCategoryBookView(Request $request){
        //dd($request->all());
        $myValidator    =   Validator::make($request->all(),[
            'category'  => 'required|unique:book_categories,book_cat_name',
           /* 'categoryDetails'     => 'required',*/
        ]);
        if($myValidator->passes()) {
            $saveCat = new BookCategory();
            $saveCat->book_cat_name    = $request->category;
            //$saveCat->book_cat_type     = $request->categoryType;
            $saveCat->book_cat_details = $request->details;
            $saveCat->book_cat_status  = 'finalized';
            $saveCat->status           = 'active';
            if ($saveCat->save()) {
                $cat    =   [
                    'c_name'    => $saveCat->book_cat_name,
                    'c_id'      => Hashids::encode($saveCat->id),
                ];
                return \response()->json([
                    'status'    => "success",
                    'message'   => "Category added successfully",
                    'category'  => $cat
                ]);
            } else {
                return \response()->json([
                    'status' => "error",
                    'message' => "unsuccessful"
                ]);
            }
        }
        else{
            return response()->json([
                'status' => "error",
                'message' => "validation fails",
                'errors'  => $myValidator->errors()->all()
            ]);
        }
    }

    public function savePublisherBookView(Request $request){
        //dd($request->all());
        $myValidator    =   Validator::make($request->all(),[
            'pub_name'  => 'required|min:3|max:185|unique:publishers,p_name',
            /*'phone'     => 'required|numeric|unique:publishers,p_phone',
            'email'     => 'required|email|unique:publishers,p_email',
            'address'   => 'max:2000',
            'note'      => 'max:4000',*/
        ]);
        if($myValidator->passes()) {
            $savePub = New Publisher();
            $savePub->p_name = $request->pub_name;
            $savePub->p_phone = $request->phone;
            $savePub->p_email = $request->email;
            $savePub->p_address = $request->address;
            $savePub->p_note = $request->note;
            $savePub->status = 'active';
            if ($savePub->save()) {
                $pub    =   [
                    'p_name'    => $savePub->p_name,
                    'p_id'      => Hashids::encode($savePub->id),
                ];
                return \response()->json([
                    'status' => "success",
                    'message' => "Publisher added successfully",
                    'publisher' => $pub
                ]);
                /*toast('Publisher successfully added','success')->autoclose(10000);
                return redirect()->back();*/
            } else {
                return \response()->json([
                    'status' => "error",
                    'message' => "unsuccessful"
                ]);
                /*toast('There is some problem, Please try again','error')->autoclose(10000);
                return redirect()->back();*/
            }
        }
        else{
            return response()->json([
                'status' => "error",
                'message' => "validation fails",
                'errors'  => $myValidator->errors()->all()
            ]);
        }
    }

    // all publisher list
    public function getAllPublisher()
    {
        $allPublisher = Publisher::where('status',"active")->get();

        $data = ['publishers' => $allPublisher];

    //    return view('library.books.publisher.index')->with($data);
        return view('library.books.publisher.index_new')->with($data);
    }

    // save new publisher
    public function addPublisherPost(Request $request)
    {
        $request->validate([
            'publisherName'  => 'required|min:3|max:185|unique:publishers,p_name',
           /* 'phoneNo'        => 'required',
            'email'          => 'required|email|unique:publishers,p_email',
            'address'        => 'max:2000',
            'additionalNote' => 'max:4000',*/
        ]);

        /*if ($request->phoneNo != null or $request->phoneNo != '') {
            $request->validate([
                'phoneNo' => 'digits_between:10,10',
            ]);
        }
        if ($request->email != null or $request->email != '') {
            $request->validate([
                'email' => 'email',
            ]);
        }*/

        $savePub = New Publisher();
        $savePub->p_name    = $request->publisherName;
        $savePub->p_phone   = $request->phoneNo;
        $savePub->p_email   = $request->email;
        $savePub->p_address = $request->address;
        $savePub->p_note    = $request->additionalNote;
        $savePub->status    = 'active';
        if ($savePub->save())
        {
            /*toast('Publisher successfully added','success')->autoclose(10000);*/
            return redirect()->back()->with([
                'success'   =>  "Publisher successfully added"
            ]);
        }
        else
        {
           /* toast('There is some problem, Please try again','error')->autoclose(10000);*/
            return redirect()->back()->with([
                'error'   =>  "There is some problem, Please try again"
            ]);
        }

    }

    //publisher details ajax
    public function publisherDetail(Request $request)
    {
        //dd($request->all());
        $publisher = Publisher::where('id', $request->id)->first();

        $data = ['publisher' => $publisher];

        return $data;
    }

    // edit publisher details
    public function editPublisherDetails(Request $request)
    {
        $request->validate([
            'publisherId'    => 'required|exists:publishers,id',
            'publisherName'  => 'required|min:3|max:185',
            /*'phoneNo'        => 'nullable|min:10|max:10|regex:[^[6-9]\d{9}$]',
            'email'          => 'nullable|email',
            'address'        => 'max:2000',
            'additionalNote' => 'max:4000',*/
            'status'         => 'required|in:active,inactive',
        ]);

        if (Publisher::where('p_name', $request->publisherName)->where('id', '<>', $request->publisherId)->exists())
        {
            toast('Publisher name already exists, Please try again','error')->autoclose(10000);
            return redirect()->route('all-publisher-get');
        }
        else
        {
            $updatePub = Publisher::where('id',$request->publisherId)->first();

            /*if ($updatePub->p_phone != $request->phoneNo)
            {
                $request->validate([
                    'phoneNo' => 'unique:publishers,p_phone'
                ]);
            }
            if ($updatePub->p_email != $request->email) {
                $request->validate([
                    'email' => 'unique:publishers,p_email'
                ]);
            }*/

            $updatePub->p_name    = $request->publisherName;
            $updatePub->p_phone   = $request->phoneNo;
            $updatePub->p_email   = $request->email;
            $updatePub->p_address = $request->address;
            $updatePub->p_note    = $request->additionalNote;
            $updatePub->status    = $request->status;
            if ($updatePub->update())
            {
                /*toast('Publisher successfully Updated','success')->autoclose(10000);*/
                return redirect()->back()->with([
                    'success'   =>  "Publisher successfully Updated"
                ]);
            }
            else
            {
                /*toast('There is some problem, Please try again','error')->autoclose(10000);*/
                return redirect()->back()->with([
                    'error'   =>  "There is some problem, Please try again"
                ]);
            }
        }

    }

    // delete publisher
    public function deletePublisherDetails(Request $request)
    {
        $request->validate([
            'publisherId' => 'required|exists:publishers,id',
        ]);

        // publisher id present book table then give error msg else delete
        if(Book::where(['publisher_id' => $request->publisherId])->exists())
        {
//            return redirect()->back()->with('fail', 'Books assigned with publisher, You cannot delete publisher');
            return response([
                'status' => 'fail'
            ]);
        }
        else
        {
            Publisher::where('id',$request->publisherId)->delete();
            return response([
                'status' => 'deleted'
            ]);
//            return redirect()->back()->with('success', 'Publisher successfully deleted');
        }

    }

    //delete book copy //issue with fk book copy condition  // check if flow correct
    public function deleteBookCopy(Request $request)
    {
        $request->validate([
            'copyId' => 'required|exists:book_copies,book_copy_id'
        ]);

        if(BookCopy::where(['book_copy_id' => $request->copyId])->exists())  //if book copy exists
        {
            if(!BookCopyCondition::where('book_copy_id',$request->copyId)->exists())
            {
                $copyStatus = BookCopy::where(['book_copy_id' => $request->copyId])->pluck('book_copy_status')->first();

                if($copyStatus == 'issued' || BookIssue::where(['book_copies_id' => $request->copyId])->where('bi_status','<>','returned')->exists())
                {
//                    return redirect()->back()->with('fail', 'Book copy issued. Cannot be deleted!!');

                    return response([
                        'status' => 'issued'
                    ]);
                }
                else
                {
                    BookCopy::where('book_copy_id', $request->copyId)->delete();
                    return response([
                        'status' => 'deleted'
                    ]);
//                    return redirect()->back()->with('fail','Book copy deleted successfully');
                }
            }
            else
            {
                return response([
                    'status' => 'repairing'
                ]);

//                return redirect()->back()->with('fail', 'Book copy damaged or sent for repairing. Cannot be deleted!!');
            }

        }
        else
        {
            return response([
                'status' => 'not_exist'
            ]);

//            return redirect()->back()->with('fail', 'Book copy does not exists');
        }
    }

    // get all author list
    public function getAllAuthorList()
    {
        $allAuthor = Author::where('status',"active")->get();

        $data = ['authors' => $allAuthor];

    //    return view('library.books.author.index')->with($data);
        return view('library.books.author.index_new')->with($data);

    }

    // save new author
    public function addAuthorPostSave(Request $request)
    {
        $request->validate([
            'authorName' => 'required|min:3|max:185',
            /*'details'    => 'max:4000',*/
        ]);

        $rand = "A-" . (int)mt_rand(100000, 999999);

        if (Author::where('a_code', $rand)->exists())
        {
           /* toast('There is some problem, Please try again','error')->autoclose(10000);*/
            return redirect()->back()->with([
                'error'   =>  "There is some problem, Please try again"
            ]);
        }
        else
        {
            $saveAuth = New Author();
            $saveAuth->a_name  = $request->authorName;
            $saveAuth->a_code  = $rand;
            $saveAuth->details = $request->details;
            $saveAuth->status  = 'active';
            if ($saveAuth->save())
            {
                /*toast('Author successfully added','success')->autoclose(10000);*/
                return redirect()->back()->with([
                    'success'   =>  "Author successfully added"
                ]);
            }
            else
            {
                /*toast('There is some problem, Please try again','error')->autoclose(10000);*/
                return redirect()->back()->with([
                    'error'   =>  "There is some problem, Please try again"
                ]);
            }
        }

    }

    //get author details ajax
    public function authorDetails(Request $request)
    {
        $author = Author::where('id', $request->id)->first();

        $data = ['author' => $author];

        return $data;
    }

    // edit author details
    public function editAuthorDetails(Request $request)
    {

        $request->validate([
            'authorId'      => 'required|exists:authors,id',
            'authorName'    => 'required|min:3|max:185',
            /*'authorDetails' => 'max:4000',*/
            'status'        => 'required|in:active,inactive',
        ]);

        $updateAuth = Author::where('id', $request->authorId)->first();
        $updateAuth->a_name  = $request->authorName;
        $updateAuth->details = $request->authorDetails;
        $updateAuth->status  = $request->status;
        if ($updateAuth->update())
        {
            /*toast('Author successfully Updated','success')->autoclose(10000);*/
            return redirect()->back()->with([
                'success'   =>  "Author successfully added"
            ]);
        }
        else
        {
            /*toast('There is some problem, Please try again','error')->autoclose(10000);*/
            return redirect()->back()->with([
                'error'   =>  "There is some problem, Please try again"
            ]);
        }


    }

    // delete author
    public function deleteAuthorDetails(Request $request)
    {
        $request->validate([
            'authorId' => 'required|exists:authors,id',
        ]);

//        dd($request->all());
//         Author id present book table then give error msg else delete
        if(BookAuthor::where(['author_id'=> $request->authorId])->exists())
        {
            return response([
                'status' => 'fail'
            ]);
//            return redirect()->back()->with('fail', 'Books assigned with Author, You cannot delete Author');
        }
        else
        {
            Author::where('id',$request->authorId)->delete();
            return response([
                'status' => 'deleted'
            ]);
//            return redirect()->back()->with('success', 'Author successfully deleted');
        }
    }

    // get all book category list
    public function getAllBookCategory()
    {
        $allBookCategory = BookCategory::get();

        $data = ['bookCat' => $allBookCategory];

      //  return view('library.books.category.index')->with($data);
        return view('library.books.category.index_new')->with($data);
    }

    // Save  book category
    public function addBookCategorySave(Request $request)
    {
        $request->validate([
            'category' => 'required|min:3|max:185|unique:book_categories,book_cat_name',
//            'categoryType' => 'required',
            /*'details' => 'max:4000',*/
        ]);
        $saveCat = new BookCategory();
        $saveCat->book_cat_name    = $request->category;
//        $saveCat->book_cat_type     = $request->categoryType;
        $saveCat->book_cat_details = $request->details;
        $saveCat->book_cat_status  = 'finalized';
        $saveCat->status           = 'active';

        if ($saveCat->save())
        {
            /*toast('Book category successfully added','success')->autoclose(10000);*/
            return redirect()->back()->with([
                'success'   =>  "Book category successfully added"
            ]);
        }
        else
        {
            /*toast('There is some problem, Please try again','error')->autoclose(10000);*/
            return redirect()->back()->with([
                'error'   =>  "There is some problem, Please try again"
            ]);
        }
    }

    // update book category details
    public function editBookCategoryPost(Request $request)
    {
        $request['catId'] = Hashids::decode($request->catId)[0];

        $request->validate([
            'catId'           => 'required|exists:book_categories,id',
            'category'        => 'required|min:3|max:185',
//            'categoryType'        => 'required',
           /* 'categoryDetails' => 'max:4000',*/
            'catStatus'       => 'required|in:draft,finalized',
            'status'          => 'required|in:active,inactive',
        ]);


        if (BookCategory::where('book_cat_name', $request->category)->where('id', '<>', $request->catId)->exists())
        {
            /*toast('Book category already exist','error')->autoclose(10000);*/
            return redirect()->back()->with([
                'error'   =>  "Book category already exist"
            ]);
        }
        else
        {
            $editCat = BookCategory::where('id', $request->catId)->first();
            $editCat->book_cat_name    = $request->category;
//            $editCat->book_cat_type     = $request->categoryType;
            $editCat->book_cat_details = $request->categoryDetails;
            $editCat->book_cat_status  = $request->catStatus;
            $editCat->status           = $request->status;
            if ($editCat->update())
            {
                /*toast('Book category successfully updated','success')->autoclose(10000);*/
                return redirect()->back()->with([
                    'success'   =>  "Book category successfully added"
                ]);
            }
            else
            {
                /*toast('There is some problem, Please try again','error')->autoclose(10000);*/
                return redirect()->back()->with([
                    'error'   =>  "There is some problem, Please try again"
                ]);
            }
        }


    }

    // delete book category details todo check with book details table and delete all group and field
    public function deleteBookCategoryGET(Request $request)
    {
        //todo delete related field if any
        $bookCatId = Hashids::decode($request->id)[0];

        if(Book::where(['book_category_id' => $bookCatId])->exists())
        {
            return response([
                'status' => 'fail'
            ]);
//            return redirect()->back()->with('fail', 'Books assigned with Category, You cannot delete Category');
        }
        else
        {
            BookCategory::where('id',$bookCatId)->delete();
            return response([
                'status' => 'deleted',
                'id' => $bookCatId
            ]);
//            return redirect()->back()->with('success', 'Category successfully deleted');
        }
    }

    // View dynamic Field Group for book category
    public function viewFieldGroupForBookCategoryGET($bookCatId)
    {
        $bookCatId = Hashids::decode($bookCatId)[0];

        $bookCategory = BookCategory::findOrFail($bookCatId);

        $groupType = GroupType::where('group_type', 'book_category')->first();

        $dynamicFieldGroupLink = DynamicFieldGroupLink::where(['linked_table_id' => $bookCatId, 'linked_table_name' => 'book_categories'])->first();

        if ($dynamicFieldGroupLink == null)
        {

            DB::beginTransaction();

            try {

                $dynamicGroup = new DynamicGroup();
                $dynamicGroup->group_type_id = $groupType->id;
                $dynamicGroup->group_name    = $bookCategory->book_cat_name . ' Custom Fields Group';
                $dynamicGroup->deletable     = 'no';
                $dynamicGroup->status        = 'active';
                $dynamicGroup->save();

                $dynamicFieldGroupLink = new DynamicFieldGroupLink();
                $dynamicFieldGroupLink->linked_table_id      = $bookCategory->id;
                $dynamicFieldGroupLink->linked_table_name    = 'book_categories';
                $dynamicFieldGroupLink->fk_dynamic_groups_id = $dynamicGroup->id;

                $dynamicFieldGroupLink->save();

            } catch (\Exception $e) {

                DB::rollback();
                throw $e;

            }

            DB::commit();

        }
        else
        {
            $dynamicGroup = DynamicGroup::findOrFail($dynamicFieldGroupLink->fk_dynamic_groups_id);
        }

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
//            ->where('dynamic_groups.group_type_id',$groupType->id)
            ->where('dynamic_groups.id', $dynamicFieldGroupLink->fk_dynamic_groups_id)
            ->select('field_validations.validator_name', 'df.position', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type')
            ->orderBy('df.position', 'ASC')
            ->get();

        $data = [
            'fieldType'       => FieldType::all(),
            'fieldRule'       => FieldRule::all(),
            'fieldOptions'    => FieldOption::all(),
            'dynamicField'    => $dynamicField,
            'fieldValidation' => FieldValidation::all(),
            'dynamicGroup'    => $dynamicGroup
        ];

        return view('library.books.category.field_group', $data);
    }

    // View Book ist
    public function viewAllBookListANY(Request $request){
        /*$barcode = DNS1D::getBarcodeSVG('4445645656', 'PHARMA2T');*/

        //$bookList = Book::join('book_copies as bc','bc.book_id','books.book_id')
        $bookList = Book::join('publishers','publishers.id','books.publisher_id')
            ->select(
                'books.*','publishers.p_name'
                /*DB::raw('count(bc.book_copy_id) as actual_stock'),
                DB::raw('count(CASE bc.book_copy_status when "available" then 1 else null end) as current_stock')*/

            )
            ->groupBy('books.book_id')
            ->get();

      //  dd($bookList);

        if(isset($request['searchBy']))
        {
            $request['searchBy'] = implode(' ',$request['searchBy']);
        }
        // for searching
        if(strstr($request['searchBy'],'book_name') || strstr($request['searchBy'],'all_searchable'))
        {
            $bookList = $bookList->orWhere('books.book_title','LIKE',"%$request->searchTerm%");
        }
        if(strstr($request['searchBy'],'author') || strstr($request['searchBy'],'all_searchable'))
        {
            $bookAuthorIdArray = BookAuthor::join('authors as a','a.id','book_authors.author_id')
                ->where('a.a_name','LIKE',"%$request->searchTerm%")
                ->pluck('book_authors.book_id');
            $bookList = $bookList->orWhereIn('books.book_id',$bookAuthorIdArray);
        }
        if(strstr($request['searchBy'],'publisher') || strstr($request['searchBy'],'all_searchable'))
        {
            $bookList = $bookList->orWhere('publishers.p_name','LIKE',"%".$request['searchTerm']."%");
        }
        if(strstr($request['searchBy'],'book_category') || strstr($request['searchBy'],'all_searchable'))
        {
            $bookCategoryIdArray = BookCategory::where('book_cat_name','LIKE',"%".$request['searchTerm']."%")
                ->pluck('book_categories.id');
            $bookList = $bookList->orWhereIn('book_category_id',$bookCategoryIdArray);
        }

        $bookList = $bookList->all();
//dd($bookList);
        $bookCategories = BookCategory::where('status', 'active')->get();
        $authorList     = Author::where('status', 'active')->get();
        $publisherList  = Publisher::where('status', 'active')->get();
       // $bookAuthorList = BookAuthor::all();
        foreach ($authorList as $key=>$author){
            $bookAuthorList = BookAuthor::where([
                'author_id' => $author->id
            ])->get();
            $authorList[$key]->authors=$bookAuthorList;
        }
       // dd($authorList);
        // dd($bookAuthorList);

        $associatedDynamicFields = MyHelper::getAssociatedDynamicFieldsByGroupType('book_category');

        $dynamicFieldGroupLinks = DynamicFieldGroupLink::join('book_categories', 'book_categories.id', 'dynamic_field_group_links.linked_table_id')
            ->where('dynamic_field_group_links.linked_table_name', 'book_categories')
            ->select('dynamic_field_group_links.linked_table_id as dynamic_book_cat_id', 'dynamic_field_group_links.fk_dynamic_groups_id')
            ->get();

        $vendorList = Vendor::select('id','vendor_name')->orderBy('vendor_name','ASC')->get();

        $data = [
            'bookList'               => $bookList,
            'bookCategories'         => $bookCategories,
            'authorList'             => $authorList,
            'publisherList'          => $publisherList,
           /* 'bookAuthorList'         => $bookAuthorList,*/
            'dynamicFieldGroupLinks' => $dynamicFieldGroupLinks,
            'vendorList' => $vendorList,
            /*'barcode' => $barcode*/
        ];

//        dd($bookList);
        foreach ($associatedDynamicFields as $key => $associatedDynamicField)
        {
            $data[$key] = $associatedDynamicField;
        }

        /*return view('library.books.list',$data);*/
        return view('library.books.list_new',$data);
    }

    // Ajax get book's (book category related) dynamic fields
    public function fetchBookDynamicFieldGroupGET(Request $request)
    {
        try
        {
            $request['refToShow'] = Hashids::decode($request->refToShow)[0];
        }
        catch (\Exception $e)
        {
            $request['refToShow'] = $request->refToShow;
        }
        $request->validate([
            'refToShow' => 'required|exists:book_categories,id'
        ]);

        $associatedDynamicFields = MyHelper::getAssociatedDynamicFieldsByGroupType('book_category');

        $dynamicFieldGroupLinks = DynamicFieldGroupLink::join('book_categories', 'book_categories.id', 'dynamic_field_group_links.linked_table_id')
            ->where([
                'dynamic_field_group_links.linked_table_name' => 'book_categories',
                'dynamic_field_group_links.linked_table_id' => $request->refToShow
            ])
            ->select('dynamic_field_group_links.linked_table_id as dynamic_book_cat_id', 'dynamic_field_group_links.fk_dynamic_groups_id')
            ->get();

        $data = [
            'dynamicFieldGroupLinks' => $dynamicFieldGroupLinks
        ];

        foreach ($associatedDynamicFields as $key => $associatedDynamicField)
        {
            $data[$key] = $associatedDynamicField;
        }

        $requestHtml = view('shared.dynamic_fields.fetch', $data)->render();

        return response()->json(['bookDynamicFieldGroup' => $requestHtml]);
    }

    // Add new book
    /*public function addNewBookPOST(Request $request)
    {
        //dd($request->all());
        $request['bookCategory'] = Hashids::decode($request->bookCategory)[0];
        $request['publisher'] = Hashids::decode($request->publisher)[0];

        $decodedBookAuthor = [];
        foreach ($request->bookAuthor as $bookAuthor)
        {
            $decodedBookAuthor[] = Hashids::decode($bookAuthor)[0];
        }
        $request['bookAuthor'] = $decodedBookAuthor;

        $request->validate([
            'bookTitle'    => 'required',
//            'bookDescription' => 'required',
            'bookAuthor.*' => 'required|exists:authors,id',
            'publisher'    => 'required',
            'coverPhoto'   => 'required|file|mimes:jpeg,png,jpg|max:2048',
//            'bookIsbn' => 'required',
            'bookCategory' => 'required|exists:book_categories,id',
            'bookType'     => 'required|in:hard_copy,digital,both',
            'softCopy'     => 'required_if:bookType,digital|mimes:jpeg,png,jpg,pdf|max:5120',
            'ePub'         => 'mimes:jpeg,png,jpg,pdf,epub|max:5120',
//            'bookRemarks' => '',
            'bookStatus'   => 'required|in:available,unavailable',
        ]);
        //dd('aa');

        // dynamic form disabled//
//        dd($request->all());
        //$dynamicFormData = $request->except('bookTitle', 'bookDescription', 'bookAuthor', 'publisher', 'coverPhoto', 'bookIsbn', 'bookCategory', 'bookType', 'softCopy', 'ePub', 'bookRemarks','bookStatus', '_token');

        //$dynamicFormDataRequest = new Request();
        //$dynamicFormDataRequest->replace($dynamicFormData);

//        if (!empty($dynamicFormData))
//        {
//            $dynamicFieldGroupLinkRefs = ['tableName' => 'book_categories', 'rowId' => $request->bookCategory];
//            // Validate dynamic fields
//            MyHelper::validateDynamicFields('book_category', $dynamicFormDataRequest, $dynamicFieldGroupLinkRefs);
//        }

        if($request->hasFile('coverPhoto'))
        {
            $coverPhotoFileName = uniqid().'.'.$request->coverPhoto->getClientOriginalExtension();
            if(!$request->file('coverPhoto')->storeAs('/public/library/books/cover_photo',$coverPhotoFileName))
            {
                toast('Failed to upload cover photo!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }
        }

        if($request->hasFile('softCopy'))
        {
            $softCopyFileName = uniqid().'.'.$request->softCopy->getClientOriginalExtension();
            if(!$request->file('softCopy')->storeAs('/public/library/books/soft_copy',$softCopyFileName))
            {
                toast('Failed to upload soft copy!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }
        }
        if($request->hasFile('ePub'))
        {
            $ePubFileName = uniqid().'.'.$request->ePub->getClientOriginalExtension();
            if(!$request->file('ePub')->storeAs('/public/library/books/e_pub',$ePubFileName))
            {
                toast('Failed to upload epub!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }
        }

        DB::beginTransaction();
        try
        {
            //dd('bb');
            // save book
            $book = new Book();
            $book->book_title       = $request->bookTitle;
            $book->book_category_id = $request->bookCategory;
            $book->book_type        = $request->bookType;
            $book->book_cover       = isset($coverPhotoFileName) ? $coverPhotoFileName :NULL;
            $book->book_isbn        = $request->bookIsbn;
            $book->publisher_id     = $request->publisher;
            $book->book_soft_copy   = isset($softCopyFileName)?$softCopyFileName:NULL;
            $book->book_e_pub       = isset($ePubFileName)?$ePubFileName:NULL;
            $book->book_description = $request->bookDescription;
            $book->book_remarks     = $request->bookRemarks;
            $book->book_status      = $request->bookStatus;
            $book->save();
            //dd('cc');

//            $dynamicFieldTableLinkRefs = ['tableName' => 'books', 'rowId' => $book->book_id];
//
//            $dynamicFilePath = '/public/library/books/dynamic_files/'.$book->book_id;
//            MyHelper::insertDynamicFieldValues($dynamicFormData, $dynamicFieldTableLinkRefs,$dynamicFilePath);

            // save book authors
            $bookAuthorsToSave = [];
            foreach ($request->bookAuthor as $bookAuthor)
            {
                $bookAuthorsToSave[]= [
                    'book_id'  => $book->book_id,
                    'author_id' => $bookAuthor
                ];
            }
            BookAuthor::insert($bookAuthorsToSave);
            //dd('dd');

        }
        catch (\Exception $e)
        {
            if($request->hasFile('coverPhoto') && isset($coverPhotoFileName))
            {
                Storage::delete('/public/library/books/cover_photo',$coverPhotoFileName);
            }
            if($request->hasFile('coverPhoto') && isset($softCopyFileName))
            {
                Storage::delete('/public/library/books/soft_copy',$softCopyFileName);
            }
            if($request->hasFile('coverPhoto') && isset($ePubFileName))
            {
                Storage::delete('/public/library/books/e_pub',$ePubFileName);
            }
            DB::rollBack();

            toast('Failed to save book information!!! Please try again.','error')->autoclose(10000);
            return Redirect::back();
        }
        DB::commit();
        toast('Book information successfully saved.','success')->autoclose(10000);
        //dd('gg');
        return Redirect::back();
    }*/

    public function addNewBookPOST(Request $request)
    {
     //   dd($request->all());
        $request['bookCategory'] = Hashids::decode($request->bookCategory)[0];
        $request['publisher'] = Hashids::decode($request->publisher)[0];

        $decodedBookAuthor = [];
        foreach ($request->bookAuthor as $bookAuthor)
        {
            $decodedBookAuthor[] = Hashids::decode($bookAuthor)[0];
        }
        $request['bookAuthor'] = $decodedBookAuthor;

        $request->validate([
            'bookTitle'    => 'required',
            'bookAuthor.*' => 'required|exists:authors,id',
            'publisher'    => 'required',
            'bookCategory' => 'required|exists:book_categories,id',
            'bookType'     => 'required|in:hard_copy,digital,both',
            /*'softCopy'     => 'required_if:bookType,digital|mimes:jpeg,png,jpg,pdf|max:5120',*/
        ]);

        if($request->hasFile('coverPhoto'))
        {
            $coverPhotoFileName = uniqid().'.'.$request->coverPhoto->getClientOriginalExtension();
            //dd($coverPhotoFileName);
            if(!$request->file('coverPhoto')->storeAs('/public/library/books/cover_photo',$coverPhotoFileName))
            {
                toast('Failed to upload cover photo!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }
          //  dd($coverPhotoFileName);
        }
        else{
            $file = pathinfo(storage_path('/public/library/books/cover_photo/book issue.svg'), PATHINFO_EXTENSION);
            $coverPhotoFileName = uniqid().'.'.$file;
           // dd($coverPhotoFileName);
        }

        /*  if($request->hasFile('softCopy'))
          {
              $softCopyFileName = uniqid().'.'.$request->softCopy->getClientOriginalExtension();
              if(!$request->file('softCopy')->storeAs('/public/library/books/soft_copy',$softCopyFileName))
              {
                  toast('Failed to upload soft copy!!! Please try again.','error')->autoclose(10000);
                  return Redirect::back();
              }
          }
          if($request->hasFile('ePub'))
          {
              $ePubFileName = uniqid().'.'.$request->ePub->getClientOriginalExtension();
              if(!$request->file('ePub')->storeAs('/public/library/books/e_pub',$ePubFileName))
              {
                  toast('Failed to upload epub!!! Please try again.','error')->autoclose(10000);
                  return Redirect::back();
              }
          }*/

//        DB::beginTransaction();
//        try
//        {
            //dd('bb');
            // save book
        $Requestbook = Book::where(['book_title' => $request->bookTitle])->first();
        if($Requestbook <> null) {
            if (!BookAuthor::where([
                'book_id' => $Requestbook->book_id,
                'author_id' => $request->bookAuthor
            ])->exists()) {
                $book = new Book();
                $book->book_title = $request->bookTitle;
                $book->book_category_id = $request->bookCategory;
                $book->book_type = $request->bookType;
                $book->book_cover = isset($coverPhotoFileName) ? $coverPhotoFileName : NULL;
                $book->book_isbn = $request->bookIsbn;
                $book->publisher_id = $request->publisher;
                $book->book_soft_copy = isset($softCopyFileName) ? $softCopyFileName : NULL;
                $book->book_e_pub = isset($ePubFileName) ? $ePubFileName : NULL;
                $book->book_description = $request->bookDescription;
                $book->book_remarks = $request->bookRemarks;
                $book->book_status = $request->bookStatus;
                //dd($book);
                $book->save();


                // save book authors
                $bookAuthorsToSave = [];
                foreach ($request->bookAuthor as $bookAuthor) {
                    $bookAuthorsToSave[] = [
                        'book_id' => $book->book_id,
                        'author_id' => $bookAuthor
                    ];
                }
                BookAuthor::insert($bookAuthorsToSave);
                //dd('dd');

                if ($request->bookDiscountInOption === 'percent' && $request->bookDiscount > 100) {
                    toast('Discount cannot be more than 100%', 'error')->autoclose(10000);
                    return Redirect::back();
                } else if ($request->bookDiscount < 100) {
                    if ($request->bookDiscountInOption === 'percent') {
                        $totalAmount = $request->bookQuantity * $request->bookUnitPrice - ($request->bookUnitPrice * $request->bookDiscount / 100);
                    } else if ($request->bookDiscountInOption === 'inr') {
                        $totalAmount = $request->bookQuantity * $request->bookUnitPrice - $request->bookDiscount;
                    }
                } elseif ($request->bookDiscount === 0) {
                    $totalAmount = $request->bookQuantity * $request->bookUnitPrice;
                }
                if ($request->hasFile('invoiceCopy')) {
                    $invoiceCopyFileName = uniqid() . '.' . $request->invoiceCopy->getClientOriginalExtension();
                    $request->invoiceCopy->storeAs('public/library/books/stocks/invoice/', $invoiceCopyFileName);
                }

                $bookStock = new BookStock();

                $bookStock->book_id = $book->book_id;
                if ($request->bookCopyUniqueIdPrefix == null) {
                    $Prefix = BookStock::where(['book_stock_ref_id_prefix' => "Institute"])->first();
                    if (BookStock::where(['book_stock_ref_id_prefix' => "Institute"])->exists()) {
                        $bookStock->book_stock_ref_id_prefix = $Prefix->book_stock_ref_id_prefix;
                    } else {
                        $dummyPrefix = new BookStock();
                        $dummyPrefix->book_id = $book->book_id;
                        $dummyPrefix->book_stock_ref_id_prefix = "Institute";
                        //dd($dummyPrefix);
                        $dummyPrefix->save();

                        $bookStock->book_stock_ref_id_prefix = $dummyPrefix->book_stock_ref_id_prefix;
                    }
                } else {
                    $bookStock->book_stock_ref_id_prefix = $request->bookCopyUniqueIdPrefix;
                }
                //   dd($bookStock);
                $bookStock->save();

                // add to book stock history
                $bookStockHistory = new BookStockHistory();
                $bookStockHistory->book_stock_id = $bookStock->book_stock_id;
                if ($request->vendor == null) {
                    $vendor = Vendor::where(['vendor_name' => "Institute vendor"])->first();
                    if (Vendor::where(['vendor_name' => "Institute vendor"])->exists()) {
                        $bookStockHistory->vendor_id = $vendor->id;
                    } else {
                        $dummyVenor = new Vendor();
                        $dummyVenor->vendor_name = "Institute vendor";
                        $dummyVenor->status = "active";
                        $dummyVenor->save();
                        $bookStockHistory->vendor_id = $dummyVenor->id;
                    }
                } else {
                    $request['vendor'] = Hashids::decode($request->vendor)[0];
                    $bookStockHistory->vendor_id = $request->vendor;
                }

                $bookStockHistory->bsh_entry_date = $request->stockEntryDate;

                if ($request->bookQuantity == 0) {
                    $bookStockHistory->bsh_quantity = 1;
                } else {
                    $bookStockHistory->bsh_quantity = $request->bookQuantity;
                }
                if ($request->bookUnitPrice == 0) {
                    $bookStockHistory->book_unit_price = 1;
                } else {
                    $bookStockHistory->book_unit_price = $request->bookUnitPrice;
                }

                if ($request->bookDiscountInOption === 'percent') {
                    $bookStockHistory->bsh_discount_in_percentage = $request->bookDiscount;
                }
                if ($request->bookDiscountInOption === 'inr') {
                    $bookStockHistory->bsh_discount_in_amount = $request->bookDiscount;
                }
                if ($totalAmount == 0) {
                    $bookStockHistory->bsh_total_price = 1;
                } else {
                    $bookStockHistory->bsh_total_price = $totalAmount;
                }
                $bookStockHistory->bsh_remarks = $request->bookStockRemarks;

                if ($request->hasFile('invoiceCopy')) {
                    $bookStockHistory->bsh_invoice_copy = $invoiceCopyFileName;
                }
                // dd($bookStockHistory);
                $bookStockHistory->save();

                $slNo = BookCopy::where('book_id', $request->bookTitle)->count();

                $bookCopiesToInsert = [];
                // dd($request->bookQuantity);
                for ($i = 1; $i <= $request->bookQuantity; $i++) {
                    $newBookCopies = new BookCopy;
                    $newBookCopies->book_copy_unique_id = MyHelper::transactionId('book_copy', 5, $bookStock->book_stock_ref_id_prefix);
                    $newBookCopies->bsh_id = $bookStockHistory->bsh_id;
                    $newBookCopies->book_id = $book->book_id;
                    $newBookCopies->book_copy_status = 'available';
                    //dd($newBookCopies);
                    $newBookCopies->save();
                }
            }
            else{
                return redirect()->back()->with([
                    'error'   =>  "Book name and Author name are already exists"
                ]);
            }
        }
        else{
            $book = new Book();
            $book->book_title = $request->bookTitle;
            $book->book_category_id = $request->bookCategory;
            $book->book_type = $request->bookType;
            $book->book_cover = isset($coverPhotoFileName) ? $coverPhotoFileName : NULL;
            $book->book_isbn = $request->bookIsbn;
            $book->publisher_id = $request->publisher;
            $book->book_soft_copy = isset($softCopyFileName) ? $softCopyFileName : NULL;
            $book->book_e_pub = isset($ePubFileName) ? $ePubFileName : NULL;
            $book->book_description = $request->bookDescription;
            $book->book_remarks = $request->bookRemarks;
            $book->book_status = $request->bookStatus;
            //dd($book);
            $book->save();


            // save book authors
            $bookAuthorsToSave = [];
            foreach ($request->bookAuthor as $bookAuthor) {
                $bookAuthorsToSave[] = [
                    'book_id' => $book->book_id,
                    'author_id' => $bookAuthor
                ];
            }
            BookAuthor::insert($bookAuthorsToSave);
            //dd('dd');

            if ($request->bookDiscountInOption === 'percent' && $request->bookDiscount > 100) {
                toast('Discount cannot be more than 100%', 'error')->autoclose(10000);
                return Redirect::back();
            } else if ($request->bookDiscount < 100) {
                if ($request->bookDiscountInOption === 'percent') {
                    $totalAmount = $request->bookQuantity * $request->bookUnitPrice - ($request->bookUnitPrice * $request->bookDiscount / 100);
                } else if ($request->bookDiscountInOption === 'inr') {
                    $totalAmount = $request->bookQuantity * $request->bookUnitPrice - $request->bookDiscount;
                }
            } elseif ($request->bookDiscount === 0) {
                $totalAmount = $request->bookQuantity * $request->bookUnitPrice;
            }
            if ($request->hasFile('invoiceCopy')) {
                $invoiceCopyFileName = uniqid() . '.' . $request->invoiceCopy->getClientOriginalExtension();
                $request->invoiceCopy->storeAs('public/library/books/stocks/invoice/', $invoiceCopyFileName);
            }

            $bookStock = new BookStock();

            $bookStock->book_id = $book->book_id;
            if ($request->bookCopyUniqueIdPrefix == null) {
                $Prefix = BookStock::where(['book_stock_ref_id_prefix' => "Institute"])->first();
                if (BookStock::where(['book_stock_ref_id_prefix' => "Institute"])->exists()) {
                    $bookStock->book_stock_ref_id_prefix = $Prefix->book_stock_ref_id_prefix;
                } else {
                    $dummyPrefix = new BookStock();
                    $dummyPrefix->book_id = $book->book_id;
                    $dummyPrefix->book_stock_ref_id_prefix = "Institute";
                    //dd($dummyPrefix);
                    $dummyPrefix->save();

                    $bookStock->book_stock_ref_id_prefix = $dummyPrefix->book_stock_ref_id_prefix;
                }
            } else {
                $bookStock->book_stock_ref_id_prefix = $request->bookCopyUniqueIdPrefix;
            }
            //   dd($bookStock);
            $bookStock->save();

            // add to book stock history
            $bookStockHistory = new BookStockHistory();
            $bookStockHistory->book_stock_id = $bookStock->book_stock_id;
            if ($request->vendor == null) {
                $vendor = Vendor::where(['vendor_name' => "Institute vendor"])->first();
                if (Vendor::where(['vendor_name' => "Institute vendor"])->exists()) {
                    $bookStockHistory->vendor_id = $vendor->id;
                } else {
                    $dummyVenor = new Vendor();
                    $dummyVenor->vendor_name = "Institute vendor";
                    $dummyVenor->status = "active";
                    $dummyVenor->save();
                    $bookStockHistory->vendor_id = $dummyVenor->id;
                }
            } else {
                $request['vendor'] = Hashids::decode($request->vendor)[0];
                $bookStockHistory->vendor_id = $request->vendor;
            }

            $bookStockHistory->bsh_entry_date = $request->stockEntryDate;

            if ($request->bookQuantity == 0) {
                $bookStockHistory->bsh_quantity = 1;
            } else {
                $bookStockHistory->bsh_quantity = $request->bookQuantity;
            }
            if ($request->bookUnitPrice == 0) {
                $bookStockHistory->book_unit_price = 1;
            } else {
                $bookStockHistory->book_unit_price = $request->bookUnitPrice;
            }

            if ($request->bookDiscountInOption === 'percent') {
                $bookStockHistory->bsh_discount_in_percentage = $request->bookDiscount;
            }
            if ($request->bookDiscountInOption === 'inr') {
                $bookStockHistory->bsh_discount_in_amount = $request->bookDiscount;
            }
            if ($totalAmount == 0) {
                $bookStockHistory->bsh_total_price = 1;
            } else {
                $bookStockHistory->bsh_total_price = $totalAmount;
            }
            $bookStockHistory->bsh_remarks = $request->bookStockRemarks;

            if ($request->hasFile('invoiceCopy')) {
                $bookStockHistory->bsh_invoice_copy = $invoiceCopyFileName;
            }
            // dd($bookStockHistory);
            $bookStockHistory->save();

            $slNo = BookCopy::where('book_id', $request->bookTitle)->count();

            $bookCopiesToInsert = [];
            // dd($request->bookQuantity);
            for ($i = 1; $i <= $request->bookQuantity; $i++) {
                $newBookCopies = new BookCopy;
                $newBookCopies->book_copy_unique_id = MyHelper::transactionId('book_copy', 5, $bookStock->book_stock_ref_id_prefix);
                $newBookCopies->bsh_id = $bookStockHistory->bsh_id;
                $newBookCopies->book_id = $book->book_id;
                $newBookCopies->book_copy_status = 'available';
                //dd($newBookCopies);
                $newBookCopies->save();
            }
        }
   //     }
   //     catch (\Exception $e)
     //   {
            /*if($request->hasFile('coverPhoto') && isset($coverPhotoFileName))
            {
                Storage::delete('/public/library/books/cover_photo',$coverPhotoFileName);
            }
            if($request->hasFile('coverPhoto') && isset($softCopyFileName))
            {
                Storage::delete('/public/library/books/soft_copy',$softCopyFileName);
            }
            if($request->hasFile('coverPhoto') && isset($ePubFileName))
            {
                Storage::delete('/public/library/books/e_pub',$ePubFileName);
            }*/
//            DB::rollBack();
//
//            /*toast('Failed to save book information!!! Please try again.','error')->autoclose(10000);*/
//            return redirect()->back()->with([
//                'error'   =>  "Failed to save book information!!! Please try again."
//            ]);
//        }
//       // DB::commit();
        /*toast('Book information successfully saved.','success')->autoclose(10000);*/
        return redirect()->back()->with([
            'success'   =>  "Book information successfully saved"
        ]);
    }

    //edit book copy details
    public function editBookCopyDetails(Request $request)
    {
//        $copy = BookCopy::where(['book_copy_id'=> $request->copyId])->first();
//        $data = ['copy' => $copy];
//        $data['status'] = 'success';
//        return response()->json($data);

    }

    public function getBookDetailsGET(Request $request)
    {
        $request['bookRef'] = Hashids::decode($request->bookRef)[0];

        $bookDetails = Book::join('publishers','publishers.id','books.publisher_id')
            ->join('book_categories','book_categories.id','books.book_category_id')
            ->where('books.book_id',$request->bookRef)
            ->select('books.*','publishers.p_name','book_categories.book_cat_name','book_categories.id as book_cat_id')
            ->first();

        $bookAuthorList = Author::join('book_authors','book_authors.author_id','authors.id')
            ->where('book_authors.book_id',$request->bookRef)
            ->select('authors.id','authors.a_name')
            ->get()
            ->toArray();

//        $bookAuthorsCSV = implode(', ',$bookAuthorList);

        $dynamicFieldContentsOriginal = DynamicField::join('field_types', 'dynamic_fields.field_type_id', '=', 'field_types.id')
            ->join('dynamic_field_values','dynamic_field_values.dynamic_field_id','dynamic_fields.id')
            ->leftjoin('field_rules as fr', 'fr.id', 'dynamic_fields.field_rule_id')
            ->where(['dynamic_field_values.reference_id' => $bookDetails->book_id, 'dynamic_field_values.reference_table' => 'books'])
            ->select('field_types.field_type','fr.rule_type','dynamic_fields.id','dynamic_fields.label_name','dynamic_field_values.dynamic_field_value')
            ->get()
            ->toArray();

        $dynamicFieldContentsOptions = array_filter($dynamicFieldContentsOriginal,function($dFCOpt)
        {
            if(in_array($dFCOpt['field_type'],['select','checkbox','radio']))
            {
                return $dFCOpt;
            }
            return false;
        });

        $dfIdArrayForSearchingFieldOption = [];
        $dfIdArrayForSearchingFieldValueId = [];
        foreach ($dynamicFieldContentsOptions as $dFCOForDFId)
        {
            $dfIdArrayForSearchingFieldOption[]  = $dFCOForDFId['id'];
            $dfIdArrayForSearchingFieldValueId[] = $dFCOForDFId['dynamic_field_value'];
        }
        $dfIdArrayForSearchingFieldOption = array_unique($dfIdArrayForSearchingFieldOption);

        $fieldOptions = FieldOption::whereIn('dynamic_field_id',$dfIdArrayForSearchingFieldOption)
            ->whereIn('id',$dfIdArrayForSearchingFieldValueId)->get();

        $dynamicFieldContentsModified = [];

        foreach ($dynamicFieldContentsOriginal as $dFCO)
        {
            $optionValues = '';
            $hasOption = false;
            $prevParsedField = [];

            foreach ($fieldOptions as $option)
            {
                if($dFCO['id'] == $option->dynamic_field_id)
                {
                    $prevParsedField[]= $option->dynamic_field_id;
                    $hasOption = true;
                    $optionValues .= $option->option_name.', ';
                }
            }

            $optionValues = trim($optionValues,', ');
            if($hasOption)
            {
                $dFCO['dynamic_field_value'] = $optionValues;
                $dynamicFieldContentsModified[] = $dFCO;
            }
            else
            {
                $dynamicFieldContentsModified[] = $dFCO;
            }
        }

        $id = $request['bookRef'];
        $QrCode = "data:image/png;base64,".DNS2D::getBarcodePNG(strval($id), 'QRCODE');
        $barCode = "data:image/png;base64,".DNS1D::getBarcodePNG(strval($id), 'C39');
//        dd($barcode);

//        echo '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG('4', 'C39+',3,33,array(1,1,1), true) . '" alt="barcode"   />';

        $data = [
            'bookDetails' => $bookDetails,
            'bookAuthors' => $bookAuthorList,
            'dynamicFieldContents' => array_unique($dynamicFieldContentsModified,SORT_REGULAR),
            'dynamicFieldContentsOriginal' => $dynamicFieldContentsOriginal,
            'barcode' => $barCode,
            'QrCode' => $QrCode
        ];

        $data['status'] = 'success';
        return response()->json($data);
    }

    public function updateBookDetailsPOST(Request $request){

        $request['bookRef'] = Hashids::decode($request->bookRef)[0];

        $request->validate([
            'bookTitle'    => 'required',
//            'bookDescription' => 'required',
            'bookAuthor.*' => 'required|exists:authors,id',
            'publisher'    => 'required|exists:publishers,id',
//            'bookIsbn' => 'required',
            'bookCategory' => 'required|exists:book_categories,id',
            'bookType'     => 'required|in:hard_copy,digital,both',
//            'bookRemarks' => '',
            'bookStatus'   => 'required|in:available,unavailable',
            'bookRef'      => 'required|exists:books,book_id'
        ]);

        $bookToUpdate = Book::join('publishers','publishers.id','books.publisher_id')
            ->where('books.book_id',$request->bookRef)
            ->first();
//        $dynamicFilePath = '/public/library/books/dynamic_files/'.$bookToUpdate->book_id;

        if(!isset($bookToUpdate->book_cover))
        {
            $request->validate([
                'coverPhoto' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            ]);
        }
        if(!isset($bookToUpdate->book_soft_copy))
        {
            $request->validate([
                'softCopy' => 'required_if:bookType,digital|mimes:jpeg,png,jpg,pdf|max:5120',
            ]);
        }
        if(!isset($bookToUpdate->book_e_pub))
        {
            $request->validate([
                'ePub' => 'mimes:jpeg,png,jpg,pdf,epub|max:5120',
            ]);
        }

//        $dynamicFormData = $request->except('bookRef','bookTitle', 'bookDescription', 'bookAuthor', 'publisher', 'coverPhoto', 'bookIsbn', 'bookCategory', 'bookType', 'softCopy', 'ePub', 'bookRemarks','bookStatus', '_token');

//        $dynamicFormDataRequest = new Request();
//        $dynamicFormDataRequest->replace($dynamicFormData);

//        if (!empty($dynamicFormData))
//        {
//            $dynamicFieldGroupLinkRefs = ['tableName' => 'book_categories', 'rowId' => $request->bookCategory];
//            // Validate dynamic fields
//            MyHelper::validateDynamicFields('book_category', $dynamicFormDataRequest, $dynamicFieldGroupLinkRefs);
//        }

        if($request->hasFile('coverPhoto'))
        {
            $coverPhotoFileName = uniqid().'.'.$request->coverPhoto->getClientOriginalExtension();
            if(!$request->file('coverPhoto')->storeAs('/public/library/books/cover_photo',$coverPhotoFileName)){

                toast('Failed to upload cover photo!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }
        }

        if($request->hasFile('softCopy'))
        {
            $softCopyFileName = uniqid().'.'.$request->softCopy->getClientOriginalExtension();
            if(!$request->file('softCopy')->storeAs('/public/library/books/soft_copy',$softCopyFileName)){
                toast('Failed to upload soft copy!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }
        }
        if($request->hasFile('ePub'))
        {
            $ePubFileName = uniqid().'.'.$request->ePub->getClientOriginalExtension();
            if(!$request->file('ePub')->storeAs('/public/library/books/e_pub',$ePubFileName)){
                toast('Failed to upload epub!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }
        }
        DB::beginTransaction();
        try
        {
            $savedAuthorId = BookAuthor::join('authors','authors.id','book_authors.author_id')
                ->where('book_authors.book_id',$bookToUpdate->book_id)
                ->pluck('book_authors.author_id')
                ->toArray();

            if(!empty(array_diff_assoc($request->bookAuthor,$savedAuthorId)))
            {
                /* Remove previous data */
                BookAuthor::where('book_id',$request->bookRef)->whereIn('author_id',$savedAuthorId)->delete();
                // Prepare new data
                $authorDataToInsert = [];
                foreach ($request->bookAuthor as $authorId)
                {
                    $authorDataToInsert[] = [
                        'book_id' => $request->bookRef,
                        'author_id' => $authorId,
                        'created_at' => Carbon::now(),
                    ];
                }

                // Insert new data
                BookAuthor::insert($authorDataToInsert);
            }

            $dynamicFieldTableLinkRefs = ['tableName' => 'books', 'rowId' => $bookToUpdate->book_id];
            // get filename to delete
//            $previousFilesToDelete = DynamicFieldValues::join('dynamic_fields','dynamic_fields.id','dynamic_field_values.dynamic_field_id')
//                ->join('field_types','field_types.id','dynamic_fields.field_type_id')
//                ->where([
//                    'dynamic_field_values.reference_id' => $bookToUpdate->book_id,
//                    'dynamic_field_values.reference_table' => $dynamicFieldTableLinkRefs['tableName'],
//                    'field_types.field_type' => 'file'
//                ])
//                ->whereIn('dynamic_field_values.dynamic_field_id',array_keys($dynamicFormData))
//                ->pluck('dynamic_field_values.dynamic_field_value');

            // Remove previous dynamic field data as per array_keys($dynamicFormData)
//            if(DynamicFieldValues::where(['reference_id' => $bookToUpdate->book_id,'reference_table' => $dynamicFieldTableLinkRefs['tableName'] ])
//                    ->whereIn('dynamic_field_id',array_keys($dynamicFormData))
//                    ->delete() && !empty($previousFilesToDelete))
//            {
//                foreach ($previousFilesToDelete as $previousFile)
//                {
//                    Storage::delete($dynamicFilePath.'/'.$previousFile);
//                }
//            }

            // Update dynamic fields
//            $insertDynamicFieldValues = MyHelper::insertDynamicFieldValues($dynamicFormData, $dynamicFieldTableLinkRefs,$dynamicFilePath);

            // update book
            $bookToUpdate->book_title       = $request->bookTitle;
            $bookToUpdate->book_category_id = $request->bookCategory;
            $bookToUpdate->book_type        = $request->bookType;
            $bookToUpdate->book_cover       = isset($coverPhotoFileName) ? $coverPhotoFileName :$bookToUpdate->book_cover;
            $bookToUpdate->book_isbn        = $request->bookIsbn;
            $bookToUpdate->publisher_id     = $request->publisher;
            $bookToUpdate->book_soft_copy   = isset($softCopyFileName)?$softCopyFileName:$bookToUpdate->book_soft_copy;
            $bookToUpdate->book_e_pub       = isset($ePubFileName)?$ePubFileName:$bookToUpdate->book_e_pub;
            $bookToUpdate->book_description = $request->bookDescription;
            $bookToUpdate->book_remarks     = $request->bookRemarks;
            $bookToUpdate->book_status      = $request->bookStatus;
            $bookToUpdate->update();

        }
        catch(\Exception $e)
        {
//             dd($e);
            // remove uploaded dynamic field files if exists
//            if(!empty($insertDynamicFieldValues['savedFilesKeysNNames']))
//            {
//                foreach ($insertDynamicFieldValues['savedFilesKeysNNames'] as $key => $savedFileName)
//                {
//                    if(file_exists($dynamicFormData[$key]))
//                    {
//                        Storage::delete($dynamicFilePath,$savedFileName);
//                    }
//                }
//            }

            if($request->hasFile('coverPhoto') && isset($coverPhotoFileName))
            {
                Storage::delete('/public/library/books/cover_photo',$coverPhotoFileName);
            }
            if($request->hasFile('coverPhoto') && isset($softCopyFileName))
            {
                Storage::delete('/public/library/books/soft_copy',$softCopyFileName);
            }
            if($request->hasFile('coverPhoto') && isset($ePubFileName))
            {
                Storage::delete('/public/library/books/e_pub',$ePubFileName);
            }
            DB::rollBack();
            toast('Fail to update book details!!! Please try again.','error')->autoclose(10000);
            return Redirect::back();
        }

        DB::commit();
        toast('Book information successfully saved.','success')->autoclose(10000);
        return Redirect::back();
    }

    public function viewBookStockGET()
    {
        $bookList = Book::where('book_status','available')->select('book_id','book_title')->orderBy('book_title','ASC')->get();

        $vendorList = Vendor::select('id','vendor_name')->orderBy('vendor_name','ASC')->get();
       /* $stockVendorList = BookStockHistory::join('vendors','vendors.id','book_stock_histories.vendor_id')
            ->select('vendors.vendor_name','book_stock_histories.book_stock_id')
            ->get();*/

        $bookStocksList = BookStock::join('books','books.book_id','book_stocks.book_id')
            ->join('book_stock_histories as bsh','bsh.book_stock_id','book_stocks.book_stock_id')
            ->select(
                'book_stocks.book_stock_id','books.book_id','books.book_title','book_stocks.book_stock_ref_id_prefix',
                DB::raw('SUM(bsh.bsh_quantity) as total_quantity'),
                DB::raw('SUM(bsh.bsh_total_price) as total_price'),
                DB::raw('MAX(bsh.created_at) as stock_entry_date')
            )
            ->groupBy('book_stocks.book_stock_id')
            ->orderBy('books.book_title')
            ->get();
//        dd($bookStocksList);
        $data = [
            'bookList'        => $bookList,
            'vendorList'      => $vendorList,
            /*'stockVendorList' => $stockVendorList,*/
            'bookStocksList'  => $bookStocksList,
        ];
      //  dd($data);
    //    return view('library.books.stock.index',$data);
        return view('library.books.stock.index_new',$data);
    }

    public function fetchBookStocksDataGET(Request $request)
    {

    }

    public function checkNShowBookStockQuantityGET($bookId)
    {
        $bookId = Hashids::decode($bookId)[0];
        $bookCopies = BookCopy::where('book_id',$bookId)->get()->count();

        if($bookCopies)
        {
            return response()->json(['status' => 'success','bookCopiesCount' => $bookCopies]);
        }
        else
        {
            return response()->json(['status' => 'fail']);
        }
    }

    public function addBookStockPOST(Request $request)
    {
        //dd($request->all());
        $request['bookTitle'] = Hashids::decode($request->bookTitle)[0];
        $request['vendor'] = Hashids::decode($request->vendor)[0];

        $request->validate([
            'bookTitle'            => 'required|exists:books,book_id',
            'vendor'               => 'required|exists:vendors,id',
            'stockEntryDate'       => 'required|date',
            'bookDiscountInOption' => 'required',
            'bookQuantity'         => 'required|numeric',
            'bookUnitPrice'        => 'required|numeric',
            'invoiceCopy'          => 'file|mimes:jpeg,png,jpg,pdf',
            'bookCopyUniqueIdPrefix'    =>  'required'
        ]);
        //dd('aa');
        if($request->bookDiscountInOption === 'percent' && $request->bookDiscount > 100)
        {
            toast('Discount cannot be more than 100%','error')->autoclose(10000);
            return Redirect::back();
        }
        else if($request->bookDiscount < 100)
        {
            if ($request->bookDiscountInOption === 'percent')
            {
                $totalAmount = $request->bookQuantity * $request->bookUnitPrice - ($request->bookUnitPrice * $request->bookDiscount / 100);
            }
            else if ($request->bookDiscountInOption === 'inr')
            {
                $totalAmount = $request->bookQuantity * $request->bookUnitPrice - $request->bookDiscount;
            }
        }
        elseif($request->bookDiscount === 0)
        {
            $totalAmount = $request->bookQuantity * $request->bookUnitPrice;
        }
        //dd('bb');

        if($request->hasFile('invoiceCopy'))
        {
            $invoiceCopyFileName = uniqid().'.'.$request->invoiceCopy->getClientOriginalExtension();
            $request->invoiceCopy->storeAs('public/library/books/stocks/invoice/',$invoiceCopyFileName);
        }

        $book       = Book::findOrFail($request->bookTitle);
        $vendor     = Vendor::findOrFail($request->vendor);
        $bookCode   = MyHelper::compressSentence($book->book_title);
        $vendorCode = MyHelper::compressSentence($vendor->vendor_name);


        DB::beginTransaction();

        try{
            //dd('ee');
            $bookPreviousStock = BookStock::where('book_id',$book->book_id)->first();
            // add to book stock
            //dd($bookPreviousStock);
            if($bookPreviousStock)
            {
                $bookStock = $bookPreviousStock;
            }
            else
            {
                $bookStock = new BookStock();
            }
            //dd('ff');
            $bookStock->book_id = $request->bookTitle;
            $bookStock->book_stock_ref_id_prefix = $request->bookCopyUniqueIdPrefix;
            //$bookStock->book_stock_ref_id_prefix = isset($request->bookCopyUniqueIdPrefix) ? $request->bookCopyUniqueIdPrefix : null;
            $bookStock->save();
            // add to book stock history
            $bookStockHistory = new BookStockHistory();
            $bookStockHistory->book_stock_id   = $bookStock->book_stock_id;
            $bookStockHistory->vendor_id       = $request->vendor;
            $bookStockHistory->bsh_entry_date  = $request->stockEntryDate;
            $bookStockHistory->bsh_quantity    = $request->bookQuantity;
            $bookStockHistory->book_unit_price = $request->bookUnitPrice;

            if($request->bookDiscountInOption === 'percent')
            {
                $bookStockHistory->bsh_discount_in_percentage = $request->bookDiscount;
            }
            if($request->bookDiscountInOption === 'inr')
            {
                $bookStockHistory->bsh_discount_in_amount = $request->bookDiscount;
            }
            $bookStockHistory->bsh_total_price = $totalAmount;
            $bookStockHistory->bsh_remarks     = $request->bookStockRemarks;

            if($request->hasFile('invoiceCopy'))
            {
                $bookStockHistory->bsh_invoice_copy = $invoiceCopyFileName;
            }
            $bookStockHistory->save();

            $slNo = BookCopy::where('book_id',$request->bookTitle)->count();

            $bookCopiesToInsert = [];
            for($i = 1; $i <= $request->bookQuantity; $i++)
            {
                /*if($bookStock->book_stock_ref_id_prefix)
                {
                    $bookCopyUniqueId = $bookStock->book_stock_ref_id_prefix.'/'.sprintf("%05d", ++$slNo);
                }
                else
                {
                    $bookCopyUniqueId = MyHelper::generateUniqueBookRefId($bookCode,$vendorCode,++$slNo);
                }*/
                /*$bookCopiesToInsert[] = [
                    'book_copy_unique_id' => $bookCopyUniqueId,
                    'bsh_id' => $bookStockHistory->bsh_id,
                    'book_id' => $request->bookTitle,
                    'book_copy_status' => 'available',
                    'created_at' => Carbon::now()
                ];*/
                $newBookCopies  =   new BookCopy;
                $newBookCopies->book_copy_unique_id =   MyHelper::transactionId('book_copy',5,$bookStock->book_stock_ref_id_prefix);
                $newBookCopies->bsh_id              =   $bookStockHistory->bsh_id;
                $newBookCopies->book_id             =   $request->bookTitle;
                $newBookCopies->book_copy_status    =   'available';
                $newBookCopies->save();
                //dd($newBookCopies);
            }

//            dd($bookCopiesToInsert);
            // add to book copies
            //BookCopy::insert($bookCopiesToInsert);

        }
        catch(\Exception $e)
        {
//            dd($e);
            if($request->hasFile('invoiceCopy') && isset($invoiceCopyFileName))
            {
                Storage::delete('public/library/books/stocks/invoice',$invoiceCopyFileName);
            }
            toast('Fail to add stock. Please try again.','error')->autoclose(10000);
            return Redirect::back();
        }
        DB::commit();
        toast('Book stock successfully added.','success')->autoclose(10000);
        return Redirect::back();

    }

    public function paginate($items, $perPage = 5, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    public function viewBookCopiesGET($status,$bookId,$bsid)
    {
//        dd(Request::capture());
//        $bsId = Hashids::decode($bsId)[0];
        $bookId = Hashids::decode($bookId)[0];

        $bookDetails = Book::join('publishers','publishers.id','books.publisher_id')
            ->where('books.book_id',$bookId)
            ->select('books.*','publishers.p_name')
            ->first();

        $bookAuthors = BookAuthor::join('authors','authors.id','book_authors.author_id')
            ->where('book_authors.book_id',$bookId)
            ->select('authors.*')
            ->get();

        $vendorList = Vendor::where('status','active')->get();

        $bookAuthorsCSV = '';
        foreach ($bookAuthors as $bookAuthor)
        {
            $bookAuthorsCSV .= $bookAuthor.', ';
        }

        $bookAuthorCSV = trim($bookAuthorsCSV,', ');

        $bookCopyCondition = DB::table('book_copies')
            ->join('book_copy_conditions','book_copy_conditions.book_copy_id','=','book_copies.book_copy_id')
            ->where('book_copies.book_id',$bookId)
            ->select('book_copy_conditions.*')
            ->get();

        if($status == "all")
        {
            //$bookCopyDetails = BookCopy::join('book_stocks as bs','bs.book_id','book_copies.book_id')
            $bookCopyDetails = BookCopy::join('book_stock_histories as bsh','bsh.bsh_id','book_copies.bsh_id')
                ->join('vendors','vendors.id','bsh.vendor_id')
                ->select('bsh.*','book_copies.book_copy_id','book_copies.book_copy_unique_id','book_copies.book_copy_status','vendors.vendor_name')
                ->where([
                    'book_copies.book_id'=>$bookId,
                    'bsh.book_stock_id'  =>  $bsid,
                    'book_copies.deleted_at'    =>  null
                ])
                ->groupBy('book_copies.book_copy_id')
                ->get();
                //->paginate(10);
         //   dd($bookCopyDetails);
        }
        elseif ($status == "damaged")
        {
            $bookCopyDetails = BookCopy::join('book_stocks as bs','bs.book_id','book_copies.book_id')
                ->join('book_stock_histories as bsh','bsh.book_stock_id','bs.book_stock_id')
                ->join('book_copy_conditions','book_copy_conditions.book_copy_id','=','book_copies.book_copy_id')
                ->join('vendors','vendors.id','bsh.vendor_id')
                ->select('bsh.*','book_copies.book_copy_id','book_copies.book_copy_unique_id','book_copies.book_copy_status','vendors.vendor_name')
                ->where([
                    'bs.book_id'=>$bookId,
                    'bsh.book_stock_id'  =>  $bsid,
                    'book_copies.deleted_at'    =>  null
                ])
                ->groupBy('book_copies.book_copy_id')
                ->get();
//                ->paginate(10);
        }
        else
        {
            /*$bookCopyDetails = BookCopy::join('book_stocks as bs','bs.book_id','book_copies.book_id')
                ->join('book_stock_histories as bsh','bsh.book_stock_id','bs.book_stock_id')*/
            $bookCopyDetails = BookCopy::join('book_stock_histories as bsh','bsh.bsh_id','book_copies.bsh_id')
                ->join('vendors','vendors.id','bsh.vendor_id')
                ->select('bsh.*','book_copies.book_copy_id','book_copies.book_copy_unique_id','book_copies.book_copy_status','vendors.vendor_name')
                ->where([
                    'book_copies.book_id'=>$bookId,'book_copy_status' => $status,'bsh.book_stock_id'  =>  $bsid,
                    'book_copies.deleted_at'    =>  null
                ])
                ->groupBy('book_copies.book_copy_id')
                ->get();
//            dd($bookCopyDetails);
                //->paginate(10);
        }



        $data = [
            'bookDetails'       => $bookDetails,
            'bookCopyDetails'   => $bookCopyDetails,
            //'bookCopyDetails'   => $this->paginate($bookCopyDetails),
            'bookAuthors'       => $bookAuthors,
            'bookAuthorCSV'     => $bookAuthorCSV,
            'vendorList'        => $vendorList,
            'bookCopyCondition' => $bookCopyCondition,
            'bsid'              =>  $bsid
        ];

//        dd($bookCopyDetails);
       /* return view('library.books.copies.index',$data);*/
        return view('library.books.copies.index_new',$data);
    }

    public function viewIssueReturnGET()
    {
        $data = [

        ];
        return view('',$data);
    }

    public function viewBookIssueANY(Request $request)
    {
  //      return view('library.books.issue.index');
        return view('library.books.issue.index_new');
    }

    public function searchBookToIssueGET(Request $request)
    {
        $searchTermToArray = explode(' ',$request->searchTerm);

        $bookList = Book::where('book_title','LIKE',"%$request->searchTerm%");

        foreach ($searchTermToArray as $subSearchTerm)
        {
            $bookList = $bookList->orWhere('book_title','LIKE',"%$subSearchTerm%");
        }

        $bookList = $bookList->select('book_id','book_title')->get();

        $bookCategoryList = BookCategory::where('book_cat_name','LIKE',"%$request->searchTerm%");

        foreach ($searchTermToArray as $subSearchTerm)
        {
            $bookCategoryList = $bookCategoryList->orWhere('book_cat_name','LIKE',"%$subSearchTerm%");
        }

        $bookCategoryList = $bookCategoryList->select('id as book_cat_id','book_cat_name')->get();

        $bookCopyList = BookCopy::where('book_copy_unique_id','LIKE',"%$request->searchTerm%")
            ->select('book_copy_unique_id')
            ->get();

        $authorList = Author::where('a_name','LIKE',$request->searchTerm);

        foreach ($searchTermToArray as $subSearchTerm)
        {
            $authorList = $authorList->orWhere('a_name','LIKE',"%$subSearchTerm%");
        }
        $authorList = $authorList->select('id','a_name')->get();

        $publisherList = Publisher::where('p_name','LIKE',$request->searchTerm);

        foreach ($searchTermToArray as $subSearchTerm)
        {
            $publisherList = $publisherList->orWhere('p_name','LIKE',"%$subSearchTerm%");
        }
        $publisherList = $publisherList->select('id','p_name')->get();

//        $data = [
//            'bookList'         => MyHelper::HashDbIds(['book_id'],$bookList),
//            'bookCopyList'     => $bookCopyList,
//            'bookCategoryList' => MyHelper::HashDbIds(['book_cat_id'],$bookCategoryList),
//            'authorList'       => MyHelper::HashDbIds(['id'],$authorList),
//            'publisherList'    => MyHelper::HashDbIds(['id'],$publisherList),
//        ];

        $data = [
            'bookList'         => $bookList,
            'bookCopyList'     => $bookCopyList,
            'bookCategoryList' => $bookCategoryList,
            'authorList'       => $authorList,
            'publisherList'    => $publisherList,
        ];

//        dd($data);

        return response()->json($data);
    }

    public function searchBookToIssueGET_Mixed(Request $request){

        $searchTermToArray = explode(' ',$request->searchTerm);

        $bookOrBookCopy = Book::join('book_copies as bc','bc.book_id','books.book_id')
            ->where('book_title','LIKE',"%$request->searchTerm%")
            ->orWhere('book_copy_unique_id','LIKE',"%$request->searchTerm%");

        foreach ($searchTermToArray as $subSearchTerm)
        {
            $bookOrBookCopy = $bookOrBookCopy->orWhere('book_title','LIKE',"%$subSearchTerm%");
        }

        $bookOrBookCopy = $bookOrBookCopy->select('books.book_id','book_title','book_copy_unique_id')
            ->get();

        return response()->json(MyHelper::hashDBIds(['book_id'],$bookOrBookCopy));
    }

    public function fetchBookInfoByRefNRefTypeGET(Request $request)
    {
        //dd($request->all());
        //$bookList = Book::from('books as b')
        $bookList = DB::table('books as b')
            ->join('book_categories as bcs','bcs.id','b.book_category_id')
            ->join('book_copies as bc','bc.book_id','b.book_id')
            ->join('publishers as p','p.id','b.publisher_id');


//        if($request->searchTermType !== 'book_copy')
//        {
//            $request['searchTerm'] = Hashids::decode($request->searchTerm)[0];
//        }

        switch ($request->searchTermType)
        {
            case 'book_copy':
                //$bookCopyDetails = BookCopy::from('book_copies as bc')
                $bookCopyDetails =DB::table('book_copies as bc')
                    ->join('books as b','b.book_id','bc.book_id')
                    ->join('book_categories as bcs','bcs.id','b.book_category_id')
                    ->join('publishers as p','p.id','b.publisher_id')
                    ->leftjoin('book_copy_conditions as bcc','bcc.book_copy_id','bc.book_copy_id')
                    ->where('book_copy_unique_id','LIKE',"%$request->searchTerm%")
                    ->select('b.*','p.p_name','bc.*','bcs.book_cat_name',
                        DB::raw('count(CASE bcc.is_active when "yes" then 1 else null end) as active_damage_count')
                    )
                    ->groupBy('bc.book_copy_id')
                    ->first()
                    ;

                //$authorList = Author::from('authors as a')
                $authorList = DB::table('authors as a')
                    ->join('book_authors as ba','ba.author_id','a.id')
                    ->where('ba.book_id',$bookCopyDetails->book_id)
                    ->select('a.a_name')
                    ->get();
                //dd($bookCopyDetails);
                $bookCopyDetails = (array)$bookCopyDetails;

//                $bookCopyDetails['book_copy_id_hashed']     = Hashids::encode($bookCopyDetails['book_copy_id']);
//                $bookCopyDetails['book_id_hashed']          = Hashids::encode($bookCopyDetails['book_id']);
//                $bookCopyDetails['publisher_id_hashed']     = Hashids::encode($bookCopyDetails['publisher_id']);
//                $bookCopyDetails['book_category_id_hashed'] = Hashids::encode($bookCopyDetails['book_category_id']);

                $bookCopyDetails['book_copy_id_hashed']     = $bookCopyDetails['book_copy_id'];
                $bookCopyDetails['book_id_hashed']          = $bookCopyDetails['book_id'];
                $bookCopyDetails['publisher_id_hashed']     = $bookCopyDetails['publisher_id'];
                $bookCopyDetails['book_category_id_hashed'] = $bookCopyDetails['book_category_id'];

                $data = [
                    'bookCopyDetails' => $bookCopyDetails,
                    'authorList' => $authorList
//                    'authorList' => MyHelper::hashDBIds(['author_id'],$authorList)
                ];
                break;

            case 'book_category':
                //dd($bookList);
                $bookList = $bookList->where('b.book_category_id',$request->searchTerm);
                break;

            case 'author':
                $bookAuthorIdArray = BookAuthor::where('author_id',$request->searchTerm)->pluck('book_id');
                $bookList = $bookList->whereIn('b.book_id',$bookAuthorIdArray);
                break;

            case 'publisher':
                $bookList = $bookList->where('b.publisher_id',$request->searchTerm);
                break;

            default:
                $bookList = $bookList->where('b.book_id',$request->searchTerm);
                break;
        }

//        dd($bookList);

        if($request->searchTermType !== 'book_copy')
        {
            //dd($bookList);
            $bookList = $bookList->select('b.*','p.p_name as publisher_name','bcs.book_cat_name',
                DB::raw('count(b.book_id) as total_book_count'),
                DB::raw('count(CASE bc.book_copy_status when "available" then 1 else null end) as available_book_count')
            )
                ->groupBy('b.book_id')
                ->get();
            $bookIdArray = [];

            foreach ($bookList as $book)
            {
                $bookIdArray[] = $book->book_id;
            }
            $bookAuthorList = BookAuthor::from('book_authors as ba')
                ->join('authors as a','a.id','ba.author_id')
                ->whereIn('ba.book_id',$bookIdArray)
                ->select('a.id as author_id','a.a_name','ba.book_id')
                ->get();
//            $data = [
//                'bookAuthorList' => MyHelper::hashDBIds(['author_id','book_id'],$bookAuthorList),
//                'bookList'       => MyHelper::hashDBIds(['book_id','publisher_id','book_category_id'],$bookList)
//            ];

            $data = [
                'bookAuthorList' => $bookAuthorList,
                'bookList'       => $bookList
            ];
        }
        return response()->json($data);
    }

    //fetch book copy to add to cart
    public function fetchBookCopyListByBookIdGET(Request $request)
    {
        //dd($request->bookId);
//        $request['bookId'] = Hashids::decode($request->bookId)[0];
        //$bookCopyList = BookCopy::from('book_copies as bc')
        $bookCopyList = DB::table('book_copies as bc')
            ->leftjoin('book_copy_conditions as bcc','bcc.book_copy_id','bc.book_copy_id')
            ->where('bc.book_id',$request['bookId'])
            ->select('bc.book_copy_status','bc.book_copy_unique_id','bc.book_copy_id','bcc.book_copy_condition',
                DB::raw('count(CASE bcc.is_active when "yes" then 1 else null end) as active_damage_count')
            )
            ->groupBy('book_copy_id')
            ->orderBy('book_copy_status','asc')
            ->orderBy('book_copy_id','asc')
            ->get();

//        return response()->json(MyHelper::hashDBIds(['book_copy_id'],$bookCopyList));
        return response()->json($bookCopyList);
    }

    //check if more than 1 book copy is available
    public function checkBookCopyMoreThanOne(Request $request)
    {
//        dd($request['bookCopyId']);
        $request['memberId']   = Hashids::decode($request->memberId)[0];
//        $request['bookCopyId'] = Hashids::decode($request->bookCopyId)[0];

        $bookId = BookCopy::where(['book_copy_id' => $request->bookCopyId])->pluck('book_id')->first();

        $bookCopyCount = BookCopy::where(['book_copy_status' => 'available','book_id' => $bookId])->count();

        //see if any other member has book in wishlist
        $getMemberPriority = BookWishList::where(['book_id' => $bookId])->where('lm_id','<>',$request->memberId)->get();

        $getMemberIssue = BookWishList::where(['book_id' => $bookId,'lm_id' => $request->memberId])->first();

        $need = false;


        if($getMemberIssue != null)
        {
            foreach($getMemberPriority as $mem)
            {
                if($mem->book_needed_on < $getMemberIssue->book_needed_on)
                {
                    $need = true;
                }
            }
        }



        if($bookCopyCount < 2 && $need == true)
        {
            return response([
                'status' => 'fail',
                'need' => $need,
                'message' => 'not enough copies available'
            ]);
        }
        else
        {
            return response([
                'status' => 'success',
                'need' => $need,
                'message' => 'enough book copies available'
            ]);
        }

    }

    //add book to cart
    public function addBookCopyToIssueCartGET(Request $request)
    {
        $request['memberId']   = Hashids::decode($request->memberId)[0];
//        $request['bookCopyId'] = Hashids::decode($request->bookCopyId)[0];

        // validate request
        $request->validate([
            'memberId'   => 'required|exists:library_members,lm_id',
            'bookCopyId' => 'required|exists:book_copies,book_copy_id',
        ]);

        // check if selected copy available
        $isBookCopyAvailable   = BookCopy::where([
            'book_copy_id'     => $request->bookCopyId,
            'book_copy_status' => 'available'
        ])->exists();

        if($isBookCopyAvailable)
        {
            $isLibSettingsAvailableForMemberType = array_key_exists(strtolower($request->memberType),Session::get('librarySettings'));

            if($isLibSettingsAvailableForMemberType)
            {
                $librarySettings = Session::get('librarySettings')[strtolower($request->memberType)];
            }
            else
            {
                $librarySettings = Session::get('librarySettings')['common'];
            }

            if(!$librarySettings)
            {
                return response()->json([
                    'status' => 'fail',
                    'message' => 'configure library settings first'
                ]);
            }

            // List of Book issued against for the member
            $alreadyIssuedBookList = MyHelper::getAlreadyIssuedBookByMemberId($request->memberId);

            // Selected member's bookIssueCart
            $currentBookIssueCart = BookIssueCart::where('lm_id',$request->memberId)->get();
            // check if exceeds max issue per day limit
            if($currentBookIssueCart->count() >= $librarySettings['maxBookAllowed'])
            {
                return response()->json([
                    'status' => 'fail',
                    'message' => 'Unable to add to cart as only '.$librarySettings['maxBookAllowed'].' books can be issued to a '.($isLibSettingsAvailableForMemberType ? $request->memberType : 'member').' per issue (i.e. with in 24 hr).'
                ]);
            }

            if($alreadyIssuedBookList->count() >= $librarySettings['maxBookOnHold'])
            {
                return response()->json([
                    'status' => 'fail',
                    'message' => 'Unable to add to cart as only '.$librarySettings['maxBookOnHold'].' books can be hold by a '.($isLibSettingsAvailableForMemberType ? $request->memberType : 'member').'.'
                ]);
            }

            //check if book already exists in cart for the selected member
            foreach ($currentBookIssueCart as $bookInCart)
            {
                if($bookInCart->book_copy_id == $request->bookCopyId && $bookInCart->lm_id == $request->memberId)
                {
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'This book is already added to the cart.'
                    ]);
                }
            }

            // add book copy to cart
            $bookIssueCart = new BookIssueCart();
            $bookIssueCart->book_copy_id = $request->bookCopyId;
            $bookIssueCart->lm_id = $request->memberId;

            if($bookIssueCart->save())
            {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Book successfully added to cart.'
                ]);
            }
            else
            {
                return response()->json([
                    'status' => 'fail',
                    'message' => 'Add to cart operation failed.'
                ]);
            }

        }
        else
        {
            return response()->json([
                'status' => 'fail',
                'message' => 'Book not available !!!'
            ]);
        }
    }

    public function refreshBookIssueCartGET(Request $request)
    {
        $request['memberId'] = Hashids::decode($request->memberId)[0];

        $isLibSettingsAvailableForMemberType = array_key_exists(strtolower($request->memberType),Session::get('librarySettings'));

        if($isLibSettingsAvailableForMemberType)
        {
            $maxDayToHoldABook = Session::get('librarySettings')[strtolower($request->memberType)]['maxDayToHoldABook'];
        }
        else
        {
            //dd(Session::get('librarySettings'));
            $maxDayToHoldABook = Session::get('librarySettings')['common']['maxDayToHoldABook'];
//            $maxDayToHoldABook = 7;
        }

        $returnDate = Carbon::now()->addDays($maxDayToHoldABook)->format('d-m-Y, g:i a');

        $bookIssueCart = BookIssueCart::from('book_issue_carts as bic')
            ->join('book_copies as bc','bc.book_copy_id','bic.book_copy_id')
            ->join('books as b','b.book_id','bc.book_id')
            ->where('bic.lm_id',$request->memberId)
            ->select('b.book_title','bc.book_copy_unique_id','bc.book_copy_id','bic_id')
            ->get();

        foreach ($bookIssueCart as  $bookIssue)
        {
            $bookIssue['returnDate'] = $returnDate;
        }

//        $data = [
//            'bookIssueCart' => MyHelper::hashDBIds(['book_copy_id','bic_id'],$bookIssueCart)
//        ];
        $data = [
            'bookIssueCart' => $bookIssueCart
        ];
        return response()->json($data);
    }

    public function removeBookFromCartGET(Request $request)
    {
//        dd($request->all());
//        $request['bicId'] = Hashids::decode($request->bicId)[0];
        if(BookIssueCart::where('bic_id',$request->bicId)->delete())
        {
            return response()->json([
                'status' => 'success',
                'message' => 'Book successfully removed from the cart.'
            ]);
        }
        else
        {
            return response()->json([
                'status' => 'fail',
                'message' => 'Failed to remove book from cart.'
            ]);
        }
    }

    public function issueBookGET(Request $request)
    {
        $request->memberId = Hashids::decode($request->memberId)[0];
        $request->bookCopyId = Hashids::decode($request->bookCopyId)[0];
    }

    //issue book from cart
    public function issueBooksFromBookCartPOST(Request $request)
    {
        $request['memberId'] = Hashids::decode($request->memberId)[0];

        $validator = Validator::make((array) $request->all(),[
            'memberId' => 'required|exists:library_members,lm_id'
        ]);

        if($validator->fails())
        {
            return response()->json(['errors' => json_encode($validator->messages())]);
        }

        $bookIdInCart = [];
        foreach($request->bookIssueCart as $bookInCart)
        {
            $bookInCart = (array) json_decode($bookInCart);
            $validator = Validator::make($bookInCart,[
                'book_copy_id'        => 'required|exists:book_copies,book_copy_id',
                'bic_id'              => 'required|exists:book_issue_carts,bic_id',
                'book_copy_unique_id' => 'required|exists:book_copies,book_copy_unique_id',
                'returnDate'          => 'date|after:'.Carbon::now()
            ]);

            if($validator->fails())
            {
                return response()->json(['errors' => json_encode($validator->messages())]);
            }

            $bookIdInCart[] = $bookInCart['book_copy_id'];
        }

        // check book if available
        $bookListInCart = BookCopy::whereIn('book_copy_id',$bookIdInCart)->get();

        $unavailableBooks = [];
        $availableBooks = [];
        if($bookListInCart->count())
        {
            foreach($bookListInCart as $bookListIn)
            {
                if($bookListIn->book_copy_status !== 'available')
                {
                    $unavailableBooks[] = $bookListIn->book_copy_unique_id;
                }
                else
                {
                    $availableBooks[] = $bookListIn->book_copy_unique_id;
                }
            }

            if(count($unavailableBooks) != 0)
            {
                if(count($unavailableBooks) > 1)
                {
                    $bookUnavailableMessage = 'Books with book ID '.implode(', ',$unavailableBooks).' are not available!!!';
                }
                else
                {
                    $bookUnavailableMessage = 'Book with book ID '.implode(', ',$unavailableBooks).' is not available!!!';
                }
                return response()->json([
                    'status' => 'fail',
                    'message' => $bookUnavailableMessage.' Please remove the book from cart.'
                ]);
            }
        }

        // Check if not in repair, stolen or lost state
        $checkBookCopyCondition = MyHelper::checkBookCopyConditionByBookCopyId($bookIdInCart);
        if(isset($checkBookCopyCondition['hasProblem']))
        {
            return response()->json([
                'status' => 'fail',
                'message' => $checkBookCopyCondition['message']
            ]);
        }

        // Check Book Issue condition
        $alreadyIssuedBookList = MyHelper::getAlreadyIssuedBookByMemberId($request->memberId);

        $isLibSettingsAvailableForMemberType = array_key_exists(strtolower($request->memberType),Session::get('librarySettings'));

        if($isLibSettingsAvailableForMemberType)
        {
            $librarySettings = Session::get('librarySettings')[strtolower($request->memberType)];
        }
        else
        {
            $librarySettings = Session::get('librarySettings')['common'];
        }


        $totalBookCount = $alreadyIssuedBookList->count()+count($request->bookIssueCart);

        $alreadyIssuedBookCountForToday = 0;
        foreach ($alreadyIssuedBookList as $alreadyIssuedBook)
        {
            if(Carbon::parse($alreadyIssuedBook->issued_on)->gte(Carbon::now()->subHours(24)))
            {
                $alreadyIssuedBookCountForToday++;
            }
        }

        $noOfBookCanBeIssued = max(0,$librarySettings['maxBookAllowed'] - max(0,$alreadyIssuedBookCountForToday));
        $noOfBookShouldBeRemovedFromCart = max(0,(count($request->bookIssueCart) - $noOfBookCanBeIssued));

        if($alreadyIssuedBookList->count() >= $librarySettings['maxBookOnHold'])
        {
            $extraMessage = '';
            if($noOfBookCanBeIssued && $noOfBookShouldBeRemovedFromCart)
            {
                $extraMessage = 'Only '.$noOfBookCanBeIssued.' more book can be issued. Please remove '.$noOfBookShouldBeRemovedFromCart.' book(s) from the cart.';
            }

            return response()->json([
                'status'  => 'fail',
                'message' => 'Cannot issue any more book as maximum book issue limit (book limit : '.$librarySettings['maxBookOnHold'].') reached.'.$extraMessage
            ]);
        }

        $noOfBookCanBeIssuedForHold = max(0,$librarySettings['maxBookOnHold'] - max(0,$alreadyIssuedBookList->count()));
        $noOfBookShouldBeRemovedFromCartForHold = max(0,(count($request->bookIssueCart) - $noOfBookCanBeIssuedForHold));

        if($alreadyIssuedBookList->count()+count($request->bookIssueCart) > $librarySettings['maxBookOnHold'])
        {
            $customMessage = 'Cannot issue any more book as maximum book on hold limit (book limit : '.$librarySettings['maxBookOnHold'].') reached.';

            if($noOfBookCanBeIssuedForHold && $noOfBookShouldBeRemovedFromCartForHold)
            {
                $customMessage = 'Cannot issue all the book as maximum book on hold limit (book limit : '.$librarySettings['maxBookOnHold'].') reached. Only '.$noOfBookCanBeIssuedForHold.' more book can be issued. Please remove '.$noOfBookShouldBeRemovedFromCartForHold.' book(s) from the cart.';
            }
            return response()->json([
                'status' => 'fail',
                'message' => $customMessage
            ]);
        }

        if($alreadyIssuedBookCountForToday+count($request->bookIssueCart) > $librarySettings['maxBookAllowed'])
        {

            $customMessage = 'Cannot issue any more book as maximum book per issue limit (book limit : '.$librarySettings['maxBookAllowed'].') reached.';

            if($noOfBookCanBeIssued && $noOfBookShouldBeRemovedFromCart)
            {
                $customMessage = 'Cannot issue all the book as maximum book per issue limit (book limit : '.$librarySettings['maxBookAllowed'].') reached. Only '.$noOfBookCanBeIssued.' more book can be issued. Please remove '.$noOfBookShouldBeRemovedFromCart.' book(s) from the cart.';
            }
            return response()->json([
                'status' => 'fail',
                'message' => $customMessage
            ]);
        }


//        die('!ok');

        DB::beginTransaction();

        try{
            $bimMaxId = BookIssueMaster::max('bim_id');
            $issueUniqueId = 'ISSUE/'.sprintf("%05d", ++$bimMaxId);

            $bookIssueMaster = new BookIssueMaster();
            $bookIssueMaster->bim_unique_id = $issueUniqueId;
            $bookIssueMaster->lm_id         = $request->memberId;
            $bookIssueMaster->im_remarks    = $request->bookIssueRemark;
            $bookIssueMaster->save();

            $bookIssueData = [];
            $bookCopyIdArray = [];
            foreach($request->bookIssueCart as $bookInCart)
            {
                $bookInCart = (array) json_decode((string)$bookInCart);
                $bookCopyIdArray[] = $bookInCart['book_copy_id'];
                $bookIssueData[] = [
                    'bim_id'           => $bookIssueMaster->bim_id,
                    'book_copies_id'     => $bookInCart['book_copy_id'],
                    'book_issued_from' => Carbon::now(),
                    'book_issued_to'   => Carbon::parse($bookInCart['returnDate'])->format('Y-m-d').' '.Carbon::now()->format('H:m:s'),
                    'bi_status'        => 'issued',
                    'created_at'       => Carbon::now(),
                ];
            }

            BookIssue::insert($bookIssueData);
            BookCopy::whereIn('book_copy_id',$bookCopyIdArray)->update(['book_copy_status' => 'issued']);
            BookIssueCart::where('lm_id',$request->memberId)->delete();
            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Book Successfully issued.']);

        }catch(\Exception $e){

            //dd($e);
            DB::rollBack();
            return response()->json(['status' => 'fail', 'message' => 'Unable to issue books from book cart. Please try again.']);
        }
    }

    public function fetchBookIssueHistoryOfMemberGET(Request $request)
    {
        $request->memberId = Hashids::decode($request->memberId)[0];

        $bookIssueHistory = BookIssueMaster::from('book_issue_masters as bim')
            ->join('book_issues as bi','bi.bim_id','bim.bim_id')
            ->join('book_copies as bc','bc.book_copy_id','bi.book_copies_id')
            ->join('books as b','b.book_id','bc.book_id')
            ->where([
                'bim.lm_id' => $request->memberId,
                'bc.book_copy_status' => 'issued',
                'bi.bi_status' => 'issued',
            ])
            ->select('bim.bim_unique_id','b.book_title','bc.book_copy_unique_id','bi.book_issued_from','bi.book_issued_to','bc.book_copy_status')
            ->groupBy('bc.book_copy_id')
            ->orderBy('bi.book_issued_from')
            ->get();

        $data = [
            'status' => 'success',
            'bookIssueHistory' => $bookIssueHistory
        ];

        return response()->json($data);
    }

    public function viewBookReturnGET()
    {
   //     return view('library.books.return.index');
        return view('library.books.return.index_new');
    }

    public function searchForBookReturnGET(Request $request)
    {
        //dd($request->all());
        $searchTermToArray = explode(' ',$request->searchTerm);

        // Search Book Copy first
        //$bookCopyList = BookCopy::from('book_copies as bc')
        $bookCopyList = DB::table('book_copies as bc')
            ->join('book_issues as bi','bi.book_copies_id','bc.book_copy_id')
            ->join('book_issue_masters as bim','bim.bim_id','bi.bim_id')
            ->select('bc.book_copy_unique_id','bc.book_copy_id')
            ->where([
                'bi_status' => 'issued' ,
                'book_copy_status' => 'issued'
            ])
            ->where('book_copy_unique_id','LIKE',"%$request->searchTerm%")
            ->groupBy('book_copy_id')
            ->get();
//        dd($bookCopyList);

        $filteredBookCopyList = [];
        foreach ($bookCopyList as $bookCopy){
            $filteredBookCopyList[] = [
                'prefix'    => 'ID :',
                'name'      => $bookCopy->book_copy_unique_id,
                'ref'       => Hashids::encode($bookCopy->book_copy_id)
            ];
        }

        return response()->json($filteredBookCopyList);
    }

    public function fetchBookInfoForReturnGET(Request $request)
    {
        $request['bookCopyId'] = Hashids::decode($request->bookCopyId)[0];

//        dd($request['bookCopyId']);

        //$bookCopyDetails = BookCopy::from('book_copies as bc')
        $bookCopyDetails = DB::table('book_copies as bc')
            ->join('books as b', 'b.book_id', 'bc.book_id')
            ->join('publishers as p', 'p.id', 'b.publisher_id')
            ->join('book_categories as b_cat', 'b_cat.id', 'b.book_category_id')
            ->join('book_issues as bi', 'bi.book_copies_id', 'bc.book_copy_id')
            ->join('book_issue_masters as bim', 'bim.bim_id', 'bi.bim_id')
            ->join('book_stock_histories as bsh', 'bsh.bsh_id', 'bc.bsh_id')
            ->select(
                'bc.book_copy_unique_id',
                'bc.book_copy_id',
                'bc.book_copy_status',
                'bim.lm_id',
                'b.book_id',
                'b.book_title',
                'b.book_isbn',
                'b.book_soft_copy',
                'b.book_e_pub',
                'b.book_description',
                'b_cat.book_cat_name',
                'bi.book_issued_from as issued_on',
                'bi.book_issued_to as should_return_on',
                'bi.bi_status',
                'bi.bi_remarks',
                'bim_unique_id',
                'p.p_name',
                'bsh.book_unit_price',
                'bi.bi_id'
            )
            ->where([
                'bi_status' => 'issued',
                'book_copy_status' => 'issued',
                'bi.book_copies_id' => $request->bookCopyId
            ])
            ->groupBy('book_copy_id')
            ->first();

        //dd($bookCopyDetails);

        if (!isset($bookCopyDetails)) {
            return false;
        }
        $bookCopyDetails = (array)$bookCopyDetails;
        $bookPenalty = 0;
        $date = Carbon::now()->format('Y-m-d h:i:s');
        if ($date > $bookCopyDetails['should_return_on']){
            $book_issued_to = Carbon::parse($bookCopyDetails['should_return_on'])->format('Y-m-d');
            $diffInDays =   Carbon::parse($book_issued_to)->diffInDays(Carbon::parse($date));
            $LibrarySettings = LibrarySettings::where(['ls_applicable_for' => "student"])->first();

            if ($LibrarySettings->penalty_in == "percent") {
                $bookPenalty = (($request->bookUnitPrice) - ($LibrarySettings->penalty_per_day)) / 100 * $diffInDays;
            } elseif ($LibrarySettings->penalty_in == "inr") {
                $bookPenalty = ($LibrarySettings->penalty_per_day) * $diffInDays;
            }
        }
        //dd($bookCopyDetails);
        $bookCopyDetails['lm_id_hashed'] = Hashids::encode($bookCopyDetails['lm_id']);
        $bookCopyDetails['book_copy_id_hashed'] = Hashids::encode($bookCopyDetails['book_copy_id']);
        $bookCopyDetails['book_id_hashed'] = Hashids::encode($bookCopyDetails['book_id']);
        $bookCopyDetails['bi_id_hashed'] = Hashids::encode($bookCopyDetails['bi_id']);
        $bookCopyDetails['bookPenalty'] = $bookPenalty;

        $memberDetails = MyHelper::getLibraryMemberDetailsById($bookCopyDetails['lm_id']);

        //$bookAuthors = BookAuthor::from('book_authors as ba')
        $bookAuthors = DB::table('book_authors as ba')
            ->join('authors as a','a.id','ba.author_id')
            ->where('ba.book_id',$bookCopyDetails['book_id'])
            ->pluck('a_name')
            ->toArray();

        $data = [
            'bookAuthors' => implode(', ',$bookAuthors),
            'bookCopyDetails' => $bookCopyDetails,
            'memberDetails' => $memberDetails
        ];
//dd($data);
        return response()->json($data);
    }

    public function submitBookReturnPOST(Request $request)
    {
     //   dd($request->all());
        $request['bIId'] = Hashids::decode($request->bIId)[0];

        $request->validate([
            'bookReturnDate'                    => 'required|date|max:20',
            'bookCondition'                     => 'required|in:fair,damaged,lost,stolen',
            'remarksOnBookCondition'            => 'max:1000',
            'penaltyOnBookCondition'            => 'max:12',
            'penaltyPaidForBookCondition'       => 'max:12',
            'latePenalty'                       => 'max:12',
            'latePenaltyPaid'                   => 'max:12',
            'remarksOnReturnedBook'             => 'max:1000',
            'sendBookForRepairOrSetAsAvailable' => 'in:repairing,available',
            'remarksOnRepairing'                => 'required_if:remarksOnRepairing,repairing',
            'bIId'                              => 'required|exists:book_issues,bi_id'
        ]);

        DB::beginTransaction();
        try
        {
            $date = Carbon::parse($request->bookReturnDate)->format('Y-m-d');
            $bookToReturn = BookIssue::join('book_issue_masters as bim','bim.bim_id','book_issues.bim_id')
                ->where('book_issues.bi_id',$request['bIId'])
                ->select('bim.lm_id','book_issues.*')
                ->first();

            $bookCopy = BookCopy::findOrFail($bookToReturn->book_copies_id);
            $book = Book::findOrFail($bookCopy->book_id);

            $bookCopyCondition = [];
            if($request->bookCondition !== 'fair')
            {
                // store book condition
                $bookCopyCondition                      = new BookCopyCondition();
                $bookCopyCondition->book_copy_id        = $bookToReturn->book_copies_id;
                $bookCopyCondition->bi_id               = $bookToReturn->bi_id;
                $bookCopyCondition->book_copy_condition = $request->bookCondition;
                $bookCopyCondition->bcc_remarks         = 'no remark';
                $bookCopyCondition->bcc_penalty         = $request->penaltyOnBookCondition;
                $bookCopyCondition->bcc_penalty_paid    = $request->penaltyPaidForBookCondition;
                $bookCopyCondition->lm_id               = $bookToReturn->lm_id;
               // dd($bookCopyCondition);
                $bookCopyCondition->save();

                $bookToReturn->bi_status    = $request->bookCondition;

                $bookCopy->book_copy_status = ($request->bookCondition === 'damaged') ? $request->sendBookForRepairOrSetAsAvailable : $request->bookCondition;

                if($request->sendBookForRepairOrSetAsAvailable === 'repairing')
                {

                    $bookCopySentForRepairing                      = new BookCopyCondition();
                    $bookCopySentForRepairing->for_bcc_id          = $bookCopyCondition->bcc_id;
                    $bookCopySentForRepairing->book_copy_id        = $bookToReturn->book_copy_id;
                    $bookCopySentForRepairing->bi_id               = $bookToReturn->bi_id;
                    $bookCopySentForRepairing->book_copy_condition = $request->sendBookForRepairOrSetAsAvailable;
                    $bookCopySentForRepairing->bcc_remarks         = $request->remarksOnRepairing;
                    $bookCopySentForRepairing->save();
                }

            }
            else
            {
                if($date > $bookToReturn->book_issued_to){
                    $book_issued_to = Carbon::parse($bookToReturn->book_issued_to)->format('Y-m-d');
                    $diffInDays =   Carbon::parse($book_issued_to)->diffInDays(Carbon::parse($date));
                    $LibrarySettings = LibrarySettings::where(['ls_applicable_for' => "student"])->first();
                   // dd($LibrarySettings);
                    $bookCopyCondition                      = new BookCopyCondition();
                    $bookCopyCondition->book_copy_id        = $bookToReturn->book_copies_id;
                    $bookCopyCondition->bi_id               = $bookToReturn->bi_id;
                    $bookCopyCondition->book_copy_condition = $request->bookCondition;
                    $bookCopyCondition->bcc_remarks         = 'no remark';
                    if($LibrarySettings->penalty_in == "percent"){
                        $amount = (($request->bookUnitPrice)-($LibrarySettings->penalty_per_day))/100*$diffInDays ;
                        $bookCopyCondition->bcc_penalty         = $amount;
                    }
                    elseif ($LibrarySettings->penalty_in == "inr"){
                        $amount = ($LibrarySettings->penalty_per_day)*$diffInDays ;
                        $bookCopyCondition->bcc_penalty         = $amount;
                    }
                    if($LibrarySettings->penalty_in == "percent"){
                        $amountpaid = (($request->bookUnitPrice)-($LibrarySettings->penalty_per_day))/100*$diffInDays ;
                        $bookCopyCondition->bcc_penalty_paid         = $amountpaid;
                    }
                    elseif ($LibrarySettings->penalty_in == "inr"){
                        $amountpaid = ($LibrarySettings->penalty_per_day)*$diffInDays ;
                        $bookCopyCondition->bcc_penalty_paid         = $amountpaid;
                    }
                    $bookCopyCondition->lm_id               = $bookToReturn->lm_id;
                    // dd($bookCopyCondition);
                    $bookCopyCondition->save();
                }
                $bookToReturn->bi_status    = 'returned';

                $bookCopy->book_copy_status = 'available';
            }

            $bookToReturn->book_return_date = Carbon::parse($request->bookReturnDate)->format('Y-m-d h:i:s');

            $bookToReturn->bi_return_remarks = $request->remarksOnReturnedBook;
            $bookToReturn->bi_penalty        = $request->latePenalty ?? null;
            $bookToReturn->bi_penalty_paid   = $request->latePenaltyPaid ?? null;
          //  dd($bookToReturn, $bookCopy);

            $bookToReturn->update();

            $bookCopy->update();

            $LibraryMember = LibraryMember::where([
                'lm_id' => $bookToReturn->lm_id,
                'lm_type' => "student",
            ])->first();

            $loginTable =   Login::where([
                'unique_id'   =>  $LibraryMember->lm_unique_id,
                'user_type'   =>  "student"
            ])->first();

            $FinanceModuleAccountFee = FinanceModuleAccountFee::where([
                'acc_sess_id' => $this->currentSessionId,
                'module_name' => "Library",
            ])->first();

            $Fees = FinanceFee::findOrFail($FinanceModuleAccountFee->fees_id);
            $FinanceFeeItem = FinanceFeeItem::where(['fees_id' => $Fees->id])->first();
            //
        //dd($bookCopyCondition);

        if($bookCopyCondition) {
            $new_invoice = new FinanceInvoice;
            $new_invoice->invoice_id = MyHelper::invoiceIdForAll();
            $new_invoice->fees_name = "Library Fine : " . ' ' . $book->book_title . '-' . $bookCopy->book_copy_unique_id;
            $new_invoice->fees_id = $Fees->id;
            $new_invoice->type = "student";
            $new_invoice->type_id = $loginTable->user_id;
            $new_invoice->invoice_date = Carbon::parse($request->bookReturnDate)->format('Y-m-d');
            $new_invoice->due_date = Carbon::parse($request->bookReturnDate)->format('Y-m-d');
            $new_invoice->tot_amount = $bookCopyCondition->bcc_penalty_paid;
            $new_invoice->tot_paid_amount = 0;
            $new_invoice->grand_total = $bookCopyCondition->bcc_penalty;
            $new_invoice->grand_discount = $request->discount_qty;
            $new_invoice->grand_tax = 0;
            $new_invoice->description = $Fees->description;
            $new_invoice->save();

            $newItem = new FinanceInvoiceItem;
            $newItem->invoice_id = $new_invoice->id;
            $newItem->item_name = $FinanceFeeItem->item_name;
            $newItem->item_description = $FinanceFeeItem->item_description;
            $newItem->rate = $bookCopyCondition->bcc_penalty;
            $newItem->qty = $FinanceFeeItem->qty;
            $newItem->original_tot = $bookCopyCondition->bcc_penalty;
            $newItem->tot_amt = $bookCopyCondition->bcc_penalty_paid;
            $newItem->discount = $request->discount_qty;
            $newItem->dis_type = $request->discountType;
            $newItem->fees_item_id = $FinanceFeeItem->id;
            //  dd($newItem);
            $newItem->save();
        }
            DB::commit();

            toast('Book returned successfully..','success')->autoclose(10000);
            return Redirect::back();
        }
        catch(\Exception $e)
        {
            //dd($e);
            toast('Failed to submit returned book!!! Please try again.','error')->autoclose(10000);
            return Redirect::back();
        }

    }

    public function fetchBookActiveDamageByBookIdGET(Request $request)
    {
        $request['bookCopyId'] = Hashids::decode($request->bookCopyId)[0];

        $bookActiveDamageList = BookCopyCondition::where([
            'book_copy_id'        => $request->bookCopyId,
            'is_active'           => 'yes',
            'book_copy_condition' => 'damaged'
        ])
            ->select('bcc_remarks as bookDamageDescription')
            ->get();

        return response()->json($bookActiveDamageList);
    }

    public function viewBookRequestGET()
    {
        $user = Auth::user();
        if ($user->user_type=="super_admin"){
            return redirect()->back()->with('error','Super Admin cant request book');
        }

        $member = LibraryMember::where(['lm_ref_id' => $user->user_id])->first();
        $detail = MyHelper::getLibraryMemberDetailsById($member->lm_id);

        $issued = BookIssueMaster::from('book_issue_masters as bim')
            ->join('book_issues as bi','bi.bim_id','bim.bim_id')
            ->join('library_members as lm','lm.lm_id','bim.lm_id')
            ->join('book_copies as bc','bc.book_copy_id','bi.book_copies_id')
            ->join('books','books.book_id','bc.book_id')
            ->where([
                'bim.lm_id' => $member->lm_id,
                'bi.bi_status' => 'issued',
            ])
            ->groupBy('bi.bi_id')
            ->get();

        $settings = LibrarySettings::where(['ls_applicable_for' => 'student'])->first();
        $remain = $settings->max_book_allowed - count($issued);

        $data = [
            'detail' => $detail,
            'issued' => $issued,
            'remain' => $remain
        ];

        return view('library.books.request.index',$data);
    }

    public function addBookToWishListPOST(Request $request)
    {
//        $request['refId'] = Hashids::decode($request->refId)[0];
        $request->validate([
            'refType' => 'in:book,book_copy',
            'bookNeededOn' => 'required|date'
        ]);

        $bookId = null;
        $bookCopyId = null;
        switch ($request->refType){
            case 'book' :
                $book = Book::findOrFail($request->refId);
                $bookId = $book->book_id;
                break;
            case 'book_copy' :
                $bookCopy = BookCopy::findOrFail($request->refId);

                if($bookCopy->book_copy_status === 'available'){
                    $bookCopyId = $bookCopy->book_copy_id;
                }else{
                    // If no available book found assign the book that will be available soon
                    $bookIssue = BookIssue::where('book_copy_id',$request->refId)
                        ->where('book_issued_to','<',Carbon::parse($request->bookNeededOn)->format('Y-m-d g:i:s'))
                        ->latest('book_issued_to')
                        ->first();

                    if($bookIssue !== null){
                        $bookCopyId = $bookIssue->book_copy_id;
                    }
                }

                $bookId   = $bookCopy->book_id;
                break;
            default :
                return response()->json(['status' => 'fail', 'message' => 'Failed to add to wish list. Please try again.']);
                break;
        }

        // TODO :: change first parameter to Auth::userType | in:student,teacher or outsider and second parameter to Auth::userId
        $libraryMember = MyHelper::getLibraryMemberByRefIdAndType('student', 22);

        if($libraryMember === null){
            return response()->json(['status' => 'fail', 'message' => 'Failed to add to wish list. Are you sure you are a library member?']);
        }

        if(
        BookWishList::where([
            'lm_id'   => $libraryMember->lm_id,
            'book_id' => $bookId
        ])
            ->where('book_needed_on', '>=',Carbon::now()->format('Y-m-d'))
            ->exists()
        ){
            return response()->json(['status' => 'fail', 'message' => 'Book already add to wish list.']);
        }

        $bookWishList                 = new BookWishList();
        $bookWishList->book_id        = $bookId;
        $bookWishList->book_copy_id   = $bookCopyId ?? null;
        $bookWishList->book_needed_on = Carbon::parse($request->bookNeededOn)->format('Y-m-d');
        $bookWishList->lm_id          = $libraryMember->lm_id;

        if($bookWishList->save()){
            $data = [
                'status'  => 'success',
                'message' => 'Book added to wish list'
            ];
            return response()->json($data);
        }else{
            return response()->json(['status' => 'fail', 'message' => 'Failed to add to wish list. Please try again.']);
        }
    }

    public function fetchBookWishListGET(Request $request)
    {
        //dd($request->all());
        if(isset($request->lmId))
        {
            $libraryMember = LibraryMember::where('lm_unique_id',$request->memberUniqueId)->first();
        }
        else
        {
            $authUserType = 'student';// TODO :: change first parameter to Auth::userType | in:student,teacher or outsider,
            $authUserId   = 22;// TODO :: second parameter to Auth::userId
            $libraryMember = MyHelper::getLibraryMemberByRefIdAndType($authUserType, $authUserId);
        }

        $bookWishList = BookWishList::from('book_wish_lists as bwl')
            ->join('books as b','b.book_id','bwl.book_id')
            ->join('publishers as p','p.id','b.publisher_id')
            ->where('bwl.lm_id',$libraryMember->lm_id)
            ->select('b.book_id','bwl.book_copy_id','bwl.created_at as book_requested_on','book_needed_on','b.book_title','p.p_name as publisher_name')
            ->orderBy('book_needed_on', 'ASC')
            ->get();

        $bookIdArray = [];
        foreach ($bookWishList as $book)
        {
            $bookIdArray[] = $book->book_id;
        }

        $bookIdArray = array_unique($bookIdArray);

        $bookIdWiseAuthorCSV = MyHelper::bookIdWiseAuthorsCSV($bookIdArray);

        $data = [
            'bookWishList'        => $bookWishList,
//            'bookWishList'        => MyHelper::hashDBIds(['book_id','book_copy_id'],$bookWishList),
            'bookIdWiseAuthorCSV' => $bookIdWiseAuthorCSV
        ];

        return response()->json($data);
    }


    public function removeBookFromWishListGET(Request $request)
    {
//        $request['bookId'] = Hashids::decode($request->bookId)[0];

        $authUserType = 'student';// TODO :: change first parameter to Auth::userType | in:student,teacher or outsider,
        $authUserId   = 22;// TODO :: second parameter to Auth::userId
        $libraryMember = MyHelper::getLibraryMemberByRefIdAndType($authUserType, $authUserId);

        $bookWishList = BookWishList::where(['book_id' => $request->bookId, 'lm_id'   => 9]);
//        $bookWishList = BookWishList::where(['book_id' => $request->bookId, 'lm_id'   => $libraryMember->lm_id]);

        $bookInWishList = $bookWishList;
        if($bookInWishList->exists())
        {
            if($bookWishList->delete())
            {
                return response()->json(['status' => 'success' ,'message' => 'Book Successfully removed from wish list.']);
            }
            else
            {
                return response()->json(['status' => 'fail' ,'message' => 'Failed to remove book from wish list.']);
            }
        }
        else
        {
            return response()->json(['status' => 'fail' ,'message' => 'Invalid request.']);
        }
    }

    //delete book
    public function deleteBook(Request $request)
    {
        $request['bookId'] = Hashids::decode($request->bookId)[0];

        $request->validate([
            'bookId' => 'required|exists:books,book_id'
        ]);

        //check if book issued
        if(DB::table('book_issues')
            ->join('book_copies','book_copies.book_copy_id','=','book_issues.book_copies_id')
            ->where('book_copies.book_id',$request->bookId)->exists())
        {
            return redirect()->back()->with('fail','Book issued. Cannot delete book');
        }
        else
        {
//            if(DB::table('book_copy_conditions')
//            ->join('book_copies','book_copies.book_copy_id','=','book_copy_conditions.book_copy_id')
//            ->where(''))
        }

    }

    //damage book management

    public function getAllDamagedBooks()
    {
        $bookList = Book::where('book_status','available')->select('book_id','book_title')->get();

        $vendorList = Vendor::select('id','vendor_name')->get();
        $stockVendorList = BookStockHistory::join('vendors','vendors.id','book_stock_histories.vendor_id')
            ->select('vendors.vendor_name','book_stock_histories.book_stock_id')
            ->get();

        $bookStocksList = BookStock::join('books','books.book_id','book_stocks.book_id')
            ->join('book_stock_histories as bsh','bsh.book_stock_id','book_stocks.book_stock_id')
            ->select(
                'book_stocks.book_stock_id','books.book_id','books.book_title','book_stocks.book_stock_ref_id_prefix',
                DB::raw('SUM(bsh.bsh_quantity) as total_quantity'),
                DB::raw('SUM(bsh.bsh_total_price) as total_price'),
                DB::raw('MAX(bsh.created_at) as stock_entry_date')
            )
            ->groupBy('book_stocks.book_stock_id')
            ->orderBy('books.book_title')
            ->paginate(10);

//        $damageCount = DB::table('books')
//            ->join('book_copies','book_copies.book_id','=','books.book_id')
//            ->join('book_copy_conditions','book_copy_conditions.book_copy_id','=','book_copies.book_copy_id')
//            ->where('book_copy_conditions.book_copy_condition',"damaged")
//            ->groupBy('books.book_id')
//            ->get();

//        dd($damageCount);
//dd($stockVendorList);
        $data = [
            'bookList'        => $bookList,
            'vendorList'      => $vendorList,
            'stockVendorList' => $stockVendorList,
            'bookStocksList'  => $bookStocksList,
        ];
        /*return view('library.books.damage.index',$data);*/
        return view('library.books.damage.index_new',$data);
    }

    //get damaged book copies
    public function damagedCopies($bookId)
    {
        $bookId = Hashids::decode($bookId)[0];

        $bookDetails = Book::join('publishers','publishers.id','books.publisher_id')
            ->where('books.book_id',$bookId)
            ->select('books.*','publishers.p_name')
            ->first();

        $bookAuthors = BookAuthor::join('authors','authors.id','book_authors.author_id')
            ->where('book_authors.book_id',$bookId)
            ->select('authors.*')
            ->get();

        $vendorList = Vendor::where('status','active')->get();

        $bookAuthorsCSV = '';
        foreach ($bookAuthors as $bookAuthor)
        {
            $bookAuthorsCSV .= $bookAuthor.', ';
        }

        $bookAuthorCSV = trim($bookAuthorsCSV,', ');

        $bookCopyCondition = DB::table('book_copies')
            ->join('book_copy_conditions','book_copy_conditions.book_copy_id','=','book_copies.book_copy_id')
            ->where('book_copies.book_id',$bookId)
            ->select('book_copy_conditions.*')
            ->get();

        $bookCopyDetails = BookCopy::join('book_stocks as bs','bs.book_id','book_copies.book_id')
            ->join('book_stock_histories as bsh','bsh.book_stock_id','bs.book_stock_id')
            ->join('book_copy_conditions','book_copy_conditions.book_copy_id','=','book_copies.book_copy_id')
            ->join('vendors','vendors.id','bsh.vendor_id')
            ->select(
                'bsh.*',
                'book_copies.book_copy_id',
                'book_copies.book_copy_unique_id',
                'book_copies.book_copy_status',
                'vendors.vendor_name',
                'book_copy_conditions.bcc_remarks'
            )
            ->where(['bs.book_id'=>$bookId])
            ->where('book_copies.book_copy_status','<>','available')
            ->where('book_copies.book_copy_status','<>','stolen')
            ->groupBy('book_copies.book_copy_id')
            ->paginate(10);


        $data = [
            'bookDetails'       => $bookDetails,
            'bookCopyDetails'   => $bookCopyDetails,
            'bookAuthors'       => $bookAuthors,
            'bookAuthorCSV'     => $bookAuthorCSV,
            'vendorList'        => $vendorList,
            'bookCopyCondition' => $bookCopyCondition
        ];

//        dd($bookCopyDetails);
        /*return view('library.books.damage.damage_copies',$data);*/
        return view('library.books.damage.damage_copies_new',$data);
    }

    public function issuedBook(Request $request){
        $date_from  =   Carbon::parse(Carbon::today());
        $date_till  =   Carbon::parse(Carbon::today());
        $date_till_1  =   Carbon::parse($date_till)->addDay(1);
        $book_issued = DB::table('book_issues')
            ->join('book_copies','book_copies.book_copy_id', 'book_issues.book_copies_id')
            ->join('books','books.book_id', 'book_copies.book_id')
            ->join('book_authors','book_authors.book_id', 'books.book_id')
            ->join('authors','authors.id', 'book_authors.author_id')
            ->join('book_issue_masters','book_issue_masters.bim_id', 'book_issues.bim_id')
            ->join('library_members','library_members.lm_id', 'book_issue_masters.lm_id')
            ->whereBetween('book_issues.book_issued_from',[$date_from,$date_till_1])
            ->get(['book_issues.book_issued_from','authors.a_name','library_members.lm_ref_id','library_members.lm_type','books.book_title','books.book_type','library_members.lm_unique_id','book_copies.book_copy_unique_id','book_issues.bi_status',]);
        $max_day = LibrarySettings::select('max_day_to_hold_a_book')->where([
            'ls_applicable_for' => "student"
        ])->first();
        $data = [
              'book_issued'   =>     $book_issued,
              'max_day'   =>     $max_day,
              'date_from'   =>     $date_from,
              'date_till'   =>     $date_till,
              'status'   =>     null,
        ];
      //  dd($data);
       // dd($max_day);
      //  dd("$book_issued");

        return view('library.books.issued_books',$data);
    }

    public function libraryImport(Request $request)
    {
    //    dd($request->all());
        $type = new Importlibrary();
        Excel::import($type, request()->file('file'));

        $savedCount   =  $type->getRowCount();
        $unSavedRows  =  $type->getNotSavedCount();
        $unSavedRowsString  =   implode(",",$unSavedRows);
        return redirect()->back()->with([
            'success'   =>  "$savedCount books saved, row(s) no $unSavedRowsString unable to save",
            'saved'     =>  $savedCount,
            'unSaved'   =>  $unSavedRows
        ]);
    }

    public function libraryExport()
    {
        ob_end_clean();
        return Excel::download(new  Exportlibrary('all'), 'library.xlsx');
    }

    public function exportSample()
    {
        $file_name  =   "sample"."_".Carbon::now()->format('d-m-Y').".xlsx";
        ob_end_clean();
        return Excel::download(new Exportlibrary('sample'), $file_name);
    }

    public function libraryAddStock(Request $request){
        if(Auth::user()->user_type==="super_admin"){
            $allbook = Book::all();
//dd($allbook);
        $stockCount    =   0;
        foreach ($allbook as $book){
            $myCount    =   BookCopy::where([
                'book_id'  =>  $book->book_id,
            ])->count();

                if($myCount == 0){

                $bookStock = new BookStock();
                $bookStock->book_id = $book->book_id;
                $bookStock->book_stock_ref_id_prefix = "Institute";
                //   dd($bookStock);
                $bookStock->save();
                $stockCount++;

                    // add to book stock history
                    $bookStockHistory = new BookStockHistory();
                    $bookStockHistory->book_stock_id   = $bookStock->book_stock_id;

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

                    $bookStockHistory->bsh_entry_date  = Carbon::today()->format('Y-m-d');
                    $bookStockHistory->bsh_quantity    = 1;
                    $bookStockHistory->book_unit_price = 1;
                    $totalAmount = $request->bookQuantity * $request->bookUnitPrice;
                    $bookStockHistory->bsh_total_price = 1;
                    $bookStockHistory->bsh_remarks     = $request->bookStockRemarks;

                    //dd($bookStockHistory);
                    $bookStockHistory->save();

              $newBookCopies  =   new BookCopy;
              $newBookCopies->book_copy_unique_id =   MyHelper::transactionId('book_copy',5,$bookStock->book_stock_ref_id_prefix);
              $newBookCopies->bsh_id              =   $bookStockHistory->bsh_id;
              $newBookCopies->book_id             =   $book->book_id;
              $newBookCopies->book_copy_status    =   'available';
              //  dd($newBookCopies);
                $newBookCopies->save();
            }
        }
        print ("$stockCount: Book stock saved");
    }
}

    public function retrieveSelectBook(Request $request){
        //dd($request->all());
        $book_ids    =   $request->values;
        foreach ($book_ids as $key=>$sinBook) {
            $book           =   Book::findOrFail(Hashids::decode($sinBook)[0]);
            $book_stocks    =   BookStock::where(['book_id' => Hashids::decode($sinBook)[0]])->get(['book_stock_id']);
            $book_copies    =   BookCopy::where(['book_id' => Hashids::decode($sinBook)[0]])->get(['book_copy_id']);
            $books[$key]['books']    =   $book;
        }
        return response()->json([
            'status'    =>  'success',
            'books'     =>  $books,
        ]);
    }

    public function deleteSelectBook(Request $request){
        //dd($request->book_id);
        $book_ids    =   $request->book_id;
        DB::beginTransaction();
        try {
            foreach ($book_ids as $key => $sinBook) {
                $bookStocks = BookStock::where(['book_id' => $sinBook])->first();
                if($sinBook) {
                    BookCopy::where(['book_id' => $sinBook])->delete();
                }
                if($bookStocks) {
                    BookStockHistory::where(['book_stock_id' => $bookStocks->book_stock_id])->delete();
                }
                if($sinBook) {
                    BookStock::where(['book_id' => $sinBook])->delete();
                    Book::findOrFail($sinBook)->delete();
                }
            }
            DB::commit();
            return redirect()->back()->with([
                'success' => "books deleted successfully",
            ]);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function searchIssuedBook(Request  $request){
      //  dd($request->all());
        $date_from  =   Carbon::parse($request->date_from);
        $date_till  =   Carbon::parse($request->date_till);
        $date_till_1  =   Carbon::parse($request->date_till)->addDay(1);
        $status  =   $request->status;
        $book_issued = DB::table('book_issues')
            ->join('book_copies','book_copies.book_copy_id', 'book_issues.book_copies_id')
            ->join('books','books.book_id', 'book_copies.book_id')
            ->join('book_authors','book_authors.book_id', 'books.book_id')
            ->join('authors','authors.id', 'book_authors.author_id')
            ->join('book_issue_masters','book_issue_masters.bim_id', 'book_issues.bim_id')
            ->join('library_members','library_members.lm_id', 'book_issue_masters.lm_id')
            ->whereBetween('book_issues.book_issued_from',[$date_from,$date_till_1])
            ->where(['book_issues.bi_status' => $status])
            ->get(['book_issues.book_issued_from','authors.a_name','library_members.lm_ref_id','library_members.lm_type','books.book_title','books.book_type','library_members.lm_unique_id','book_copies.book_copy_unique_id','book_issues.bi_status']);
        $max_day = LibrarySettings::select('max_day_to_hold_a_book')->where([
            'ls_applicable_for' => "student"
        ])->first();
        $data = [
            'book_issued'   =>     $book_issued,
            'max_day'   =>     $max_day,
            'date_from'   =>     $date_from,
            'date_till'   =>     $date_till,
            'status'   =>     $status,
        ];

        return view('library.books.issued_books',$data);
    }

    public function viewBookCopyDetails(Request $request){
      //  dd($request->book_copy_id);
        $BookIssue = BookIssue::join('book_issue_masters as bim','bim.bim_id','book_issues.bim_id')
            ->where(['book_issues.book_copies_id' => $request->book_copy_id])
            ->get(['book_issues.book_issued_from','book_issues.book_issued_to','book_issues.book_return_date','book_issues.book_copies_id','bim.lm_id']);
       // dd($BookIssue);
        $data = [
            'BookIssue'       => $BookIssue,
        ];
        return view('library.books.copies.view-book-copy-details',$data);
    }

}
