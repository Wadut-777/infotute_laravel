import Example from '../components/ExampleComponent.vue';
import User from '../components/User.vue';
import Home from '../components/Home.vue';

import LeaveNavBar from '../components/Leave/LeaveNavbar.vue';
import PayrollNavBar from '../components/Payroll/PayrollNavbar.vue';

const LeaveHome     = () => import(/* webpackChunkName: "Leave" */ '../components/Leave/LeaveHome.vue');
const LeaveType     = () => import(/* webpackChunkName: "Leave" */ '../components/Leave/LeaveType.vue');
const Teacher       = () => import(/* webpackChunkName: "Leave" */ '../components/Leave/Teacher.vue');
const Staff         = () => import(/* webpackChunkName: "Leave" */ '../components/Leave/Staff.vue');
const LeaveRequest  = () => import(/* webpackChunkName: "Leave" */ '../components/Leave/LeaveRequest.vue');

const PayrollHome   = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/PayrollHome.vue');
const SalaryTemplateMonthly   = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/SalaryTemplateMonthly.vue');
const SalaryTemplateHourly    = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/SalaryTemplateHourly.vue');
const PayrollTeacher          = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/Teacher.vue');
const PayrollStaff            = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/Staff.vue');
const TeacherPaySlip          = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/TeacherPaySlip.vue');
const StaffPaySlip            = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/StaffPaySlip.vue');
const EmployeePaySlipHistory  = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/EmployeePaySlipHistory.vue');
const AdvancePayment          = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/AdvancePayment.vue');
const ReviewPayment          = () => import(/* webpackChunkName: "Payroll" */ '../components/Payroll/ReviewPayment.vue');


export const routes = [
    {
        path: '/payroll/review-payment',
        name:'review-payment',
        components: {
            default   : ReviewPayment,
            'nav-bar' : PayrollNavBar
        },
    },
    {
        path: '/payroll/advance-payment',
        name:'advance-payment',
        components: {
            default   : AdvancePayment,
            'nav-bar' : PayrollNavBar
        },
    },
    {
        path: '/payroll/employee-pay-slip-history/:empId/:type',
        name:'employee-pay-slip-history',
        components: {
            default   : EmployeePaySlipHistory,
            'nav-bar' : PayrollNavBar
        },
    },
    {
        path: '/payroll/teacher-pay-slip',
        name:'teacher-pay-slip',
        components: {
            default   : TeacherPaySlip,
            'nav-bar' : PayrollNavBar
        },
    },
    {
        path: '/payroll/staff-pay-slip',
        name:'staff-pay-slip',
        components: {
            default   : StaffPaySlip,
            'nav-bar' : PayrollNavBar
        },
    },
    {
        path: '/payroll',
        name:'payroll',
        components: {
            default   : PayrollHome,
            'nav-bar' : PayrollNavBar
        }
    },
    {
        path: '/payroll/template-monthly',
        name:'template-monthly',
        components: {
            default   : SalaryTemplateMonthly,
            'nav-bar' : PayrollNavBar
        }
    },
    {
        path: '/payroll/template-hourly',
        name:'template-hourly',
        components: {
            default   : SalaryTemplateHourly,
            'nav-bar' : PayrollNavBar
        }
    },
    {
        path: '/payroll/teacher',
        name:'payroll-teacher',
        components: {
            default   : PayrollTeacher,
            'nav-bar' : PayrollNavBar
        },
    },
    {
        path: '/payroll/staff',
        name:'payroll-staff',
        components: {
            default   : PayrollStaff,
            'nav-bar' : PayrollNavBar
        },
    },

    {
        path: '/leave/leave-request',
        name:'leave-request',
        components: {
            default   : LeaveRequest,
            'nav-bar' : LeaveNavBar
        }
    },
    {
        path: '/leave',
        name:'leave',
        components: {
            default   : LeaveHome,
            'nav-bar' : LeaveNavBar
        }
    },
    {
        path: '/leave/leave-type',
        name:'leave-type',
        components: {
            default   : LeaveType,
            'nav-bar' : LeaveNavBar
        }
    },
    {
        path: '/leave/teacher',
        name:'teacher',
        components: {
            default: Teacher,
            'nav-bar' : LeaveNavBar
        },
    },
    {
        path: '/leave/staff',
        name:'staff',
        components: {
            default: Staff,
            'nav-bar' : LeaveNavBar
        },
    },



    {
        path: '/leave/user',
        name:'user',
        components: {
            default: User,
        },
    },
    {
        path: '/leave/example',
        name: 'example',
        components: {
            default: Example,
        }
    },


    {
        path: '/',
        name:'dashboard',
        components: {
            default: Home,
        },
    },
    {
        path: '*',
        redirect: {
            name:'dashboard'
        }
    }

];
/*{ path: '/leave/', component: require('../components/ExampleComponent.vue').default },
    { path: '/leave/user', component: require('../components/User.vue').default }*/
