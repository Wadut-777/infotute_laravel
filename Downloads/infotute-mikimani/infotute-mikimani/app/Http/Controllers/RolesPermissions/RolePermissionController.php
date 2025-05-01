<?php

namespace App\Http\Controllers\RolesPermissions;

use App\Login;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Vinkla\Hashids\Facades\Hashids;

class RolePermissionController extends Controller{

    public function unblockPermission(Request $request){
        //dd($request->all());
        $request->validate([
            'type'         =>  'required',
            'type_id'      =>  'required',
            'permissionId' =>  'required',
        ]);
        $permissionId   =   Hashids::decode($request->permissionId)[0];
        DB::beginTransaction();
        try{
            $user_id  =  Hashids::decode($request->type_id)[0];
            $user     =  Login::where([
                'user_type' =>  $request->type,
                'user_id'   =>  $user_id,
            ])->first();
            //dd($permissionId,$user->id);
            DB::table('model_block_permissions')
                ->where([
                    'permission_id' =>  $permissionId,
                    'model_id'      =>  $user->id,
                ])
                ->delete();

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

    public function blockPermissions(Request $request){
        //dd($request->all());
        $request->validate([
            'type'        =>  'required',
            'type_id'     =>  'required',
            'permissions' =>  'required',
        ]);
        DB::beginTransaction();
        try{
            $user_id  =  Hashids::decode($request->type_id)[0];
            $user     =  Login::where([
                'user_type' =>  $request->type,
                'user_id'   =>  $user_id,
            ])->first();
            foreach ($request->permissions as $key=>$singlePermission){
                DB::table('model_block_permissions')->insert([
                    'permission_id'  =>  $singlePermission,
                    'model_id'       =>  $user->id
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success','Permission(s) block Successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    public function revokeRolePermission(Request $request){
        //dd($request->all());
        $request->validate([
            'type'       =>  'required',
            'type_id'    =>  'required',
            'accessName' =>  'required',
            'assessType' =>  'required',
        ]);
        DB::beginTransaction();
        try{
            $user_id  =  Hashids::decode($request->type_id)[0];
            $user     =  Login::where([
                'user_type' =>  $request->type,
                'user_id'   =>  $user_id,
            ])->first();
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            if ($request->assessType=="role"){
                $user->removeRole($request->accessName);

                $role = Role::findByName($request->accessName);
                // retrieve role's permissions id's, delete from model_block_permissions for user's, send deleted permission's id's

                $rolesPermission    =   DB::table('role_has_permissions')
                                        ->where('role_id','=',$role->id)
                                        ->get();

                $deletedPermissionIds = [];
                foreach ($rolesPermission as $singlePermission){
                    if (DB::table('model_block_permissions')
                        ->where([
                            'permission_id' =>  $singlePermission->permission_id,
                            'model_id'      =>  $user->id,
                        ])->exists()){
                        //dd($check);
                        $deletedPermissionIds[]  =  Hashids::encode($singlePermission->permission_id);
                        DB::table('model_block_permissions')
                            ->where([
                                'permission_id' =>  $singlePermission->permission_id,
                                'model_id'      =>  $user->id,
                            ])->delete();
                    }
                }
                //dd($role->id,$rolesPermission,$deletedPermissionIds);
            }
            else if ($request->assessType=="permission"){
                $user->revokePermissionTo($request->accessName);
            }
            else{
                return response()->json([
                    'status'  =>  'error',
                    'message' =>  'select role/permission',
                ]);
            }
            DB::commit();
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            if ($request->assessType=="role"){
                return response()->json([
                    'status'                =>  'success',
                    'deletedPermissionIds'  =>  $deletedPermissionIds
                ]);
            }
            return response()->json([
                'status'  =>  'success'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  =>  'error',
                'message' =>  'something went wrong',
            ]);
        }
    }

    public function customRolesPermissions(Request $request){
        //dd(Session::all());
        $request->validate([
            'type'     =>  'required',
            'type_id'  =>  'required',

        ]);

        if ($request->assess_type=='role'){
            $request->validate([
                'roles'    =>  'required',
            ]);
        }
        else if ($request->assess_type=='permission'){
            $request->validate([
                'permissions'  =>  'required',
            ]);
        }
        else{
            return redirect()->back()->with('error','Select role/permission');
        }
        DB::beginTransaction();
        try{
            $user_id  =  Hashids::decode($request->type_id)[0];
            $user     =  Login::where([
                'user_type' =>  $request->type,
                'user_id'   =>  $user_id,
            ])->first();
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            if ($request->assess_type=='role') {
                $user->assignRole($request->roles);
            }
            if ($request->assess_type=='permission') {
                $user->givePermissionTo($request->permissions);
            }

            //dd($user->session_id);
            DB::commit();

            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            return redirect()->back()->with('success',$request->assess_type.'(s) added Successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e);
        }
    }

    public function manageRolesPermissions(Request $request,$type,$type_id){
        //dd(Session::getId());
        //dd(Session::getHandler()->destroy('tGM1C4WraQfYVf1GHWyEXyjz3jRhvsCTDjkVRlaN'));
        $allRoles         =   Role::whereNotIn('name',["super_admin","admin"])->orderBy('name','ASC')->get();
        $allPermissions   =   Permission::orderBy('name','ASC')->get();

        $model_role  =   DB::table('logins as log')
                                    ->join('model_has_roles as mhr','mhr.model_id','=','log.id')
                                    ->where([
                                        'log.user_type' =>  $type,
                                        'log.user_id'   =>  $type_id
                                    ])
                                    ->select('mhr.role_id')
                                    ->get();

        $model_permission  =   DB::table('logins as log')
                    ->join('model_has_permissions as mhp','mhp.model_id','=','log.id')
                    ->where([
                        'log.user_type' =>  $type,
                        'log.user_id'   =>  $type_id
                    ])
                    ->select('mhp.permission_id')
                    ->get();

        $myRoleIds        =  [];
        $myPermissionIds  =  [];
        foreach ($model_role as $single){
            $myRoleIds[]  =   $single->role_id;
        }
        foreach ($model_permission as $single){
            $myPermissionIds[]    =   $single->permission_id;
        }
       // dd($myPermissionIds);

        $myAllRolePermissions   =   DB::table('role_has_permissions as rhp')
                                    ->whereIn('role_id',$myRoleIds)
                                    ->select('permission_id')
                                    ->get();
        $myAllPermissionIds =   [];
        foreach ($myAllRolePermissions as $single){
            $myAllPermissionIds[]    =   $single->permission_id;
        }
        //dd($myPermissionIds,$myAllPermissionIds);

        $myBlockPermissions   =   DB::table('logins as log')
                                  ->join('model_block_permissions as mbp','log.id','=','mbp.model_id')
                                  ->join('permissions as p','p.id','=','mbp.permission_id')
                                  ->where([
                                        'log.user_type' =>  $type,
                                        'log.user_id'   =>  $type_id
                                  ])
                                  ->select('p.id as permission_id','p.name as permission_name')
                                  ->orderBy('name','ASC')
                                  ->get();

        $myBlockPermissionIds =   [];
        foreach ($myBlockPermissions as $single){
            $myBlockPermissionIds[]  =  $single->permission_id;
        }
        //dd($myBlockPermissionIds);

        $request->session()->put('block_permissions', $myBlockPermissionIds);

       /* return view('permissions.manage-roles-permissions',[
            'allRoles'              =>  $allRoles,
            'allPermissions'        =>  $allPermissions,
            'myRoleIds'             =>  $myRoleIds,
            'myPermissionIds'       =>  $myPermissionIds,
            'type'                  =>  $type,
            'type_id'               =>  Hashids::encode($type_id),
            'myAllPermissionIds'    =>  $myAllPermissionIds,
            'myBlockPermissions'    =>  $myBlockPermissions,
            'myBlockPermissionIds'  =>  $myBlockPermissionIds,

        ]); */
        return view('permissions.manage-roles-permissions_new',[
            'allRoles'              =>  $allRoles,
            'allPermissions'        =>  $allPermissions,
            'myRoleIds'             =>  $myRoleIds,
            'myPermissionIds'       =>  $myPermissionIds,
            'type'                  =>  $type,
            'type_id'               =>  Hashids::encode($type_id),
            'myAllPermissionIds'    =>  $myAllPermissionIds,
            'myBlockPermissions'    =>  $myBlockPermissions,
            'myBlockPermissionIds'  =>  $myBlockPermissionIds,

        ]);
    }

    public function deleteRole(Request $request){
        //dd($request->all());
        $request->validate([
            'role_id'  =>  'required'
        ]);

        DB::beginTransaction();
        try {
            $role_id = Hashids::decode($request->role_id)[0];
            if ((DB::table('model_has_roles')->where('role_id','=',$role_id)->exists())||(DB::table('role_has_permissions')->where('role_id','=',$role_id)->exists())){
                return response()->json([
                    'status'   =>  'error',
                    'message'  =>  'Cannot delete when role is already assigned or role has permission'
                ]);
            }
            else{
                $role    = Role::findById($role_id);
                $role->delete();
                DB::commit();
                app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                return response()->json([
                    'status'  =>  'success'
                ]);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'   =>  'error',
                'message'  =>  'Something went wrong'
            ]);
        }
    }

    public function saveRoles(Request $request){
        //dd($request->all());
        $request->validate([
            'roleName'  =>  'required|max:30'
        ]);

        DB::beginTransaction();
        try{
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            if (!Role::where('name','=',$request->roleName)->exists()){
                Role::create(['name' => $request->roleName]);
                DB::commit();
                app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                return redirect()->back()->with('success','Role added Successful');
            }
            else{
                return redirect()->back()->with('error','Role already exists');
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }

    }

    public function assignRolePermissions(Request $request){
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        //dd($request->all());
        $roleId =   Hashids::decode($request->role_id)[0];
        $per_id =   Hashids::decode($request->permission_id)[0];

        $permission =   Permission::findById($per_id);
        $role       =   Role::findById($roleId);
        //dd($permission->name);

        if (!DB::table('role_has_permissions')->where([
            'permission_id' =>  $per_id,
            'role_id'       =>  $roleId,
        ])->exists()){
            //dd($permission->name);
            $role->givePermissionTo($permission->name);
        }
        else{
            //dd('bb');
            $role->revokePermissionTo($permission->name);
        }

        $myPermissions =   Role::from('roles as r')
                    ->join('role_has_permissions as rhp','r.id','=','rhp.role_id')
                    ->join('permissions as p','rhp.permission_id','=','p.id')
                    ->where('r.id',$roleId)
                    ->select('p.id as per_id','p.name')
                    ->orderBy('p.name','ASC')
                    ->get()
                    ->toArray();
        $myPermissionsId    =   [];
        foreach ($myPermissions as $sinPermissions){
            $myPermissionsId[]=Hashids::encode($sinPermissions['per_id']);
        }
        return response()->json([
            'status'          =>  'success',
            'myPermissions'   =>  $myPermissionsId,
        ]);
    }

    public function getAllPermissions(){
        $allPermissions =   Permission::select('id','name','module')->orderBy('name','ASC')->get()->toArray();
        $allModules =   Permission::orderBy('name','ASC')->distinct('module')->where('module','<>',null)->orderBy('module','ASC')->get(['module'])->toArray();
        //dd($allModules);
        return response()->json([
            'status'           =>  'success',
            'allPermissions'   =>  MyHelper::hashDBIds(['id'],$allPermissions),
            'allModules'       =>  $allModules
        ]);
    }

    public function getMyPermissions(Request $request){
        //dd($request->all());
        $roleId        =   Hashids::decode($request->role_id)[0];
        $myPermissions =   Role::from('roles as r')
                            ->join('role_has_permissions as rhp','r.id','=','rhp.role_id')
                            ->join('permissions as p','rhp.permission_id','=','p.id')
                            ->where('r.id',$roleId)
                            ->select('p.id as per_id','p.name','module')
                            ->orderBy('p.name','ASC')
                            ->get()
                            ->toArray();
        $myPermissionsId=[];
        foreach ($myPermissions as $sinPermissions){
            $myPermissionsId[]  =   Hashids::encode($sinPermissions['per_id']);
        }
        $allModules =   Permission::orderBy('name','ASC')->distinct('module')->where('module','<>',null)->orderBy('module','ASC')->get(['module'])->toArray();
//        dd($allModules);
        return response()->json([
            'status'          =>  'success',
            'myPermissions'   =>  $myPermissionsId,
            'allModules'      =>  $allModules,
            //'myPermissions'   =>  MyHelper::hashDBIds(['per_id'],$myPermissionsId),
        ]);
    }

    public function rolesPermissions(){
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $model_has_role_role_id       =   DB::table('model_has_roles')->distinct('role_id')->get(['role_id']);
        $role_has_permission_role_id  =   DB::table('role_has_permissions')->distinct('role_id')->get(['role_id']);
        //dd($model_has_role_role_id,$role_has_permission_role_id);
        $role_ids   =   [];
        foreach ($model_has_role_role_id as $single_role_id){
            $role_ids[]   =   $single_role_id->role_id;
        }
        foreach ($role_has_permission_role_id as $single_role_id){
            $role_ids[]   =   $single_role_id->role_id;
        }
        $role_ids       =   array_sort(array_unique($role_ids));
        //dd($role_ids);

        if (Auth::user()->role('super_admin')){
            $allRoles         =   Role::whereNotIn('name',["super_admin"])->orderBy('name','ASC')->get();
        }
        else{
            $allRoles         =   Role::whereNotIn('name',["super_admin","admin"])->orderBy('name','ASC')->get();
        }
        $allPermissions   =   Permission::all();
      /*  return view('permissions.roles-permissions',[
            'allRoles'        =>  $allRoles,
            'allPermissions'  =>  $allPermissions,
            'role_ids'        =>  $role_ids,
        ]);  */
        return view('permissions.roles-permissions_new',[
            'allRoles'        =>  $allRoles,
            'allPermissions'  =>  $allPermissions,
            'role_ids'        =>  $role_ids,
        ]);
    }

    public function updateRole(Request $request){
//        dd($request->all());
        $request->validate([
            'role_name'  =>  'required|max:30'
        ]);
        DB::beginTransaction();
        try{
            $role_id    =   Hashids::decode($request->role_id)[0];
//            dd($role_id);
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            if (!Role::where('name','=',$request->role_name)->exists()){
                Role::where('id', $role_id)->update(['name' => $request->role_name]);
                DB::commit();
                app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                return redirect()->back()->with('success','Role added Successful');
            }
            else{
//                dd('error');
                return redirect()->back()->with('error','Role already exists');
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }
    }

}
