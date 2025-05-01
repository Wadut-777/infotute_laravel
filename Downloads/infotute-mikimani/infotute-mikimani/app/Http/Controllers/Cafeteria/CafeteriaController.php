<?php

namespace App\Http\Controllers\Cafeteria;

use App\models\Cafe\CafeEverydayMenu;
use App\models\Cafe\CafeFoodItem;
use App\models\Cafe\CafeItemCart;
use App\models\Cafe\CafeItemType;
use App\models\Cafe\Cafeteria;
use App\models\Cafe\Order;
use App\models\Cafe\OrderMaster;
use App\models\Cafe\ServingCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CafeteriaController extends Controller
{
    //get cafeteria page
    public function getManageCafeteriaPage()
    {
        $getCafe = Cafeteria::all();
        $data = ['allCafe' => $getCafe];
     //   return view('cafeteria.manage_cafeteria',$data);
        return view('cafeteria.manage_cafeteria_new',$data);
    }

    //save new cafeteria
    public function saveNewCafeteria(Request $request)
    {
        if(!Cafeteria::where(['cafe_name'=>$request->x,'phone'=>$request->y])->exists())
        {
            $newCafe             = new Cafeteria();
            $newCafe->cafe_name  = $request->x;
            $newCafe->phone      = $request->y;
            $newCafe->status     =  1;
            if($newCafe->save())
            {
                return response()->json([
                    'status'    =>  'success',
                    'cafeID'    =>  $newCafe->id,
                    'cafeName'  =>  $newCafe->cafe_name,
                    'cafePhone' =>  $newCafe->phone
                ]);
            }
            else{
                return response()->json([
                    'status'    => 'fail',
                    'message'   => 'Failed !'
                ]);
            }
        }
        else
        {
            return response()->json([
                'status'    => 'fail',
                'message'   => 'Cafe Already Exists !'
            ]);
        }
    }

    //update cafe name
    public function updateCafeName(Request $request)
    {
        $updateCafeName             = Cafeteria::findOrFail($request->cafeID);
        $updateCafeName->cafe_name  = $request->cafeName;
        $updateCafeName->update();

        return response()->json([
            'status' => 'success',
        ]);
    }

    //update cafe contact number
    public function updateCafePhone(Request $request)
    {
        $updateCafeName         = Cafeteria::findOrFail($request->cafeID);
        $updateCafeName->phone  = $request->cafePhone;
        $updateCafeName->update();

        return response()->json([
            'status' => 'success',
        ]);
    }


    //disable/enable cafeteria
    public function enableDisableCafeteria(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'cafeID' => 'required|exists:cafeterias,id',
        ]);

        $checkStatus = Cafeteria::where('id',$request->cafeID)->pluck('status')->first();

        if($checkStatus == 1)
        {
            $deleteMenu = Cafeteria::where(['status'=>1,'id'=>$request->cafeID])->first();
            $deleteMenu->status = 0;
            $deleteMenu->update();

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'disable'
                ]);
            }
        }
        elseif ($checkStatus == 0)
        {
            $deleteMenu = Cafeteria::where(['status'=>0,'id'=>$request->cafeID])->first();
            $deleteMenu->status = 1;
            $deleteMenu->update();

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'enable'
                ]);
            }
        }
        else
        {
            return response()->json([
                'status' => 'fail'
            ]);
        }

    }

    //add manager page-- add category/serve time
    public function addManagerCafeteria($id)
    {
        $cafeName = Cafeteria::where(['status'=>1, 'id'=>$id])->first();

        $allCategory = CafeItemType::where(['cafe_id'=>$cafeName->id])->get();

        $getAllCategory = ServingCategory::where(['cafe_id'=>$cafeName->id])->get();

        $data = [
            'id'             => $id,
            'cafeName'       => $cafeName,
            'allCategory'    => $allCategory,
            'getAllCategory' => $getAllCategory
        ];

       /* return view('cafeteria.manage_menu_cafeteria',$data);*/
        return view('cafeteria.manage_menu_cafeteria_new',$data);
    }

    //save item category
    public function addItemCategoryCafe(Request $request)
    {
        $request->validate([
            'catName' => 'required|min:3|max:180',
            'cafe_id' => 'required|exists:cafeterias,id'
        ]);

        $newCategory = new CafeItemType();
        $newCategory->category_name = $request->catName;
        $newCategory->cafe_id       = $request->cafe_id;
        $newCategory->status        = 1;
        $newCategory->save();

        return redirect()->route('cafe-manage-menu',$request->cafe_id);
    }

    //save and list food item under category page
    public function saveFoodItemUnderCategory($id)
    {
        $id =  \Vinkla\Hashids\Facades\Hashids::decode($id);
        $category = CafeItemType::where(['status'=>1, 'id'=>$id])->first();

        $allFoodItem = CafeFoodItem::where(['category⁯_id'=>$category->id])->get();

        $data = [
            'id'          => $id,
            'category'    => $category,
            'allFoodItem' => $allFoodItem
        ];

       /* return view('cafeteria.manage_food_item_cafeteria',$data);*/
        return view('cafeteria.manage_food_item_cafeteria_new',$data);
    }

    //save food item under category post
    public function saveFoodItemUnderCategoryPost(Request $request)
    {
        $request->validate([
            'cat_id'     => 'required|exists:cafe_item_types,id',
            'itemName'   => 'required|min:3|max:180',
            'price'      => 'required|numeric',
            'stdPrice'   => 'required|numeric',
            'staffPrice' => 'required|numeric',
//            'stock'      => 'required|in:0,1',
//            'available'  => 'nullable|numeric',
            'itemtype'   => 'required|in:0,1',
            'descrip'    => 'nullable|min:4|max:500',
        ]);

        $newFoodItem = new CafeFoodItem();
        $newFoodItem->item_name       = $request->itemName;
        $newFoodItem->price           = $request->price;
        $newFoodItem->type            = $request->itemtype;
        $newFoodItem->category⁯_id     = $request->cat_id;
//        $newFoodItem->available       = $request->available;
        $newFoodItem->mrp_student     = $request->stdPrice;
        $newFoodItem->mrp_staff       = $request->staffPrice;
//        $newFoodItem->stock           = $request->stock;
        $newFoodItem->description     = $request->descrip;

        if($request->image == "")
        {

        }
        else
        {
            //extension
            $filenameWithExt = $request->file('image')->getClientOriginalName();
            //get file name
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            //get file extension
            $extension = $request->file('image')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
            //upload image to public/Images folder
            $path = $request->file('image')->storeAs('public/cafe_menu', $fileNameToStore);

            //image name
            $newFoodItem->file = $fileNameToStore;
        }

        $newFoodItem->status = 1;
        if($newFoodItem->save())
        {
            return redirect()->route('save-food-item',\Vinkla\Hashids\Facades\Hashids::encode($request->cat_id));
        }
        else
        {
            return redirect()->route('save-food-item',\Vinkla\Hashids\Facades\Hashids::encode($request->cat_id));
        }
    }

    //update category name
    public function updateCategoryName(Request $request)
    {
        $updateCafeName = CafeItemType::findOrFail($request->catID);
        $updateCafeName->category_name  = $request->catName;
        $updateCafeName->update();

        return response()->json([
            'status' => 'success',
        ]);
    }

    //disable/enable food category
    public function enableDisableFoodCategory(Request $request)
    {
        $request->validate([
            'catID' => 'required|exists:cafe_everyday_menus,id'
        ]);

        $checkStatus = CafeItemType::where('id',$request->catID)->pluck('status')->first();

        if($checkStatus == 1)
        {
            $deleteMenu = CafeItemType::where(['status'=>1,'id'=>$request->catID])->first();
            $deleteMenu->status = 0;
            $deleteMenu->update();

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'disable'
                ]);
            }
        }
        elseif ($checkStatus == 0)
        {
            $deleteMenu = CafeItemType::where(['status'=>0,'id'=>$request->catID])->first();
            $deleteMenu->status = 1;
            $deleteMenu->update();

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'enable'
                ]);
            }
        }
        else
        {
            return response()->json([
                'status' => 'fail'
            ]);
        }
    }

    //delete food item
    public function deleteFoodItem(Request $request)
    {
        if(CafeFoodItem::where(['id'=>$request->itemID,'status'=>1])->exists())
        {
            $deleteItem = CafeFoodItem::where(['id'=>$request->itemID,'status'=>1])->first();
            $deleteItem->status = 0;
            $deleteItem->update();

            return response()->json([
                'status' => 'disable'
            ]);

        }
        elseif (CafeFoodItem::where(['id'=>$request->itemID,'status'=>0])->exists())
        {
            $deleteItem = CafeFoodItem::where(['id'=>$request->itemID,'status'=>0])->first();
            $deleteItem->status = 1;
            $deleteItem->update();

            return response()->json([
                'status' => 'enable'
            ]);
        }
        else
        {
            return response()->json([
                'status' => 'fail'
            ]);
        }


    }


//    ------------------------------------------

    //Serving Category

    public function manageServingCategory()
    {
        $getAllCategory = ServingCategory::where('status',1)->get();
        $data = ['getAllCategory' => $getAllCategory];

        return view('cafeteria.manage_serving_category',$data);
    }

    //save serving category
    public function saveServingCategory(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'cafe_id' => 'required|exists:cafeterias,id',
            'name'    => 'required|min:3|max:90',
            'allTime' => 'required|in:0,1'
        ]);

        if($request->allTime == 0)
        {
            $request->validate([
                'serveStartTime' => 'required|date_format:H:i',
                'serveEndTime'   => 'required|date_format:H:i'
            ]);
        }
        elseif($request->allTime == 1)
        {
            $request->validate([
                'serveStartTime' => 'nullable|date_format:H:i',
                'serveEndTime'   => 'nullable|date_format:H:i'
            ]);

            $request->serveEndTime   = null;
            $request->serveStartTime = null;
        }

        $newCategory = new ServingCategory();
        $newCategory->cafe_id          = $request->cafe_id;
        $newCategory->name             = $request->name;
        $newCategory->serve_start_time = $request->serveStartTime;
        $newCategory->serve_end_time   = $request->serveEndTime;
        $newCategory->all_time         = $request->allTime;
        $newCategory->status           = 1;
        $newCategory->save();

        return redirect()->back();

    }

    //disable/enable serving category
    public function deleteServingCategory(Request $request)
    {
        $request->validate([
            'serveID' => 'required|exists:serving_categories,id',
        ]);

        $checkStatus = ServingCategory::where('id',$request->serveID)->pluck('status')->first();

        if($checkStatus == 1)
        {
            $deleteMenu = ServingCategory::where(['status'=>1,'id'=>$request->serveID])->first();
            $deleteMenu->status = 0;

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'disable'
                ]);
            }
        }
        elseif ($checkStatus == 0)
        {
            $deleteMenu = ServingCategory::where(['status'=>0,'id'=>$request->serveID])->first();
            $deleteMenu->status = 1;

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'enable'
                ]);
            }
        }
        else
        {
            return response()->json([
                'status' => 'fail'
            ]);
        }

    }

    //edit serving category
    public function editServingCategory(Request $request)
    {
        $request->validate([
            'uId'       => 'required|exists:serving_categories,id',
            'serveName' => 'required|min:3|max:90',
            'available' => 'in:0,1'
        ]);

        if($request->available == 0)
        {
            $request->validate([
                'stime' => 'required|date_format:H:i',
                'etime' => 'required|date_format:H:i'
            ]);
        }
        elseif($request->available == 1)
        {
            $request->validate([
                'stime' => 'nullable|date_format:H:i',
                'etime' => 'nullable|date_format:H:i'
            ]);

            $request->etime = null;
            $request->stime = null;
        }


        $editCategory = ServingCategory::where(['status'=>1,'id'=>$request->uId])->first();
        $editCategory->name             = $request->serveName;
        $editCategory->serve_start_time = $request->stime;
        $editCategory->serve_end_time   = $request->etime;
        $editCategory->all_time         = $request->available;
        $editCategory->update();

        return redirect()->back();
    }

    //cafeteria list for everyday menu
    public function cafeteriaListEverydayMenu()
    {
        $cafe = Cafeteria::where('status',1)->get();

        $data = ['cafe'=>$cafe];

      //  return view('cafeteria.cafeteria_list_everyday_menu',$data);
        return view('cafeteria.cafeteria_list_everyday_menu_new',$data);
    }

//    manage today menu
    public function manageEverydayMenu($id)
    {
        $getServingCat = ServingCategory::where(['status'=>1,'cafe_id' => $id])->get();  //hardcoded for cafe 1
        $getMenuCat = CafeItemType::where(['status'=>1,'cafe_id' => $id])->get();        //hardcoded for cafe 1
        $getAllItems = DB::table('cafe_food_items')
            ->join('cafe_item_types','cafe_item_types.id','cafe_food_items.category⁯_id')
            ->where(['cafe_food_items.status'=>1,'cafe_item_types.status'=>1,'cafe_item_types.cafe_id'=>$id])
            ->select('cafe_food_items.*')
            ->get();                                                                  //hardcoded for cafe 1

        //get today serving category
        $getTodayServe = DB::table('serving_categories')
            ->join('cafe_everyday_menus','cafe_everyday_menus.serve_id','=','serving_categories.id')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->where(['serving_categories.status'=>1,'serving_categories.cafe_id'=>$id,'cafe_item_types.cafe_id'=>$id])
            ->whereDate( 'cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->groupBy('serving_categories.name')
            ->orderBy('serving_categories.id','ASC')
            ->select('serving_categories.*','cafe_everyday_menus.serve_id','cafe_everyday_menus.item_id','cafe_food_items.category⁯_id')
            ->get();

        //get today menu
        $getTodayMenu = DB::table('cafe_everyday_menus')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->where(['cafe_food_items.status'=>1,'cafe_item_types.status'=>1,'cafe_item_types.cafe_id'=>$id])
            ->whereDate( 'cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->select(
                'cafe_food_items.*',
                'cafe_everyday_menus.item_id',
                'cafe_everyday_menus.status',
                'cafe_everyday_menus.serve_id',
                'cafe_everyday_menus.stock as mstock',
                'cafe_everyday_menus.id as menuId',
                'cafe_item_types.id as cat_id',
                'cafe_item_types.category_name'
            )
            ->get();

        //get today item category
        $getTodayCat = DB::table('cafe_everyday_menus')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->where(['cafe_food_items.status'=>1,'cafe_item_types.status'=>1,'cafe_item_types.cafe_id'=>$id])
            ->whereDate( 'cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->groupBy('cafe_item_types.category_name')
            ->orderBy('cafe_item_types.id','ASC')
            ->select(
                'cafe_food_items.*',
                'cafe_everyday_menus.item_id',
                'cafe_everyday_menus.serve_id',
                'cafe_item_types.id as cat_id',
                'cafe_item_types.category_name'
            )
            ->get();

        $data = [
            'getServingCat' => $getServingCat,
            'getMenuCat'    => $getMenuCat,
            'getAllItems'   => $getAllItems,
            'getTodayMenu'  => $getTodayMenu,
            'getTodayCat'   => $getTodayCat,
            'getTodayServe' => $getTodayServe
        ];

       /* return view('cafeteria.manage_everyday_menu',$data);*/
        return view('cafeteria.manage_everyday_menu_new',$data);
    }


    //save everyday menu
    public function postEverydayMenu(Request $request){
        if($request->date_range == 1) {
            $request->validate([
                'from_date' => 'required',
                'to_date'   => 'required'
            ]);

            $fromDate = Carbon::parse($request->from_date);
            $toDate = Carbon::parse($request->to_date);

            $getDiff = $fromDate->diffInDays($toDate);

            $inputs = $request->input('item');
            if ($inputs==null){
                return redirect()->back()->with('error','Please select an item');
            }

            for($i = 0; $i<=$getDiff; $i++) {
                foreach($inputs as $arr) {
                    foreach($arr as $key => $mm) {
                        foreach($mm as $rr) {
                            $newMenu = new CafeEverydayMenu();
                            $newMenu->serve_id = $key;
                            $newMenu->item_id = $rr;
                            $newMenu->menu_date = Carbon::parse($request->from_date)->addDay($i);
                            $newMenu->status = 1;
                            $newMenu->save();
                        }
                    }
                }
            }
        }
        elseif ($request->date_range == 0) {
            $request->validate([
                'menu_date' => 'required',
            ]);

            $inputs = $request->input('item');
            if ($inputs==null){
                return redirect()->back()->with('error','Please select an item');
            }
            foreach ($inputs as $arr) {
                foreach ($arr as $key => $mm) {
                    foreach ($mm as $rr) {
                        $newMenu = new CafeEverydayMenu();
                        $newMenu->serve_id = $key;
                        $newMenu->item_id = $rr;
                        $newMenu->menu_date = Carbon::parse($request->menu_date);
                        $newMenu->status = 1;
                        $newMenu->save();
                    }
                }
            }
        }

        return redirect()->back()->with('success','Menu added successful');

    }

    // enable/disable from everyday menu
    public function deleteEverydayMenuItem(Request $request)
    {
        $request->validate([
            'serveID' => 'required|exists:cafe_everyday_menus,id'
        ]);

        $checkStatus = CafeEverydayMenu::where('id',$request->serveID)->pluck('status')->first();

        if($checkStatus == 1)
        {
            $deleteMenu = CafeEverydayMenu::where(['status'=>1,'id'=>$request->serveID])->first();
            $deleteMenu->status = 0;

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'disable'
                ]);
            }
        }
        elseif ($checkStatus == 0)
        {
            $deleteMenu = CafeEverydayMenu::where(['status'=>0,'id'=>$request->serveID])->first();
            $deleteMenu->status = 1;

            if($deleteMenu->update())
            {
                return response()->json([
                    'status' => 'enable'
                ]);
            }
        }
        else
        {
            return response()->json([
                'status' => 'fail'
            ]);
        }

    }

    //update everyday menu item stock
    public function updateFoodItemStock(Request $request)
    {
        $request->validate([
            'id'        => 'required|exists:cafe_everyday_menus,id',
            'available' => 'required|numeric'
        ]);

        $updateStock = CafeEverydayMenu::where(['status'=>1,'id'=>$request->id])->first();
        $updateStock->stock = $request->available;
        $updateStock->update();

        return redirect()->back();

    }

    //display menu cafe wise

    //list cafe
    public function displayCafe()
    {
        $getCafe = Cafeteria::where('status',1)->get();

        $data = ['getCafe' => $getCafe];

      //  return view('cafeteria.today_cafe_staff',$data);
        return view('cafeteria.today_cafe_staff_new',$data);
    }

    //display menu
    public function displayMenuCafe($id)
    {
        $getCafeName = Cafeteria::where(['status'=>1,'id'=>$id])->first();

        $today = Carbon::today();

        $getServeTime = DB::table('cafe_everyday_menus')
            ->join('serving_categories','serving_categories.id','=','cafe_everyday_menus.serve_id')
            ->where(['serving_categories.status'=>1,'serving_categories.cafe_id'=>$id])
            ->whereDate('cafe_everyday_menus.menu_date','=',$today)
            ->where('cafe_everyday_menus.stock','>',0)
            ->groupBy('cafe_everyday_menus.serve_id')
            ->select('serving_categories.*')
            ->get();

        $getCategory = DB::table('cafe_everyday_menus')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->whereDate( 'cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->where(['cafe_food_items.status'=>1,'cafe_item_types.status'=>1,'cafe_item_types.cafe_id'=>$id])
            ->groupBy('cafe_food_items.category⁯_id')
            ->select('cafe_item_types.*')
            ->get();

        $getMenu = DB::table('cafe_everyday_menus')
            ->join('cafe_food_items','cafe_everyday_menus.item_id','=','cafe_food_items.id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->whereDate( 'cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->where(['cafe_food_items.status'=>1,'cafe_item_types.cafe_id'=>$id])
            ->where('cafe_everyday_menus.stock','>',0)
            ->select(
                'cafe_food_items.*',
                'cafe_everyday_menus.serve_id',
                'cafe_everyday_menus.id as menuId',
                'cafe_everyday_menus.status as menuStat'
            )
            ->get();

        $count = 0;
        $amount = 0;

        $getQuantity = DB::table('cafe_everyday_menus')
            ->join('cafe_item_carts','cafe_item_carts.menu_item_id','=','cafe_everyday_menus.id')
            ->where(['cafe_everyday_menus.status'=>1,'cafe_item_carts.status'=>1,'user_id'=>1])
            ->whereDate( 'cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
            ->select('cafe_item_carts.quantity','cafe_item_carts.amount')
            ->get();

        foreach ($getQuantity as $me)
        {
            $count += $me->quantity;
            $amount = $amount + ($me->amount * $me->quantity);
        }

        $data = [
            'getCafeName'  => $getCafeName,
            'getServeTime' => $getServeTime,
            'getCategory'  => $getCategory,
            'getCartItem'  => $getQuantity,
            'getMenu'      => $getMenu,
            'count'        => $count,
            'amount'       => $amount
        ];

      /*  return view('cafeteria.today_cafe_menu_staff',$data);*/
        return view('cafeteria.today_cafe_menu_staff_new',$data);
    }

    //add to cart
    public function addToCartCafe(Request $request)
    {

        $request->validate([
            'id'     => 'required|exists:cafe_everyday_menus,id',
            'qty'    => 'required|numeric',
            'userId' => 'required'            //validation yet to be done
        ]);

        //get serve id
        $serveTime = DB::table('cafe_item_carts')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','cafe_item_carts.menu_item_id')
            ->where([
                'cafe_everyday_menus.status' =>1,
                'cafe_item_carts.status'     =>1,
                'cafe_item_carts.user_id'    =>1,
            ])
            ->whereDate('cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
            ->orderBy('cafe_item_carts.id','desc')
            ->pluck('cafe_everyday_menus.serve_id')
            ->first();

        $cafeId = DB::table('cafe_item_carts')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','cafe_item_carts.menu_item_id')
            ->join('serving_categories','serving_categories.id','=','cafe_everyday_menus.serve_id')
            ->where([
                'cafe_everyday_menus.status' =>1,
                'cafe_item_carts.status'     =>1,
                'cafe_item_carts.user_id'    =>1,
                'serving_categories.status'  => 1
            ])
            ->whereDate('cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
            ->orderBy('cafe_item_carts.id','desc')
            ->pluck('serving_categories.cafe_id')
            ->first();

        $req = CafeEverydayMenu::where(['id'=>$request->id,'status'=>1])
            ->whereDate('menu_date','=',Carbon::today()->format('Y-m-d'))
            ->pluck('serve_id')
            ->first();

        $cafe = DB::table('cafe_everyday_menus')
            ->join('serving_categories','serving_categories.id','=','cafe_everyday_menus.serve_id')
            ->where(['cafe_everyday_menus.id'=>$request->id,'cafe_everyday_menus.status'=>1,'serving_categories.status'=>1])
            ->whereDate('cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->pluck('serving_categories.cafe_id')
            ->first();

        if(!CafeItemCart::where(['user_id'=>$request->userId,'menu_item_id'=>$request->id,'status'=>1])->exists())
        {
            if($request->qty !== 0)
            {
                if(($cafeId == null) || ($cafeId == $cafe))
                {
                    if(($serveTime == null) || ($serveTime == $req))
                    {
                        //insert to cart
                        $addToCart = new CafeItemCart();
                        $addToCart->user_id = $request->userId;
                        $addToCart->menu_item_id = $request->id;
                        $addToCart->quantity = $request->qty;

                        //todo if student tn mrp for student, if staff tn mrp for staff if outsider tn mrp
                        $getPrice = DB::table('cafe_everyday_menus')
                            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
                            ->where([
                                'cafe_everyday_menus.status' => 1,
                                'cafe_food_items.status'     => 1,
                                'cafe_everyday_menus.id'     => $request->id
                            ])
                            ->pluck('cafe_food_items.price')
                            ->first();

                        $addToCart->amount = $getPrice;
                        $addToCart->status = 1;

                        if($addToCart->save())
                        {
                            $count = 0;
                            $amount = 0;

                            $getQuantity = DB::table('cafe_everyday_menus')
                                ->join('cafe_item_carts','cafe_item_carts.menu_item_id','=','cafe_everyday_menus.id')
                                ->where(['cafe_everyday_menus.status'=>1,'cafe_item_carts.status'=>1,'user_id'=>1])
                                ->whereDate( 'cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
                                ->select('cafe_item_carts.quantity','cafe_item_carts.amount')
                                ->get();

                            foreach ($getQuantity as $me)
                            {
                                $count += $me->quantity ;
                                $amount = $amount + ($me->amount * $me->quantity);
                            }

                            return response()->json([
                                'status' => 'success',
                                'cost'  => $amount,
                                'qty'   => $count
                            ]);
                        }
                        else
                        {
                            return response()->json([
                                'status' => 'fail'
                            ]);
                        }


                    }
                    else
                    {
                        return response()->json([
                            'status' => 'fail',
                            'msg'    => 'serving time should be same'
                        ]);
                    }
                }
                else
                {
                    return response()->json([
                        'status' => 'diffCafe',
                        'msg'    => 'Cafe should be same'
                    ]);
                }


            }

            else
            {
                $count = 0;
                $amount = 0;

                $getQuantity = DB::table('cafe_everyday_menus')
                    ->join('cafe_item_carts','cafe_item_carts.menu_item_id','=','cafe_everyday_menus.id')
                    ->where(['cafe_everyday_menus.status'=>1,'cafe_item_carts.status'=>1,'user_id'=>1])
                    ->whereDate( 'cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
                    ->select('cafe_item_carts.quantity','cafe_item_carts.amount')
                    ->get();

                foreach ($getQuantity as $me)
                {
                    $count += $me->quantity ;
                    $amount = $amount + ($me->amount * $me->quantity);
                }


                return response()->json([
                    'status' => 'deleted',
                    'cost'   => $amount,
                    'qty'    => $count
                ]);
            }


        }
        else
        {
            //update cart quantity wrt item

            $getCart = CafeItemCart::where(['user_id'=>$request->userId,'menu_item_id'=>$request->id,'status'=>1])->first();


            if($request->qty == 0)
            {
                $getCart->delete();

                $count = 0;
                $amount = 0;

                $getQuantity = DB::table('cafe_everyday_menus')
                    ->join('cafe_item_carts','cafe_item_carts.menu_item_id','=','cafe_everyday_menus.id')
                    ->where(['cafe_everyday_menus.status'=>1,'cafe_item_carts.status'=>1,'user_id'=>1])
                    ->whereDate( 'cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
                    ->select('cafe_item_carts.quantity','cafe_item_carts.amount')
                    ->get();

//                $getQuantity = CafeItemCart::where(['user_id'=>1,'status'=>1])->whereDate( 'created_at','=',Carbon::today()->format('Y-m-d'))->get();
                foreach ($getQuantity as $me)
                {
                    $count += $me->quantity ;
                    $amount = $amount + ($me->amount * $me->quantity);
                }

                return response()->json([
                    'status' => 'deleted',
                    'cost'  => $amount,
                    'qty'   => $count
                ]);
            }
            else
            {
                $getCart->quantity = $request->qty;
                $getPrice = DB::table('cafe_everyday_menus')
                    ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
                    ->where([
                        'cafe_everyday_menus.status'=>1,
                        'cafe_food_items.status'=>1,
                        'cafe_everyday_menus.id'=>$request->id
                    ])
                    ->pluck('cafe_food_items.price')
                    ->first();

                $getCart->amount = $getPrice;
                $getCart->update();

                if($getCart->update())
                {
                    $count = 0;
                    $amount = 0;

                    $getQuantity = DB::table('cafe_everyday_menus')
                        ->join('cafe_item_carts','cafe_item_carts.menu_item_id','=','cafe_everyday_menus.id')
                        ->where(['cafe_everyday_menus.status'=>1,'cafe_item_carts.status'=>1,'user_id'=>1])
                        ->whereDate( 'cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
                        ->select('cafe_item_carts.quantity','cafe_item_carts.amount')
                        ->get();

//                    $getQuantity = CafeItemCart::where(['user_id'=>1,'status'=>1])->whereDate( 'created_at','=',Carbon::today()->format('Y-m-d'))->get();
                    foreach ($getQuantity as $me)
                    {
                        $count += $me->quantity ;
                        $amount = $amount + ($me->amount * $me->quantity);
                    }

                    return response()->json([
                        'status' => 'success',
                        'cost'  => $amount,
                        'qty'   => $count
                    ]);
                }
                else
                {
                    return response()->json([
                        'status' => 'fail'
                    ]);
                }
            }




        }
    }

    //show in cart
    public function ShowInCart($id)
    {
        $getCafe = Cafeteria::where(['id'=>$id])->first();

        // todo check all conditions before ordering

        $getItem = DB::table('cafe_item_carts')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','cafe_item_carts.menu_item_id')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->whereDate( 'cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
            ->where(['cafe_item_carts.status'=>1,'cafe_everyday_menus.status'=>1,'cafe_item_carts.user_id'=>1])
            ->select(
                'cafe_food_items.*',
                'cafe_item_carts.quantity',
                'cafe_item_carts.amount',
                'cafe_everyday_menus.id as menuId',
                'cafe_everyday_menus.stock as menuStock'
            )
            ->get();

        $amount = 0;

//        $getTotalPrice  = CafeItemCart::where(['user_id'=>1,'status'=>1])->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))->get();
        foreach ($getItem as $me)
        {
            if($me->menuStock != 0)
            {
                $amount += $me->amount * $me->quantity;
            }

        }

        $data = ['getCafe' => $getCafe,'getItem' => $getItem,'amount' => $amount];

      /*  return view('cafeteria.show_cart_staff',$data);*/
        return view('cafeteria.show_cart_staff_new',$data);
    }

    //edit item in cart
    public function editItemInCart(Request $request)
    {
        $request->validate([
            'id'     => 'required|exists:cafe_everyday_menus,id',
            'qty'    => 'required|numeric',
            'userId' => 'required'    //validation yet to be done
        ]);

        $getCart = CafeItemCart::where(['user_id'=>$request->userId,'menu_item_id'=>$request->id,'status'=>1])->first();


        if($request->qty == 0)
        {
            $getCart->delete();

            return response()->json([
                'status' => 'deleted'
            ]);
        }
        else
        {
            $getCart->quantity = $request->qty;
            $getPrice = DB::table('cafe_everyday_menus')
                ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
                ->where([
                    'cafe_everyday_menus.status'=>1,
                    'cafe_food_items.status'=>1,
                    'cafe_everyday_menus.id'=>$request->id
                ])
                ->pluck('cafe_food_items.price')
                ->first();

            $calculatedAmt = $getPrice * $request->qty;

//            $getCart->amount = $calculatedAmt;
            $getCart->update();

            $amount = 0;
            $getTotalPrice  = CafeItemCart::where(['user_id'=>1,'status'=>1])->whereDate( 'created_at','=',Carbon::today()->format('Y-m-d'))->get();
            foreach ($getTotalPrice as $me)
            {
                $amount += $me->amount * $me->quantity;
            }

            if($getCart->update())
            {
                return response()->json([
                    'status' => 'success',
                    'cost'  => $calculatedAmt,
                    'tot'   => $amount
                ]);
            }
            else
            {
                return response()->json([
                    'status' => 'fail'
                ]);
            }
        }


    }

    //generate order_id
    private function generateOrderID($length=12)
    {

        $gen = substr(str_shuffle(str_repeat($x = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length / strlen($x)))), 1, $length);

        if (!OrderMaster::where('generated_id', $gen)->exists())
        {
            return $gen;
        }
        else
        {
            $this->generateOrderID();
        }

    }

    //order button to order -- discard from cart
    public function OrderFromCafeteria(Request $request)
    {
        $request->validate([
            'user_id' => 'required',   // validation yet to be done
            'totAmt'  => 'required|numeric|min:1'
        ]);

        $getCartItem = DB::table('cafe_item_carts')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','cafe_item_carts.menu_item_id')
            ->where(['cafe_item_carts.status'=>1,'cafe_item_carts.user_id'=>1])
            ->select('cafe_item_carts.*','cafe_everyday_menus.stock')
            ->get();

        $checkStatusItemCart = DB::table('cafe_item_carts')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','cafe_item_carts.menu_item_id')
            ->join('serving_categories','serving_categories.id','=','cafe_everyday_menus.serve_id')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->join('cafeterias','cafeterias.id','=','cafe_item_types.cafe_id')
            ->where('cafe_everyday_menus.stock','>',0)
            ->where([
                'serving_categories.status'  => 1,
                'cafe_item_types.status'     => 1,
                'cafe_food_items.status'     => 1,
                'cafe_everyday_menus.status' => 1,
                'cafeterias.status'          => 1,
                'cafe_item_carts.status'     => 1,
                'cafe_item_carts.user_id'    => 1
            ])
            ->select('cafe_item_carts.*','cafe_everyday_menus.stock')
            ->get();

//        dd($checkStatusItemCart);

        if(!$checkStatusItemCart->isEmpty())
        {

            $newOrder = new OrderMaster();
            $newOrder->generated_id   = $this->generateOrderID();
            $newOrder->user_id        = $request->user_id;
            $newOrder->order_status   = 0;
            $newOrder->payment_status = 0;
            $newOrder->amount         = $request->totAmt;
            $newOrder->payment_mode   = "cash";
            $newOrder->status         = 1;
            if($newOrder->save())
            {

                foreach($getCartItem as $food)
                {
                    foreach($checkStatusItemCart as $cart)
                    {
                        if($food->id == $cart->id)
                        {
                            $saveOrder = new Order();
                            $saveOrder->order_id = $newOrder->id;
                            $saveOrder->item_id  = $food->menu_item_id;
                            $saveOrder->quantity = $food->quantity;
                            $saveOrder->amount   = $food->amount;
                            $saveOrder->status   = 1;
                            if($food->stock != 0)
                            {
                                if($saveOrder->save())
                                {
                                    $getCart = CafeItemCart::where(['id'=>$food->id])->first();

                                    $getCart->delete();

                                }

                            }
                            else
                            {
                                $getCart = CafeItemCart::where(['id'=>$food->id])->first();

                                $getCart->delete();
                            }
                        }

                    }


                }

                $getOrderId = OrderMaster::where(['id'=>$newOrder->id,'status'=>1])->pluck('generated_id')->first();

                return redirect()->route('order-now-page',$getOrderId);
            }
            else
            {
                return redirect()->back();
            }
        }
        else
        {
            foreach($getCartItem as $item)
            {
                $getCart = CafeItemCart::where(['id'=>$item->id])->first();
                $getCart->delete();
            }

            return redirect()->back();
        }

//        }
//        else
//        {
//            $getGenId = OrderMaster::where(['user_id'=>$request->user_id,'status'=>1])
//                ->where('order_status','<>',3)
//                ->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))
//                ->pluck('generated_id')
//                ->first();
//
//            return redirect()->route('order-now-page',$getGenId);
//        }


    }

    //get order id page
    public function getOrderIDPage($id)
    {
        $getOrderId = OrderMaster::where(['generated_id'=>$id,'status'=>1])->first();

        /*return view('cafeteria.order_placed')->with(['getOrderId'=>$getOrderId]);*/
        return view('cafeteria.order_placed_new')->with(['getOrderId'=>$getOrderId]);
    }




    //manager part

    //get all orders list for cafeteria 1
    public function getAllOrdersListCafe()
    {
        //pending orders
        $getOrderList = OrderMaster::where(['status'=>1])
//            ->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))
            ->get();

        $getItem = DB::table('order_masters')
            ->join('orders','order_masters.id','=','orders.order_id')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','orders.item_id')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->where(['orders.status'=>1])
//            ->where('order_masters.order_status','<>',3)
//            ->whereDate('order_masters.created_at','=',Carbon::today()->format('Y-m-d'))
            ->select('cafe_food_items.*','order_masters.id as orderID','orders.quantity','orders.amount')
            ->get();

        $getServe = DB::table('order_masters')
            ->join('orders','order_masters.id','=','orders.order_id')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','orders.item_id')
            ->join('serving_categories','serving_categories.id','=','cafe_everyday_menus.serve_id')
            ->where(['orders.status'=>1])
//            ->where('order_masters.order_status','<>',3)
//            ->whereDate('order_masters.created_at','=',Carbon::today()->format('Y-m-d'))
            ->select('serving_categories.*','order_masters.id as orderId')
            ->groupBy('serving_categories.name','order_masters.id')
            ->get();
//        dd($getServe);

        $data = ['getOrderList' => $getOrderList,'getItem' => $getItem, 'getServe' => $getServe,'order' => null];


       /* return view('cafeteria.manage_orders_manager',$data);*/
        return view('cafeteria.manage_orders_manager_new',$data);
    }

//    my orders staff
    public function myOrders()
    {
        //recent orders
        $myOrders = OrderMaster::where(['user_id'=>1,'status'=>1])
//             ->where('order_status','<>',3)
//            ->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))
            ->get();

        $getItem = DB::table('order_masters')
            ->join('orders','order_masters.id','=','orders.order_id')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','orders.item_id')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->where(['orders.status'=>1,'order_masters.user_id'=>1])
//            ->where('order_masters.order_status','<>',3)
//            ->whereDate('order_masters.created_at','=',Carbon::today()->format('Y-m-d'))
            ->select('cafe_food_items.*','order_masters.id as orderID','order_masters.order_status','orders.quantity','orders.amount')
            ->get();


        $getServe = DB::table('order_masters')
            ->join('orders','order_masters.id','=','orders.order_id')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','orders.item_id')
            ->join('serving_categories','serving_categories.id','=','cafe_everyday_menus.serve_id')
            ->where(['orders.status'=>1,'order_masters.user_id'=>1])
//             ->where('order_masters.order_status','<>',3)
//            ->whereDate('order_masters.created_at','=',Carbon::today()->format('Y-m-d'))
            ->select('serving_categories.*','order_masters.id as orderId')
            ->groupBy('serving_categories.name','order_masters.id')
            ->get();

        $getCafe = DB::table('order_masters')
            ->join('orders','order_masters.id','=','orders.order_id')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','orders.item_id')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->join('cafeterias','cafeterias.id','=','cafe_item_types.cafe_id')
            ->where(['orders.status'=>1,'order_masters.user_id'=>1])
//             ->where('order_masters.order_status','<>',3)
//            ->whereDate('order_masters.created_at','=',Carbon::today()->format('Y-m-d'))
            ->select('order_masters.id as orderId','cafeterias.cafe_name','cafeterias.id as cid')
            ->groupBy('cafeterias.cafe_name','order_masters.id')
            ->get();

//        dd($getCafe);

//         //previous orders
//         $myOrdersPre = OrderMaster::where(['user_id'=>1,'status'=>1,'order_status'=>3])->get();


        $data = [
            'myOrders' => $myOrders,
            'getItem'  => $getItem,
            'getServe' => $getServe,
            'getCafe' => $getCafe
//             'myOrdersPre' => $myOrdersPre
        ];

    //    return view('cafeteria.my_order',$data);
        return view('cafeteria.my_order_new',$data);
    }

    //accept order
    public function acceptOrderManager(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'id' => 'required|numeric|exists:order_masters,id'
        ]);

        $getOrderId = OrderMaster::where(['id'=>$request->id,'status'=>1])->first();
        $getOrderId->order_status = 1;
        if($getOrderId->update())
        {
            $getOrderQty = Order::where(['status'=>1,'order_id'=>$request->id])->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))->get();

            foreach ($getOrderQty as $qty)
            {
                $getItem = CafeEverydayMenu::where(['status'=>1,'id'=>$qty->item_id])->first();
                $getItem->stock = $getItem->stock - $qty->quantity;
                $getItem->update();

            }
            return redirect()->route('all-orders');  //with message
        }
        else
        {
            return redirect()->route('all-orders');  //with message
        }
    }

    //change order status ajax
    public function changeOrderStatusAjax(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'id' => 'required|numeric|exists:order_masters,id',
            'orderStatus' => 'required|in:1,2,4,3'
        ]);

        $getOrderMaster = OrderMaster::where(['status'=>1,'id'=>$request->id])->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))->first();
        $getOrderMaster->order_status = $request->orderStatus;
        if($request->orderStatus == 3)
        {
            $getOrderMaster->payment_status = 1;
        }
        if($getOrderMaster->update())
        {
            return response()->json([
                'status' => 'success',
                'orderStatus' => $request->orderStatus
            ]);
        }
        else
        {
            return response()->json([
                'status' => 'fail'
            ]);
        }
    }

    //cancel order
    public function cancelMyOrder(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'id' =>'required|numeric|exists:order_masters,id'
        ]);
        $cancelOrderMaster = OrderMaster::where(['id'=>$request->id,'status'=>1])->first();
        if($cancelOrderMaster->order_status == 0)
        {
            $cancelOrderMaster->status = 0;
            if($cancelOrderMaster->update())
            {
                $getItem = Order::where(['order_id'=>$request->id,'status'=>1])->get();
                foreach ($getItem as $item)
                {
                    $item->status = 0;
                    $item->update();
                }
            }
            return redirect()->route('my-orders')->with('message','Order Cancelled');
        }
        else
        {
            return redirect()->route('my-orders')->with('message','Order already accepted');
        }

    }


    //reorder from my orders
    public function reorderFromMyCart($id)
    {
        if(OrderMaster::where(['status'=>1,'id'=>$id])->exists())
        {
            if(!CafeItemCart::where(['user_id'=>1,'status'=>1])->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))->exists())
            {

//                \Carbon\Carbon::parse($serve->serve_end_time) < \Carbon\Carbon::now() && ($serve->serve_start_time != null || $serve->serve_end_time != null)


                $getOrderItem = DB::table('orders')
                    ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','orders.item_id')
                    ->where(['orders.order_id'=>$id,'orders.status'=>1,'cafe_everyday_menus.status'=>1])
                    ->where('cafe_everyday_menus.stock','>',0)
//                    ->whereDate('cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
                    ->select('orders.quantity','orders.amount','cafe_everyday_menus.serve_id','cafe_everyday_menus.item_id')
                    ->get();

                $getTodayMenu = DB::table('cafe_everyday_menus')
                    ->join('serving_categories','serving_categories.id','=','cafe_everyday_menus.serve_id')
                    ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
                    ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
                    ->join('cafeterias','cafeterias.id','=','cafe_item_types.cafe_id')
                    ->where('cafe_everyday_menus.stock','>',0)
//                    ->where('serving_categories.serve_end_time','>', Carbon::now() and 'serving_categories.serve_start_time','<>', null or 'serving_categories.serve_start_time','<>', null)
                    ->whereDate('cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
                    ->where([
                        'serving_categories.status'  => 1,
                        'cafe_item_types.status'     => 1,
                        'cafe_food_items.status'     => 1,
                        'cafe_everyday_menus.status' => 1,
                        'cafeterias.status'          => 1
                    ])
                    ->select('cafe_everyday_menus.*','serving_categories.serve_end_time','serving_categories.serve_start_time')
                    ->get();

//                dd($getTodayMenu, Carbon::now()->format('h:m'));

                foreach($getTodayMenu as $menu)
                {
                    foreach ($getOrderItem as $item)
                    {

                        if($menu->item_id == $item->item_id && $menu->serve_id == $item->serve_id)
                        {
                            if($menu->serve_end_time < Carbon::now() && ($menu->serve_start_time != null || $menu->serve_end_time != null))
                            {

                            }
                            else
                            {
                                $cart = new CafeItemCart();
                                $cart->user_id = 1;
                                $cart->menu_item_id = $menu->id;
                                $cart->quantity = $item->quantity;
                                $cart->amount = $item->amount;
                                $cart->status = 1;
                                $cart->save();
                            }
                        }
                    }
                }

            }
            else
            {
                return redirect()->back()->with('message','Cart not empty');
            }

        }

        $cafe = DB::table('cafe_item_carts')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','cafe_item_carts.menu_item_id')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->where(['cafe_item_carts.status'=>1,'cafe_item_carts.user_id'=>1])
            ->whereDate('cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
            ->pluck('cafe_item_types.cafe_id as cid')
            ->first();

        if($cafe == null || $cafe == "")
        {
            return redirect()->back()->with('message','Item not available');
        }
        else
        {
            return redirect()->route('show-cart',$cafe);
        }

    }


    //check if cart empty
    public function checkIfCartEmpty(Request $request)
    {
        if(!CafeItemCart::where(['user_id'=>1,'status'=>1])->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))->exists())
        {
            return response([
                'status' => 'success',
            ]);
        }
        else
        {
            return response([
                'status' => 'fail'
            ]);
        }

    }

    //if cart not empty then empty cart ajax
    public function emptyCartAjax(Request $request)
    {
        $getCart = CafeItemCart::where(['user_id'=>1,'status'=>1])
            ->whereDate('created_at','=',Carbon::today()->format('Y-m-d'))
            ->get();

        foreach ($getCart as $cart)
        {
            $cart->delete();
        }

        return response([
            'status' => 'success'
        ]);
    }


    //reject order
    public function rejectOrderManager(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric|exists:order_masters,id'
        ]);

        $getOrder = OrderMaster::where(['id'=>$request->id,'status'=>1])->first();
        $getOrder->order_status = 5;
        $getOrder->update();

        return redirect()->route('all-orders');
    }

    //edit item details
    public function editItemDetails(Request $request)
    {
        $request->validate([
            'uId'        => 'required|exists:cafe_food_items,id',
            'itemName'   => 'required|required|min:3|max:180',
            'price'      => 'required|numeric',
            'stPricemo'  => 'required|numeric',
            'staffPrice' => 'required|numeric',
            'itemtype'   => 'required|in:0,1',
            'descrip'    => 'nullable|min:4|max:500',
            'cat_id'     => 'required|exists:cafe_item_types,id',
        ]);

        if(CafeFoodItem::where(['id'=>$request->uId])->exists())
        {
            $editItem = CafeFoodItem::where('id',$request->uId)->first();
            $editItem->item_name = $request->itemName;
            $editItem->price = $request->price;
            $editItem->type = $request->itemtype;
            $editItem->mrp_student     = $request->stPricemo;
            $editItem->mrp_staff       = $request->staffPrice;
            $editItem->description     = $request->descrip;
            $editItem->category⁯_id = $request->cat_id;

            if($request->image == "")
            {

            }
            else
            {
                //extension
                $filenameWithExt = $request->file('image')->getClientOriginalName();
                //get file name
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                //get file extension
                $extension = $request->file('image')->getClientOriginalExtension();
                //file name with date, to be stored in database
                $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                //upload image to public/Images folder
                $path = $request->file('image')->storeAs('public/cafe_menu', $fileNameToStore);

                //image name
                $editItem->file = $fileNameToStore;
            }

            if($editItem->update())
            {
                return redirect()->route('save-food-item',\Vinkla\Hashids\Facades\Hashids::encode($request->cat_id));
            }
            else
            {
                return redirect()->route('save-food-item',\Vinkla\Hashids\Facades\Hashids::encode($request->cat_id));
            }
        }
        else
        {
            return redirect()->route('save-food-item',\Vinkla\Hashids\Facades\Hashids::encode($request->cat_id))->with('fail','Item does not exist!');
        }
    }


}
