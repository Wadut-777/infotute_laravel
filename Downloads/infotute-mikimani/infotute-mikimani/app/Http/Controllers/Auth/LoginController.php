<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\models\Settings\OrganizationSettings;
use App\models\Settings\TermCondition;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    protected function sendFailedLoginResponse(Request $request)
    {
//        toast('Mismatched username and password.','error')->autoclose(10000);
//        return redirect()->back();
        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */

        //protected $redirectTo = '/';
    public function redirectTo()
    {

        $myBlockPermissions   =   DB::table('logins as log')
            ->join('model_block_permissions as mbp','log.id','=','mbp.model_id')
            ->join('permissions as p','p.id','=','mbp.permission_id')
            ->where([
                'log.user_type' =>  Auth::user()->user_type,
                'log.user_id'   =>  Auth::user()->user_id
            ])
            ->select('p.id as permission_id','p.name as permission_name')
            ->orderBy('name','ASC')
            ->get();

        $myBlockPermissionIds =   [];
        foreach ($myBlockPermissions as $single){
            $myBlockPermissionIds[]  =  $single->permission_name;
        }
        \Illuminate\Support\Facades\Session::put('block_permissions', $myBlockPermissionIds);

        //academic structure
        $keys    =   ['inst_academic_department','inst_academic_course','inst_academic_specialization','inst_academic_subject_credit'];
        $allSettings    =   OrganizationSettings::whereIn('key',$keys)
            ->get(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;


        $allSchool    =   OrganizationSettings::all(['key','value']);
        $school      =   [];
        foreach ($allSchool as $settings){
            $sinSet[$settings->key]   =   $settings->value;
            $school                =   $sinSet;
        }
        $objSchool   =   (object)$school;
        \Illuminate\Support\Facades\Session::put('acc_school', $objSchool);
        \Illuminate\Support\Facades\Session::put('acc_structure', $objSettings);
        \Illuminate\Support\Facades\Session::put('acc_session', MyHelper::currentSessionId());

//        dd(Session::get('acc_structure'));

        $user  =   auth()->user();
        \Illuminate\Support\Facades\Session::put('user', $user);

        if ($user->user_type === "admin") {
            return '/';
        }
        elseif ($user->user_type === "super_admin") {
            return '/';
        }
        elseif ($user->user_type === "student") {
            Auth::logout();
            Session::remove('password_hash');
//            Session::put('error', "Please login on the Infotute App ");
            return view('auth.login',['my_error'=>'please']);
        }
        elseif ($user->user_type === "parent") {
            Auth::logout();
            Session::remove('password_hash');
//            Session::put('error', "Please login on the Infotute App ");
            return view('auth.login',['my_error'=>'please']);
        }
        elseif ($user->user_type === "staff" && $user->status==="active") {
            return '/';
        }
        elseif ($user->user_type === "teacher" && $user->status==="active") {
            return '/';
        }
        else{
            Auth::logout();
            Session::remove('password_hash');
            return view('auth.login',['my_error'=>'please']);
        }
    }

    protected $username;
    /**
     * Get username property.
     *
     * @return string
     */
    public function username(){
        return $this->username;
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){
        /*dd(Auth::check());
        if (Auth::check()){
            redirect('/');
        }*/

        /*if (Auth::guest()){
            dd('not guest');
            //return route('/');
        }
        else{
            dd('guest');
        }*/
        $this->middleware('guest')->except('logout');
        $this->username = $this->findUsername();
    }

    public function findUsername(){
        $login = request()->input('username');
        $fieldType = 'username';
//        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        request()->merge([$fieldType => $login]);

        return $fieldType;
    }

    public function showLoginForm()
    {
        $allSchool    =   OrganizationSettings::all(['key','value']);
        $school      =   [];
        foreach ($allSchool as $settings)
        {
            $sinSet[$settings->key]   =   $settings->value;
            $school                =   $sinSet;
        }
        $objSchool   =   (object)$school;
        $TermsCondition = TermCondition::orderBy('sort','ASC')->get();

        $data   =   ['objSchool' => $objSchool,'TermsCondition' => $TermsCondition];
        return view('auth.login',$data);

    }


    /*public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();

        return $this->loggedOut($request) ?: redirect('login');
    }*/

    /*protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string|exists:logins,username',
            //$this->username() => 'required|string|exists:logins,username,status,active',
            'password' => 'required|string',
        ]);
    }*/

    /*public function authenticate(Request $request) {
        dd('aa');
        if ( Auth::attempt( ['username' => $request->username, 'password' => $request->password, 'status' => "active"] ) ) {
            // Authentication passed...
            return redirect()->intended( '/' );
        }
        else{
            return redirect()->intended( 'login' );
        }
    }*/

}
