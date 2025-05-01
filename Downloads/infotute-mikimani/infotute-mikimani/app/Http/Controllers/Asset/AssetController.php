<?php

namespace App\Http\Controllers\Asset;

use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\Asset\Asset;
use App\models\Asset\AssetAssignment;
use App\models\Asset\AssetCategory;
use App\models\Asset\AssetCopy;
use App\models\Asset\AssetLocation;
use App\models\Asset\AssetPurchase;
use App\models\Asset\Vendor;
use App\models\Finance\FinanceAccount;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceModuleAccountFee;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\Students\AdmittedStudent;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;

class AssetController extends Controller{

    public function __construct(){
        $this->middleware(function ($request, $next) {
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            return $next($request);
        });
    }

    public function deleteAssetAssignment(Request $request){
        if (AssetAssignment::findOrFail($request->assetAssignmentID)->delete()){
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    public function returnAssetAssignment(Request $request){
        //print_r($request->all());
        $returnAsset    =   AssetAssignment::findOrFail($request->assetAssignmentID);
        //dd($returnAsset);
        $returnAsset->returned_on   =   Carbon::today();
        if ($returnAsset->update()){
            if($returnAsset->asset_copy_id!=null){
                AssetCopy::where('id',$returnAsset->asset_copy_id)->update(['status' => 'available']);
            }
            return response()->json([
                 'status'      =>  'success',
                 'returnDate'  =>  date('d-m-Y', strtotime($returnAsset->returned_on)),
             ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    public function saveAssetAssignment(Request $request){
//        dd($request->all());
       // $userType   =   $request->assignToType;
        $login = Login::where([
            'unique_id' => $request->unique_id,
        ])->first();

      /*  $assetcopy = AssetCopy::where([
            'id' => $request->assetCopy
        ])->first();*/

       //dd($assetcopy);
        $request->validate([
               /* $userType         =>  'required',*/
                'assetLocation'   =>  'required',
                'assetName'       =>  'required',
                'qty'             =>  'required',
                'assignDate'      =>  'required',
                'userType'        =>  'required',
                /*'dueDate'       =>  'required',*/
        ]);
        DB::beginTransaction();
        try {
            if (AssetCopy::where([
                'id'    =>  $request->assetCopy,
                'status'    =>  "available"
            ])->exists()) {
                $newAssetAssignment = new AssetAssignment;
                $newAssetAssignment->assign_to = $login->user_type;
                $newAssetAssignment->assign_to_id = $login->user_id;
                $newAssetAssignment->asset_id = $request->assetName;
                $newAssetAssignment->qty = $request->qty;
                $newAssetAssignment->asset_copy_id = $request->assetCopy;
                $newAssetAssignment->assigned_on = $request->assignDate;
                $newAssetAssignment->due_on = $request->dueDate;
                $newAssetAssignment->save();
                //dd($newAssetAssignment);
                if ($newAssetAssignment->save()) {
                    // $assetcopy->status = 'issued';
                    AssetCopy::where('id', $request->assetCopy)->update(['status' => 'issued']);
                    //dd($assetcopy->status);


                    if ($request->account <> '' && $request->fees) {
                        $financeFees = FinanceFee::findOrFail($request->fees);
                        $dy_invoice_id = MyHelper::invoiceIdForAll();
                        $newInvoice = new FinanceInvoice;
                        $newInvoice->fees_id = $financeFees->id;
                        $newInvoice->invoice_id = $dy_invoice_id;
                        $newInvoice->type = $login->user_type;
                        $newInvoice->type_id = $login->user_id;
                        $newInvoice->invoice_date = Carbon::parse($request->assignDate)->format('Y-m-d');
                        if ($request->dueDate <> null) {
                            $newInvoice->due_date = Carbon::parse($request->dueDate)->format('Y-m-d');
                        } else {
                            $newInvoice->due_date = Carbon::parse($request->assignDate)->format('Y-m-d');
                        }
                        $newInvoice->discount_label = $financeFees->discount_label;
                        $newInvoice->discount_qty = $financeFees->discount_qty;
                        $newInvoice->discount_type = $financeFees->discount_type;
                        $newInvoice->save();
                        //$invoiceGeneratedCount++;

                        $assetCopy = Asset::join('asset_purchases as ap', 'assets.id', '=', 'ap.asset_id')
                            ->join('asset_copies as ac', 'ap.id', '=', 'ac.asset_purchase_id')
                            ->where([
                                'ac.id' => $request->assetCopy
                            ])->first(['price', 'ac.copy_unique_id', 'assets.title']);
                        //dd($assetCopy);

                        // invoice item start
                        $newItem = new FinanceInvoiceItem;
                        $newItem->invoice_id = $newInvoice->id;
                        $newItem->item_name = $assetCopy->title . ' [' . $assetCopy->copy_unique_id . ']';
                        $newItem->item_description = $assetCopy->title . ' [' . $assetCopy->copy_unique_id . ']';
                        $newItem->rate = $assetCopy->price;
                        $newItem->qty = $request->qty;
                        $newItem->save();


                        $update_inv = FinanceInvoice::findOrFail($newInvoice->id);
                        $update_inv->tot_amount = $assetCopy->price * $request->qty;
                        $update_inv->update();

                        //update invoice id to asset assignment
                        AssetAssignment::where('id', $newAssetAssignment->id)->update(['invoice_id' => $newInvoice->id]);
                    } else {

                    }

                    DB::commit();
                    return redirect()->back()->with('success', 'Asset Assignment Successful.');
                } else {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Error in Asset Assignment.');
                }
            }
            else{
                DB::rollBack();
                return redirect()->back()->with('error',"Asset copied is unavailable");
            }
        }
        catch (\Exception $exception){
            DB::rollBack();
            return redirect()->back()->with('error',$exception->getMessage());
        }
    }

    public function retrieveAssetsQty(Request $request){
       // dd($assetPurchaseId);
        $retrieveAssetsTotalQty =   AssetPurchase::where([
                    'asset_id'  =>  $request->assetId,
                    'status'    =>  'active'
                ])->sum('quantity');

        $retrieveAssetsAssignedQty =   AssetAssignment::where([
                    'asset_id'     =>  $request->assetId,
                    'status'       =>  'active'
                ])->whereNull('returned_on')->sum('qty');

        $retrieveAssetsCopy = AssetPurchase::join('assets','assets.id','asset_purchases.asset_id')
            ->join('asset_copies','asset_copies.asset_purchase_id','asset_purchases.id')
            ->where([
                'assets.deleted_at' => null,
                'asset_copies.deleted_at' => null,
                'asset_purchases.deleted_at' => null,
                'assets.id' =>  $request->assetName,
                'asset_copies.status'   =>  "available"
            ])
            ->get();

      /*  $retrieveAssetsCopy =  AssetCopy::where([
            'asset_purchase_id' =>  $request->assetName,
            'status' =>  'available',
        ])->get();*/
        //print_r($retrieveAssetsAssignedQty);
        return response()->json([
            'retrieveAssetsTotalQty'    =>  $retrieveAssetsTotalQty,
            'retrieveAssetsAssignedQty' =>  $retrieveAssetsAssignedQty,
            'retrieveAssetsCopy' =>  $retrieveAssetsCopy,
        ]);
    }

    public function retrieveAssets(Request $request){
        $retrieveAssets =   Asset::where([
                            'location_id'  =>  $request->assetLocationId,
                            'status'       =>  'active'
        ])->get();
        return response()->json([
                'retrieveAssets'    =>  $retrieveAssets,
        ]);
    }

    public function assetUserAssignment(Request $request,$sId){
        $allAssetAssignment =   DB::table('asset_assignments as aa')
            ->join('assets as a','a.id','aa.asset_id')
            ->where([
                'assign_to'     =>  "student",
                'assign_to_id'  =>  $sId
            ])
            ->select('aa.id as aaId','aa.assign_to','aa.assign_to_id','a.title as aTitle','aa.qty','aa.assigned_on','aa.due_on','aa.returned_on','a.serial_no')
            ->get();
        //dd($allAssetAssignment);

        /*return view('asset.asset-assignment',[
            'allAssetAssignment'    =>  $allAssetAssignment,
            'newAssignment'         =>  0,
        ]);*/
        return view('asset.asset-assignment_new',[
            'allAssetAssignment'    =>  $allAssetAssignment,
            'newAssignment'         =>  0,
        ]);
    }

    public function assetAssignment(Request $request){
        //dd(auth()->user()->user_type);
        /*$user_type  =   auth()->user()->user_type;
        $user_id    =   auth()->user()->user_id;

        if (($user_type=="student")||($user_type=="teacher")){
            $allAssetAssignment =   DB::table('asset_assignments as aa')
                ->join('assets as a','a.id','aa.asset_id')
                ->where([
                    'assign_to'     =>  $user_type,
                    'assign_to_id'  =>  $user_id
                ])
                ->select('aa.id as aaId','aa.assign_to','aa.assign_to_id','a.title as aTitle','aa.qty','aa.assigned_on','aa.due_on','aa.returned_on','a.serial_no')
                ->get();
            //dd($allAssetAssignment);

            return view('asset.asset-assignment',[
                'allAssetAssignment'    =>  $allAssetAssignment,
            ]);
        }
        elseif($user_type=="parent"){

        }
        elseif($user_type=="staff"){

        }
        else{*/
//        dd('aa');
            $retrieveAssetLocation  =   AssetLocation::where('status','active')->get();

            /*//student start
            $applications = DB::table('admitted_students as as')
                ->join('sections', 'sections.id', 'as.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName')
                ->get();

            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->select('si.student_id','si.value')
                ->get();

            $studentLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_last_name')
                ->select('df.id')
                ->first();

            $studentLastName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentLastNameDFid->id)
                ->select('si.student_id','si.value')
                ->get();
            //student end
//            dd('bb');
            //teacher start
            $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();
            $teachersFirstName      =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherFirstNameDFid->id)
                ->select('ti.teacher_ID','ti.value')
                ->get();
            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();
            $teachersLastName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherLastNameDFid->id)
                ->select('ti.teacher_ID','ti.value')
                ->get();
            //teacher end*/

            $allAssetAssignment =   DB::table('asset_assignments as aa')
                ->join('assets as a','a.id','aa.asset_id')
                ->join('asset_copies','asset_copies.id','aa.asset_copy_id')
                ->orderBy('aa.created_at', 'DESC')
                ->select('aa.id as aaId','aa.assign_to','aa.assign_to_id','a.title as aTitle','aa.qty','aa.assigned_on','aa.due_on','aa.returned_on','a.serial_no','asset_copies.copy_unique_id')
                ->get();
           //dd($allAssetAssignment);
        $financeAccountFees =   FinanceModuleAccountFee::where([
            'module_name'   =>  "Asset",
            'acc_sess_id'   =>  $this->currentSessionId
        ])->first(['module_name','account_id','fees_id']);
        $finance    =   [
            'module_name'   =>  '',
            'account_id'  =>  '',
            'account_name'  =>  '',
            'fees_id'  =>  '',
            'fees_name'  =>  '',
        ];
        if ($financeAccountFees<>null){
            $finance    =   [
                'module_name'   =>  $financeAccountFees->module_name,
                'account_id'  =>  $financeAccountFees->account_id,
                'account_name'  =>  FinanceAccount::findOrFail($financeAccountFees->account_id,['account_name','account_number']),
                'fees_id'  =>  $financeAccountFees->fees_id,
                'fees_name'  =>  FinanceFee::findOrFail($financeAccountFees->fees_id,['fees_name']),
            ];
        }
        //dd($assetcopy);
            /*return view('asset.asset-assignment',[
                'retrieveAssetLocation' =>  $retrieveAssetLocation,
                'studentFirstName'      =>  $studentFirstName,
                'studentLastName'       =>  $studentLastName,
                'applications'          =>  $applications,
                'teachersFirstName'     =>  $teachersFirstName,
                'teachersLastName'      =>  $teachersLastName,
                'allAssetAssignment'    =>  $allAssetAssignment,
                'newAssignment'         =>  1,
            ]);*/
            return view('asset.asset-assignment_new',[
                'retrieveAssetLocation' =>  $retrieveAssetLocation,
//                'studentFirstName'      =>  $studentFirstName,
//                'studentLastName'       =>  $studentLastName,
//                'applications'          =>  $applications,
//                'teachersFirstName'     =>  $teachersFirstName,
//                'teachersLastName'      =>  $teachersLastName,
                'allAssetAssignment'    =>  $allAssetAssignment,
                'newAssignment'         =>  1,
                'finance'    =>  (object)$finance,
            ]);
        //}


    }

    public function updateAssetPurchase(Request $request){
        //dd($request->all());
        $request->validate([
                'assetName'     =>  'required',
                'vendor'        =>  'required',
                'purchaseUser'  =>  'required',
                'purchaseQty'   =>  'required',
                'purchaseUnit'  =>  'required',
                'purchasePrice' =>  'required',
                'purchaseDate'  =>  'required|date',
                'serviceDate'   =>  'required|date|after_or_equal:purchaseDate',
                'expireDate'    =>  'required|date|after_or_equal:serviceDate',
        ]);

        $retrieveAssetPurchase  =   AssetPurchase::findOrFail($request->assetPurchaseId);
        $retrieveAssetPurchase->asset_id        =$request->assetName;
        $retrieveAssetPurchase->vendor_id       =$request->vendor;
        $retrieveAssetPurchase->purchased_by    =$request->purchaseUser;
        $retrieveAssetPurchase->quantity        =$request->purchaseQty;
        $retrieveAssetPurchase->unit            =$request->purchaseUnit;
        $retrieveAssetPurchase->price           =$request->purchasePrice;
        $retrieveAssetPurchase->purchase_date   =$request->purchaseDate;
        $retrieveAssetPurchase->service_date    =$request->serviceDate;
        $retrieveAssetPurchase->expire_date     =$request->expireDate;
        if ($retrieveAssetPurchase->update()){
            return redirect()->back()->with('success','Asset Purchase Updated Successfully.');
        }
        else{
            return redirect()->back()->with('error','Error in updating Asset Purchase.');
        }
    }

    public function retrieveAssetPurchase(Request $request){
        //print_r($request->all());
        $retrieveAssetPurchase  =   AssetPurchase::findOrFail($request->assetPurchaseID);
        if ($retrieveAssetPurchase){
            return response()->json([
                'status'                =>  'success',
                'retrieveAssetPurchase' =>  $retrieveAssetPurchase,
            ]);
        }
        else{
            return response()->json([
                'status'  =>  'fail',
            ]);
        }
    }

    public function deleteAssetPurchase(Request $request){
        //print_r($request->all());
        if (AssetPurchase::findOrFail($request->assetPurchaseID)->delete()){
            return response()->json([
                    'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                    'status'    =>  'fail'
            ]);
        }
    }

    public function saveAssetPurchase(Request $request){
        //dd($request->all());

        $request->validate([
                'assetName'     =>  'required',
                'vendor'        =>  'required',
                'purchaseUser'  =>  'required',
                'purchaseQty'   =>  'required',
                'purchaseUnit'  =>  'required',
                'purchasePrice' =>  'required',
                'purchaseDate'  =>  'required|date',
                'serviceDate'   =>  'required|date|after_or_equal:purchaseDate',
                'expireDate'    =>  'required|date|after_or_equal:serviceDate',
        ]);

        $newAssetPurchase   =   new AssetPurchase;
        $newAssetPurchase->asset_id         =   $request->assetName;
        $newAssetPurchase->vendor_id        =   $request->vendor;
        $newAssetPurchase->purchased_by     =   $request->purchaseUser;
        $newAssetPurchase->quantity         =   $request->purchaseQty;
        $newAssetPurchase->unit             =   $request->purchaseUnit;
        $newAssetPurchase->price            =   $request->purchasePrice;
        $newAssetPurchase->purchase_date    =   Carbon::parse($request->purchaseDate)->format('Y-m-d');
        $newAssetPurchase->service_date     =   Carbon::parse($request->serviceDate)->format('Y-m-d');
        $newAssetPurchase->expire_date      =   Carbon::parse($request->expireDate)->format('Y-m-d');
        $newAssetPurchase->save();
        //dd($newAssetPurchase);
        for($i = 1; $i <= $request->purchaseQty; $i++)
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
            $newAssetCopies  =   new AssetCopy;
            $newAssetCopies->copy_unique_id = MyHelper::transactionId('asset_copy',5,$request->assetCopyUniqueIdPrefix);  ;
            $newAssetCopies->asset_purchase_id  =  $newAssetPurchase->id;
            $newAssetCopies->status    =   'available';
            $newAssetCopies->save();
            //dd($newAssetCopies);
        }

        if ($newAssetPurchase->save()){
            return redirect()->back()->with('success','Asset Purchase Created Successfully.');
        }
        else{
            return redirect()->back()->with('fail','Failed To Crete Asset Purchase.');
        }

    }

    public function assetPurchase(){
        $retrieveAssets   =   Asset::where('status','active')->get();
        $retrieveVendors  =   Vendor::where('status','active')->get();

        $retrieveAssetPurchase  =   DB::table('asset_purchases as ap')
                                    ->join('assets as a','a.id','=','ap.asset_id')
                                    ->join('vendors as v','v.id','=','ap.vendor_id')
                                    ->select('ap.id as apId','a.title as aTitle','v.vendor_name as vName','ap.quantity as apQuantity','ap.unit as apUnit','ap.price as apPrice','ap.purchase_date as apPurchaseDate','ap.service_date as apServiceDate','ap.expire_date as asExpireDate','ap.purchased_by as apPurchasedBy','a.serial_no')
                                    ->get();
        //dd($retrieveAssetPurchase);

    /*    return view('asset.purchase',[
                'retrieveAssets'        =>  $retrieveAssets,
                'retrieveVendors'       =>  $retrieveVendors,
                'retrieveAssetPurchase' =>  $retrieveAssetPurchase,
        ]);    */
        return view('asset.purchase_new',[
            'retrieveAssets'        =>  $retrieveAssets,
            'retrieveVendors'       =>  $retrieveVendors,
            'retrieveAssetPurchase' =>  $retrieveAssetPurchase,
        ]);
    }

    public function updateAsset(Request $request){
        //dd($request->all());
        $request->validate([
            'assetSerial'     =>  'required',
            'assetTitle'      =>  'required',
            'assetCondition'  =>  'required',
            'assetCategory'   =>  'required',
            'assetLocation'   =>  'required',
        ]);
        $retrieveSingleAsset  =  Asset::findOrFail($request->assetId);
        $retrieveSingleAsset->serial_no     =   $request->assetSerial;
        $retrieveSingleAsset->title         =   $request->assetTitle;
        $retrieveSingleAsset->condition     =   $request->assetCondition;
        $retrieveSingleAsset->category_id   =   $request->assetCategory;
        $retrieveSingleAsset->location_id   =   $request->assetLocation;
        if ($request->assetImage<>null){
            Storage::delete('public/Asset-Images/'.$retrieveSingleAsset->asset_image);
            //extension
            $filenameWithExt    =   $request->file('assetImage')->getClientOriginalName();
            //get file name
            $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            //get file extension
            $extension          =   $request->file('assetImage')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            //upload image to public/attachments folder
            $path=$request->file('assetImage')->storeAs('public/Asset-Images',$fileNameToStore);

            $retrieveSingleAsset->asset_image  =   $fileNameToStore;
        }
        elseif ($request->assetImage==null){

        }
        $retrieveSingleAsset->update();
        return redirect()->back()->with('success','Asset Details Updated Successfully');

    }

    public function retrieveAsset(Request $request){
        //print_r($request->all());
        $retrieveSingleAsset    =   Asset::findOrFail($request->assetID);
        return response()->json([
                'status'                =>  'success',
                'retrieveSingleAsset'   =>  $retrieveSingleAsset
        ]);
    }

    public function deleteAsset(Request $request){
        //print_r($request->all());
        $retrieveSingleAsset    =   Asset::findOrFail($request->assetID);
        Storage::delete('public/Asset-Images/'.$retrieveSingleAsset->asset_image);
        if ($retrieveSingleAsset){
            $retrieveSingleAsset->delete();
            return response()->json([
                 'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                 'status'    =>  'fail'
            ]);
        }
    }

    public function saveAsset(Request $request){
        //dd($request->all());
        $request->validate([
                'assetSerial'     =>  'required',
                'assetTitle'      =>  'required',
                'assetCondition'  =>  'required',
                'assetCategory'   =>  'required',
                'assetLocation'   =>  'required',
                'assetImage'      =>  'required',
                'returnable'      =>  'required',
                'assetDescription'      =>  'required',
        ]);

        //extension
        $filenameWithExt=$request->file('assetImage')->getClientOriginalName();
        //get file name
        $filename=pathinfo($filenameWithExt,PATHINFO_FILENAME);
        //get file extension
        $extension=$request->file('assetImage')->getClientOriginalExtension();
        //file name with date, to be stored in database
        $fileNameToStore=$filename.'_'.time().'.'.$extension;
        //upload image to public/attachments folder
        $path=$request->file('assetImage')->storeAs('public/Asset-Images',$fileNameToStore);

        $saveNewAsset   =   new Asset;
        $saveNewAsset->serial_no    =   $request->assetSerial;
        $saveNewAsset->title        =   $request->assetTitle;
        $saveNewAsset->condition    =   $request->assetCondition;
        $saveNewAsset->category_id  =   $request->assetCategory;
        $saveNewAsset->location_id  =   $request->assetLocation;
        $saveNewAsset->asset_image  =   $fileNameToStore;
        $saveNewAsset->returnable  =   $request->returnable;
        $saveNewAsset->description  =   $request->assetDescription;

        //dd($saveNewAsset);
        if ($saveNewAsset->save()){
            return redirect()->back()->with('success','Asset Saved Successfully.');
        }
        else{
            return redirect()->back()->with('error','Error in Saving Assets.');
        }
    }

    public function assets(){
        $retrieveAssetCategory  =   AssetCategory::where('status','active')->get();
        $retrieveAssetLocation  =   AssetLocation::where('status','active')->get();

        //$retrieveAsset       =   Asset::where('status','active')->get();
        $retrieveAsset         =   DB::table('assets as a')
                                    ->join('asset_locations as al','a.location_id','=','al.id')
                                    ->join('asset_categories as ac','a.category_id','=','ac.id')
                                    ->select('a.id as aID','a.serial_no as aSerial','a.title as aTitle','a.condition as aCondition','ac.asset_category_name as aCategoryName','al.asset_location_name as aLocationName','a.asset_image as aImage')
                                    ->get();
        //dd($retrieveAsset);
      /*  return view('asset.assets',[
                'retrieveAssetCategory'  =>  $retrieveAssetCategory,
                'retrieveAssetLocation'  =>  $retrieveAssetLocation,
                'retrieveAsset'          =>  $retrieveAsset,
        ]);  */
        return view('asset.assets_new',[
            'retrieveAssetCategory'  =>  $retrieveAssetCategory,
            'retrieveAssetLocation'  =>  $retrieveAssetLocation,
            'retrieveAsset'          =>  $retrieveAsset,
        ]);
    }

    public function updateVendor(Request $request){
        //dd($request->all());
        $request->validate([
            'vendorName'     =>  'required',
            'vendorEmail'    =>  'required|email',
            'vendorPhone'    =>  'required',
            'vendorType'     =>  'required',
            'vendorAddress'  =>  'required',
        ]);

        $checkVendor     =   Vendor::findOrFail($request->vendorId);
        if ($checkVendor){
            $checkVendor->vendor_name  =   $request->vendorName;
            $checkVendor->email        =   $request->vendorEmail;
            $checkVendor->phone        =   $request->vendorPhone;
            $checkVendor->vendor_type  =   $request->vendorType;
            $checkVendor->address      =   $request->vendorAddress;
            if ($checkVendor->update()){
                return redirect()->back()->with('success','Vendor Updated Successfully');
            }
            else{
                return redirect()->back()->with('error','Error in updating Vendor');
            }
        }
        else{
            return redirect()->back()->with('error','Vendor Not found to update');
        }
    }

    public function retrieveVendor(Request $request){
        //print_r($request->all());
        $retrieveVendor = Vendor::findOrFail($request->vendorID);
        if ($retrieveVendor){
            return response()->json([
                'status'        =>  'success',
                'vendorName'    =>  $retrieveVendor->vendor_name,
                'vendorEmail'   =>  $retrieveVendor->email,
                'vendorPhone'   =>  $retrieveVendor->phone,
                'vendorType'    =>  $retrieveVendor->vendor_type,
                'vendorAddress' =>  $retrieveVendor->address,
            ]);
        }
        else{
            return response()->json([
                'status'                    =>  'fail',
            ]);
        }
    }

    public function deleteVendor(Request $request){
        //print_r($request->all());
        if (Vendor::findOrFail($request->vendorID)->delete()){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function saveVendor(Request $request){
        //dd($request->all());
        $request->validate([
                'vendorName'     =>  'required',
                'vendorEmail'    =>  'required|email',
                'vendorPhone'    =>  'required',
                'vendorType'     =>  'required',
                'vendorAddress'  =>  'required',
        ]);
        $newVendor    =   new Vendor;
        $newVendor->vendor_name  =  $request->vendorName;
        $newVendor->email        =  $request->vendorEmail;
        $newVendor->phone        =  $request->vendorPhone;
        $newVendor->vendor_type  =  $request->vendorType;
        $newVendor->address      =  $request->vendorAddress;
        if ($newVendor->save()){
            return redirect()->back()->with('success','Vendor Created Successfully.');
        }
        else{
            return redirect()->back()->with('error','Error in saving Vendor.');
        }
    }

    public function vendor(){
        $retrieveAllVendor  =   Vendor::where('status','active')->get();
       /* return view('asset.vendor',[
                'retrieveAllVendor' =>  $retrieveAllVendor,
        ]); */
        return view('asset.vendor_new',[
            'retrieveAllVendor' =>  $retrieveAllVendor,
        ]);
    }

    public function updateAssetCategory(Request $request){
        //dd($request->all());
        $request->validate([
            'assetCategoryName'         =>  'required',
            'assetCategoryDescription'  =>  'required',
        ]);
        $checkAssetCategory     =   AssetCategory::findOrFail($request->assetCategoryId);
        if ($checkAssetCategory){
            $checkAssetCategory->asset_category_name         =   $request->assetCategoryName;
            $checkAssetCategory->asset_category_description  =   $request->assetCategoryDescription;
            if ($checkAssetCategory->update()){
                return redirect()->back()->with('success','Asset Category Updated Successfully');
            }
            else{
                return redirect()->back()->with('error','Error in updating Asset Category');
            }
        }
        else{
            return redirect()->back()->with('error','Asset Category Not found to update');
        }
    }

    public function retrieveAssetCategory(Request $request){
        //print_r($request->all());
        $retrieveAssetCategory  =   AssetCategory::findOrFail($request->assetCategoryID);
        if ($retrieveAssetCategory){
            return response()->json([
                'status'                    =>  'success',
                'assetCategoryName'         =>  $retrieveAssetCategory->asset_category_name,
                'assetCategoryDescription'  =>  $retrieveAssetCategory->asset_category_description,
            ]);
        }
        else{
            return response()->json([
                'status'                    =>  'fail',
            ]);
        }
    }

    public function deleteAssetCategory(Request $request){
        //print_r($request->all());
        if (AssetCategory::findOrFail($request->assetCategoryID)->delete()){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function saveAssetCategory(Request $request){
        //dd($request->all());
        $request->validate([
            'assetCategoryName'         =>  'required',
            'assetCategoryDescription'  =>  'required',
        ]);
        $newAssetCategory    = new AssetCategory;
        $newAssetCategory->asset_category_name          =   $request->assetCategoryName;
        $newAssetCategory->asset_category_description   =   $request->assetCategoryDescription;
        if ($newAssetCategory->save()){
            return redirect()->back()->with('success','Asset Category Saved Successfully');
        }
        else{
            return redirect()->back()->with('error','Failed to save Asset Category');
        }
    }

    public function updateAssetLocation(Request $request){
        //print_r($request->all());
        $request->validate([
            'assetLocationName'         =>  'required',
            'assetLocationDescription'  =>  'required',
        ]);
        $checkAssetLocation     =   AssetLocation::findOrFail($request->assetLocationId);
        if ($checkAssetLocation){
            $checkAssetLocation->asset_location_name         =   $request->assetLocationName;
            $checkAssetLocation->asset_location_description  =   $request->assetLocationDescription;
            if ($checkAssetLocation->update()){
                return redirect()->back()->with('success','Asset Location Updated Successfully');
            }
            else{
                return redirect()->back()->with('error','Error in updating Asset Location');
            }
        }
        else{
            return redirect()->back()->with('error','Asset Location Not found to update');
        }
    }

    public function retrieveAssetLocation(Request $request){
        //print_r($request->all());
        $retrieveAssetLocation  =   AssetLocation::findOrFail($request->assetLocationID);
        if ($retrieveAssetLocation){
                return response()->json([
                        'status'                    =>  'success',
                        'assetLocationName'         =>  $retrieveAssetLocation->asset_location_name,
                        'assetLocationDescription'  =>  $retrieveAssetLocation->asset_location_description,
                ]);
        }
        else{
            return response()->json([
                'status'                    =>  'fail',
            ]);
        }
    }

    public function deleteAssetLocation(Request $request){
        //print_r($request->all());
        if (AssetLocation::findOrFail($request->assetLocationID)->delete()){
            return response()->json([
                    'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                    'status'    =>  'fail'
            ]);
        }
    }

    public function saveAssetLocation(Request $request){
        //dd($request->all());
        $request->validate([
                    'assetLocationName'         =>  'required',
                    'assetLocationDescription'  =>  'required',
        ]);
        $saveNewAssetLocation   =   new AssetLocation;
        $saveNewAssetLocation->asset_location_name          =   $request->assetLocationName;
        $saveNewAssetLocation->asset_location_description   =   $request->assetLocationDescription;
        if ($saveNewAssetLocation->save()){
            return redirect()->back()->with('success','Asset Location Created Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Creating Asset Location');
        }
    }

    public function assetLocationCategory(){
        $retrieveAllAssetLocation   =   AssetLocation::where('status','active')->get();
        $retrieveAllAssetCategory   =   AssetCategory::where('status','active')->get();
      /*  return view('asset.asset-location',[
                    'retrieveAllAssetLocation'  =>  $retrieveAllAssetLocation,
                    'retrieveAllAssetCategory'  =>  $retrieveAllAssetCategory,
        ]);  */
        return view('asset.asset-location_new',[
            'retrieveAllAssetLocation'  =>  $retrieveAllAssetLocation,
            'retrieveAllAssetCategory'  =>  $retrieveAllAssetCategory,
        ]);
    }

    public function searchStudents(Request $request){
        //dd($request->all());
        $searchKey  =   $request->search;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
//            dd('number');
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    'user_type'   =>  "student"
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                }
            }
            else{
                //parents phone
                $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                foreach ($parents as $parent){
                    $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);
                    foreach ($students as $student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                        ])->first();
                        if(!in_array($login->search, $all_unique_ids, true)){
                            array_push($all_unique_ids, $login->search);
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student");
                        }
                    }
                }
//                    dd($parents);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
//            dd('string');
            //student name
//            dd('string');
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $students   =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','=','si.student_id')
                ->where([
                    'ads.deleted_at'    =>  null,
                    'si.deleted_at'    =>  null,
                    'si.dynamic_field_id'    =>  $studentFirstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('ads.id','si.value')
                ->get();
//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                }
            }
        }
        else{
            dd('other 2');
        }
        /*$studentDetails   =   MyHelper::singleUserDetail($student->id,"student");*/
        $currSessId       =   $this->currentSessionId;
        $sectionId        =   null;
        $classId          =   null;
        $show             =   0;
        $allSections      =   null;
        $allCourses       =   MyHelper::academic('courses',$currSessId);
        $allClasses       =   MyHelper::academic('classes',$currSessId);
        $allSession       =   AcademicSession::where('status','active')->get(['id','session_name']);
        //dd(array($studentDetails));

        return response()->json($studentsArray);
    }

    public function searchTeachers(Request $request){
        $searchKey  =   $request->search;
//        dd($searchKey);
        $all_unique_ids =   [];
        $userArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    "user_type"   =>  'teacher'
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $userArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"teacher");
                }
            }
            else{
//                dd('phone');
                //teacher phone
                $groupTypeID     =   GroupType::where('group_type','teacher')->first();
                $phoneDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$groupTypeID->id)
                    ->where('df.field_id','teacher_phone')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users   =   DB::table('teachers as usr')
                    ->join('teacher_inserts as ui','usr.id','=','ui.teacher_id')
                    ->where([
                        'usr.deleted_at'    =>  null,
                        'ui.deleted_at'    =>  null,
                        'ui.dynamic_field_id'    =>  $phoneDFid->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('usr.id','ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "teacher",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->search, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->search);
                        $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                    }
                }

            }
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $groupTypeID     =   GroupType::where('group_type','teacher')->first();
            $firstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $users   =   DB::table('teachers as usr')
                ->join('teacher_inserts as ui','usr.id','=','ui.teacher_id')
                ->where([
                    'usr.deleted_at'    =>  null,
                    'ui.deleted_at'    =>  null,
                    'ui.dynamic_field_id'    =>  $firstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('usr.id','ui.value')
                ->get();
//            dd($users);
            foreach ($users as $user) {
                $login = Login::where([
                    'user_type' => "teacher",
                    'user_id' => $user->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                }
            }
        }
        else{
            dd('other 2');
        }
//        dd($all_unique_ids);
//        dd($userArray);

        return response()->json($userArray);
    }

    public function searchStaffs(Request $request){
        //    dd($request->all());

        $searchKey  =   $request->search;
        //     dd($searchKey);
        $all_unique_ids =   [];
        $userArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    "user_type"   =>  'staff'
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $userArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"staff");
                }
            }
            else{
//                dd('phone');
                //teacher phone
                $groupTypeID     =   GroupType::where('group_type','staff')->first();
                $phoneDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$groupTypeID->id)
                    ->where('df.field_id','staff_phone')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users   =   DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                    ->where([
                        'usr.deleted_at'    =>  null,
                        'ui.deleted_at'    =>  null,
                        'ui.dynamic_field_id'    =>  $phoneDFid->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('usr.id','ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $userArray[] = MyHelper::singleUserDetail($user->id, "staff");
                    }
                }

            }
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $groupTypeID     =   GroupType::where('group_type','staff')->first();
            $firstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $users   =   DB::table('dynamic_field_users as usr')
                ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                ->where([
                    'usr.deleted_at'    =>  null,
                    'ui.deleted_at'    =>  null,
                    'ui.dynamic_field_id'    =>  $firstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('usr.id','ui.value')
                ->get();
//            dd($users);
            foreach ($users as $user) {
                $login = Login::where([
                    'user_type' => "staff",
                    'user_id' => $user->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->search);
                    $userArray[] = MyHelper::singleUserDetail($user->id, "staff");
                }
            }
        }

        else{
            dd('other 2');
        }
        //  dd($userArray);
        return response()->json($userArray);
    }

    public function assetCopies($assetId){
        //dd($assetId);
        /*asset->join->assetpurchage->join->assetcopirs*/
        $copies = AssetPurchase::join('assets','assets.id','asset_purchases.asset_id')
            ->join('asset_copies','asset_copies.asset_purchase_id','asset_purchases.id')
            ->where([
                'assets.deleted_at' => null,
                'asset_copies.deleted_at' => null,
                'asset_purchases.deleted_at' => null,
                'assets.id' =>  $assetId
            ])
            ->select('assets.title','asset_copies.*','asset_purchases.price')
            ->get();
//        $assetId = Hashids::decode($assetId)[0];

        $assetDetails = Asset::join('asset_purchases','asset_purchases.asset_id','assets.id')
            /*->where('assets.id',$assetId)*/
            //->select('assets.*','asset_purchases.p_name')
            ->first();
//        dd($assetDetails);
        return view('asset.assets_copies',[
            'copies' => $copies,
            'assetDetails' => $assetDetails,
        ]);
    }


    public function assetPurchaseCopies($assetPurchaseId){
        //dd($assetPurchaseId);
        $copies = AssetPurchase::join('assets','assets.id','asset_purchases.asset_id')
            ->join('asset_copies','asset_copies.asset_purchase_id','asset_purchases.id')
            ->where([
                'assets.deleted_at' => null,
                'asset_copies.deleted_at' => null,
                'asset_purchases.deleted_at' => null,
                'asset_copies.asset_purchase_id' =>  $assetPurchaseId
            ])
            ->select('assets.title','asset_copies.*','asset_purchases.price')
            ->get();
//        $assetId = Hashids::decode($assetId)[0];

        $assetDetails = Asset::join('asset_purchases','asset_purchases.asset_id','assets.id')
            /*->where('assets.id',$assetId)*/
            //->select('assets.*','asset_purchases.p_name')
            ->first();
//        dd($assetDetails);
        return view('asset.assets_purchase_copies',[
            'copies' => $copies,
            'assetDetails' => $assetDetails,
        ]);
    }

    public function printBarcode(Request $request){
        //dd($request->all());
        if ($request->exists('asset_copy')){
            $assetCopies = AssetPurchase::join('assets','assets.id','asset_purchases.asset_id')
                ->join('asset_copies','asset_copies.asset_purchase_id','asset_purchases.id')
                ->whereIn(
                    'asset_copies.id',$request->asset_copy
                )
                ->select('assets.title','asset_copies.*','asset_purchases.price')
                ->get();

            //dd($assetCopies);
            return view('asset.print_barcode',[
                'assetCopies' => $assetCopies,
            ]);
        }
        else{
            return redirect()->back()->with('error','Please select atleast one book copy');
        }

    }
}
