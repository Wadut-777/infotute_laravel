<div class="cardd">
    <div class="">
        <table class="table card-table ">
            @can('organization-profile-read')
                @if(!in_array('organization-profile-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr class="border-bottom">
                        <td>
                            <a href="{{route('organization-settings')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Manage Org. Profile</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
            @can('academic-structure-read')
                @if(!in_array('academic-structure-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr class="border-bottom">
                        <td>
                            <a href="{{route('acc-structure')}}">
                                <i class="fa fa-cloud-upload" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Academic Structure</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan

            {{--<tr class="border-bottom">
                <td>
                    <a href="{{route('set-billing')}}">
                        <i class="fa fa-inr" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">&nbsp; Billing</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>--}}
            @can('import-export-setting-read')
                @if(!in_array('import-export-setting-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr class="border-bottom">
                        <td>
                            <a href="{{route('set-impoxpo')}}">
                                <i class="fa fa-exchange" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Import/Export</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan


            {{-- <tr class="border-bottom">
                 <td>
                     <a href="{{route('set-stdalert')}}">
                         <i class="fa fa-exclamation-triangle" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                         <span style="color:#6b6f80">Student Alerts</span>
                     </a>
                 </td>
                 <td class="text-right"></td>
             </tr>--}}

            @can('email-template-read')
                @if(!in_array('email-template-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr class="border-bottom">
                        <td>
                            <a href="{{route('set-email-template')}}">
                                <i class="fa fa-envelope-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Email Templates</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan

            @can('module-on-off-read')
                @if(!in_array('module-on-off-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr class="border-bottom">
                        <td>
                            <a href="{{route('set-modules')}}">
                                <i class="fa fa-eye-slash" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Modules On/Off</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan

            {{--<tr class="border-bottom">
                <td>
                    <a href="{{route('set-apis')}}">
                        <i class="fa fa-cloud-upload" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">APIs</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>--}}
            @can('holiday-read')
                @if(!in_array('holiday-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr class="border-bottom">
                        <td>
                            <a href="{{route('holidays')}}">
                                <i class="fa fa-cloud-upload" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Holiday</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan

            {{-- <tr class="border-bottom">
                 <td>
                     <a href="{{route('subj-category')}}">
                         <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                         <span style="color:#6b6f80">Subject Category</span>
                     </a>
                 </td>
                 <td class="text-right"></td>
             </tr>--}}
            @can('notification-templates-read')
                @if(!in_array('notification-templates-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr >
                        <td>
                            <a href="{{route('notification-templates')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Notification Templates</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
            @can('organization-terms-conditions-read')
                @if(!in_array('organization-terms-conditions-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr>
                        <td>
                            <a href="{{route('terms-conditions')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Org. Terms and Conditions</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
            @can('empty-table-message-read')
                @if(!in_array('empty-table-message-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr>
                        <td>
                            <a href="{{route('empty-table-message')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Empty Table Message</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
            @can('sms-module-read')
                @if(!in_array('sms-module-read', \Illuminate\Support\Facades\Session::get('block_permissions')))

                    <tr>
                        <td>
                            <a href="{{route('sms-module')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">SMS Module</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
            @can('weekly-off-read')
                @if(!in_array('weekly-off-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <tr>
                        <td>
                            <a href="{{route('weekly_off')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Weekly Off</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
            @can('leave-setting-read')
                @if(!in_array('leave-setting-read', \Illuminate\Support\Facades\Session::get('block_permissions')))

                    <tr>
                        <td>
                            <a href="{{route('leave_setting')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Leave setting</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
            @can('in-out-time-read')
                @if(!in_array('in-out-time-read', \Illuminate\Support\Facades\Session::get('block_permissions')))

                    <tr>
                        <td>
                            <a href="{{route('intime-outtime')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Intime Outtime</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif
            @endcan
                @can('rfid-settings')
                    @if(!in_array('rfid-settings', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <tr>
                            <td>
                                <a href="{{route('rfid-settings')}}">
                                    <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                    <span style="color:#6b6f80">RFID Settings</span>
                                </a>
                            </td>
                            <td class="text-right"></td>
                        </tr>
                    @endif
                @endcan
                @if(auth()->user()->user_type==="super_admin")
                    <tr>
                        <td>
                            <a href="{{route('terms-condition-multiple')}}">
                                <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                <span style="color:#6b6f80">Dynamic Multi Tab</span>
                            </a>
                        </td>
                        <td class="text-right"></td>
                    </tr>
                @endif


            <tr>
                <td>
                    <a href="{{route('password-change-setting')}}">
                        <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Password Change Setting</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

                <tr>
                    <td>
                        <a href="{{route('admission-rollno-setting')}}">
                            <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                            <span style="color:#6b6f80">Admission Roll-No Setting</span>
                        </a>
                    </td>
                    <td class="text-right"></td>
                </tr>

        </table>
    </div>
</div>
