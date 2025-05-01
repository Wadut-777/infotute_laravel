<?php

namespace App\Http\Controllers\SchoolStructure;

use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\Hostel\RoomType;
use App\models\SchoolStructure\Block;
use App\models\SchoolStructure\RoomBench;
use App\models\SchoolStructure\RoomMultiType;
use App\models\SchoolStructure\SchoolFloor;
use App\models\SchoolStructure\SchoolRoom;
use App\models\SchoolStructure\SchoolRoomType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;

class SchoolStructureController extends Controller{

    public function deleteRoomUI(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            $idStaticElement = SchoolRoom::findOrFail($request->id);
            $floorId        = $idStaticElement->floor_id;
            $idStaticElement->delete();

            DB::commit();
            $allRooms = SchoolRoom::where([
                'floor_id'       => $floorId,
            ])
                ->get(['id', 'height as h', 'width as w', 'y', 'x', 'room_number'])
                ->toArray();

            return response()->json([
                'status'   => 'success',
                'allRooms' => $allRooms,
            ]);

        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'fail',
                'message' => 'Something Went Wrong',
            ]);
        }
    }

    public function idRoomUIText(Request $request){
        //dd($request->all());
        /*$request->validate([
            'eleId' =>  'required',
            'st_text'   =>  'required|max:50'
        ]);*/
        DB::beginTransaction();
        try{
            $check      = SchoolRoom::findOrFail($request->eleId);
            if ($check){
                $check->room_number   =   $request->st_text;
                $check->update();
            }
            DB::commit();
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Something went wrong'
            ]);
        }
    }

    public function addRoomUI(Request $request){
        //dd($request->all());
        $saveElementAbi = new SchoolRoom;
        $saveElementAbi->room_number      = 'room no';
        $saveElementAbi->floor_id         = $request->fid;
        $saveElementAbi->height           = 50;
        $saveElementAbi->width            = 50;
        $saveElementAbi->y                = 50;
        $saveElementAbi->x                = 50;
        $saveElementAbi->save();

        $allRoomElements  =   SchoolRoom::where([
            'floor_id'          => $request->fid,
        ])->get(['id','height as h','width as w','y','x','room_number'])
            ->toArray();
        return response()->json([
            'status'          =>  'success',
            'allRoomElements' =>  $allRoomElements,
        ]);
    }

    public function dragResizeRoom(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            //dd('aa');
            $findElementAbi =   SchoolRoom::findOrFail($request->eleId);
            if ($request->type=="resize"){
                $findElementAbi->height     =   $request->height;
                $findElementAbi->width      =   $request->width;
            }
            $findElementAbi->y        =   $request->yaxis;
            $findElementAbi->x        =   $request->xaxis;
            $findElementAbi->update();
            DB::commit();
            $myData =   [
                'id' =>   $request->eleId,
                'x'  =>   $findElementAbi->left,
                'y'  =>   $findElementAbi->top,
                'w'  =>   $findElementAbi->width,
                'h'  =>   $findElementAbi->height,
            ];

            return response()->json([
                'status'    =>  'success',
                'myData'    =>  $myData,
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function allFloorRoom(Request $request){
        $rooms  =  SchoolRoom::where(['floor_id'=>$request->floorId])
            ->select(['id','x','y','width as w','height as h','room_number'])
            ->get();
        return response()->json([
            'rooms'  =>  $rooms
        ]);
    }

    public function schoolRoomUI($fid){
        /* return view('school-structure.school-structure-room-ui',[
            'fid'  => $fid
        ]); */
        return view('school-structure.school-structure-room-ui_new',[
            'fid'  => $fid
        ]);
    }

    public function schoolStructureBlocks(){
        $allBlocks  =  Block::where('status','=','active')
            ->orderby('block_name','ASC')
            ->get(['id','block_name']);
     /*   return view('school-structure.school-structure-blocks', [
            'allBlocks' => $allBlocks,
        ]); */
        return view('school-structure.school-structure-blocks_new', [
            'allBlocks' => $allBlocks,
        ]);
    }

    public function schoolStructureUI($bId){
        /*$rooms  =  [['id'		 =>	 1,'level'  =>  3,'category'  =>  1,'space'      =>  3.01,
                    'x'			 =>  50,'y'	    =>  100,'width'	  =>  180,'height'	 =>  300,
                    'name'		 =>  'Abi Class 3.01'],];*/
        /*$floors  =  [['id'		 =>	 3,'name'		 =>  '3rd floor'],];*/
        /*if (!$bId){
            $bId  =  Block::where('status','=','active')->orderby('block_name','ASC')->first(['id']);
            $bId  =  $bId->id;
        }*/
        $blockID  =  $bId;
        $floorNo  =  1;
        $myFloors  =  SchoolFloor::where([
            'block_id'  =>  $blockID,
        ])->get();
        $floors  =  [];
        foreach ($myFloors as $key=>$floor){
            $floor['id']    =  $floor->id;
            $floor['no']    =  $floorNo;
            $floor['name']  =  $floor->floor_number;
            $floors[]  =  $floor;
            $floorNo++;
        }

        $myRooms  =  DB::table('school_floors as sf')
                     ->join('school_rooms as sr','sf.id','=','sr.floor_id')
                     ->where('sf.block_id','=',$blockID)
                     ->get();
        //dd($myRooms);
        $rooms  =  [];
        foreach ($myRooms as $key=>$room){
            $abiRoom['id']         =  $room->id;
            $abiRoom['level']      =  $room->floor_id;
            $abiRoom['category']   =  1;

            $abiRoom['space']      =  $room->space;
            $abiRoom['x']          =  $room->x;
            $abiRoom['y']          =  $room->y;
            $abiRoom['width']      =  $room->width;
            $abiRoom['height']     =  $room->height;

            $abiRoom['name']       =  $room->room_number;
            $rooms[]  =  $abiRoom;
        }

        $block  =  Block::findOrFail($blockID);
        //dd($block);

        return view('school-structure.school-structure-ui',[
               'rooms'      =>  $rooms,
               'floors'     =>  $floors,
               'block'      =>  $block,
               'blockID'    =>  $blockID
        ]);
    }

    public function updateSchoolRoom(Request $request){
        //dd($request->all());
        /*DB::beginTransaction();
        try{*/
            $retrieveSchoolRoom  =   SchoolRoom::findOrFail($request->roomId);

            if ($retrieveSchoolRoom){
                $retrieveSchoolRoom->room_number  = $request->editSchoolRoom;
                $retrieveSchoolRoom->floor_id     = $request->editSchoolFloor;
                if ($retrieveSchoolRoom->update()){
                    //update room type
                    foreach ($request->editRoomType as $singleRoomType){
                        if (!RoomMultiType::where([
                            ['room_type_id','=',$singleRoomType],
                            ['room_id','=',$retrieveSchoolRoom->id]
                        ])->exists()) {
                            $newMultiRoomType = new RoomMultiType;
                            $newMultiRoomType->room_id      = $retrieveSchoolRoom->id;
                            $newMultiRoomType->room_type_id = $singleRoomType;
                            $newMultiRoomType->save();
                        }
                        $ids[]  =  $singleRoomType;
                    }
                    RoomBench::where([
                            ['school_room_id', '=', $retrieveSchoolRoom->id]
                        ])->delete();
                    foreach ($request->bench as $key=>$bench) {
//                        dd($request->bench);
//                        if (!RoomBench::where([
//                            ['school_room_id', '=', $retrieveSchoolRoom->id],
//                            ['bench_no', '=', $request->bench[$key]],
//                            ['class_capacity', '=', $request->class[$key]],
//                            ['exam_capacity', '=', $request->exam[$key]],
//                        ])->exists()) {
                            $newBench = new RoomBench;
                            $newBench->school_room_id = $retrieveSchoolRoom->id;
                            $newBench->bench_no = $request->bench[$key];
                            $newBench->class_capacity = $request->class[$key];
                            $newBench->exam_capacity = $request->exam[$key];
                            $newBench->save();
//                        }
                        $idss[]  =  $bench;
                    }

                    RoomMultiType::where('room_id',$retrieveSchoolRoom->id)
                        ->whereNotIn('room_type_id', $ids)->delete();
                    DB::commit();

                    return redirect()->back()->with('success','School Room Updated Successfully');
                }
                else{
                    return redirect()->back()->with('error','Update Fail');
                }
            }
            else{
                return redirect()->back()->with('error','Room Not Found');
            }
        /*}
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }*/
    }

    public function schoolRoomDetails(Request $request){
       // dd($request->all());
        $retrieveSchoolRoom  =   SchoolRoom::findOrFail($request->schoolRoomId);
        //dd($retrieveSchoolRoom);
        $retrieveBlockId     =   SchoolFloor::findOrFail($retrieveSchoolRoom->floor_id);
        $retrieveBlock = Block::where(['id' => $retrieveBlockId->block_id])->first();
        //  dd($retrieveBlock->block_name);
        $retrieveBlockFloors    =   SchoolFloor::where([
                        'status'    =>  'active',
                        'block_id'  =>  $retrieveBlockId->block_id,
        ])->get();

        $multiRoomType  =   RoomMultiType::where([
                        'room_id'   =>  $request->schoolRoomId,
                        'status'    =>  'active',
        ])->get();

        $allRoomTypes   =   SchoolRoomType::all();

        $roomCapacity = RoomBench::where('school_room_id', $request->schoolRoomId)->get();
       // dd($room_capacity);

        //dd($multiRoomType);

        $selectedRoomType   =   [];
        $check  =   0;
        foreach ($allRoomTypes as $singleRoomType){
            foreach ($multiRoomType as $singleMultiRoomType){
                if ($singleRoomType->id==$singleMultiRoomType->room_type_id){
                    $check  = 1;
                }
            }
            if ($check==1){
                $selectedRoomType[]   =   [
                    'id'        =>  $singleRoomType->id,
                    'type_name' =>  $singleRoomType->type_name,
                    'selected'  =>  1
                ];
                $check  = 0;
            }
            else{
                $selectedRoomType[]   =   [
                    'id'        =>  $singleRoomType->id,
                    'type_name' =>  $singleRoomType->type_name,
                    'selected'  =>  0
                ];
            }
        }

        //dd($selectedRoomType);

        return response()->json([
                        'status'                =>  'success',
                        'retrieveSchoolRoom'    =>  $retrieveSchoolRoom,
                        'retrieveBlockFloors'   =>  $retrieveBlockFloors,
                        //'multiRoomType'         =>  $multiRoomType,
                        'blockId'               =>  $retrieveBlockId->block_id,
                        'selectedRoomType'      =>  $selectedRoomType,
                        'roomCapacity'       =>  $roomCapacity
        ]);
    }

    public function schoolRoomDetailsView(Request $request){
       // dd($request->all());
        $retrieveSchoolRoom  =   SchoolRoom::findOrFail($request->schoolRoomId);
        //dd($retrieveSchoolRoom);
        $retrieveBlockId     =   SchoolFloor::findOrFail($retrieveSchoolRoom->floor_id);
        $retrieveBlock = Block::where(['id' => $retrieveBlockId->block_id])->first();
        //  dd($retrieveBlock->block_name);
        $retrieveBlockFloors    =   SchoolFloor::where([
                        'status'    =>  'active',
                        'block_id'  =>  $retrieveBlockId->block_id,
        ])->get();
        //print_r($retrieveBlockFloors);
        $multiRoomType  =   RoomMultiType::where([
                        'room_id'   =>  $request->schoolRoomId,
                        'status'    =>  'active',
        ])->get();

        $allRoomTypes   =   SchoolRoomType::all();

        $roomCapacity = RoomBench::where('school_room_id', $request->schoolRoomId)->get();
     //   dd($roomCapacity);

        //dd($multiRoomType);

        $selectedRoomType   =   [];
        $check  =   0;
        foreach ($allRoomTypes as $singleRoomType){
            foreach ($multiRoomType as $singleMultiRoomType){
                if ($singleRoomType->id==$singleMultiRoomType->room_type_id){
                    $check  = 1;
                }
            }
            if ($check==1){
                $selectedRoomType[]   =   [
                    'id'        =>  $singleRoomType->id,
                    'type_name' =>  $singleRoomType->type_name,
                    'selected'  =>  1
                ];
                $check  = 0;
            }
            else{
                $selectedRoomType[]   =   [
                    'id'        =>  $singleRoomType->id,
                    'type_name' =>  $singleRoomType->type_name,
                    'selected'  =>  0
                ];
            }
        }

        //dd($selectedRoomType);

        return response()->json([
                        'status'                =>  'success',
                        'retrieveSchoolRoom'    =>  $retrieveSchoolRoom,
                        'retrieveBlockFloors'   =>  $retrieveBlockFloors,
                        //'multiRoomType'         =>  $multiRoomType,
                        'blockId'               =>  $retrieveBlock->block_name,
                        'selectedRoomType'      =>  $selectedRoomType,
                        'roomCapacity'       =>  $roomCapacity
        ]);
    }

    public function deleteSchoolRoom(Request $request){
        if (!SectionTimeTable::where('room_id',$request->schoolRoomId)->exists()) {
            if (SchoolRoom::findOrFail($request->schoolRoomId)->delete()) {
                return response()->json([
                    'status' => 'success'
                ]);
            } else {
                return response()->json([
                    'status' => 'fail',
                    'message'   =>  'Delete fails'
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'error',
                'message'   =>  "Cant delete room. Room is assigned to class schedule"
            ]);
        }
    }

    public function retrieveSchoolFloors(Request $request){
        //print_r($request->all());
        $schoolFloors   =   SchoolFloor::where('block_id',$request->blockID)->get();
        return response()->json([
            'status'        =>  'active',
            'schoolFloors'  =>  $schoolFloors,
        ]);
    }

    public function saveNewSchoolRoom(Request $request){
       // dd($request->all());
        $request->validate([
            'schoolRoom'         =>  'required',
            'schoolFloor'        =>  'required',
            /*'room_capacity'      =>  'required|numeric',
            'room_exam_capacity' =>  'numeric',*/
        ]);
        DB::beginTransaction();
        try{
            $newSchoolRoom  =   new SchoolRoom;
            $newSchoolRoom->room_number    =  $request->schoolRoom;
            $newSchoolRoom->floor_id       =  $request->schoolFloor;
            $newSchoolRoom->x              =  20;
            $newSchoolRoom->y              =  20;
            $newSchoolRoom->width          =  100;
            $newSchoolRoom->height         =  200;
            $newSchoolRoom->capacity       =  $request->room_capacity;
            $newSchoolRoom->exam_capacity  =  $request->room_exam_capacity;

            $newSchoolRoom->save();
            foreach ($request->roomType as $singleRoomType){
                $newMultiRoomType   =   new RoomMultiType;
                $newMultiRoomType->room_id      =   $newSchoolRoom->id;
                $newMultiRoomType->room_type_id =   $singleRoomType;
                $newMultiRoomType->save();
            }

            foreach ($request->bench as $key=>$bench){
                $newBench  = new RoomBench;
                $newBench->school_room_id   =   $newSchoolRoom->id;
                $newBench->bench_no         =   $request->bench[$key];
                $newBench->class_capacity   =   $request->class[$key];
                $newBench->exam_capacity    =   $request->exam[$key];
                $newBench->save();
            }
            //dd('success');
            DB::commit();
            return redirect()->back()->with('success','School Room Created Successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    public function deleteSchoolBlockFloor(Request $request){
        if (!SchoolRoom::where('floor_id',$request->floorId)->exists()) {
            if (SchoolFloor::findOrFail($request->floorId)->delete()) {
                return response()->json([
                    'status' => 'success'
                ]);
            } else {
                return response()->json([
                    'status' => 'fail'
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'error',
                'message'   =>  'Cant delete. Room exist for this floor.'
            ]);
        }
    }

    public function deleteSchoolRoomType(Request $request){
        if (SchoolRoomType::findOrFail($request->roomTypeId)->delete()){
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

    public function deleteSchoolBlock(Request $request){
        //print_r($request->all());
        if (!SchoolFloor::where('block_id',$request->blockId)->exists()) {
            if (Block::findOrFail($request->blockId)->delete()) {
                return response()->json([
                    'status' => 'success'
                ]);
            } else {
                return response()->json([
                    'status' => 'fail'
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'error',
                'message'   =>  'Cant delete. Floor exist for this block'
            ]);
        }
    }

    public function saveNewSchoolRoomType(Request $request){
        //dd($request->all());
        if (SchoolRoomType::where('name',$request->schoolRoomType)->exists()){
            return redirect()->back()->with('error','Room Type Already Exist');
        }
        else{
            $newRoomType   =   new SchoolRoomType;
            $newRoomType->name   =   $request->schoolRoomType;
            if ($newRoomType->save()){
                return redirect()->back()->with('success','Room Type Created Successfully');
            }
            else{
                return redirect()->back()->with('error','Error in Creating Room Type');
            }
        }
    }

    public function saveNewSchoolFloor(Request $request){
        //dd($request->all());
        $saveNewFloor   =   new SchoolFloor;
        $saveNewFloor->floor_number =   $request->floor_number;
        $saveNewFloor->block_id     =   $request->schoolBlockId;
        if ($saveNewFloor->save()){
            return redirect()->back()->with('success','Floor Created Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Creating Floor');
        }
    }

    public function saveNewSchoolBlock(Request $request){
        //dd($request->all());
        if (Block::where('block_name',$request->schoolBlock)->exists()){
            return redirect()->back()->with('error','Block Already Exist');
        }
        else{
            $newBlock   =   new Block;
            $newBlock->block_name   =   $request->schoolBlock;
            if ($newBlock->save()){
                return redirect()->back()->with('success','Block Created Successfully');
            }
            else{
                return redirect()->back()->with('error','Error in Creating Block');
            }
        }

    }

    public function schoolStructure(){
        $allBlocks  =   Block::where([
                    'status'  =>  'active'
        ])
            ->orderBy('block_name','ASC')
            ->get();

        $allFloors  =   SchoolFloor::where([
                    'status'  => 'active'
        ])
            ->orderBy('floor_number','ASC')
            ->get();

        $allRoomType    =   SchoolRoomType::where([
                    'status'  => 'active'
        ])
            ->orderBy('type_name','ASC')
            ->get();
        //dd($allRoomType);

        //$schoolRoom =   SchoolRoom::where('status','active')->get();
        $schoolRoom =   DB::table('school_rooms as sr')
                                ->join('school_floors as sf','sf.id','sr.floor_id')
                                ->join('blocks as b','b.id','sf.block_id')
                                ->select('sr.id as srID','sr.room_number as srn','b.block_name as bname','sf.floor_number as sfn','sr.capacity','sr.exam_capacity')
                                ->orderBy('b.block_name','ASC')
                                ->orderBy('sf.floor_number','ASC')
                                ->orderBy('sr.room_number','ASC')
                                ->where([
                                    'sr.deleted_at' =>  null,
                                    'sf.deleted_at' =>  null,
                                    'b.deleted_at' =>  null,
                                ])
                                ->get();
        //dd($schoolRoom);

        //$multiRoomTypes     =   RoomMultiType::where('status','active')->get();
        $multiRoomTypes     =   DB::table('room_multi_types as rmt')
                                        ->join('school_room_types as srt','srt.id','rmt.room_type_id')
                                        ->where([
                                            'rmt.deleted_at'    =>  null
                                        ])
                                        ->select('*')
                                        ->get();
        //dd($multiRoomTypes);


        /* return view('school-structure.school-structure',[
                        'allBlocks'         =>  $allBlocks,
                        'allFloors'         =>  $allFloors,
                        'allRoomType'       =>  $allRoomType,
                        'schoolRoom'        =>  $schoolRoom,
                        'multiRoomTypes'    =>  $multiRoomTypes,
        ]); */
        return view('school-structure.school-structure_new',[
            'allBlocks'         =>  $allBlocks,
            'allFloors'         =>  $allFloors,
            'allRoomType'       =>  $allRoomType,
            'schoolRoom'        =>  $schoolRoom,
            'multiRoomTypes'    =>  $multiRoomTypes,
        ]);
    }


}
