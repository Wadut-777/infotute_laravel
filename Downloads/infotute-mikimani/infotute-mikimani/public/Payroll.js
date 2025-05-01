(window["webpackJsonp"] = window["webpackJsonp"] || []).push([["Payroll"],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/AdvancePayment.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/AdvancePayment.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datatable */ "./node_modules/vuejs-datatable/dist/vuejs-datatable.esm.js");
/* harmony import */ var vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! vuejs-datepicker */ "./node_modules/vuejs-datepicker/dist/vuejs-datepicker.esm.js");


/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      allAdvancePayment: [],
      adPid: null,
      amount: null,
      pay_type: "cash",
      pay_date: new Date(),
      findAbiMonth: [],
      isLoad: false
    };
  },
  components: {
    'datatable': vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__["VuejsDatatableFactory"],
    Datepicker: vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__["default"]
  },
  methods: {
    retrieveAdvanceSalaryMonth: function retrieveAdvanceSalaryMonth(adId) {
      var _this = this;

      axios({
        method: 'get',
        url: "/get-advance-payment-month",
        params: {
          advancePaymentId: adId
        }
      }).then(function (response) {
        if (response.data.status === "success") {
          _this.findAbiMonth = response.data.findAbiMonth;
        } else {
          alert("Something Went Wrong");
        }
      })["catch"](function (response) {
        alert("Something Went Wrong");
      });
    },
    submitPayment: function submitPayment(e) {
      var _this2 = this;

      e.preventDefault();
      this.isLoads = true;
      axios({
        method: 'patch',
        url: "/save-pay-advance-payment",
        data: {
          adPaymentId: this.adPid,
          amount: this.amount,
          pay_type: this.pay_type,
          pay_date: this.pay_date
        }
      }).then(function (response) {
        _this2.isLoads = false;

        if (response.data.status === "success") {
          var myfind = _this2.allAdvancePayment.find(function (p) {
            return p.id === _this2.adPid;
          });

          myfind.status = 'paid';
          myfind.payment_date = _this2.pay_date;
          alert(response.data.message);
        } else if (response.data.status === "error") {
          alert(response.data.message);
        } else if (response.data.status === "errors") {}
      })["catch"](function (response) {});
    },
    advancePay: function advancePay(apId) {
      this.adPid = apId;
      var myfind = this.allAdvancePayment.find(function (p) {
        return p.id === apId;
      });
      this.amount = myfind.amount;
    },
    updateStatus: function updateStatus(event, apId) {
      var _this3 = this;

      //console.log(event.target.value,lrId);
      this.isLoad = true;
      axios({
        method: 'patch',
        url: "/update-advance-payment-status",
        data: {
          advancePaymentId: apId,
          advancePaymentStatus: event.target.value
        }
      }).then(function (response) {
        _this3.isLoad = false;

        if (response.data.status === "success") {
          var myfind = _this3.allAdvancePayment.find(function (p) {
            return p.id === apId;
          });

          myfind.status = event.target.value;
          alert("Status Updated Successful");
        } else {
          alert("Something Went Wrong");
        }
      })["catch"](function (response) {
        alert("Something Went Wrong");
      });
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    }
  },
  computed: {},
  created: function created() {
    var _this4 = this;

    this.isLoad = true;
    axios.get('/get-all-advance-payment', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      _this4.allAdvancePayment = response.data.allAdvancePayment;
      _this4.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datatable */ "./node_modules/vuejs-datatable/dist/vuejs-datatable.esm.js");
/* harmony import */ var vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! vuejs-datepicker */ "./node_modules/vuejs-datepicker/dist/vuejs-datepicker.esm.js");


/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      allSalarySlip: [],
      templates: [],
      salary_template_id: "",
      salary_template_type: "",
      teacherId: null,
      emp_type: this.$route.params.type,
      emp_Id: this.$route.params.empId,
      grade_name: "",
      basic_salary: 0,
      over_time: 0,
      allAllowancesDeductions: [],
      hourly_rate: 0,
      salary_emp_id: null,
      type: null,
      emp_detail: [],
      isLoad: false,
      hours: 0,
      pay_date: null,
      pay_month: null,
      month: null,
      payment_description: null,
      payment_type: 'cash'
    };
  },
  components: {
    'datatable': vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__["VuejsDatatableFactory"],
    'vuejs-datepicker': vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__["default"]
  },
  methods: {
    submitPayment: function submitPayment(e) {
      // console.log(pay_month);
      e.preventDefault();

      if (confirm("Do you want to confirm this payment?")) {
        //this.isLoad  =  true;
        axios({
          method: 'post',
          url: "/make-payment",
          data: {
            empId: this.emp_Id,
            empType: this.emp_type,
            hours: this.hours,
            month: this.pay_month,
            pay_date: this.pay_date,
            payment_type: this.payment_type,
            payment_description: this.payment_description
          }
        }).then(function (response) {
          //this.isLoad  =  false;
          if (response.data.status === "success") {
            alert(response.data.message);
            alert('Please refresh the page to see the changes'); //this.$router.push({name :'employee-pay-slip-history',params: { empId: this.emp_Id,type:this.emp_type }}, () => {});
          } else {
            alert(response.data.message);
            /*if (this.emp_type=="teacher"){
                this.$router.push({name :'teacher-pay-slip'}, () => {});
            }
            else {
                this.$router.push({name :'staff-pay-slip'}, () => {});
            }*/
            //this.$router.push({name :'employee-pay-slip-history',params: { empId: this.emp_Id,type:this.emp_type }}, () => {});
          }
        })["catch"](function (response) {
          alert("Something Went Wrong");
        });
      } else {}
    },
    retrieveCustomSalaryTemplateDetail: function retrieveCustomSalaryTemplateDetail() {
      var _this = this;

      this.type = "";
      this.teacherId = this.emp_Id;
      this.basic_salary = null;
      this.over_time = null;
      this.allAllowancesDeductions = null;
      this.hourly_rate = null;
      this.isLoad = true;
      axios.get('/get-custom-salary-template-details', {
        params: {
          'emp_type': this.emp_type,
          'emp_type_id': this.emp_Id
        }
      }).then(function (response) {
        if (response.data.salary_emp.length !== "") {
          _this.type = response.data.salary_emp.salary_template_type;
          _this.grade_name = response.data.gradeName;
          _this.salary_emp_id = response.data.salary_emp.id;

          if (_this.type == "monthly") {
            _this.basic_salary = response.data.salary_emp.basic_salary;
            _this.over_time = response.data.salary_emp.overtime;
            _this.allAllowancesDeductions = response.data.allAlloDeduc;
          } else {
            _this.hourly_rate = response.data.salary_emp.hourly_rate;
          }
        }

        _this.isLoad = false;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveSalarySlip: function retrieveSalarySlip(ssId) {
      var _this2 = this;

      this.type = ""; //this.teacherId                =  tId;

      this.basic_salary = null;
      this.over_time = null;
      this.allAllowancesDeductions = null;
      this.hourly_rate = null;
      this.hours = null;
      this.pay_date = null;
      this.month = null;
      axios.get('/get-salary-slip-details', {
        params: {
          's_s_id': ssId
        }
      }).then(function (response) {
        if (response.data.salary_emp.length !== "") {
          _this2.type = response.data.template_type;
          _this2.grade_name = response.data.gradeName;
          _this2.hours = response.data.salary_emp.hours;
          _this2.month = response.data.salary_emp.pay_month;
          _this2.pay_date = response.data.salary_emp.paid_on;

          if (_this2.type == "monthly") {
            _this2.basic_salary = response.data.salary_emp.basic_salary;
            _this2.over_time = response.data.salary_emp.overtime;
            _this2.allAllowancesDeductions = response.data.allAlloDeduc;
          } else {
            _this2.hourly_rate = response.data.salary_emp.hourly_rate;
          }
        }
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retSalaryTemplates: function retSalaryTemplates($event) {
      var _this3 = this;

      //console.log($event);
      axios.get('/get-salary-templates', {
        params: {
          'type': event.target.value
        }
      }).then(function (response) {
        _this3.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveSalaryDetail: function retrieveSalaryDetail(tId) {
      var _this4 = this;

      this.teacherId = tId;
      this.salary_template_id = "";
      this.salary_template_type = "";
      axios.get('/get-salary-details', {
        params: {
          'emp_type': 'teacher',
          'emp_type_id': tId
        }
      }).then(function (response) {
        _this4.salary_template_id = response.data.template_type_id;
        _this4.salary_template_type = response.data.template_type;
        _this4.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    }
  },
  computed: {
    net: function net() {
      return this.gross - this.totDeduction;
    },
    gross: function gross() {
      if (this.hours !== 0) {
        var overtime = this.over_time * this.hours;
        return this.totAllowance + parseInt(this.basic_salary) + overtime;
      } else {
        return this.totAllowance + parseInt(this.basic_salary);
      }
    },
    totDeduction: function totDeduction() {
      var _this5 = this;

      var totDeduc = 0;
      this.allAllowancesDeductions.forEach(function (sinDeduc, index) {
        if (sinDeduc['allow_or_deduc'] == "deduction") {
          if (sinDeduc['quantity'] !== '') {
            var quantity = parseInt(sinDeduc['quantity']);

            if (sinDeduc['type'] == "amount") {
              totDeduc += quantity;
            } else {
              totDeduc += quantity / 100 * _this5.basic_salary;
            }
          }
        }
      });
      return totDeduc;
    },
    totAllowance: function totAllowance() {
      var _this6 = this;

      var totAllowan = 0;
      this.allAllowancesDeductions.forEach(function (sinAllo, index) {
        if (sinAllo['allow_or_deduc'] == "allowance") {
          if (sinAllo['quantity'] !== '') {
            var quantity = parseInt(sinAllo['quantity']);

            if (sinAllo['type'] == "amount") {
              totAllowan += quantity;
            } else {
              totAllowan += quantity / 100 * _this6.basic_salary;
            }
          }
        }
      });
      return totAllowan;
    }
  },
  watch: {
    pay_month: function pay_month() {
      var _this7 = this;

      //console.log(this.month);
      this.isLoad = true;
      this.retrieveCustomSalaryTemplateDetail();
      /*this.allAllowancesDeductions
          .filter(function () {
              single1 => single1.editable === 0
          })
          .forEach(function(single, index) {
              this.allAllowancesDeductions.splice(index, 1);
          });*/

      /*this.allAllowancesDeductions
          .filter(single1 => single1.editable === 0)
          .forEach((single, index) => {
              this.allAllowancesDeductions.splice(index,1);
          });*/

      axios.get('/check-advance-payment', {
        params: {
          'emp_type': this.emp_type,
          'emp_type_id': this.emp_Id,
          'month': this.pay_month
        }
      }).then(function (response) {
        if (response.data.status == "success") {
          /*response.data.allDedud.forEach(function (single, index) {
              this.allAllowancesDeductions.push(single);
          });*/
          response.data.allDedud.forEach(function (single, index) {
            _this7.allAllowancesDeductions.push(single);
          });
        }

        _this7.isLoad = false;
      })["catch"](function (response) {});
    }
  },
  created: function created() {
    var _this8 = this;

    this.isLoad = true;
    axios.get('/get-salary-slip', {
      params: {
        type: this.emp_type,
        emp_Id: this.emp_Id
      }
    }).then(function (response) {
      //console.log(response);
      _this8.allSalarySlip = response.data.salarySlips;
      _this8.emp_detail = response.data.emp_detail;
      _this8.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/PayrollHome.vue?vue&type=script&lang=js&":
/*!******************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/PayrollHome.vue?vue&type=script&lang=js& ***!
  \******************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  name: "Home",
  data: function data() {
    return {
      startDate: new Date(new Date().getFullYear(), new Date().getMonth(), 1).toLocaleDateString('en-us', {
        day: "numeric"
      }),
      endDate: new Date(new Date().getFullYear(), new Date().getMonth() + 1, 0).toLocaleDateString('en-us', {
        day: "numeric"
      }),
      month: new Date().toLocaleString('en-us', {
        month: 'short'
      }),
      month_next: new Date(new Date().getMonth() + 1, 1).toLocaleString('en-us', {
        month: 'short'
      }),
      year: new Date().getFullYear(),
      pay_date: new Date().toLocaleDateString('en-us', {
        day: "numeric",
        month: 'short',
        year: 'numeric'
      }),
      total_emp: 0
    };
  },
  created: function created() {
    var _this = this;

    this.isLoad = true;
    axios.get('/payrol-home', {
      params: {}
    }).then(function (response) {
      if (response.data.status == "success") {
        _this.total_emp = response.data.total;
      }

      _this.isLoad = false;
    })["catch"](function (response) {
      _this.isLoad = false;
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=script&lang=js&":
/*!********************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=script&lang=js& ***!
  \********************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datatable */ "./node_modules/vuejs-datatable/dist/vuejs-datatable.esm.js");
/* harmony import */ var vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! vuejs-datepicker */ "./node_modules/vuejs-datepicker/dist/vuejs-datepicker.esm.js");


/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      isLoad: false,
      pay_month: new Date(),
      select_month: new Date(),
      all_pay_slips: [],
      type: "",
      basic_salary: null,
      over_time: null,
      allAllowancesDeductions: null,
      hourly_rate: null,
      hours: null,
      pay_date: new Date(),
      month: null,
      options_teacher: [
        /*{'teacher_id': 'transport', 'teacher_name': 'Transport'},
        {'teacher_id': 'hostel', 'teacher_name': 'Hostel'},*/
      ],
      values_teacher: null,
      options_staff: [
        /*{'staff_id': 'transport', 'staff_name': 'Transport'},
        {'staff_id': 'hostel', 'staff_name': 'Hostel'},*/
      ],
      values_staff: null,
      enableTeacherAllSelect: null,
      enableStaffAllSelect: null,
      payment_description: null,
      payment_type: "cash",
      payment_id: null
    };
  },
  components: {
    'datatable': vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__["VuejsDatatableFactory"],
    'vuejs-datepicker': vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__["default"],
    'vue-multiselect': window.VueMultiselect["default"]
  },
  methods: {
    retrieveSalarySlip: function retrieveSalarySlip(ssId) {
      var _this = this;

      this.type = ""; //this.teacherId                =  tId;

      this.basic_salary = null;
      this.over_time = null;
      this.allAllowancesDeductions = null;
      this.hourly_rate = null;
      this.hours = null;
      this.pay_date = null;
      this.month = null;
      axios.get('/get-salary-slip-details', {
        params: {
          's_s_id': ssId
        }
      }).then(function (response) {
        if (response.data.salary_emp.length !== "") {
          _this.type = response.data.template_type;
          _this.grade_name = response.data.gradeName;
          _this.hours = response.data.salary_emp.hours;
          _this.month = response.data.salary_emp.pay_month;
          _this.pay_date = response.data.salary_emp.paid_on;

          if (_this.type == "monthly") {
            _this.basic_salary = response.data.salary_emp.basic_salary;
            _this.over_time = response.data.salary_emp.overtime;
            _this.allAllowancesDeductions = response.data.allAlloDeduc;
          } else {
            _this.hourly_rate = response.data.salary_emp.hourly_rate;
          }
        }
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveEmp: function retrieveEmp() {
      var _this2 = this;

      console.log('aa');
      axios.get('/get-emp-list', {
        params: {}
      }).then(function (response) {
        _this2.options_teacher = response.data.allTeachers;
        _this2.options_staff = response.data.allStaffs;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    saveNewReview: function saveNewReview() {
      axios.post('/save-new-review', {
        "staffs": this.values_staff,
        "teachers": this.values_teacher,
        "month": this.pay_month
      }).then(function (response) {
        if (response.data.status == "success") {
          alert(response.data.message);
        } else {
          alert(response.data.message);
        }
      })["catch"](function (error) {
        console.log(error);
      });
    },
    paymentId: function paymentId(_paymentId) {
      this.payment_id = _paymentId;
    },
    makePayment: function makePayment() {
      axios.post('/emp-make-payment', {
        "payment_type": this.payment_type,
        "description": this.payment_description,
        "date": this.pay_date,
        'payment_id': this.payment_id
      }).then(function (response) {
        if (response.data.status == "success") {
          alert(response.data.message);
        } else {
          alert(response.data.message);
        }
      })["catch"](function (error) {
        console.log(error);
      });
    }
  },
  computed: {
    net: function net() {
      return this.gross - this.totDeduction;
    },
    gross: function gross() {
      if (this.hours !== 0) {
        var overtime = this.over_time * this.hours;
        return this.totAllowance + parseInt(this.basic_salary) + overtime;
      } else {
        return this.totAllowance + parseInt(this.basic_salary);
      }
    },
    totDeduction: function totDeduction() {
      var _this3 = this;

      var totDeduc = 0;
      this.allAllowancesDeductions.forEach(function (sinDeduc, index) {
        if (sinDeduc['allow_or_deduc'] == "deduction") {
          if (sinDeduc['quantity'] !== '') {
            var quantity = parseInt(sinDeduc['quantity']);

            if (sinDeduc['type'] == "amount") {
              totDeduc += quantity;
            } else {
              totDeduc += quantity / 100 * _this3.basic_salary;
            }
          }
        }
      });
      return totDeduc;
    },
    totAllowance: function totAllowance() {
      var _this4 = this;

      var totAllowan = 0;
      this.allAllowancesDeductions.forEach(function (sinAllo, index) {
        if (sinAllo['allow_or_deduc'] == "allowance") {
          if (sinAllo['quantity'] !== '') {
            var quantity = parseInt(sinAllo['quantity']);

            if (sinAllo['type'] == "amount") {
              totAllowan += quantity;
            } else {
              totAllowan += quantity / 100 * _this4.basic_salary;
            }
          }
        }
      });
      return totAllowan;
    }
  },
  watch: {
    select_month: function select_month() {
      var _this5 = this;

      //console.log(this.month);
      this.isLoad = true;
      axios.get('/get-all-payslip', {
        params: {
          'month': this.select_month
        }
      }).then(function (response) {
        if (response.data.status == "success") {
          _this5.all_pay_slips = response.data.salarySlips;
        }

        _this5.isLoad = false;
      })["catch"](function (response) {
        _this5.isLoad = false;
      });
    },
    enableTeacherAllSelect: function enableTeacherAllSelect(val) {
      if (this.enableTeacherAllSelect === true) {
        this.values_teacher = this.options_teacher;
      } else {
        this.values_teacher = [];
      }
    },
    enableStaffAllSelect: function enableStaffAllSelect(val) {
      if (this.enableStaffAllSelect === true) {
        this.values_staff = this.options_staff;
      } else {
        this.values_staff = [];
      }
    }
  },
  created: function created() {
    var _this6 = this;

    this.isLoad = true;
    axios.get('/get-all-payslip', {
      params: {
        'month': this.select_month
      }
    }).then(function (response) {
      if (response.data.status == "success") {
        _this6.all_pay_slips = response.data.salarySlips;
      }

      _this6.isLoad = false;
    })["catch"](function (response) {
      _this6.isLoad = false;
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  name: "SalaryTemplateHourly",
  data: function data() {
    return {
      grade_name: "",
      hourly_rate: 0,
      templates: [],
      result: false,
      error: '',
      errors: {},
      temId: null,
      isLoads: false
    };
  },
  methods: {
    retrieveTemplateDetail: function retrieveTemplateDetail(temId) {
      var _this = this;

      this.clearThings();
      this.result = null;
      this.temId = temId;
      axios.get('/get-templates-details', {
        params: {
          "template_id": temId,
          "type": "hourly"
        }
      }).then(function (response) {
        _this.grade_name = response.data.templateDetail.grade_name;
        _this.hourly_rate = response.data.templateDetail.hourly_rate;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    saveTemplate: function saveTemplate(e) {
      var _this2 = this;

      e.preventDefault();
      this.isLoads = true;
      axios({
        method: 'post',
        url: "/save-new-template",
        data: {
          type: "hourly",
          grade_name: this.grade_name,
          hourly_rate: this.hourly_rate
        }
      }).then(function (response) {
        _this2.isLoads = false;
        console.log(response);
        _this2.result = response.data.status;

        if (response.data.status === "success") {
          _this2.clearThings();

          _this2.templates = response.data.allTemplates;
        } else if (response.data.status === "error") {
          _this2.error = response.data.message;
        } else if (response.data.status === "errors") {
          _this2.errors = response.data.errors;
        }
      })["catch"](function (response) {});
    },
    updateTemplate: function updateTemplate(e) {
      var _this3 = this;

      e.preventDefault();
      this.isLoads = true;
      axios({
        method: 'post',
        url: "/update-template",
        data: {
          temId: this.temId,
          type: "hourly",
          grade_name: this.grade_name,
          hourly_rate: this.hourly_rate
        }
      }).then(function (response) {
        _this3.isLoads = false;
        console.log(response);
        _this3.result = response.data.status;

        if (response.data.status === "success") {
          _this3.clearThings();

          _this3.templates = response.data.allTemplates;
        } else if (response.data.status === "error") {
          _this3.error = response.data.message;
        } else if (response.data.status === "errors") {
          _this3.errors = response.data.errors;
        }
      })["catch"](function (response) {});
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    },
    clearThings: function clearThings() {
      this.grade_name = "";
      this.hourly_rate = 0;
    }
  },
  created: function created() {
    var _this4 = this;

    this.isLoads = true;
    axios.get('/get-templates', {
      params: {
        "type": "hourly"
      }
    }).then(function (response) {
      _this4.templates = response.data.allTemplates;
      _this4.isLoads = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=script&lang=js&":
/*!****************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=script&lang=js& ***!
  \****************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  name: "SalaryTemplateMonthly",
  data: function data() {
    return {
      grade_name: "",
      basic_salary: 0,
      over_time: 0,
      allAllowances: [],
      allDeductions: [],
      templates: [],
      result: false,
      error: '',
      errors: {},
      temId: null,
      isLoads: false
    };
  },
  methods: {
    updateTemplate: function updateTemplate(e) {
      var _this = this;

      e.preventDefault();
      this.isLoads = true;
      this.result = null;
      axios({
        method: 'post',
        url: "/update-template",
        data: {
          temId: this.temId,
          type: "monthly",
          grade_name: this.grade_name,
          basic_salary: this.basic_salary,
          over_time: this.over_time,
          allAllowances: this.allAllowances,
          allDeductions: this.allDeductions
        }
      }).then(function (response) {
        _this.isLoads = false;
        console.log(response);
        _this.result = response.data.status;

        if (response.data.status === "success") {
          _this.clearThings();

          _this.templates = response.data.allTemplates;
        } else if (response.data.status === "error") {
          _this.error = response.data.message;
        } else if (response.data.status === "errors") {
          _this.errors = response.data.errors;
        }
      })["catch"](function (response) {});
    },
    retrieveTemplateDetail: function retrieveTemplateDetail(temId) {
      var _this2 = this;

      this.clearThings();
      this.temId = temId;
      axios.get('/get-templates-details', {
        params: {
          "template_id": temId,
          "type": "monthly"
        }
      }).then(function (response) {
        _this2.grade_name = response.data.templateDetail.grade_name;
        _this2.basic_salary = response.data.templateDetail.basic_salary;
        _this2.over_time = response.data.templateDetail.overtime;
        _this2.allAllowances = response.data.templateAllowances;
        _this2.allDeductions = response.data.templateDeductions;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    saveNewTemplate: function saveNewTemplate(e) {
      var _this3 = this;

      e.preventDefault();
      this.isLoads = true;
      this.result = null;
      axios({
        method: 'post',
        url: "/save-new-template",
        data: {
          type: "monthly",
          grade_name: this.grade_name,
          basic_salary: this.basic_salary,
          over_time: this.over_time,
          allAllowances: this.allAllowances,
          allDeductions: this.allDeductions
        }
      }).then(function (response) {
        _this3.isLoads = false;
        console.log(response);
        _this3.result = response.data.status;

        if (response.data.status === "success") {
          _this3.clearThings();

          _this3.templates = response.data.allTemplates;
        } else if (response.data.status === "error") {
          _this3.error = response.data.message;
        } else if (response.data.status === "errors") {
          _this3.errors = response.data.errors;
        }
      })["catch"](function (response) {});
    },
    newDeductions: function newDeductions() {
      console.log(this.allDeductions);
      var newDeduction = {
        'deduction_label': "",
        'deduction_value': 0,
        'deduction_type': "amount"
      };
      this.allDeductions.push(newDeduction);
    },
    deleteDeduction: function deleteDeduction(index) {
      if (confirm("Do you want to delete ? ")) {
        console.log(index);
        var myCheck = this.allDeductions.splice(index, 1);
        console.log(myCheck);
        console.log(this.allDeductions);
      } else {}
    },
    newAllowances: function newAllowances() {
      //console.log(this.allAllowances);
      var newAllowance = {
        'allowance_label': "",
        'allowance_value': 0,
        'allowance_type': "amount"
      };
      this.allAllowances.push(newAllowance);
    },
    changeAllowanceType: function changeAllowanceType(index, type) {
      //console.log(this.allAllowances);
      this.allAllowances[index]["allowance_type"] = type; //console.log(this.allAllowances);
    },
    changeDeductionType: function changeDeductionType(index, type) {
      this.allDeductions[index]["deduction_type"] = type;
    },
    deleteAllowance: function deleteAllowance(index) {
      if (confirm("Do you want to delete ? ")) {
        console.log(index);
        var myCheck = this.allAllowances.splice(index, 1);
        console.log(myCheck);
        console.log(this.allAllowances);
      } else {}
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    },
    clearThings: function clearThings() {
      this.grade_name = "";
      this.basic_salary = 0;
      this.over_time = 0;
      this.allAllowances = [];
      this.allDeductions = [];
      /*this.result         =  "";
      this.error          =  '';
      this.errors         =  {};*/
    }
  },
  computed: {
    net: function net() {
      return this.gross - this.totDeduction;
    },
    gross: function gross() {
      return this.totAllowance + parseInt(this.basic_salary);
    },
    totDeduction: function totDeduction() {
      var _this4 = this;

      var totDeduc = 0;
      this.allDeductions.forEach(function (sinDeduc, index) {
        if (sinDeduc['deduction_type'] == "amount") {
          totDeduc += parseInt(sinDeduc['deduction_value']);
        } else {
          totDeduc += parseInt(sinDeduc['deduction_value']) / 100 * _this4.basic_salary;
        }
      });
      return totDeduc;
    },
    totAllowance: function totAllowance() {
      var _this5 = this;

      var totAllowan = 0;
      this.allAllowances.forEach(function (sinAllo, index) {
        if (sinAllo['allowance_type'] == "amount") {
          totAllowan += parseInt(sinAllo['allowance_value']);
        } else {
          totAllowan += parseInt(sinAllo['allowance_value']) / 100 * _this5.basic_salary;
        }
      });
      return totAllowan;
    }
  },
  created: function created() {
    var _this6 = this;

    this.isLoads = true;
    axios.get('/get-templates', {
      params: {
        "type": "monthly"
      }
    }).then(function (response) {
      _this6.templates = response.data.allTemplates;
      _this6.isLoads = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Staff.vue?vue&type=script&lang=js&":
/*!************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/Staff.vue?vue&type=script&lang=js& ***!
  \************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      staffs: [],
      templates: [],
      salary_template_id: "",
      salary_template_type: "",
      staffId: null,
      type: null,
      grade_name: "",
      basic_salary: 0,
      over_time: 0,
      allAllowancesDeductions: [],
      hourly_rate: 0,
      salary_emp_id: null,
      isLoad: false
    };
  },
  methods: {
    updateCustomSalary: function updateCustomSalary(e) {
      var _this = this;

      e.preventDefault();
      this.isLoads = true;
      this.result = null;
      axios({
        method: 'patch',
        url: "/update-custom-salary-template",
        data: {
          salary_emp_id: this.salary_emp_id,
          type: this.type,
          hourly_rate: this.hourly_rate,
          basic_salary: this.basic_salary,
          over_time: this.over_time,
          allAllowancesDeductions: this.allAllowancesDeductions
        }
      }).then(function (response) {
        _this.isLoads = false;
        console.log(response);
        /*this.result  =  response.data.status;*/

        if (response.data.status === "success") {
          /*this.clearThings();
          this.templates      =  response.data.allTemplates;*/
          alert(response.data.message);
        } else if (response.data.status === "error") {
          /*this.error = response.data.message;*/
        } else if (response.data.status === "errors") {
          /*this.errors = response.data.errors;*/
        }
      })["catch"](function (response) {});
    },
    changeAllowanceOrDeductionType: function changeAllowanceOrDeductionType(index, type, allOrDed) {
      //console.log(this.allAllowancesDeductions);
      this.allAllowancesDeductions[index]["type"] = type; //console.log(this.allAllowances);
    },
    newAllowanceOrDeduction: function newAllowanceOrDeduction(type) {
      var newInsert = {
        'name': "",
        'quantity': 0,
        'type': "amount",
        'allow_or_deduc': type
      };
      this.allAllowancesDeductions.push(newInsert);
    },
    deleteAllowanceOrDeduction: function deleteAllowanceOrDeduction(index) {
      if (confirm("Do you want to delete ? ")) {
        console.log(index);
        var myCheck = this.allAllowancesDeductions.splice(index, 1);
        console.log(myCheck);
        console.log(this.allAllowancesDeductions);
      } else {}
    },
    retrieveCustomSalaryTemplateDetail: function retrieveCustomSalaryTemplateDetail(sId) {
      var _this2 = this;

      this.type = "";
      this.staffId = sId;
      this.basic_salary = null;
      this.over_time = null;
      this.allAllowancesDeductions = null;
      this.hourly_rate = null;
      axios.get('/get-custom-salary-template-details', {
        params: {
          'emp_type': 'staff',
          'emp_type_id': sId
        }
      }).then(function (response) {
        if (response.data.salary_emp.length !== "") {
          _this2.type = response.data.salary_emp.salary_template_type;
          _this2.grade_name = response.data.gradeName;
          _this2.salary_emp_id = response.data.salary_emp.id;

          if (_this2.type == "monthly") {
            _this2.basic_salary = response.data.salary_emp.basic_salary;
            _this2.over_time = response.data.salary_emp.overtime;
            _this2.allAllowancesDeductions = response.data.allAlloDeduc;
          } else {
            _this2.hourly_rate = response.data.salary_emp.hourly_rate;
          }
        }
      })["catch"](function (error) {
        console.log(error);
      });
    },
    updateEmpSalaryTemplate: function updateEmpSalaryTemplate(e) {
      e.preventDefault();

      if (confirm("Updating will delete previous data. Do you still want to delete ?")) {
        //this.isLoad  =  true;
        axios({
          method: 'patch',
          url: "/update-emp-salary-template",
          data: {
            empId: this.staffId,
            empType: "staff",
            salaryTemplateID: this.salary_template_id,
            salaryTemplateType: this.salary_template_type
          }
        }).then(function (response) {
          //this.isLoad  =  false;
          if (response.data.status === "success") {
            alert("Status Updated Successful");
          } else {
            alert("Error");
          }
        })["catch"](function (response) {
          alert("Something Went Wrong");
        });
      } else {}
    },
    retSalaryTemplates: function retSalaryTemplates($event) {
      var _this3 = this;

      //console.log($event);
      axios.get('/get-salary-templates', {
        params: {
          'type': event.target.value
        }
      }).then(function (response) {
        _this3.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveSalaryDetail: function retrieveSalaryDetail(sId) {
      var _this4 = this;

      this.staffId = sId;
      this.salary_template_id = "";
      this.salary_template_type = "";
      axios.get('/get-salary-details', {
        params: {
          'emp_type': 'staff',
          'emp_type_id': sId
        }
      }).then(function (response) {
        _this4.salary_template_id = response.data.template_type_id;
        _this4.salary_template_type = response.data.template_type;
        _this4.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    }
  },
  computed: {
    net: function net() {
      return this.gross - this.totDeduction;
    },
    gross: function gross() {
      return this.totAllowance + parseInt(this.basic_salary);
    },
    totDeduction: function totDeduction() {
      var _this5 = this;

      var totDeduc = 0;
      this.allAllowancesDeductions.forEach(function (sinDeduc, index) {
        if (sinDeduc['allow_or_deduc'] == "deduction") {
          if (sinDeduc['quantity'] !== '') {
            var quantity = parseInt(sinDeduc['quantity']);

            if (sinDeduc['type'] == "amount") {
              totDeduc += quantity;
            } else {
              totDeduc += quantity / 100 * _this5.basic_salary;
            }
          }
        }
      });
      return totDeduc;
    },
    totAllowance: function totAllowance() {
      var _this6 = this;

      var totAllowan = 0;
      this.allAllowancesDeductions.forEach(function (sinAllo, index) {
        if (sinAllo['allow_or_deduc'] == "allowance") {
          if (sinAllo['quantity'] !== '') {
            var quantity = parseInt(sinAllo['quantity']);

            if (sinAllo['type'] == "amount") {
              totAllowan += quantity;
            } else {
              totAllowan += quantity / 100 * _this6.basic_salary;
            }
          }
        }
      });
      return totAllowan;
    }
  },
  created: function created() {
    var _this7 = this;

    this.isLoad = true;
    axios.get('/get-staff', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      _this7.staffs = response.data.staffs;
      _this7.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=script&lang=js&":
/*!*******************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      staffs: [],
      templates: [],
      salary_template_id: "",
      salary_template_type: "",
      staffId: null,
      type: null,
      grade_name: "",
      basic_salary: 0,
      over_time: 0,
      allAllowancesDeductions: [],
      hourly_rate: 0,
      salary_emp_id: null,
      isLoad: false
    };
  },
  methods: {
    updateCustomSalary: function updateCustomSalary(e) {
      var _this = this;

      e.preventDefault();
      this.isLoads = true;
      this.result = null;
      axios({
        method: 'patch',
        url: "/update-custom-salary-template",
        data: {
          salary_emp_id: this.salary_emp_id,
          type: this.type,
          hourly_rate: this.hourly_rate,
          basic_salary: this.basic_salary,
          over_time: this.over_time,
          allAllowancesDeductions: this.allAllowancesDeductions
        }
      }).then(function (response) {
        _this.isLoads = false;
        console.log(response);
        /*this.result  =  response.data.status;*/

        if (response.data.status === "success") {
          /*this.clearThings();
          this.templates      =  response.data.allTemplates;*/
          alert(response.data.message);
        } else if (response.data.status === "error") {
          /*this.error = response.data.message;*/
        } else if (response.data.status === "errors") {
          /*this.errors = response.data.errors;*/
        }
      })["catch"](function (response) {});
    },
    changeAllowanceOrDeductionType: function changeAllowanceOrDeductionType(index, type, allOrDed) {
      //console.log(this.allAllowancesDeductions);
      this.allAllowancesDeductions[index]["type"] = type; //console.log(this.allAllowances);
    },
    newAllowanceOrDeduction: function newAllowanceOrDeduction(type) {
      var newInsert = {
        'name': "",
        'quantity': 0,
        'type': "amount",
        'allow_or_deduc': type
      };
      this.allAllowancesDeductions.push(newInsert);
    },
    deleteAllowanceOrDeduction: function deleteAllowanceOrDeduction(index) {
      if (confirm("Do you want to delete ? ")) {
        console.log(index);
        var myCheck = this.allAllowancesDeductions.splice(index, 1);
        console.log(myCheck);
        console.log(this.allAllowancesDeductions);
      } else {}
    },
    retrieveCustomSalaryTemplateDetail: function retrieveCustomSalaryTemplateDetail(sId) {
      var _this2 = this;

      this.type = "";
      this.staffId = sId;
      this.basic_salary = null;
      this.over_time = null;
      this.allAllowancesDeductions = null;
      this.hourly_rate = null;
      axios.get('/get-custom-salary-template-details', {
        params: {
          'emp_type': 'staff',
          'emp_type_id': sId
        }
      }).then(function (response) {
        if (response.data.salary_emp.length !== "") {
          _this2.type = response.data.salary_emp.salary_template_type;
          _this2.grade_name = response.data.gradeName;
          _this2.salary_emp_id = response.data.salary_emp.id;

          if (_this2.type == "monthly") {
            _this2.basic_salary = response.data.salary_emp.basic_salary;
            _this2.over_time = response.data.salary_emp.overtime;
            _this2.allAllowancesDeductions = response.data.allAlloDeduc;
          } else {
            _this2.hourly_rate = response.data.salary_emp.hourly_rate;
          }
        }
      })["catch"](function (error) {
        console.log(error);
      });
    },
    updateEmpSalaryTemplate: function updateEmpSalaryTemplate(e) {
      e.preventDefault();

      if (confirm("Updating will delete previous data. Do you still want to delete ?")) {
        //this.isLoad  =  true;
        axios({
          method: 'patch',
          url: "/update-emp-salary-template",
          data: {
            empId: this.staffId,
            empType: "staff",
            salaryTemplateID: this.salary_template_id,
            salaryTemplateType: this.salary_template_type
          }
        }).then(function (response) {
          //this.isLoad  =  false;
          if (response.data.status === "success") {
            alert("Status Updated Successful");
          } else {
            alert("Error");
          }
        })["catch"](function (response) {
          alert("Something Went Wrong");
        });
      } else {}
    },
    retSalaryTemplates: function retSalaryTemplates($event) {
      var _this3 = this;

      //console.log($event);
      axios.get('/get-salary-templates', {
        params: {
          'type': event.target.value
        }
      }).then(function (response) {
        _this3.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveSalaryDetail: function retrieveSalaryDetail(sId) {
      var _this4 = this;

      this.staffId = sId;
      this.salary_template_id = "";
      this.salary_template_type = "";
      axios.get('/get-salary-details', {
        params: {
          'emp_type': 'staff',
          'emp_type_id': sId
        }
      }).then(function (response) {
        _this4.salary_template_id = response.data.template_type_id;
        _this4.salary_template_type = response.data.template_type;
        _this4.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    }
  },
  computed: {
    net: function net() {
      return this.gross - this.totDeduction;
    },
    gross: function gross() {
      return this.totAllowance + parseInt(this.basic_salary);
    },
    totDeduction: function totDeduction() {
      var _this5 = this;

      var totDeduc = 0;
      this.allAllowancesDeductions.forEach(function (sinDeduc, index) {
        if (sinDeduc['allow_or_deduc'] == "deduction") {
          if (sinDeduc['quantity'] !== '') {
            var quantity = parseInt(sinDeduc['quantity']);

            if (sinDeduc['type'] == "amount") {
              totDeduc += quantity;
            } else {
              totDeduc += quantity / 100 * _this5.basic_salary;
            }
          }
        }
      });
      return totDeduc;
    },
    totAllowance: function totAllowance() {
      var _this6 = this;

      var totAllowan = 0;
      this.allAllowancesDeductions.forEach(function (sinAllo, index) {
        if (sinAllo['allow_or_deduc'] == "allowance") {
          if (sinAllo['quantity'] !== '') {
            var quantity = parseInt(sinAllo['quantity']);

            if (sinAllo['type'] == "amount") {
              totAllowan += quantity;
            } else {
              totAllowan += quantity / 100 * _this6.basic_salary;
            }
          }
        }
      });
      return totAllowan;
    }
  },
  created: function created() {
    var _this7 = this;

    this.isLoad = true;
    axios.get('/get-staff', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      _this7.staffs = response.data.staffs;
      _this7.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Teacher.vue?vue&type=script&lang=js&":
/*!**************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/Teacher.vue?vue&type=script&lang=js& ***!
  \**************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datatable */ "./node_modules/vuejs-datatable/dist/vuejs-datatable.esm.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      teachers: [],
      templates: [],
      salary_template_id: "",
      salary_template_type: "",
      teacherId: null,
      type: null,
      grade_name: "",
      basic_salary: 0,
      over_time: 0,
      allAllowancesDeductions: [],
      hourly_rate: 0,
      salary_emp_id: null,
      isLoad: false
    };
  },
  components: {
    'datatable': vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__["VuejsDatatableFactory"]
  },
  methods: {
    updateCustomSalary: function updateCustomSalary(e) {
      var _this = this;

      e.preventDefault();
      this.isLoads = true;
      this.result = null;
      axios({
        method: 'patch',
        url: "/update-custom-salary-template",
        data: {
          salary_emp_id: this.salary_emp_id,
          type: this.type,
          hourly_rate: this.hourly_rate,
          basic_salary: this.basic_salary,
          over_time: this.over_time,
          allAllowancesDeductions: this.allAllowancesDeductions
        }
      }).then(function (response) {
        _this.isLoads = false;
        console.log(response);
        /*this.result  =  response.data.status;*/

        if (response.data.status === "success") {
          /*this.clearThings();
          this.templates      =  response.data.allTemplates;*/
          alert(response.data.message);
        } else if (response.data.status === "error") {
          /*this.error = response.data.message;*/
        } else if (response.data.status === "errors") {
          /*this.errors = response.data.errors;*/
        }
      })["catch"](function (response) {});
    },
    changeAllowanceOrDeductionType: function changeAllowanceOrDeductionType(index, type, allOrDed) {
      //console.log(this.allAllowancesDeductions);
      this.allAllowancesDeductions[index]["type"] = type; //console.log(this.allAllowancesDeductions);
    },
    newAllowanceOrDeduction: function newAllowanceOrDeduction(type) {
      var newInsert = {
        'name': "",
        'quantity': 0,
        'type': "amount",
        'allow_or_deduc': type
      };
      this.allAllowancesDeductions.push(newInsert);
    },
    deleteAllowanceOrDeduction: function deleteAllowanceOrDeduction(index) {
      if (confirm("Do you want to delete ? ")) {
        console.log(index);
        var myCheck = this.allAllowancesDeductions.splice(index, 1);
        console.log(myCheck);
        console.log(this.allAllowancesDeductions);
      } else {}
    },
    retrieveCustomSalaryTemplateDetail: function retrieveCustomSalaryTemplateDetail(tId) {
      var _this2 = this;

      this.type = "";
      this.teacherId = tId;
      this.basic_salary = null;
      this.over_time = null;
      this.allAllowancesDeductions = null;
      this.hourly_rate = null;
      axios.get('/get-custom-salary-template-details', {
        params: {
          'emp_type': 'teacher',
          'emp_type_id': tId
        }
      }).then(function (response) {
        if (response.data.salary_emp.length !== "") {
          _this2.type = response.data.salary_emp.salary_template_type;
          _this2.grade_name = response.data.gradeName;
          _this2.salary_emp_id = response.data.salary_emp.id;

          if (_this2.type == "monthly") {
            _this2.basic_salary = response.data.salary_emp.basic_salary;
            _this2.over_time = response.data.salary_emp.overtime;
            _this2.allAllowancesDeductions = response.data.allAlloDeduc;
          } else {
            _this2.hourly_rate = response.data.salary_emp.hourly_rate;
          }
        }
      })["catch"](function (error) {
        console.log(error);
      });
    },
    updateEmpSalaryTemplate: function updateEmpSalaryTemplate(e) {
      e.preventDefault();

      if (confirm("Updating will delete previous data. Do you still want to delete ?")) {
        //this.isLoad  =  true;
        axios({
          method: 'patch',
          url: "/update-emp-salary-template",
          data: {
            empId: this.teacherId,
            empType: "teacher",
            salaryTemplateID: this.salary_template_id,
            salaryTemplateType: this.salary_template_type
          }
        }).then(function (response) {
          //this.isLoad  =  false;
          if (response.data.status === "success") {
            alert("Status Updated Successful");
          } else {
            alert("Error");
          }
        })["catch"](function (response) {
          alert("Something Went Wrong");
        });
      } else {}
    },
    retSalaryTemplates: function retSalaryTemplates($event) {
      var _this3 = this;

      //console.log($event);
      axios.get('/get-salary-templates', {
        params: {
          'type': event.target.value
        }
      }).then(function (response) {
        _this3.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveSalaryDetail: function retrieveSalaryDetail(tId) {
      var _this4 = this;

      this.teacherId = tId;
      this.salary_template_id = "";
      this.salary_template_type = "";
      axios.get('/get-salary-details', {
        params: {
          'emp_type': 'teacher',
          'emp_type_id': tId
        }
      }).then(function (response) {
        _this4.salary_template_id = response.data.template_type_id;
        _this4.salary_template_type = response.data.template_type;
        _this4.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    }
  },
  computed: {
    net: function net() {
      return this.gross - this.totDeduction;
    },
    gross: function gross() {
      return this.totAllowance + parseInt(this.basic_salary);
    },
    totDeduction: function totDeduction() {
      var _this5 = this;

      var totDeduc = 0;
      this.allAllowancesDeductions.forEach(function (sinDeduc, index) {
        if (sinDeduc['allow_or_deduc'] == "deduction") {
          if (sinDeduc['quantity'] !== '') {
            var quantity = parseInt(sinDeduc['quantity']);

            if (sinDeduc['type'] == "amount") {
              totDeduc += quantity;
            } else {
              totDeduc += quantity / 100 * _this5.basic_salary;
            }
          }
        }
      });
      return totDeduc;
    },
    totAllowance: function totAllowance() {
      var _this6 = this;

      var totAllowan = 0;
      this.allAllowancesDeductions.forEach(function (sinAllo, index) {
        if (sinAllo['allow_or_deduc'] == "allowance") {
          if (sinAllo['quantity'] !== '') {
            var quantity = parseInt(sinAllo['quantity']);

            if (sinAllo['type'] == "amount") {
              totAllowan += quantity;
            } else {
              totAllowan += quantity / 100 * _this6.basic_salary;
            }
          }
        }
      });
      return totAllowan;
    }
  },
  created: function created() {
    var _this7 = this;

    this.isLoad = true;
    axios.get('/get-teacher', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      _this7.teachers = response.data.teachers;
      _this7.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datatable */ "./node_modules/vuejs-datatable/dist/vuejs-datatable.esm.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      teachers: [],
      templates: [],
      salary_template_id: "",
      salary_template_type: "",
      teacherId: null,
      type: null,
      grade_name: "",
      basic_salary: 0,
      over_time: 0,
      allAllowancesDeductions: [],
      hourly_rate: 0,
      salary_emp_id: null,
      isLoad: false
    };
  },
  components: {
    'datatable': vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__["VuejsDatatableFactory"]
  },
  methods: {
    updateCustomSalary: function updateCustomSalary(e) {
      var _this = this;

      e.preventDefault();
      this.isLoads = true;
      this.result = null;
      axios({
        method: 'patch',
        url: "/update-custom-salary-template",
        data: {
          salary_emp_id: this.salary_emp_id,
          type: this.type,
          hourly_rate: this.hourly_rate,
          basic_salary: this.basic_salary,
          over_time: this.over_time,
          allAllowancesDeductions: this.allAllowancesDeductions
        }
      }).then(function (response) {
        _this.isLoads = false;
        console.log(response);
        /*this.result  =  response.data.status;*/

        if (response.data.status === "success") {
          /*this.clearThings();
          this.templates      =  response.data.allTemplates;*/
          alert(response.data.message);
        } else if (response.data.status === "error") {
          /*this.error = response.data.message;*/
        } else if (response.data.status === "errors") {
          /*this.errors = response.data.errors;*/
        }
      })["catch"](function (response) {});
    },
    changeAllowanceOrDeductionType: function changeAllowanceOrDeductionType(index, type, allOrDed) {
      //console.log(this.allAllowancesDeductions);
      this.allAllowancesDeductions[index]["type"] = type; //console.log(this.allAllowancesDeductions);
    },
    newAllowanceOrDeduction: function newAllowanceOrDeduction(type) {
      var newInsert = {
        'name': "",
        'quantity': 0,
        'type': "amount",
        'allow_or_deduc': type
      };
      this.allAllowancesDeductions.push(newInsert);
    },
    deleteAllowanceOrDeduction: function deleteAllowanceOrDeduction(index) {
      if (confirm("Do you want to delete ? ")) {
        console.log(index);
        var myCheck = this.allAllowancesDeductions.splice(index, 1);
        console.log(myCheck);
        console.log(this.allAllowancesDeductions);
      } else {}
    },
    retrieveCustomSalaryTemplateDetail: function retrieveCustomSalaryTemplateDetail(tId) {
      var _this2 = this;

      this.type = "";
      this.teacherId = tId;
      this.basic_salary = null;
      this.over_time = null;
      this.allAllowancesDeductions = null;
      this.hourly_rate = null;
      axios.get('/get-custom-salary-template-details', {
        params: {
          'emp_type': 'teacher',
          'emp_type_id': tId
        }
      }).then(function (response) {
        if (response.data.salary_emp.length !== "") {
          _this2.type = response.data.salary_emp.salary_template_type;
          _this2.grade_name = response.data.gradeName;
          _this2.salary_emp_id = response.data.salary_emp.id;

          if (_this2.type == "monthly") {
            _this2.basic_salary = response.data.salary_emp.basic_salary;
            _this2.over_time = response.data.salary_emp.overtime;
            _this2.allAllowancesDeductions = response.data.allAlloDeduc;
          } else {
            _this2.hourly_rate = response.data.salary_emp.hourly_rate;
          }
        }
      })["catch"](function (error) {
        console.log(error);
      });
    },
    updateEmpSalaryTemplate: function updateEmpSalaryTemplate(e) {
      e.preventDefault();

      if (confirm("Updating will delete previous data. Do you still want to delete ?")) {
        //this.isLoad  =  true;
        axios({
          method: 'patch',
          url: "/update-emp-salary-template",
          data: {
            empId: this.teacherId,
            empType: "teacher",
            salaryTemplateID: this.salary_template_id,
            salaryTemplateType: this.salary_template_type
          }
        }).then(function (response) {
          //this.isLoad  =  false;
          if (response.data.status === "success") {
            alert("Status Updated Successful");
          } else {
            alert("Error");
          }
        })["catch"](function (response) {
          alert("Something Went Wrong");
        });
      } else {}
    },
    retSalaryTemplates: function retSalaryTemplates($event) {
      var _this3 = this;

      //console.log($event);
      axios.get('/get-salary-templates', {
        params: {
          'type': event.target.value
        }
      }).then(function (response) {
        _this3.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveSalaryDetail: function retrieveSalaryDetail(tId) {
      var _this4 = this;

      this.teacherId = tId;
      this.salary_template_id = "";
      this.salary_template_type = "";
      axios.get('/get-salary-details', {
        params: {
          'emp_type': 'teacher',
          'emp_type_id': tId
        }
      }).then(function (response) {
        _this4.salary_template_id = response.data.template_type_id;
        _this4.salary_template_type = response.data.template_type;
        _this4.templates = response.data.allTemplates;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    isNumber: function isNumber(evt) {
      evt = evt ? evt : window.event;
      var charCode = evt.which ? evt.which : evt.keyCode;

      if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46) {
        evt.preventDefault();
      } else {
        return true;
      }
    }
  },
  computed: {
    net: function net() {
      return this.gross - this.totDeduction;
    },
    gross: function gross() {
      return this.totAllowance + parseInt(this.basic_salary);
    },
    totDeduction: function totDeduction() {
      var _this5 = this;

      var totDeduc = 0;
      this.allAllowancesDeductions.forEach(function (sinDeduc, index) {
        if (sinDeduc['allow_or_deduc'] == "deduction") {
          if (sinDeduc['quantity'] !== '') {
            var quantity = parseInt(sinDeduc['quantity']);

            if (sinDeduc['type'] == "amount") {
              totDeduc += quantity;
            } else {
              totDeduc += quantity / 100 * _this5.basic_salary;
            }
          }
        }
      });
      return totDeduc;
    },
    totAllowance: function totAllowance() {
      var _this6 = this;

      var totAllowan = 0;
      this.allAllowancesDeductions.forEach(function (sinAllo, index) {
        if (sinAllo['allow_or_deduc'] == "allowance") {
          if (sinAllo['quantity'] !== '') {
            var quantity = parseInt(sinAllo['quantity']);

            if (sinAllo['type'] == "amount") {
              totAllowan += quantity;
            } else {
              totAllowan += quantity / 100 * _this6.basic_salary;
            }
          }
        }
      });
      return totAllowan;
    }
  },
  created: function created() {
    var _this7 = this;

    this.isLoad = true;
    axios.get('/get-teacher', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      _this7.teachers = response.data.teachers;
      _this7.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true&":
/*!*******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row justify-content-center"
  }, [_c("div", {
    staticClass: "col-md-12 col-sm-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_vm._m(0), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "table-responsive"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(1), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.allAdvancePayment, function (single, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.name))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.emp_type))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.amount))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.payment_request_date))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.payment_required_date))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.repay_months))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.repay_month_start))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.payment_date))]), _vm._v(" "), _c("td", [single.status == "paid" ? [_c("span", {
      staticStyle: {
        "background-color": "#117700",
        color: "#ffffff"
      }
    }, [_vm._v("Paid")])] : [_c("select", {
      attrs: {
        name: "",
        id: ""
      },
      on: {
        change: function change($event) {
          return _vm.updateStatus($event, single.id);
        }
      }
    }, [_c("option", {
      attrs: {
        value: "pending"
      },
      domProps: {
        selected: single.status == "pending"
      }
    }, [_vm._v("Pending")]), _vm._v(" "), _c("option", {
      attrs: {
        value: "approved"
      },
      domProps: {
        selected: single.status == "approved"
      }
    }, [_vm._v("Approved")]), _vm._v(" "), _c("option", {
      attrs: {
        value: "rejected"
      },
      domProps: {
        selected: single.status == "rejected"
      }
    }, [_vm._v("Rejected")])])]], 2), _vm._v(" "), _c("td", [single.status == "approved" ? [_c("button", {
      attrs: {
        "data-toggle": "modal",
        "data-target": "#payAdvancePaymentModal"
      },
      on: {
        click: function click($event) {
          return _vm.advancePay(single.id);
        }
      }
    }, [_vm._v("Pay")])] : single.status == "paid" ? [_c("i", {
      staticClass: "fa fa-eye",
      staticStyle: {
        color: "blue"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#viewAdvanceSalaryMonthModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveAdvanceSalaryMonth(single.id);
        }
      }
    })] : _vm._e()], 2)]);
  }), 0)])])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "viewAdvanceSalaryMonthModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(2), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "table-responsive"
  }, [_c("table", {
    staticClass: "table"
  }, [_vm._m(3), _vm._v(" "), _c("tbody", _vm._l(_vm.findAbiMonth, function (single, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.month))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.amount))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.status))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.paid_on))])]);
  }), 0)])])])]), _vm._v(" "), _vm._m(4)])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "payAdvancePaymentModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.submitPayment
    }
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("span", [_vm._v("Payment Type")]), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.pay_type,
      expression: "pay_type"
    }],
    staticClass: "form-control",
    attrs: {
      name: "pay_type"
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.pay_type = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }
    }
  }, [_c("option", {
    attrs: {
      value: "cash"
    }
  }, [_vm._v("Cash")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "online"
    }
  }, [_vm._v("Online")])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("span", [_vm._v("Amount")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.amount,
      expression: "amount"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.amount
    },
    on: {
      keypress: _vm.isNumber,
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.amount = $event.target.value;
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Date")]), _vm._v(" "), _c("datepicker", {
    attrs: {
      name: "pay_date",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.pay_date,
      callback: function callback($$v) {
        _vm.pay_date = $$v;
      },
      expression: "pay_date"
    }
  })], 1)])])]), _vm._v(" "), _c("div", {
    staticClass: "modal-footer"
  }, [_vm.isLoad ? _c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "button",
      disabled: ""
    }
  }, [_c("span", {
    staticClass: "spinner-border spinner-border-sm",
    attrs: {
      role: "status",
      "aria-hidden": "true"
    }
  }), _vm._v("\n                            Loading...\n                        ")]) : _c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Pay")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.adPid,
      expression: "adPid"
    }],
    attrs: {
      type: "hidden",
      name: "adId"
    },
    domProps: {
      value: _vm.adPid
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.adPid = $event.target.value;
      }
    }
  })])])])])])]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box-header"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("Advance Payment")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6",
    attrs: {
      align: "right"
    }
  })])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Employee Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Employee Type")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Amount")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Request Date")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Required Date")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Re-pay in Month(s)")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Re-pay Start Month")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Paid Date")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Status")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header"
  }, [_c("h5", {
    staticClass: "modal-title",
    attrs: {
      id: "viewAdvanceSalaryMonthModalLabel"
    }
  }, [_vm._v("Advance Payment Month(s)")]), _vm._v(" "), _c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  }, [_c("span", {
    attrs: {
      "aria-hidden": "true"
    }
  }, [_vm._v("×")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Month")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Amount")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Status")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Paid Date")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header"
  }, [_c("h5", {
    staticClass: "modal-title",
    attrs: {
      id: "exampleModalLabel"
    }
  }, [_vm._v("Pay Advance Payment")]), _vm._v(" "), _c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  }, [_c("span", {
    attrs: {
      "aria-hidden": "true"
    }
  }, [_vm._v("×")])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row justify-content-center"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Detail")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(0), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-3"
  }, [_vm._v("Name")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-9"
  }, [_vm._v("\n                                        " + _vm._s(_vm.emp_detail["name"]) + "\n                                    ")])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-3"
  }, [_vm._v("Phone")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-9"
  }, [_vm._v("\n                                        " + _vm._s(_vm.emp_detail["phone"]) + "\n                                    ")])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-3"
  }, [_vm._v("Email")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-9"
  }, [_vm._v("\n                                        " + _vm._s(_vm.emp_detail["email"]) + "\n                                    ")])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-3"
  }, [_vm._v("Type")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-9"
  }, [_vm._v("\n                                        " + _vm._s(_vm.emp_detail["type"]) + "\n                                    ")])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Payment")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-success btn-xs",
    attrs: {
      "data-toggle": "modal",
      "data-target": "#viewMakePaymentModal"
    },
    on: {
      click: _vm.retrieveCustomSalaryTemplateDetail
    }
  }, [_vm._v("Make Payment")])])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Payment History (Salary Slip)")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(1), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.allSalarySlip, function (single, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.pay_month))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.paid_on))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.net_salary))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.status))]), _vm._v(" "), _c("td", [_c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "View"
      }
    }, [_c("i", {
      staticClass: "glyphicon glyphicon-eye-open",
      staticStyle: {
        color: "#1bafec"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#viewSalarySlipModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveSalarySlip(single.id);
        }
      }
    })])])]);
  }), 0)])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    attrs: {
      id: "viewSalarySlipModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(2), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_vm.type == "monthly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("BASIC")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(3), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.month))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(4), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.pay_date))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(6), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.basic_salary))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(7), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.over_time))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(8), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.hours))])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("ALLOWANCES")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleAllowance["allow_or_deduc"] == "allowance" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleAllowance["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                    ")])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("DEDUCTIONS")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleDeduction["allow_or_deduc"] == "deduction" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleDeduction["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                         Rs. " + _vm._s(singleDeduction["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                    ")])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("TOTAL SALARY DETAILS")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(9), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("(+)Rs. " + _vm._s(_vm.over_time * _vm.hours))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(10), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(11), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("(-)Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(12), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])] : _vm.type == "hourly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("BASIC")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(13), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.month))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(14), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.pay_date))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(15), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(16), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.hourly_rate))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(17), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.hours))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(18), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.hourly_rate * _vm.hours))])])])])])])])] : _vm.type == "" ? void 0 : [_c("h1", [_vm._v("Salary Slip Not Found")])]], 2)]), _vm._v(" "), _vm._m(19)])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    attrs: {
      id: "viewMakePaymentModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "70% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.submitPayment
    }
  }, [_vm._m(20), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_vm.isLoad ? _c("div", {
    staticClass: "d-flex justify-content-center"
  }, [_vm._m(21)]) : _vm._e(), _vm._v(" "), _vm.type == "monthly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("BASIC")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(22), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(23), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.basic_salary))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(24), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.over_time))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(25), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.hours,
      expression: "hours"
    }],
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.hours
    },
    on: {
      keypress: _vm.isNumber,
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.hours = $event.target.value;
      }
    }
  })])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("PAYMENT DETAIL")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(26), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("vuejs-datepicker", {
    attrs: {
      name: "pay_month",
      format: "MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.pay_month,
      callback: function callback($$v) {
        _vm.pay_month = $$v;
      },
      expression: "pay_month"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(27), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("vuejs-datepicker", {
    attrs: {
      name: "paid_on",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.pay_date,
      callback: function callback($$v) {
        _vm.pay_date = $$v;
      },
      expression: "pay_date"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(28), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.payment_type,
      expression: "payment_type"
    }],
    staticClass: "form-control",
    attrs: {
      name: "",
      required: ""
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.payment_type = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }
    }
  }, [_c("option", {
    attrs: {
      value: "",
      selected: "",
      hidden: ""
    }
  }, [_vm._v("select")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "cash"
    }
  }, [_vm._v("Cash")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "neft"
    }
  }, [_vm._v("NEFT")])])])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(29), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("textarea", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.payment_description,
      expression: "payment_description"
    }],
    staticClass: "form-control",
    staticStyle: {
      width: "100%",
      height: "auto"
    },
    attrs: {
      name: ""
    },
    domProps: {
      value: _vm.payment_description
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.payment_description = $event.target.value;
      }
    }
  })])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("ALLOWANCES")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleAllowance["allow_or_deduc"] == "allowance" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleAllowance["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                            Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                        ")])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("DEDUCTIONS")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleDeduction["allow_or_deduc"] == "deduction" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleDeduction["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                         Rs. " + _vm._s(singleDeduction["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                            Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                        ")])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("TOTAL SALARY DETAILS")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(30), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("(+) Rs. " + _vm._s(_vm.over_time * _vm.hours))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(31), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(32), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("(-) Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(33), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_c("b", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])])] : _vm.type == "hourly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("BASIC")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(34), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(35), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.hourly_rate))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(36), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.hours,
      expression: "hours"
    }],
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.hours
    },
    on: {
      keypress: _vm.isNumber,
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.hours = $event.target.value;
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(37), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.hourly_rate * _vm.hours))])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("PAYMENT DETAIL")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(38), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("vuejs-datepicker", {
    attrs: {
      name: "pay_month",
      format: "MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.pay_month,
      callback: function callback($$v) {
        _vm.pay_month = $$v;
      },
      expression: "pay_month"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(39), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("vuejs-datepicker", {
    attrs: {
      name: "paid_on",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.pay_date,
      callback: function callback($$v) {
        _vm.pay_date = $$v;
      },
      expression: "pay_date"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(40), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.payment_type,
      expression: "payment_type"
    }],
    staticClass: "form-control",
    attrs: {
      name: "",
      required: ""
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.payment_type = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }
    }
  }, [_c("option", {
    attrs: {
      value: "",
      selected: "",
      hidden: ""
    }
  }, [_vm._v("select")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "cash"
    }
  }, [_vm._v("Cash")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "neft"
    }
  }, [_vm._v("NEFT")])])])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(41), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("textarea", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.payment_description,
      expression: "payment_description"
    }],
    staticClass: "form-control",
    staticStyle: {
      width: "100%",
      height: "auto"
    },
    attrs: {
      name: ""
    },
    domProps: {
      value: _vm.payment_description
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.payment_description = $event.target.value;
      }
    }
  })])])])])])])] : _vm.type == "" ? void 0 : [_c("h1", [_vm._v("Template Not Selected")])]], 2)]), _vm._v(" "), _vm._m(42)])])])]), _vm._v(" "), _vm._m(43)]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("img", {
    attrs: {
      src: "",
      alt: "emp photo"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Month")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Payment Date")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Net Salary(Rs)")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Status")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "viewTemplateModalLabel"
    }
  }, [_vm._v("View Salary Slip")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Month")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Date")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hours")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Month")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Date")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hourly Rate")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hours")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Amount")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "viewMakePaymentModalLabel"
    }
  }, [_vm._v("Make Payment")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "spinner-border text-info",
    staticStyle: {
      width: "5rem",
      height: "5rem"
    },
    attrs: {
      role: "status"
    }
  }, [_c("span", {
    staticClass: "sr-only"
  }, [_vm._v("Loading...")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hours")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Pay Month")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Paid On")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Type")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Description")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_c("b", [_vm._v("Net Salary")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hourly Rate")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hours")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Amount")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Pay Month")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Paid On")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Type")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Description")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Make Payment")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-5"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("\n                            EMPLYOEE\n                        ")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("b", [_vm._v("G B Ellington")])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-2"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("\n                           NUMBER\n                        ")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("b", [_vm._v("1234C")])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-5"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("\n                            EMPLYOER\n                        ")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("b", [_vm._v("Flywheel & Drigtwood Ltd")])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-4"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("\n                            PAYMENTS\n                        ")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("table", {
    staticStyle: {
      width: "100%"
    }
  }, [_c("tr", [_c("th", [_vm._v("Description")]), _vm._v(" "), _c("th", [_vm._v("Hours")]), _vm._v(" "), _c("th", [_vm._v("Rate")]), _vm._v(" "), _c("th", [_vm._v("Amount")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("Standard Rate")]), _vm._v(" "), _c("td", [_vm._v("17.00")]), _vm._v(" "), _c("td", [_vm._v("12.50")]), _vm._v(" "), _c("td", [_vm._v("212.50")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("Overtime")]), _vm._v(" "), _c("td", [_vm._v("5.00")]), _vm._v(" "), _c("td", [_vm._v("25.00")]), _vm._v(" "), _c("td", [_vm._v("125.00")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("Total Hourly Pay")]), _vm._v(" "), _c("td"), _vm._v(" "), _c("td"), _vm._v(" "), _c("td", [_vm._v("337.50")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("Basic Pay")]), _vm._v(" "), _c("td"), _vm._v(" "), _c("td"), _vm._v(" "), _c("td", [_vm._v("610.00")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("OSPP Added")]), _vm._v(" "), _c("td"), _vm._v(" "), _c("td"), _vm._v(" "), _c("td", [_vm._v("128.73")])]), _vm._v(" "), _c("tr", [_c("td", [_c("b", [_vm._v("TOTAL")])]), _vm._v(" "), _c("td"), _vm._v(" "), _c("td"), _vm._v(" "), _c("td", [_c("b", [_vm._v("1,07,623")])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-4"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("\n                            DEDUCTIONS\n                        ")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("table", {
    staticStyle: {
      width: "100%"
    }
  }, [_c("tr", [_c("th", [_vm._v("Income Tax")]), _vm._v(" "), _c("th", [_vm._v("238.18")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("National Insurance")]), _vm._v(" "), _c("td", [_vm._v("86.54")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("Stakeholder Pension")]), _vm._v(" "), _c("td", [_vm._v("50.00")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("Student Loan Repayment")]), _vm._v(" "), _c("td", [_vm._v("70.00")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("Attch.CSA")]), _vm._v(" "), _c("td", [_vm._v("73.26")])]), _vm._v(" "), _c("tr", [_c("td", [_c("b", [_vm._v("TOTAL")])]), _vm._v(" "), _c("td", [_c("b", [_vm._v("517.98")])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-4"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("\n                            TO DATE\n                        ")]), _vm._v(" "), _c("div", {
    staticClass: "box-body p-1"
  }, [_c("table", {
    staticStyle: {
      width: "100%"
    }
  }, [_c("tr", [_c("th", [_vm._v("TAXABLE")]), _vm._v(" "), _c("th", [_vm._v("39,741.02")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("TAX")]), _vm._v(" "), _c("td", [_vm._v("8,017.96")])]), _vm._v(" "), _c("tr", [_c("td", [_vm._v("NAT.INS")]), _vm._v(" "), _c("td", [_vm._v("3,306.01")])]), _vm._v(" "), _c("div", {
    staticClass: "row",
    staticStyle: {
      "margin-top": "15%"
    }
  }, [_c("div", {
    staticClass: "col-6"
  }, [_c("span", [_vm._v("PAY DATE")]), _vm._v(" "), _c("span", [_vm._v("TAX PERIOD")]), _vm._v(" "), _c("span", [_vm._v("TAX CODE")]), _vm._v(" "), _c("span", [_vm._v("N.I NO.")])]), _vm._v(" "), _c("div", {
    staticClass: "col-6"
  }, [_c("span", [_vm._v("13-Jan-22")]), _vm._v(" "), _c("span", [_vm._v("Wk41")]), _vm._v(" "), _c("span", [_vm._v("747L")]), _vm._v(" "), _c("span", [_vm._v("NW 22 22 22 A")])])])])])])])])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true&":
/*!****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true& ***!
  \****************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-12"
  }, [_c("div", {
    staticClass: "box-group"
  }, [_c("div", {
    staticClass: "box p-0"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-6 col-md-4 col-xl-4"
  }, [_c("div", {
    staticClass: "box bg-secondary-light text-center"
  }, [_vm._m(0), _vm._v(" "), _c("h5", [_vm._v(_vm._s(_vm.month))]), _vm._v(" "), _c("h1", {
    staticStyle: {
      "margin-top": "0",
      "margin-bottom": "0"
    }
  }, [_vm._v(_vm._s(_vm.startDate))]), _vm._v(" "), _c("h5", [_vm._v(_vm._s(_vm.year))]), _vm._v(" "), _c("div", {
    staticClass: "box-footer",
    staticStyle: {
      padding: "15px"
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "col-6 col-md-4 col-xl-4"
  }, [_c("a", {
    staticClass: "box bg-secondary-light text-center"
  }, [_vm._m(1), _vm._v(" "), _c("h5", [_vm._v(_vm._s(_vm.month))]), _vm._v(" "), _c("h1", {
    staticStyle: {
      "margin-top": "0",
      "margin-bottom": "0"
    }
  }, [_vm._v(_vm._s(_vm.endDate))]), _vm._v(" "), _c("h5", [_vm._v(_vm._s(_vm.year))]), _vm._v(" "), _vm._m(2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-6 col-md-4 col-xl-4"
  }, [_c("a", {
    staticClass: "box bg-secondary-light text-center"
  }, [_vm._m(3), _vm._v(" "), _c("h5", [_vm._v(_vm._s(_vm.month_next))]), _vm._v(" "), _c("h1", {
    staticStyle: {
      "margin-top": "0",
      "margin-bottom": "0"
    }
  }, [_vm._v("7")]), _vm._v(" "), _c("h5", [_vm._v(_vm._s(_vm.year))]), _vm._v(" "), _vm._m(4)])])])]), _vm._v(" "), _vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "box p-0"
  }, [_c("div", {
    staticClass: "vertical-align h-150"
  }, [_c("div", {
    staticClass: "vertical-align-middle text-center w-p100 fs-40"
  }, [_c("h5", [_vm._v("heads up!")]), _vm._v(" "), _vm._m(6), _vm._v(" "), _c("router-link", {
    staticClass: "btn btn-success btn-round",
    attrs: {
      to: {
        name: "review-payment"
      }
    }
  }, [_c("a", {
    staticStyle: {
      "font-size": "1.2vw"
    }
  }, [_vm._v("Review Payroll")])])], 1)])])]), _vm._v(" "), _c("div", {
    staticClass: "box bs-3 border-success"
  }, [_c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(7), _vm._v(" "), _c("div", {
    staticClass: "col-2"
  }, [_c("h6", {
    staticClass: "fw-600"
  }, [_vm._v("PAYMENT DATE")]), _vm._v(" "), _c("h4", [_vm._v(_vm._s(_vm.pay_date))])]), _vm._v(" "), _c("div", {
    staticClass: "col-3"
  }, [_c("h6", {
    staticClass: "fw-600"
  }, [_vm._v("NO OF EMPLOYEES")]), _vm._v(" "), _c("h4", [_vm._v(_vm._s(_vm.total_emp))])]), _vm._v(" "), _vm._m(8)])])])])]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box-body py-5 bg-success bbsr-0 bber-0"
  }, [_c("p", {
    staticClass: "fw-600"
  }, [_vm._v("START")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box-body py-5 bg-success bbsr-0 bber-0"
  }, [_c("p", {
    staticClass: "fw-600"
  }, [_vm._v("END")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box-footer py-5"
  }, [_c("a", {
    attrs: {
      href: ""
    }
  }, [_vm._v("edit")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box-body py-5 bg-success bbsr-0 bber-0"
  }, [_c("p", {
    staticClass: "fw-600"
  }, [_vm._v("PAYDAY")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box-footer py-5"
  }, [_c("a", {
    attrs: {
      href: ""
    }
  }, [_vm._v("edit")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "box p-0"
  }, [_c("div", {
    staticClass: "vertical-align h-150"
  }, [_c("div", {
    staticClass: "vertical-align-middle text-center w-p100 fs-40"
  }, [_c("h5", [_vm._v("Your Total Payroll Cost is")]), _vm._v(" "), _c("h1", {
    staticClass: "text-dark mt-20"
  }, [_c("i", {
    staticClass: "fa fa-inr",
    attrs: {
      "aria-hidden": "true"
    }
  }, [_vm._v("0")])])])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("h5", [_vm._v("\n                            There are "), _c("span", {
    staticClass: "badge badge-warning"
  }, [_vm._v("Notices")]), _vm._v(" to review\n                        ")]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-4 be-3 border-primary"
  }, [_c("h6", {
    staticClass: "fw-600"
  }, [_vm._v("EMPLOYEES' NET PAY")]), _vm._v(" "), _c("h2", {
    staticClass: "text-dark mt-20"
  }, [_c("i", {
    staticClass: "fa fa-inr",
    attrs: {
      "aria-hidden": "true"
    }
  }, [_vm._v("0")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-3 text-center",
    staticStyle: {
      "margin-top": "27px"
    }
  }, [_c("button", {
    staticClass: "btn btn-primary"
  }, [_vm._v("View Details & Pay")])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true&":
/*!******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true& ***!
  \******************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row justify-content-center"
  }, [_c("div", {
    staticClass: "col-md-12 col-sm-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(0), _vm._v(" "), _c("div", {
    staticClass: "col-md-4"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Month")]), _vm._v(" "), _c("vuejs-datepicker", {
    attrs: {
      name: "select_month",
      format: "MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.select_month,
      callback: function callback($$v) {
        _vm.select_month = $$v;
      },
      expression: "select_month"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-4",
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-success btn-xs",
    attrs: {
      "data-toggle": "modal",
      "data-target": "#viewNewReviewModal"
    },
    on: {
      click: _vm.retrieveEmp
    }
  }, [_vm._v("+ New Review")])])])]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "table-responsive"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(1), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.all_pay_slips, function (single, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.emp_name))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.emp_type))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.net_salary))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.pay_month))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.status))]), _vm._v(" "), _c("td", {
      staticClass: "text-left"
    }, [_c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "View"
      }
    }, [_c("i", {
      staticClass: "glyphicon glyphicon-eye-open",
      staticStyle: {
        color: "#1bafec"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#viewSalarySlipModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveSalarySlip(single.id);
        }
      }
    })]), _vm._v(" "), single.status == "review" ? _c("button", [_c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "View"
      }
    }, [_c("i", {
      staticClass: "glyphicon",
      staticStyle: {
        color: "#1bafec"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#paymentModal"
      },
      on: {
        click: function click($event) {
          return _vm.paymentId(single.id);
        }
      }
    }, [_vm._v("Pay")])])]) : _vm._e(), _vm._v(" "), single.status == "review" ? _c("span", [_vm._v("\n                                    X\n                                ")]) : _vm._e()])]);
  }), 0)])])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "viewNewReviewModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(2), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(3), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("vuejs-datepicker", {
    attrs: {
      name: "pay_month",
      format: "MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.pay_month,
      callback: function callback($$v) {
        _vm.pay_month = $$v;
      },
      expression: "pay_month"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(4), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("vue-multiselect", {
    attrs: {
      name: "teachers[]",
      "tag-placeholder": "Add this as new tag",
      label: "first_name",
      "track-by": "id",
      options: _vm.options_teacher,
      multiple: true,
      taggable: true
    },
    model: {
      value: _vm.values_teacher,
      callback: function callback($$v) {
        _vm.values_teacher = $$v;
      },
      expression: "values_teacher"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-4"
  }), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("div", {
    staticClass: "form-check"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.enableTeacherAllSelect,
      expression: "enableTeacherAllSelect"
    }],
    staticClass: "form-check-input",
    attrs: {
      type: "checkbox",
      value: "",
      id: "newEnableTeacherAllSelect"
    },
    domProps: {
      checked: Array.isArray(_vm.enableTeacherAllSelect) ? _vm._i(_vm.enableTeacherAllSelect, "") > -1 : _vm.enableTeacherAllSelect
    },
    on: {
      change: function change($event) {
        var $$a = _vm.enableTeacherAllSelect,
            $$el = $event.target,
            $$c = $$el.checked ? true : false;

        if (Array.isArray($$a)) {
          var $$v = "",
              $$i = _vm._i($$a, $$v);

          if ($$el.checked) {
            $$i < 0 && (_vm.enableTeacherAllSelect = $$a.concat([$$v]));
          } else {
            $$i > -1 && (_vm.enableTeacherAllSelect = $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.enableTeacherAllSelect = $$c;
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    staticClass: "text-success form-label",
    attrs: {
      "for": "newEnableTeacherAllSelect"
    }
  }, [_vm._v("\n                                    Select All\n                                ")])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("vue-multiselect", {
    attrs: {
      name: "staffs[]",
      "tag-placeholder": "Add this as new tag",
      label: "first_name",
      "track-by": "id",
      options: _vm.options_staff,
      multiple: true,
      taggable: true
    },
    model: {
      value: _vm.values_staff,
      callback: function callback($$v) {
        _vm.values_staff = $$v;
      },
      expression: "values_staff"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-4"
  }), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("div", {
    staticClass: "form-check"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.enableStaffAllSelect,
      expression: "enableStaffAllSelect"
    }],
    staticClass: "form-check-input",
    attrs: {
      type: "checkbox",
      value: "",
      id: "newEnableStaffAllSelect"
    },
    domProps: {
      checked: Array.isArray(_vm.enableStaffAllSelect) ? _vm._i(_vm.enableStaffAllSelect, "") > -1 : _vm.enableStaffAllSelect
    },
    on: {
      change: function change($event) {
        var $$a = _vm.enableStaffAllSelect,
            $$el = $event.target,
            $$c = $$el.checked ? true : false;

        if (Array.isArray($$a)) {
          var $$v = "",
              $$i = _vm._i($$a, $$v);

          if ($$el.checked) {
            $$i < 0 && (_vm.enableStaffAllSelect = $$a.concat([$$v]));
          } else {
            $$i > -1 && (_vm.enableStaffAllSelect = $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.enableStaffAllSelect = $$c;
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    staticClass: "text-success form-label",
    attrs: {
      "for": "newEnableStaffAllSelect"
    }
  }, [_vm._v("\n                                    Select All\n                                ")])])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal-footer",
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "button"
    },
    on: {
      click: _vm.saveNewReview
    }
  }, [_vm._v("Save")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "paymentModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(6), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(7), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("vuejs-datepicker", {
    attrs: {
      name: "pay_month",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.pay_date,
      callback: function callback($$v) {
        _vm.pay_date = $$v;
      },
      expression: "pay_date"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(8), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.payment_type,
      expression: "payment_type"
    }],
    staticClass: "form-control",
    attrs: {
      name: "",
      required: ""
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.payment_type = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }
    }
  }, [_c("option", {
    attrs: {
      value: "",
      selected: "",
      hidden: ""
    }
  }, [_vm._v("select")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "cash"
    }
  }, [_vm._v("Cash")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "neft"
    }
  }, [_vm._v("NEFT")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "other"
    }
  }, [_vm._v("other")])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(9), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("textarea", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.payment_description,
      expression: "payment_description"
    }],
    staticClass: "form-control",
    staticStyle: {
      width: "100%",
      height: "auto"
    },
    attrs: {
      name: ""
    },
    domProps: {
      value: _vm.payment_description
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.payment_description = $event.target.value;
      }
    }
  })])])]), _vm._v(" "), _c("div", {
    staticClass: "modal-footer",
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "button"
    },
    on: {
      click: _vm.makePayment
    }
  }, [_vm._v("Payment")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    attrs: {
      id: "viewSalarySlipModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(10), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_vm.type == "monthly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("BASIC")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(11), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.month))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(12), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.pay_date))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(13), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(14), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.basic_salary))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(15), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.over_time))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(16), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.hours))])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("ALLOWANCES")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleAllowance["allow_or_deduc"] == "allowance" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleAllowance["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                    ")])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("DEDUCTIONS")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleDeduction["allow_or_deduc"] == "deduction" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleDeduction["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                         Rs. " + _vm._s(singleDeduction["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                    ")])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("TOTAL SALARY DETAILS")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(17), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("(+)Rs. " + _vm._s(_vm.over_time * _vm.hours))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(18), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(19), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("(-)Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(20), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])] : _vm.type == "hourly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      border: "2px solid black"
    }
  }, [_c("div", {
    staticClass: "box-header text-center bg-success p-0"
  }, [_vm._v("BASIC")]), _vm._v(" "), _c("div", {
    staticClass: "box-body text-center p-1"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(21), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.month))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(22), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.pay_date))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(23), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(24), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.hourly_rate))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(25), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.hours))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(26), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.hourly_rate * _vm.hours))])])])])])])])] : _vm.type == "" ? void 0 : [_c("h1", [_vm._v("Salary Slip Not Found")])]], 2)]), _vm._v(" "), _vm._m(27)])])])]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("h3", [_vm._v("Review Payment")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Employee Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Employee Type")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Amount")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Request Month")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Status")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header"
  }, [_c("h5", {
    staticClass: "modal-title",
    attrs: {
      id: "viewAdvanceSalaryMonthModalLabel"
    }
  }, [_vm._v("New Review")]), _vm._v(" "), _c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  }, [_c("span", {
    attrs: {
      "aria-hidden": "true"
    }
  }, [_vm._v("×")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Pay Month")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Teacher")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Staff")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header"
  }, [_c("h5", {
    staticClass: "modal-title",
    attrs: {
      id: "viewPayModalLabel"
    }
  }, [_vm._v("Make Payment")]), _vm._v(" "), _c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  }, [_c("span", {
    attrs: {
      "aria-hidden": "true"
    }
  }, [_vm._v("×")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Pay Date")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Type")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-4"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Description")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "viewTemplateModalLabel"
    }
  }, [_vm._v("View Salary Slip")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Month")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Date")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hours")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Month")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Payment Date")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hourly Rate")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hours")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Amount")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true&":
/*!*************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true& ***!
  \*************************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", [_c("div", [_c("router-link", {
    staticClass: "btn btn-default",
    attrs: {
      to: {
        name: "template-monthly"
      }
    }
  }, [_c("a", {
    staticStyle: {
      "font-size": "medium"
    }
  }, [_vm._v("Monthly")])]), _vm._v(" "), _c("router-link", {
    staticClass: "btn btn-primary",
    attrs: {
      to: {
        name: "template-hourly"
      }
    }
  }, [_c("a", {
    staticStyle: {
      "font-size": "medium"
    }
  }, [_vm._v("Hourly")])])], 1), _vm._v(" "), _c("div", [_c("div", {
    staticClass: "box",
    staticStyle: {
      "margin-top": "2%"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("Salary Template Hourly")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6",
    attrs: {
      align: "right"
    }
  }, [_c("span", {
    staticClass: "btn btn-primary btn-sm",
    attrs: {
      "data-toggle": "modal",
      "data-target": "#newTemplateModal"
    },
    on: {
      click: _vm.clearThings
    }
  }, [_vm._v("New Template")])])])]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "table-responsive"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(0), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.templates, function (template, index) {
    return _c("tr", [_c("td", [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(template.grade_name))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(template.hourly_rate))]), _vm._v(" "), _c("td", [_c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "Edit"
      }
    }, [_c("i", {
      staticClass: "ti-pencil",
      staticStyle: {
        color: "#bd22bd"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#editTemplateModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveTemplateDetail(template.id);
        }
      }
    })]), _vm._v(" "), _vm._m(1, true)])]);
  }), 0)])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "3%"
    },
    attrs: {
      id: "newTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.saveTemplate
    }
  }, [_vm._m(2), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Grade Name")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.grade_name,
      expression: "grade_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.grade_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.grade_name = $event.target.value;
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Hourly Rate")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.hourly_rate,
      expression: "hourly_rate"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.hourly_rate
    },
    on: {
      keypress: _vm.isNumber,
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.hourly_rate = $event.target.value;
      }
    }
  })])]), _vm._v(" "), _vm._m(3), _vm._v(" "), _vm.result == "error" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                                " + _vm._s(_vm.error) + "\n                            ")])]) : _vm.result == "errors" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v(" "), _c("ul", _vm._l(_vm.errors, function (error, index) {
    return _c("li", [_vm._v("\n                                        " + _vm._s(error) + "\n                                    ")]);
  }), 0)])]) : _vm.result == "success" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_vm._m(4)]) : _vm._e()])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "3%"
    },
    attrs: {
      id: "editTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.updateTemplate
    }
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Grade Name")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.grade_name,
      expression: "grade_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.grade_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.grade_name = $event.target.value;
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Hourly Rate")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.hourly_rate,
      expression: "hourly_rate"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.hourly_rate
    },
    on: {
      keypress: _vm.isNumber,
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.hourly_rate = $event.target.value;
      }
    }
  })])]), _vm._v(" "), _vm._m(6), _vm._v(" "), _vm.result == "error" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                                " + _vm._s(_vm.error) + "\n                            ")])]) : _vm.result == "errors" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v(" "), _c("ul", _vm._l(_vm.errors, function (error, index) {
    return _c("li", [_vm._v("\n                                        " + _vm._s(error) + "\n                                    ")]);
  }), 0)])]) : _vm.result == "success" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_vm._m(7)]) : _vm._e()])])])])])]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("td", [_vm._v("#")]), _vm._v(" "), _c("td", [_vm._v("Salary Grade")]), _vm._v(" "), _c("td", [_vm._v("Hourly Rate")]), _vm._v(" "), _c("td", [_vm._v("Action")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("a", {
    staticClass: "tooltip-toggle",
    attrs: {
      "data-tooltip": "Delete"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-trash",
    staticStyle: {
      color: "#d0211c"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "newTemplateModalLabel"
    }
  }, [_vm._v("New Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Save")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "alert alert-success alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                                Template Saved Successful.\n                            ")]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "editTemplateModalLabel"
    }
  }, [_vm._v("Update Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Update")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "alert alert-success alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                                Template Updated Successfully.\n                            ")]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true&":
/*!**************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true& ***!
  \**************************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", [_c("div", [_c("router-link", {
    staticClass: "btn btn-primary",
    attrs: {
      to: {
        name: "template-monthly"
      }
    }
  }, [_c("a", {
    staticStyle: {
      "font-size": "medium"
    }
  }, [_vm._v("Monthly")])]), _vm._v(" "), _c("router-link", {
    staticClass: "btn btn-default",
    attrs: {
      to: {
        name: "template-hourly"
      }
    }
  }, [_c("a", {
    staticStyle: {
      "font-size": "medium"
    }
  }, [_vm._v("Hourly")])])], 1), _vm._v(" "), _c("div", [_c("div", {
    staticClass: "box",
    staticStyle: {
      "margin-top": "2%"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("Salary Template Monthly")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6",
    attrs: {
      align: "right"
    }
  }, [_c("span", {
    staticClass: "btn btn-primary btn-sm",
    attrs: {
      "data-toggle": "modal",
      "data-target": "#newTemplateModal"
    },
    on: {
      click: function click($event) {
        return _vm.clearThings();
      }
    }
  }, [_vm._v("New Template")])])])]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "table-responsive"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(0), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.templates, function (template, index) {
    return _c("tr", [_c("td", [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(template.grade_name))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(template.basic_salary))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(template.overtime))]), _vm._v(" "), _c("td", [_c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "View"
      }
    }, [_c("i", {
      staticClass: "glyphicon glyphicon-eye-open",
      staticStyle: {
        color: "#1bafec"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#viewTemplateModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveTemplateDetail(template.id);
        }
      }
    })]), _vm._v(" "), _c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "Edit"
      }
    }, [_c("i", {
      staticClass: "ti-pencil",
      staticStyle: {
        color: "#bd22bd"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#editTemplateModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveTemplateDetail(template.id);
        }
      }
    })]), _vm._v(" "), _vm._m(1, true)])]);
  }), 0)])])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    attrs: {
      id: "newTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "newTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "70% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.saveNewTemplate
    }
  }, [_vm._m(2), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(3), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.grade_name,
      expression: "grade_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.grade_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.grade_name = $event.target.value;
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(4), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model.number",
      value: _vm.basic_salary,
      expression: "basic_salary",
      modifiers: {
        number: true
      }
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.basic_salary
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.basic_salary = _vm._n($event.target.value);
      },
      blur: function blur($event) {
        return _vm.$forceUpdate();
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.over_time,
      expression: "over_time"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.over_time
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.over_time = $event.target.value;
      }
    }
  })])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Allowances")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_vm._l(_vm.allAllowances, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [_c("div", {
      staticClass: "col-md-4"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_label"],
        expression: "singleAllowance['allowance_label']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["allowance_label"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "allowance_label", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_value"],
        expression: "singleAllowance['allowance_value']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["allowance_value"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "allowance_value", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-5"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_type"],
        expression: "singleAllowance['allowance_type']"
      }],
      attrs: {
        id: "radio1",
        type: "radio",
        value: "percentage",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["allowance_type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceType(index, "percentage");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "allowance_type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio1"
      }
    }, [_vm._v("% of Basic")]), _vm._v(" "), _c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_type"],
        expression: "singleAllowance['allowance_type']"
      }],
      attrs: {
        id: "radio2",
        type: "radio",
        value: "amount",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["allowance_type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceType(index, "amount");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "allowance_type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio2"
      }
    }, [_vm._v("Rs.")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["allowance_type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["allowance_value"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["allowance_value"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [_c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteAllowance(index);
        }
      }
    })])]);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_vm._v("\n                                                    Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                    "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("span", {
    staticClass: "btn btn-primary btn-xs",
    on: {
      click: function click($event) {
        return _vm.newAllowances();
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Deductions")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_vm._l(_vm.allDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [_c("div", {
      staticClass: "col-md-4"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_label"],
        expression: "singleDeduction['deduction_label']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text"
      },
      domProps: {
        value: singleDeduction["deduction_label"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "deduction_label", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_value"],
        expression: "singleDeduction['deduction_value']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text"
      },
      domProps: {
        value: singleDeduction["deduction_value"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "deduction_value", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-5"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_type"],
        expression: "singleDeduction['deduction_type']"
      }],
      attrs: {
        id: "radio3",
        type: "radio",
        value: "percentage",
        name: "type" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["deduction_type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeDeductionType(index, "percentage");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "deduction_type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio3"
      }
    }, [_vm._v("% of Basic")]), _vm._v(" "), _c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_type"],
        expression: "singleDeduction['deduction_type']"
      }],
      attrs: {
        id: "radio4",
        type: "radio",
        value: "amount",
        name: "type" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["deduction_type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeDeductionType(index, "amount");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "deduction_type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio4"
      }
    }, [_vm._v("Rs.")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["deduction_type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["deduction_value"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["deduction_value"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [_c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteDeduction(index);
        }
      }
    })])]);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_vm._v("\n                                                    Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                    "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("span", {
    staticClass: "btn btn-primary btn-xs",
    on: {
      click: function click($event) {
        return _vm.newDeductions();
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Total Salary Details")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(6), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(7), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(8), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])])]), _vm._v(" "), _vm._m(9), _vm._v(" "), _vm.result == "error" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                            " + _vm._s(_vm.error) + "\n                        ")])]) : _vm.result == "errors" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v(" "), _c("ul", _vm._l(_vm.errors, function (error, index) {
    return _c("li", [_vm._v("\n                                    " + _vm._s(error) + "\n                                ")]);
  }), 0)])]) : _vm.result == "success" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_vm._m(10)]) : _vm._e()])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    attrs: {
      id: "viewTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "70% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(11), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(12), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(13), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.basic_salary))])])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(14), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.over_time))])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Allowances")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_vm._l(_vm.allAllowances, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleAllowance["allowance_label"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["allowance_type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleAllowance["allowance_value"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleAllowance["allowance_value"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["allowance_type"] == "amount" ? _c("span", [_vm._v("\n                                                    Rs. " + _vm._s(singleAllowance["allowance_value"]) + "\n                                                ")]) : _c("span", [_vm._v("\n                                                    Rs. " + _vm._s(singleAllowance["allowance_value"] / 100 * _vm.basic_salary) + "\n                                                ")])])]);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                    Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                ")])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Deductions")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_vm._l(_vm.allDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleDeduction["deduction_label"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [singleDeduction["deduction_type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleDeduction["deduction_value"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleDeduction["deduction_value"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["deduction_type"] == "amount" ? _c("span", [_vm._v("\n                                                    Rs. " + _vm._s(singleDeduction["deduction_value"]) + "\n                                                ")]) : _c("span", [_vm._v("\n                                                     Rs. " + _vm._s(singleDeduction["deduction_value"] / 100 * _vm.basic_salary) + "\n                                                ")])])]);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                    Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                ")])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Total Salary Details")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(15), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(16), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(17), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])])]), _vm._v(" "), _vm._m(18)])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    attrs: {
      id: "editTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "editTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "70% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.updateTemplate
    }
  }, [_vm._m(19), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(20), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.grade_name,
      expression: "grade_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.grade_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.grade_name = $event.target.value;
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(21), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model.number",
      value: _vm.basic_salary,
      expression: "basic_salary",
      modifiers: {
        number: true
      }
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.basic_salary
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.basic_salary = _vm._n($event.target.value);
      },
      blur: function blur($event) {
        return _vm.$forceUpdate();
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_vm._m(22), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.over_time,
      expression: "over_time"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.over_time
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.over_time = $event.target.value;
      }
    }
  })])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Allowances")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_vm._l(_vm.allAllowances, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [_c("div", {
      staticClass: "col-md-4"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_label"],
        expression: "singleAllowance['allowance_label']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["allowance_label"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "allowance_label", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_value"],
        expression: "singleAllowance['allowance_value']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["allowance_value"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "allowance_value", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-5"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_type"],
        expression: "singleAllowance['allowance_type']"
      }],
      attrs: {
        id: "radio5",
        type: "radio",
        value: "percentage",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["allowance_type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceType(index, "percentage");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "allowance_type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio5"
      }
    }, [_vm._v("% of Basic")]), _vm._v(" "), _c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["allowance_type"],
        expression: "singleAllowance['allowance_type']"
      }],
      attrs: {
        id: "radio6",
        type: "radio",
        value: "amount",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["allowance_type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceType(index, "amount");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "allowance_type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio6"
      }
    }, [_vm._v("Rs.")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["allowance_type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["allowance_value"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["allowance_value"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [_c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteAllowance(index);
        }
      }
    })])]);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_vm._v("\n                                                    Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                    "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("span", {
    staticClass: "btn btn-primary btn-xs",
    on: {
      click: function click($event) {
        return _vm.newAllowances();
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Deductions")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_vm._l(_vm.allDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [_c("div", {
      staticClass: "col-md-4"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_label"],
        expression: "singleDeduction['deduction_label']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text"
      },
      domProps: {
        value: singleDeduction["deduction_label"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "deduction_label", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_value"],
        expression: "singleDeduction['deduction_value']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text"
      },
      domProps: {
        value: singleDeduction["deduction_value"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "deduction_value", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-5"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_type"],
        expression: "singleDeduction['deduction_type']"
      }],
      attrs: {
        id: "radio7",
        type: "radio",
        value: "percentage",
        name: "type" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["deduction_type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeDeductionType(index, "percentage");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "deduction_type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio7"
      }
    }, [_vm._v("% of Basic")]), _vm._v(" "), _c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["deduction_type"],
        expression: "singleDeduction['deduction_type']"
      }],
      attrs: {
        id: "radio8",
        type: "radio",
        value: "amount",
        name: "type" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["deduction_type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeDeductionType(index, "amount");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "deduction_type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": "radio8"
      }
    }, [_vm._v("Rs.")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["deduction_type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["deduction_value"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["deduction_value"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [_c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteDeduction(index);
        }
      }
    })])]);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_vm._v("\n                                                    Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                    "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("span", {
    staticClass: "btn btn-primary btn-xs",
    on: {
      click: function click($event) {
        return _vm.newDeductions();
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Total Salary Details")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(23), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(24), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(25), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])])]), _vm._v(" "), _vm._m(26), _vm._v(" "), _vm.result == "error" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                            " + _vm._s(_vm.error) + "\n                        ")])]) : _vm.result == "errors" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_c("div", {
    staticClass: "alert alert-danger alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v(" "), _c("ul", _vm._l(_vm.errors, function (error, index) {
    return _c("li", [_vm._v("\n                                    " + _vm._s(error) + "\n                                ")]);
  }), 0)])]) : _vm.result == "success" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_vm._m(27)]) : _vm._e()])])])])]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("td", [_vm._v("#")]), _vm._v(" "), _c("td", [_vm._v("Salary Grade")]), _vm._v(" "), _c("td", [_vm._v("Basic Salary")]), _vm._v(" "), _c("td", [_vm._v("Overtime Rate")]), _vm._v(" "), _c("td", [_vm._v("Action")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("a", {
    staticClass: "tooltip-toggle",
    attrs: {
      "data-tooltip": "Delete"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-trash",
    staticStyle: {
      color: "#d0211c"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "exampleModalLabel"
    }
  }, [_vm._v("New Salary Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-primary active",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Save")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "alert alert-success alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                            Template Saved Successful.\n                        ")]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "viewTemplateModalLabel"
    }
  }, [_vm._v("View Salary Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "editTemplateModalLabel"
    }
  }, [_vm._v("Edit Salary Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-primary active",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Update")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "alert alert-success alert-dismissible"
  }, [_c("button", {
    staticClass: "close",
    attrs: {
      type: "button",
      "data-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                                    Template Updated Successfully.\n                        ")]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Staff.vue?vue&type=template&id=108af40a&scoped=true&":
/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/Staff.vue?vue&type=template&id=108af40a&scoped=true& ***!
  \**********************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row justify-content-center"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Staff's Custom Salary Template")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(0), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.staffs, function (staff, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(staff.first_name) + " " + _vm._s(staff.last_name))]), _vm._v(" "), _c("td", [_c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "View"
      }
    }, [_c("i", {
      staticClass: "glyphicon glyphicon-eye-open",
      staticStyle: {
        color: "#1bafec"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#viewCustomTemplateModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveCustomSalaryTemplateDetail(staff.id);
        }
      }
    })]), _vm._v(" \n                            "), _c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "Edit"
      }
    }, [_c("i", {
      staticClass: "ti-pencil",
      staticStyle: {
        color: "#bd22bd"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#editCustomTemplateModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveCustomSalaryTemplateDetail(staff.id);
        }
      }
    })]), _vm._v(" \n                            "), _c("button", {
      staticClass: "btn btn-success btn-xs",
      attrs: {
        "data-toggle": "modal",
        "data-target": "#assignSalaryModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveSalaryDetail(staff.id);
        }
      }
    }, [_vm._v("Manage Template")])])]);
  }), 0)]), _vm._v(" "), _vm._t("loader", null, {
    isLoading: _vm.isLoad
  })], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "assignSalaryModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.updateEmpSalaryTemplate
    }
  }, [_vm._m(1), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-4"
  }, [_vm._v("\n                                Salary Type\n                            ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.salary_template_type,
      expression: "salary_template_type"
    }],
    staticClass: "form-control",
    attrs: {
      name: ""
    },
    on: {
      change: [function ($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.salary_template_type = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }, function ($event) {
        return _vm.retSalaryTemplates($event);
      }]
    }
  }, [_c("option", {
    attrs: {
      value: "",
      selected: "",
      hidden: ""
    }
  }, [_vm._v("Select")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "monthly"
    }
  }, [_vm._v("Monthly")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "hourly"
    }
  }, [_vm._v("Hourly")])])])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_c("div", {
    staticClass: "col-md-4"
  }, [_vm._v("\n                                Salary Template\n                            ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.salary_template_id,
      expression: "salary_template_id"
    }],
    staticClass: "form-control",
    attrs: {
      name: ""
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.salary_template_id = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }
    }
  }, [_c("option", {
    attrs: {
      value: "",
      selected: "",
      hidden: ""
    }
  }, [_vm._v("Select")]), _vm._v(" "), _vm._l(_vm.templates, function (template) {
    return _c("option", {
      domProps: {
        value: template.id
      }
    }, [_vm._v(_vm._s(template.grade_name))]);
  })], 2)])])]), _vm._v(" "), _vm._m(2)])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "3%"
    },
    attrs: {
      id: "viewCustomTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "60% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(3), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_vm.type == "monthly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(4), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.basic_salary))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(6), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.over_time))])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Allowances")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [singleAllowance["allow_or_deduc"] == "allowance" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleAllowance["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                    ")])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Deductions")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row",
      staticStyle: {
        "padding-bottom": "2%"
      }
    }, [singleDeduction["allow_or_deduc"] == "deduction" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleDeduction["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                         Rs. " + _vm._s(singleDeduction["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                    ")])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Total Salary Details")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(7), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(8), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(9), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])] : _vm.type == "hourly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(10), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(11), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.hourly_rate))])])])])])])])] : _vm.type == "" ? void 0 : [_c("h1", [_vm._v("Template Not Selected")])]], 2)]), _vm._v(" "), _vm._m(12)])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "3%"
    },
    attrs: {
      id: "editCustomTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "60% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(13), _vm._v(" "), _c("form", {
    on: {
      submit: _vm.updateCustomSalary
    }
  }, [_c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_vm.type == "monthly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(14), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(15), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model.number",
      value: _vm.basic_salary,
      expression: "basic_salary",
      modifiers: {
        number: true
      }
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.basic_salary
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.basic_salary = _vm._n($event.target.value);
      },
      blur: function blur($event) {
        return _vm.$forceUpdate();
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(16), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.over_time,
      expression: "over_time"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.over_time
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.over_time = $event.target.value;
      }
    }
  })])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Allowances")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleAllowance["allow_or_deduc"] == "allowance" ? [_c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["editable"] == null ? [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["name"],
        expression: "singleAllowance['name']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["name"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "name", $event.target.value);
        }
      }
    })] : [_c("span", [_vm._v(_vm._s(singleAllowance["name"]))])]], 2), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["quantity"],
        expression: "singleAllowance['quantity']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["quantity"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "quantity", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [_c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["type"],
        expression: "singleAllowance['type']"
      }],
      attrs: {
        type: "radio",
        value: "percentage",
        name: "typeAllo" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "percentage", "allowance");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("% of Basic")])]), _vm._v(" "), _c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["type"],
        expression: "singleAllowance['type']"
      }],
      attrs: {
        type: "radio",
        value: "amount",
        name: "typeAllo" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "amount", "allowance");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("Rs.")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [singleAllowance["editable"] == null ? _c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteAllowanceOrDeduction(index);
        }
      }
    }) : _vm._e()])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                            Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                        ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-3 float-right"
  }, [_c("span", {
    staticClass: "btn btn-primary",
    on: {
      click: function click($event) {
        return _vm.newAllowanceOrDeduction("allowance");
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Deductions")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleDeduction["allow_or_deduc"] == "deduction" ? [_c("div", {
      staticClass: "col-md-4"
    }, [singleDeduction["editable"] == null ? [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["name"],
        expression: "singleDeduction['name']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleDeduction["name"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "name", $event.target.value);
        }
      }
    })] : [_c("span", [_vm._v(_vm._s(singleDeduction["name"]))])]], 2), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["quantity"],
        expression: "singleDeduction['quantity']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleDeduction["quantity"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "quantity", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [_c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["type"],
        expression: "singleDeduction['type']"
      }],
      attrs: {
        type: "radio",
        value: "percentage",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "percentage", "deduction");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("% of Basic")])]), _vm._v(" "), _c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["type"],
        expression: "singleDeduction['type']"
      }],
      attrs: {
        type: "radio",
        value: "amount",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "amount", "deduction");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("Rs.")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [singleDeduction["editable"] == null ? _c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteAllowanceOrDeduction(index);
        }
      }
    }) : _vm._e()])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                            Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                        ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-3 float-right"
  }, [_c("span", {
    staticClass: "btn btn-primary",
    on: {
      click: function click($event) {
        return _vm.newAllowanceOrDeduction("deduction");
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Total Salary Details")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(17), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(18), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(19), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])] : _vm.type == "hourly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(20), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(21), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.hourly_rate,
      expression: "hourly_rate"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.hourly_rate
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.hourly_rate = $event.target.value;
      }
    }
  })])])])])])])] : _vm.type == "" ? void 0 : [_c("h1", [_vm._v("Template Not Selected")])]], 2)]), _vm._v(" "), _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_vm.type == "monthly" || _vm.type == "hourly" ? _c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Update")]) : _vm._e(), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])])])])])])]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "exampleModalLabel"
    }
  }, [_vm._v("Manage Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-bs-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-primary active",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Update")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "viewTemplateModalLabel"
    }
  }, [_vm._v("View Salary Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hourly Rate")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "editCustomTemplateModalLabel"
    }
  }, [_vm._v("Edit Salary Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hourly Rate")])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true&":
/*!*****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true& ***!
  \*****************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row justify-content-center"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Staffs")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(0), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.staffs, function (staff, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(staff.first_name) + " " + _vm._s(staff.last_name))]), _vm._v(" "), _c("td", [_c("router-link", {
      staticClass: "btn btn-default btn-round btn-xs",
      attrs: {
        to: {
          name: "employee-pay-slip-history",
          params: {
            empId: staff.id,
            type: "staff"
          }
        }
      }
    }, [_c("i", {
      staticClass: "ti-arrow-right"
    })])], 1)]);
  }), 0)]), _vm._v(" "), _vm._t("loader", null, {
    isLoading: _vm.isLoad
  })], 2)])]), _vm._v(" "), _vm._t("loader", null, {
    isLoading: _vm.isLoad
  })], 2);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Teacher.vue?vue&type=template&id=7119ad86&scoped=true&":
/*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/Teacher.vue?vue&type=template&id=7119ad86&scoped=true& ***!
  \************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row justify-content-center"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Teacher's")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(0), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.teachers, function (teacher, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(teacher.first_name) + " " + _vm._s(teacher.last_name))]), _vm._v(" "), _c("td", [_c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "View"
      }
    }, [_c("i", {
      staticClass: "glyphicon glyphicon-eye-open",
      staticStyle: {
        color: "#1bafec"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#viewCustomTemplateModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveCustomSalaryTemplateDetail(teacher.id);
        }
      }
    })]), _vm._v(" \n                            "), _c("a", {
      staticClass: "tooltip-toggle",
      attrs: {
        "data-tooltip": "Edit"
      }
    }, [_c("i", {
      staticClass: "ti-pencil",
      staticStyle: {
        color: "#bd22bd"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#editCustomTemplateModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveCustomSalaryTemplateDetail(teacher.id);
        }
      }
    })]), _vm._v(" \n                            "), _c("button", {
      staticClass: "btn btn-success btn-xs",
      attrs: {
        "data-toggle": "modal",
        "data-target": "#assignSalaryModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveSalaryDetail(teacher.id);
        }
      }
    }, [_vm._v("Manage Template")])])]);
  }), 0)])])])]), _vm._v(" "), _vm._t("loader", null, {
    isLoading: _vm.isLoad
  }), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "assignSalaryModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_c("form", {
    on: {
      submit: _vm.updateEmpSalaryTemplate
    }
  }, [_vm._m(1), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-4"
  }, [_vm._v("\n                                Salary Type\n                            ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.salary_template_type,
      expression: "salary_template_type"
    }],
    staticClass: "form-control select2",
    staticStyle: {
      width: "100%"
    },
    attrs: {
      name: ""
    },
    on: {
      change: [function ($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.salary_template_type = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }, function ($event) {
        return _vm.retSalaryTemplates($event);
      }]
    }
  }, [_c("option", {
    attrs: {
      value: "",
      selected: "",
      hidden: ""
    }
  }, [_vm._v("Select")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "monthly"
    }
  }, [_vm._v("Monthly")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "hourly"
    }
  }, [_vm._v("Hourly")])])])]), _vm._v(" "), _c("div", {
    staticClass: "row mt-2"
  }, [_c("div", {
    staticClass: "col-md-4"
  }, [_vm._v("\n                                Salary Template\n                            ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-8"
  }, [_c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.salary_template_id,
      expression: "salary_template_id"
    }],
    staticClass: "form-control select 2",
    staticStyle: {
      width: "100%"
    },
    attrs: {
      name: ""
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.salary_template_id = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }
    }
  }, [_c("option", {
    attrs: {
      value: "",
      selected: "",
      hidden: ""
    }
  }, [_vm._v("Select")]), _vm._v(" "), _vm._l(_vm.templates, function (template) {
    return _c("option", {
      domProps: {
        value: template.id
      }
    }, [_vm._v(_vm._s(template.grade_name))]);
  })], 2)])])]), _vm._v(" "), _vm._m(2)])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "3%"
    },
    attrs: {
      id: "viewCustomTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "60% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(3), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_vm.type == "monthly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(4), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.basic_salary))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(6), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.over_time))])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Allowances")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleAllowance["allow_or_deduc"] == "allowance" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleAllowance["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleAllowance["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                    ")])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Deductions")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleDeduction["allow_or_deduc"] == "deduction" ? [_c("div", {
      staticClass: "col-md-4"
    }, [_c("span", [_vm._v(_vm._s(singleDeduction["name"]))])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_c("span", [_vm._v("Rs. ")]), _vm._v(" "), _c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))])]) : _c("span", [_c("span", [_vm._v(_vm._s(singleDeduction["quantity"]))]), _vm._v(" "), _c("span", [_vm._v("% of Basic")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                         Rs. " + _vm._s(singleDeduction["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                        Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                    ")])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Total Salary Details")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(7), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(8), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(9), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])] : _vm.type == "hourly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(10), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(11), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.hourly_rate))])])])])])])])] : _vm.type == "" ? void 0 : [_c("h1", [_vm._v("Template Not Selected")])]], 2)]), _vm._v(" "), _vm._m(12)])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "3%"
    },
    attrs: {
      id: "editCustomTemplateModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "viewTemplateModal",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    staticStyle: {
      "max-width": "60% !important"
    },
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(13), _vm._v(" "), _c("form", {
    on: {
      submit: _vm.updateCustomSalary
    }
  }, [_c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "container-fluid"
  }, [_vm.type == "monthly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(14), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(15), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model.number",
      value: _vm.basic_salary,
      expression: "basic_salary",
      modifiers: {
        number: true
      }
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.basic_salary
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.basic_salary = _vm._n($event.target.value);
      },
      blur: function blur($event) {
        return _vm.$forceUpdate();
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(16), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.over_time,
      expression: "over_time"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.over_time
    },
    on: {
      keypress: function keypress($event) {
        return _vm.isNumber($event);
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.over_time = $event.target.value;
      }
    }
  })])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Allowances")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleAllowance, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleAllowance["allow_or_deduc"] == "allowance" ? [_c("div", {
      staticClass: "col-md-4"
    }, [singleAllowance["editable"] == null ? [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["name"],
        expression: "singleAllowance['name']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["name"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "name", $event.target.value);
        }
      }
    })] : [_c("span", [_vm._v(_vm._s(singleAllowance["name"]))])]], 2), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["quantity"],
        expression: "singleAllowance['quantity']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleAllowance["quantity"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleAllowance, "quantity", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [_c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["type"],
        expression: "singleAllowance['type']"
      }],
      attrs: {
        type: "radio",
        value: "percentage",
        name: "typeAllo" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "percentage", "allowance");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("% of Basic")])]), _vm._v(" "), _c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleAllowance["type"],
        expression: "singleAllowance['type']"
      }],
      attrs: {
        type: "radio",
        value: "amount",
        name: "typeAllo" + index
      },
      domProps: {
        checked: _vm._q(singleAllowance["type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "amount", "allowance");
        },
        change: function change($event) {
          return _vm.$set(singleAllowance, "type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("Rs.")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleAllowance["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleAllowance["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [singleAllowance["editable"] == null ? _c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteAllowanceOrDeduction(index);
        }
      }
    }) : _vm._e()])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                            Total Allowances : Rs. " + _vm._s(_vm.totAllowance) + "\n                                                        ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-3 float-right"
  }, [_c("span", {
    staticClass: "btn btn-primary",
    on: {
      click: function click($event) {
        return _vm.newAllowanceOrDeduction("allowance");
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card",
    staticStyle: {
      height: "auto"
    }
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Deductions")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_vm._l(_vm.allAllowancesDeductions, function (singleDeduction, index) {
    return _c("div", {
      staticClass: "row"
    }, [singleDeduction["allow_or_deduc"] == "deduction" ? [_c("div", {
      staticClass: "col-md-4"
    }, [singleDeduction["editable"] == null ? [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["name"],
        expression: "singleDeduction['name']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleDeduction["name"]
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "name", $event.target.value);
        }
      }
    })] : [_c("span", [_vm._v(_vm._s(singleDeduction["name"]))])]], 2), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["quantity"],
        expression: "singleDeduction['quantity']"
      }],
      staticClass: "form-control",
      attrs: {
        type: "text",
        required: ""
      },
      domProps: {
        value: singleDeduction["quantity"]
      },
      on: {
        keypress: function keypress($event) {
          return _vm.isNumber($event);
        },
        input: function input($event) {
          if ($event.target.composing) return;

          _vm.$set(singleDeduction, "quantity", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "col-md-3"
    }, [_c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["type"],
        expression: "singleDeduction['type']"
      }],
      attrs: {
        type: "radio",
        value: "percentage",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["type"], "percentage")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "percentage", "deduction");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "type", "percentage");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("% of Basic")])]), _vm._v(" "), _c("div", [_c("input", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: singleDeduction["type"],
        expression: "singleDeduction['type']"
      }],
      attrs: {
        type: "radio",
        value: "amount",
        name: "typeDed" + index
      },
      domProps: {
        checked: _vm._q(singleDeduction["type"], "amount")
      },
      on: {
        click: function click($event) {
          return _vm.changeAllowanceOrDeductionType(index, "amount", "deduction");
        },
        change: function change($event) {
          return _vm.$set(singleDeduction, "type", "amount");
        }
      }
    }), _vm._v(" "), _c("label", {
      attrs: {
        "for": ""
      }
    }, [_vm._v("Rs.")])])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-2"
    }, [singleDeduction["type"] == "amount" ? _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"]) + "\n                                                    ")]) : _c("span", [_vm._v("\n                                                        Rs. " + _vm._s(singleDeduction["quantity"] / 100 * _vm.basic_salary) + "\n                                                    ")])]), _vm._v(" "), _c("div", {
      staticClass: "col-md-1"
    }, [singleDeduction["editable"] == null ? _c("i", {
      staticClass: "fa fa-trash",
      staticStyle: {
        color: "#d0211c"
      },
      on: {
        click: function click($event) {
          return _vm.deleteAllowanceOrDeduction(index);
        }
      }
    }) : _vm._e()])] : _vm._e()], 2);
  }), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_vm._v("\n                                                            Total Deductions : Rs. " + _vm._s(_vm.totDeduction) + "\n                                                        ")]), _vm._v(" "), _c("div", {
    staticClass: "col-md-3 float-right"
  }, [_c("span", {
    staticClass: "btn btn-primary",
    on: {
      click: function click($event) {
        return _vm.newAllowanceOrDeduction("deduction");
      }
    }
  }, [_vm._v("+ New")])])])])], 2)])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 mx-0 px-0"
  }, [_c("div", {
    staticClass: "col-md-8 float-right"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Total Salary Details")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(17), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.gross))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(18), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.totDeduction))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(19), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v("Rs. " + _vm._s(_vm.net))])])])])])])])])] : _vm.type == "hourly" ? [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "card"
  }, [_c("div", {
    staticClass: "card-header"
  }, [_vm._v("Basic")]), _vm._v(" "), _c("div", {
    staticClass: "card-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_vm._m(20), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("span", [_vm._v(_vm._s(_vm.grade_name))])])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_vm._m(21), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.hourly_rate,
      expression: "hourly_rate"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text",
      required: ""
    },
    domProps: {
      value: _vm.hourly_rate
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.hourly_rate = $event.target.value;
      }
    }
  })])])])])])])] : _vm.type == "" ? void 0 : [_c("h1", [_vm._v("Template Not Selected")])]], 2)]), _vm._v(" "), _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_vm.type == "monthly" || _vm.type == "hourly" ? _c("button", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Update")]) : _vm._e(), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])])])])])])], 2);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "exampleModalLabel"
    }
  }, [_vm._v("Manage Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-primary active",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Update")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "viewTemplateModalLabel"
    }
  }, [_vm._v("View Salary Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hourly Rate")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "d-grid gap-2 d-md-flex justify-content-md-end"
  }, [_c("div", {
    staticClass: "modal-footer"
  }, [_c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-dismiss": "modal"
    }
  }, [_vm._v("Close")])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "editCustomTemplateModalLabel"
    }
  }, [_vm._v("Edit Salary Template")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close position-absolute top-0 end-0 p-2 m-2",
    staticStyle: {
      "background-color": "white",
      "border-radius": "100%"
    },
    attrs: {
      type: "button",
      "data-dismiss": "modal",
      "aria-label": "Close"
    }
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Basic Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Overtime Rate (Per Hour)")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Gross Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Total Deduction")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Net Salary")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Salary Grade Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-6"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Hourly Rate")])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true&":
/*!*******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row justify-content-center"
  }, [_c("div", {
    staticClass: "col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Teachers")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(0), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.teachers, function (teacher, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(teacher.first_name) + " " + _vm._s(teacher.last_name))]), _vm._v(" "), _c("td", [_c("router-link", {
      staticClass: "btn btn-default btn-round btn-xs",
      attrs: {
        to: {
          name: "employee-pay-slip-history",
          params: {
            empId: teacher.id,
            type: "teacher"
          }
        }
      }
    }, [_c("i", {
      staticClass: "ti-arrow-right"
    })])], 1)]);
  }), 0)])])])]), _vm._v(" "), _vm._t("loader", null, {
    isLoading: _vm.isLoad
  })], 2);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports
exports.push([module.i, "@import url(https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.css);", ""]);

// module
exports.push([module.i, "\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../node_modules/css-loader??ref--6-1!../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../node_modules/postcss-loader/src??ref--6-2!../../../../node_modules/vue-loader/lib??vue-loader-options!./ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./resources/js/components/Payroll/AdvancePayment.vue":
/*!************************************************************!*\
  !*** ./resources/js/components/Payroll/AdvancePayment.vue ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _AdvancePayment_vue_vue_type_template_id_2f66ce99_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true& */ "./resources/js/components/Payroll/AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true&");
/* harmony import */ var _AdvancePayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./AdvancePayment.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/AdvancePayment.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _AdvancePayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _AdvancePayment_vue_vue_type_template_id_2f66ce99_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _AdvancePayment_vue_vue_type_template_id_2f66ce99_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "2f66ce99",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/AdvancePayment.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/AdvancePayment.vue?vue&type=script&lang=js&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/Payroll/AdvancePayment.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancePayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./AdvancePayment.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/AdvancePayment.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancePayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true&":
/*!*******************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true& ***!
  \*******************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancePayment_vue_vue_type_template_id_2f66ce99_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/AdvancePayment.vue?vue&type=template&id=2f66ce99&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancePayment_vue_vue_type_template_id_2f66ce99_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_AdvancePayment_vue_vue_type_template_id_2f66ce99_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/EmployeePaySlipHistory.vue":
/*!********************************************************************!*\
  !*** ./resources/js/components/Payroll/EmployeePaySlipHistory.vue ***!
  \********************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _EmployeePaySlipHistory_vue_vue_type_template_id_53ede1a2_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true& */ "./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true&");
/* harmony import */ var _EmployeePaySlipHistory_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./EmployeePaySlipHistory.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _EmployeePaySlipHistory_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _EmployeePaySlipHistory_vue_vue_type_template_id_53ede1a2_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _EmployeePaySlipHistory_vue_vue_type_template_id_53ede1a2_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "53ede1a2",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/EmployeePaySlipHistory.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************!*\
  !*** ./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_EmployeePaySlipHistory_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./EmployeePaySlipHistory.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_EmployeePaySlipHistory_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true&":
/*!***************************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true& ***!
  \***************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_EmployeePaySlipHistory_vue_vue_type_template_id_53ede1a2_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/EmployeePaySlipHistory.vue?vue&type=template&id=53ede1a2&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_EmployeePaySlipHistory_vue_vue_type_template_id_53ede1a2_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_EmployeePaySlipHistory_vue_vue_type_template_id_53ede1a2_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/PayrollHome.vue":
/*!*********************************************************!*\
  !*** ./resources/js/components/Payroll/PayrollHome.vue ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _PayrollHome_vue_vue_type_template_id_4f89fe7f_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true& */ "./resources/js/components/Payroll/PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true&");
/* harmony import */ var _PayrollHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PayrollHome.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/PayrollHome.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _PayrollHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PayrollHome_vue_vue_type_template_id_4f89fe7f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PayrollHome_vue_vue_type_template_id_4f89fe7f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "4f89fe7f",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/PayrollHome.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/PayrollHome.vue?vue&type=script&lang=js&":
/*!**********************************************************************************!*\
  !*** ./resources/js/components/Payroll/PayrollHome.vue?vue&type=script&lang=js& ***!
  \**********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PayrollHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./PayrollHome.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/PayrollHome.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PayrollHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true&":
/*!****************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true& ***!
  \****************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PayrollHome_vue_vue_type_template_id_4f89fe7f_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/PayrollHome.vue?vue&type=template&id=4f89fe7f&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PayrollHome_vue_vue_type_template_id_4f89fe7f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PayrollHome_vue_vue_type_template_id_4f89fe7f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/ReviewPayment.vue":
/*!***********************************************************!*\
  !*** ./resources/js/components/Payroll/ReviewPayment.vue ***!
  \***********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ReviewPayment_vue_vue_type_template_id_e8d82eae_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true& */ "./resources/js/components/Payroll/ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true&");
/* harmony import */ var _ReviewPayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ReviewPayment.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/ReviewPayment.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _ReviewPayment_vue_vue_type_style_index_0_id_e8d82eae_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css& */ "./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _ReviewPayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ReviewPayment_vue_vue_type_template_id_e8d82eae_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ReviewPayment_vue_vue_type_template_id_e8d82eae_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "e8d82eae",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/ReviewPayment.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/ReviewPayment.vue?vue&type=script&lang=js&":
/*!************************************************************************************!*\
  !*** ./resources/js/components/Payroll/ReviewPayment.vue?vue&type=script&lang=js& ***!
  \************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./ReviewPayment.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css&":
/*!********************************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css& ***!
  \********************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_style_index_0_id_e8d82eae_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/style-loader!../../../../node_modules/css-loader??ref--6-1!../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../node_modules/postcss-loader/src??ref--6-2!../../../../node_modules/vue-loader/lib??vue-loader-options!./ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=style&index=0&id=e8d82eae&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_style_index_0_id_e8d82eae_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_style_index_0_id_e8d82eae_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_style_index_0_id_e8d82eae_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_style_index_0_id_e8d82eae_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/components/Payroll/ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true&":
/*!******************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true& ***!
  \******************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_template_id_e8d82eae_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/ReviewPayment.vue?vue&type=template&id=e8d82eae&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_template_id_e8d82eae_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ReviewPayment_vue_vue_type_template_id_e8d82eae_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/SalaryTemplateHourly.vue":
/*!******************************************************************!*\
  !*** ./resources/js/components/Payroll/SalaryTemplateHourly.vue ***!
  \******************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _SalaryTemplateHourly_vue_vue_type_template_id_5332752a_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true& */ "./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true&");
/* harmony import */ var _SalaryTemplateHourly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./SalaryTemplateHourly.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _SalaryTemplateHourly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _SalaryTemplateHourly_vue_vue_type_template_id_5332752a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _SalaryTemplateHourly_vue_vue_type_template_id_5332752a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "5332752a",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/SalaryTemplateHourly.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=script&lang=js&":
/*!*******************************************************************************************!*\
  !*** ./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateHourly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./SalaryTemplateHourly.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateHourly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true&":
/*!*************************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true& ***!
  \*************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateHourly_vue_vue_type_template_id_5332752a_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateHourly.vue?vue&type=template&id=5332752a&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateHourly_vue_vue_type_template_id_5332752a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateHourly_vue_vue_type_template_id_5332752a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/SalaryTemplateMonthly.vue":
/*!*******************************************************************!*\
  !*** ./resources/js/components/Payroll/SalaryTemplateMonthly.vue ***!
  \*******************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _SalaryTemplateMonthly_vue_vue_type_template_id_50a180b8_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true& */ "./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true&");
/* harmony import */ var _SalaryTemplateMonthly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./SalaryTemplateMonthly.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _SalaryTemplateMonthly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _SalaryTemplateMonthly_vue_vue_type_template_id_50a180b8_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _SalaryTemplateMonthly_vue_vue_type_template_id_50a180b8_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "50a180b8",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/SalaryTemplateMonthly.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=script&lang=js&":
/*!********************************************************************************************!*\
  !*** ./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=script&lang=js& ***!
  \********************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateMonthly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./SalaryTemplateMonthly.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateMonthly_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true&":
/*!**************************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true& ***!
  \**************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateMonthly_vue_vue_type_template_id_50a180b8_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/SalaryTemplateMonthly.vue?vue&type=template&id=50a180b8&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateMonthly_vue_vue_type_template_id_50a180b8_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SalaryTemplateMonthly_vue_vue_type_template_id_50a180b8_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/Staff.vue":
/*!***************************************************!*\
  !*** ./resources/js/components/Payroll/Staff.vue ***!
  \***************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Staff_vue_vue_type_template_id_108af40a_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Staff.vue?vue&type=template&id=108af40a&scoped=true& */ "./resources/js/components/Payroll/Staff.vue?vue&type=template&id=108af40a&scoped=true&");
/* harmony import */ var _Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Staff.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/Staff.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Staff_vue_vue_type_template_id_108af40a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Staff_vue_vue_type_template_id_108af40a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "108af40a",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/Staff.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/Staff.vue?vue&type=script&lang=js&":
/*!****************************************************************************!*\
  !*** ./resources/js/components/Payroll/Staff.vue?vue&type=script&lang=js& ***!
  \****************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Staff.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Staff.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/Staff.vue?vue&type=template&id=108af40a&scoped=true&":
/*!**********************************************************************************************!*\
  !*** ./resources/js/components/Payroll/Staff.vue?vue&type=template&id=108af40a&scoped=true& ***!
  \**********************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_template_id_108af40a_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./Staff.vue?vue&type=template&id=108af40a&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Staff.vue?vue&type=template&id=108af40a&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_template_id_108af40a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_template_id_108af40a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/StaffPaySlip.vue":
/*!**********************************************************!*\
  !*** ./resources/js/components/Payroll/StaffPaySlip.vue ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _StaffPaySlip_vue_vue_type_template_id_6341b7bd_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true& */ "./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true&");
/* harmony import */ var _StaffPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./StaffPaySlip.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _StaffPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _StaffPaySlip_vue_vue_type_template_id_6341b7bd_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _StaffPaySlip_vue_vue_type_template_id_6341b7bd_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "6341b7bd",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/StaffPaySlip.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=script&lang=js&":
/*!***********************************************************************************!*\
  !*** ./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=script&lang=js& ***!
  \***********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_StaffPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./StaffPaySlip.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_StaffPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true&":
/*!*****************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true& ***!
  \*****************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_StaffPaySlip_vue_vue_type_template_id_6341b7bd_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/StaffPaySlip.vue?vue&type=template&id=6341b7bd&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_StaffPaySlip_vue_vue_type_template_id_6341b7bd_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_StaffPaySlip_vue_vue_type_template_id_6341b7bd_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/Teacher.vue":
/*!*****************************************************!*\
  !*** ./resources/js/components/Payroll/Teacher.vue ***!
  \*****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Teacher_vue_vue_type_template_id_7119ad86_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Teacher.vue?vue&type=template&id=7119ad86&scoped=true& */ "./resources/js/components/Payroll/Teacher.vue?vue&type=template&id=7119ad86&scoped=true&");
/* harmony import */ var _Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Teacher.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/Teacher.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Teacher_vue_vue_type_template_id_7119ad86_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Teacher_vue_vue_type_template_id_7119ad86_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "7119ad86",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/Teacher.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/Teacher.vue?vue&type=script&lang=js&":
/*!******************************************************************************!*\
  !*** ./resources/js/components/Payroll/Teacher.vue?vue&type=script&lang=js& ***!
  \******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Teacher.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Teacher.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/Teacher.vue?vue&type=template&id=7119ad86&scoped=true&":
/*!************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/Teacher.vue?vue&type=template&id=7119ad86&scoped=true& ***!
  \************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_template_id_7119ad86_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./Teacher.vue?vue&type=template&id=7119ad86&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/Teacher.vue?vue&type=template&id=7119ad86&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_template_id_7119ad86_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_template_id_7119ad86_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Payroll/TeacherPaySlip.vue":
/*!************************************************************!*\
  !*** ./resources/js/components/Payroll/TeacherPaySlip.vue ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _TeacherPaySlip_vue_vue_type_template_id_1c29463b_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true& */ "./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true&");
/* harmony import */ var _TeacherPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./TeacherPaySlip.vue?vue&type=script&lang=js& */ "./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _TeacherPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _TeacherPaySlip_vue_vue_type_template_id_1c29463b_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _TeacherPaySlip_vue_vue_type_template_id_1c29463b_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "1c29463b",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Payroll/TeacherPaySlip.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=script&lang=js&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_TeacherPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./TeacherPaySlip.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_TeacherPaySlip_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true&":
/*!*******************************************************************************************************!*\
  !*** ./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true& ***!
  \*******************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_TeacherPaySlip_vue_vue_type_template_id_1c29463b_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Payroll/TeacherPaySlip.vue?vue&type=template&id=1c29463b&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_TeacherPaySlip_vue_vue_type_template_id_1c29463b_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_TeacherPaySlip_vue_vue_type_template_id_1c29463b_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);