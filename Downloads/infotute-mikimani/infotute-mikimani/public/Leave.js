(window["webpackJsonp"] = window["webpackJsonp"] || []).push([["Leave"],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveHome.vue?vue&type=script&lang=js&":
/*!**************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveHome.vue?vue&type=script&lang=js& ***!
  \**************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  name: "Home"
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datepicker__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datepicker */ "./node_modules/vuejs-datepicker/dist/vuejs-datepicker.esm.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      /*search:{*/
      to: new Date(),
      from: new Date(),
      teacher: true,
      staff: true,

      /*}*/
      allLeaveRequest: "",
      isLoad: false
    };
  },
  components: {
    Datepicker: vuejs_datepicker__WEBPACK_IMPORTED_MODULE_0__["default"]
  },
  methods: {
    updateStatus: function updateStatus(event, lrId) {
      var _this = this;

      //console.log(event.target.value,lrId);
      this.isLoad = true;
      axios({
        method: 'patch',
        url: "/update-status",
        data: {
          leaveRequestId: lrId,
          leaveRequestStatus: event.target.value
        }
      }).then(function (response) {
        _this.isLoad = false;

        if (response.data.status === "success") {
          alert("Status Updated Successful");
        } else {
          alert("Something Went Wrong");
        }
      })["catch"](function (response) {
        alert("Something Went Wrong");
      });
    },
    formSubmit: function formSubmit(e) {
      var _this2 = this;

      e.preventDefault();
      this.isLoad = true;
      axios.get('/search-leave-request', {
        params: {
          /*search  :  this.search,*/
          to: this.to,
          from: this.from,
          teacher: this.teacher,
          staff: this.staff
        }
      }).then(function (response) {
        //console.log(response);
        _this2.allLeaveRequest = response.data.allLeaveRequest;
        _this2.isLoad = false;
      })["catch"](function (error) {
        console.log(error);
      });
    }
  },
  created: function created() {
    var _this3 = this;

    this.isLoad = true;
    setTimeout(function () {
      _this3.isLoad = false;
    }, 500);
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveType.vue?vue&type=script&lang=js&":
/*!**************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveType.vue?vue&type=script&lang=js& ***!
  \**************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
/* harmony import */ var vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! vuejs-datepicker */ "./node_modules/vuejs-datepicker/dist/vuejs-datepicker.esm.js");
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }

function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }

function _defineProperty(obj, key, value) { if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }

//import axios from 'axios';
 // import * as types from ".../store/types";


/* harmony default export */ __webpack_exports__["default"] = ({
  computed: _objectSpread({}, Object(vuex__WEBPACK_IMPORTED_MODULE_0__["mapGetters"])(['baseurl'])),
  data: function data() {
    return {
      leave: {
        leave_name: '',
        leave_short_name: '',
        leave_carry_over: false,
        leave_teacher: '',
        leave_staff: ''
      },
      leaves: [],
      result: false,
      error: '',
      errors: {},
      edit_leave: {
        id: '',
        leave_name: '',
        leave_short_name: '',
        leave_carry_over: false,
        leave_teacher: '',
        leave_staff: ''
      },
      editResult: false,
      editError: '',
      editErrors: {},

      /*leaveTypeId  :  null,*/
      till: new Date("2020-12-31"),
      from: new Date("2020-01-01"),
      isLoads: false
    };
  },
  components: {
    Datepicker: vuejs_datepicker__WEBPACK_IMPORTED_MODULE_1__["default"]
  },
  methods: {
    assignLeave: function assignLeave(e) {
      var _this = this;

      e.preventDefault();
      $("#applyLeaveModal .closee").click();
      this.isLoads = true;
      axios({
        method: 'post',
        url: "/assign-leave",
        data: {
          id: this.edit_leave.id,
          leave_teacher: this.edit_leave.leave_teacher,
          leave_staff: this.edit_leave.leave_staff,
          from: this.from,
          till: this.till
        }
      }).then(function (response) {
        _this.isLoads = false;
      })["catch"](function (response) {});
    },
    retrieveLeaveDetail: function retrieveLeaveDetail(lId) {
      var _this2 = this;

      //console.log(lId);
      //this.isLoads = true;
      axios.get('/get-single-leave', {
        params: {
          leaveId: lId
        }
      }).then(function (response) {
        //console.log(response);
        _this2.edit_leave.id = response.data.leave.id;
        _this2.edit_leave.leave_name = response.data.leave.leave_name;
        _this2.edit_leave.leave_short_name = response.data.leave.leave_short_name;
        _this2.edit_leave.leave_teacher = response.data.leave.leave_teacher;
        _this2.edit_leave.leave_staff = response.data.leave.leave_staff;
        _this2.edit_leave.leave_carry_over = response.data.leave.leave_carry_over; //this.isLoads = false;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    updateFormSubmit: function updateFormSubmit(e) {
      var _this3 = this;

      e.preventDefault();
      this.result = null;
      /*this.isLoad  =  true;*/

      axios.post('/update-leave-type', {
        leave: this.edit_leave
      }).then(function (response) {
        console.log(response);
        _this3.result = response.data.status;
        /*this.isLoad  =  false;*/

        if (response.data.status === "success") {
          _this3.leaves = response.data.allLeaves;
        } else if (response.data.status === "error") {
          _this3.error = response.data.message;
        } else if (response.data.status === "errors") {
          _this3.errors = response.data.errors;
        }
      })["catch"](function (error) {
        console.log(error);
      });
      /*axios({
          method   : 'post',
          url      :  '/save-leave-type',
          data   : {
              leave  :  this.leave,
          },
          headers:{
              'X-CSRFToken':this.csrf
          },
      })
          .then(function (response) {
            })
          .catch(function (error) {
              console.log(error);
          });*/

      /*axios.post('/api/v1/companies', newCompany)
          .then(function (resp) {
              app.$router.push({path: '/'});
          })
          .catch(function (resp) {
              console.log(resp);
              alert("Could not create your company");
          });*/
    },
    formSubmit: function formSubmit(e) {
      var _this4 = this;

      e.preventDefault();
      this.result = null;
      /*this.isLoad  =  true;*/

      axios.post('/save-leave-type', {
        leave: this.leave
      }).then(function (response) {
        console.log(response);
        _this4.result = response.data.status;
        /*this.isLoad  =  false;*/

        if (response.data.status === "success") {
          _this4.leave = {
            leave_name: '',
            leave_short_name: '',
            leave_carry_over: false,
            leave_teacher: '',
            leave_staff: ''
          };
          _this4.leaves = response.data.allLeaves;
        } else if (response.data.status === "error") {
          _this4.error = response.data.message;
        } else if (response.data.status === "errors") {
          _this4.errors = response.data.errors;
        }
      })["catch"](function (error) {
        console.log(error);
      });
      /*axios({
          method   : 'post',
          url      :  '/save-leave-type',
          data   : {
              leave  :  this.leave,
          },
          headers:{
              'X-CSRFToken':this.csrf
          },
      })
          .then(function (response) {
            })
          .catch(function (error) {
              console.log(error);
          });*/

      /*axios.post('/api/v1/companies', newCompany)
          .then(function (resp) {
              app.$router.push({path: '/'});
          })
          .catch(function (resp) {
              console.log(resp);
              alert("Could not create your company");
          });*/
    }
  },
  mounted: function mounted() {
    console.log('Leave Type Component mounted.');
  },
  created: function created() {
    var _this5 = this;

    this.isLoads = true;
    axios.get('/get-leave', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      //console.log(response.data.status);
      _this5.leaves = response.data.allLeaves;
      _this5.isLoads = false;
    })["catch"](function (error) {
      console.log(error);
    });
    /*axios({
        method   : 'get',
        url      :  '/get-leave',
        params   : {
        },
        headers:{
            'X-CSRFToken'   :   this.csrf
        },
    })
        .then(function (response) {
            console.log(response);
            console.log(response.data.status);
            //this.leaves = response.data.allLeaves;
            this.status = response.data.status;
        })
        .catch(function (error) {
            console.log(error);
        });*/
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Staff.vue?vue&type=script&lang=js&":
/*!**********************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/Staff.vue?vue&type=script&lang=js& ***!
  \**********************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      staffs: [],
      leaveDetail: [],
      leaveRequested: [],
      fields: [// A virtual column that doesn't exist in items
      'index', // A column that needs custom formatting
      {
        key: 'date_from',
        label: 'Date From'
      }, // A regular column
      'date_till', // A regular column
      'status'],
      isLoad: false
    };
  },
  methods: {
    retrieveLeaveHistory: function retrieveLeaveHistory(lId) {
      var _this = this;

      console.log(lId);
      axios.get('/get-leave-request', {
        params: {
          'id': lId
        }
      }).then(function (response) {
        _this.leaveRequested = response.data.leaveRequested;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveLeaveDetail: function retrieveLeaveDetail(tId) {
      var _this2 = this;

      console.log(tId);
      axios.get('/get-leave-history', {
        params: {
          'type': 'staff',
          'id': tId
        }
      }).then(function (response) {
        _this2.leaveDetail = response.data.leaveDetail;
      })["catch"](function (error) {
        console.log(error);
      });
    }
  },
  created: function created() {
    var _this3 = this;

    this.isLoad = true;
    axios.get('/get-staff', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      _this3.staffs = response.data.staffs;
      _this3.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Teacher.vue?vue&type=script&lang=js&":
/*!************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/Teacher.vue?vue&type=script&lang=js& ***!
  \************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datatable */ "./node_modules/vuejs-datatable/dist/vuejs-datatable.esm.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      teachers: [],
      leaveDetail: [],
      leaveRequested: [],
      fields: [// A virtual column that doesn't exist in items
      'index', // A column that needs custom formatting
      {
        key: 'date_from',
        label: 'Date From'
      }, // A regular column
      'date_till', // A regular column
      'status'],
      isLoad: false
    };
  },
  components: {
    'datatable': vuejs_datatable__WEBPACK_IMPORTED_MODULE_0__["VuejsDatatableFactory"]
  },
  methods: {
    retrieveLeaveHistory: function retrieveLeaveHistory(lId) {
      var _this = this;

      console.log(lId);
      axios.get('/get-leave-request', {
        params: {
          'id': lId
        }
      }).then(function (response) {
        _this.leaveRequested = response.data.leaveRequested;
      })["catch"](function (error) {
        console.log(error);
      });
    },
    retrieveLeaveDetail: function retrieveLeaveDetail(tId) {
      var _this2 = this;

      console.log(tId);
      axios.get('/get-leave-history', {
        params: {
          'type': 'teacher',
          'id': tId
        }
      }).then(function (response) {
        _this2.leaveDetail = response.data.leaveDetail;
      })["catch"](function (error) {
        console.log(error);
      });
    }
  },
  created: function created() {
    var _this3 = this;

    this.isLoad = true;
    axios.get('/get-teacher', {
      params: {}
    }).then(function (response) {
      //console.log(response);
      _this3.teachers = response.data.teachers;
      _this3.isLoad = false;
    })["catch"](function (error) {
      console.log(error);
    });
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true&":
/*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true& ***!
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

  return _vm._m(0);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-xl-8 col-lg-6 col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("h6", {
    staticClass: "box-header p-2",
    staticStyle: {
      "background-color": "#e1e9ed"
    }
  }, [_vm._v("REQUEST AWAITING MY APPROVAL")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "inner-user-div3"
  }, [_c("div", {
    staticClass: "d-flex align-items-center mb-10"
  }, [_c("div", {
    staticClass: "me-15"
  }, [_c("img", {
    staticClass: "me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden",
    attrs: {
      src: "",
      alt: ""
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-primary mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Jaylon Stanton")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  }, [_vm._v("Requested vacation on 28/02/2022 (1 working day)")])]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-outline-success btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-ok"
  }), _vm._v(" Approve")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-outline-danger btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-remove"
  }), _vm._v(" Reject")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-outline-primary btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-edit"
  }), _vm._v(" Open")])])]), _vm._v(" "), _c("div", {
    staticClass: "d-flex align-items-center mb-10"
  }, [_c("div", {
    staticClass: "me-15"
  }, [_c("img", {
    staticClass: "me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden",
    attrs: {
      src: "",
      alt: ""
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-danger mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Carla Schleifer")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  }, [_vm._v("Requested vacation from 18/05/2022 to 22/05/2022 (5 working days)")])]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-outline-success btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-ok"
  }), _vm._v(" Approve")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-outline-danger btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-remove"
  }), _vm._v(" Reject")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-outline-primary btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-edit"
  }), _vm._v(" Open")])])]), _vm._v(" "), _c("div", {
    staticClass: "d-flex align-items-center"
  }, [_c("div", {
    staticClass: "me-15"
  }, [_c("img", {
    staticClass: "me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden",
    attrs: {
      src: "",
      alt: ""
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-warning mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Natalie doe")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  }, [_vm._v("Requested time off from 18/05/2022 to 22/05/2022 (5 working days)")])]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-outline-success btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-ok"
  }), _vm._v(" Approve")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-outline-danger btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-remove"
  }), _vm._v(" Reject")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-outline-primary btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-edit"
  }), _vm._v(" Open")])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-xl-4 col-lg-6 col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "text-dark",
    attrs: {
      id: "revenue9"
    }
  })])])]), _vm._v(" "), _c("div", {
    staticClass: "col-xl-8 col-lg-6 col-md-12"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("h6", {
    staticClass: "box-header p-2",
    staticStyle: {
      "background-color": "#e1e9ed"
    }
  }, [_vm._v("MY TASKS")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "inner-user-div3"
  }, [_c("div", {
    staticClass: "d-flex align-items-center mb-10"
  }, [_c("div", {
    staticClass: "me-15"
  }, [_c("img", {
    staticClass: "me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden",
    attrs: {
      src: "",
      alt: ""
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-primary mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Submit Your Weekly Check-in")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  }, [_vm._v("Due 10 Mar 2022")])]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-outline-primary btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-edit"
  }), _vm._v(" Open")])])]), _vm._v(" "), _c("div", {
    staticClass: "d-flex align-items-center mb-10"
  }, [_c("div", {
    staticClass: "me-15"
  }, [_c("img", {
    staticClass: "me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden",
    attrs: {
      src: "",
      alt: ""
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-danger mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Assigned Plan Items")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  }, [_vm._v("4 items")])]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-outline-primary btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-edit"
  }), _vm._v(" Open")])])]), _vm._v(" "), _c("div", {
    staticClass: "d-flex align-items-center mb-10"
  }, [_c("div", {
    staticClass: "me-15"
  }, [_c("img", {
    staticClass: "me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden",
    attrs: {
      src: "",
      alt: ""
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-warning mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Submit Your Timesheet")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  })]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-outline-primary btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-edit"
  }), _vm._v(" Open")])])]), _vm._v(" "), _c("div", {
    staticClass: "d-flex align-items-center"
  }, [_c("div", {
    staticClass: "me-15"
  }, [_c("img", {
    staticClass: "me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden",
    attrs: {
      src: "",
      alt: ""
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-warning mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Submit Your Goals for Review")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  })]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("button", {
    staticClass: "btn btn-outline-primary btn-xs",
    staticStyle: {
      "font-weight": "bolder"
    }
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-edit"
  }), _vm._v(" Open")])])])])])])]), _vm._v(" "), _c("div", [_c("h3", [_vm._v("My Info")])]), _vm._v(" "), _c("div", {
    staticClass: "col-12 col-xl-6"
  }, [_c("div", {
    staticClass: "box bg-primary-light"
  }, [_c("div", {
    staticClass: "box-body d-flex px-0"
  }, [_c("div", {
    staticClass: "flex-grow-1 p-30 flex-grow-1 bg-img dask-bg bg-none-md",
    staticStyle: {
      "background-position": "right bottom",
      "background-size": "auto 100%",
      "background-image": "url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/custom-1.svg)"
    }
  }, [_c("div", {
    staticClass: "row"
  }, [_c("img", {
    staticClass: "h-150 w-150",
    attrs: {
      src: "/new_UI/images/avatar3.png",
      alt: "png"
    }
  }), _vm._v(" "), _c("div", {
    staticClass: "col-12 col-xl-7"
  }, [_c("h2", [_c("strong", [_vm._v("John Deo")])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-6"
  }, [_c("p", {
    staticClass: "text-dark my-10 fs-16"
  }, [_c("strong", {
    staticClass: "text-warning"
  }, [_vm._v("Previous Position")])])]), _vm._v(" "), _c("div", {
    staticClass: "col-6"
  }, [_c("p", {
    staticClass: "text-dark my-10 fs-16"
  }, [_c("strong", {
    staticClass: "text-warning"
  }, [_vm._v("Education")])])])])])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-12 col-xl-6"
  }, [_c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white"
  }, [_c("ul", {
    staticClass: "nav d-flex flex-xs-column flex-lg-row mt-1 mb-1"
  }, [_c("li", {
    staticClass: "nav-item"
  }, [_c("a", {
    staticClass: "nav-link active",
    attrs: {
      href: "#navpills-1",
      "data-bs-toggle": "tab",
      "aria-expanded": "false"
    }
  }, [_vm._v("Your Shift And Policy")])]), _vm._v(" "), _c("li", {
    staticClass: "nav-item"
  }, [_c("a", {
    staticClass: "nav-link",
    attrs: {
      href: "#navpills-2",
      "data-bs-toggle": "tab",
      "aria-expanded": "false"
    }
  }, [_vm._v("Employees on Leave")])]), _vm._v(" "), _c("li", {
    staticClass: "nav-item"
  }, [_c("a", {
    staticClass: "nav-link",
    attrs: {
      href: "#navpills-3",
      "data-bs-toggle": "tab",
      "aria-expanded": "false"
    }
  }, [_vm._v("Events")])])])]), _vm._v(" "), _c("div", {
    staticClass: "box-body pt-2"
  }, [_c("div", {
    staticClass: "tab-content"
  }, [_c("div", {
    staticClass: "tab-pane",
    attrs: {
      id: "navpills-1"
    }
  }), _vm._v(" "), _c("div", {
    staticClass: "tab-pane",
    attrs: {
      id: "navpills-2"
    }
  }), _vm._v(" "), _c("div", {
    staticClass: "tab-pane",
    attrs: {
      id: "navpills-3"
    }
  }, [_c("div", {
    staticClass: "box-header"
  }, [_c("h4", [_vm._v("EVENTS")])]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-primary mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Tajul Ali")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  }, [_vm._v("Happy Birthday(20-06-2022)")])]), _vm._v(" "), _c("div", {
    staticClass: "d-flex flex-column flex-grow-1 fw-500"
  }, [_c("a", {
    staticClass: "text-dark hover-primary mb-1 fs-16",
    attrs: {
      href: "#"
    }
  }, [_vm._v("Muhammad Ali")]), _vm._v(" "), _c("span", {
    staticClass: "text-fade",
    staticStyle: {
      "font-size": "11px"
    }
  }, [_vm._v("Happy Birthday(14-06-2022)")])])])])])])])]), _vm._v(" "), _c("div")]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************/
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
  }, [_vm._v("\n                Applied On\n            ")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("form", {
    on: {
      submit: _vm.formSubmit
    }
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-3"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("From")]), _vm._v(" "), _c("datepicker", {
    attrs: {
      name: "date_from",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.from,
      callback: function callback($$v) {
        _vm.from = $$v;
      },
      expression: "from"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-3"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    attrs: {
      "for": ""
    }
  }, [_vm._v("Till")]), _vm._v(" "), _c("datepicker", {
    attrs: {
      name: "date_till",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.to,
      callback: function callback($$v) {
        _vm.to = $$v;
      },
      expression: "to"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-2"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.teacher,
      expression: "teacher"
    }],
    attrs: {
      type: "checkbox",
      id: "teacher"
    },
    domProps: {
      checked: Array.isArray(_vm.teacher) ? _vm._i(_vm.teacher, null) > -1 : _vm.teacher
    },
    on: {
      change: function change($event) {
        var $$a = _vm.teacher,
            $$el = $event.target,
            $$c = $$el.checked ? true : false;

        if (Array.isArray($$a)) {
          var $$v = null,
              $$i = _vm._i($$a, $$v);

          if ($$el.checked) {
            $$i < 0 && (_vm.teacher = $$a.concat([$$v]));
          } else {
            $$i > -1 && (_vm.teacher = $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.teacher = $$c;
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    attrs: {
      "for": "teacher"
    }
  }, [_vm._v("Teacher")])])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-2"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.staff,
      expression: "staff"
    }],
    attrs: {
      type: "checkbox",
      id: "staff"
    },
    domProps: {
      checked: Array.isArray(_vm.staff) ? _vm._i(_vm.staff, null) > -1 : _vm.staff
    },
    on: {
      change: function change($event) {
        var $$a = _vm.staff,
            $$el = $event.target,
            $$c = $$el.checked ? true : false;

        if (Array.isArray($$a)) {
          var $$v = null,
              $$i = _vm._i($$a, $$v);

          if ($$el.checked) {
            $$i < 0 && (_vm.staff = $$a.concat([$$v]));
          } else {
            $$i > -1 && (_vm.staff = $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.staff = $$c;
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    attrs: {
      "for": "staff"
    }
  }, [_vm._v("Staff")])])]), _vm._v(" "), _vm._m(0)])])])]), _vm._v(" "), _c("div", {
    staticClass: "box"
  }, [_c("div", {
    staticClass: "box-header"
  }, [_vm._v("Leave Request")]), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(1), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.allLeaveRequest, function (single, index) {
    return _c("tr", [_c("td", [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.Name))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.user_type))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.applied_on))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.date_from))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.date_till))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.days))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.reason))]), _vm._v(" "), _c("td", [_c("select", {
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
    }, [_vm._v("Rejected")])])])]);
  }), 0)])])])])]);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "col-md-2"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("input", {
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit",
      value: "Search"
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
  }, [_vm._v("Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Type")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Applied On")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("From")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Till")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Day(s)")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Reason")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Status")])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04&":
/*!************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04& ***!
  \************************************************************************************************************************************************************************************************************************************************/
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
  }, [_vm._m(0), _vm._v(" "), _c("div", {
    staticClass: "box-body"
  }, [_c("div", {
    staticClass: "row"
  }, _vm._l(_vm.leaves, function (leave, index) {
    return _c("div", {
      staticClass: "col-md-6 col-lg-3"
    }, [_c("div", {
      staticClass: "box",
      staticStyle: {
        "background-color": "lightskyblue"
      }
    }, [_c("div", {
      staticClass: "box-body"
    }, [_c("div", {
      staticClass: "position-absolute",
      staticStyle: {
        "z-index": "999",
        top: "20px",
        right: "20px"
      }
    }, [_c("li", {
      staticClass: "dropdown",
      staticStyle: {
        "list-style-type": "none"
      }
    }, [_vm._m(1, true), _vm._v(" "), _c("div", {
      staticClass: "dropdown-menu dropdown-menu-end"
    }, [_c("a", {
      staticClass: "dropdown-item",
      attrs: {
        "data-toggle": "modal",
        "data-target": "#editLeaveModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveDetail(leave.id);
        }
      }
    }, [_c("i", {
      staticClass: "ti-pencil",
      staticStyle: {
        color: "#bd22bd"
      }
    }), _vm._v("Edit")]), _vm._v(" "), _vm._m(2, true)])])]), _vm._v(" "), _c("h4", {
      staticClass: "text-center"
    }, [_c("b", [_c("i", [_vm._v(_vm._s(leave.leave_name) + "(" + _vm._s(leave.leave_short_name) + ")")])])]), _vm._v(" "), _c("h5", {
      staticClass: "text-center"
    }, [_vm._v("Carry Over: "), leave.leave_carry_over == "1" ? _c("span", [_vm._v("Yes")]) : _c("span", [_vm._v("No")])]), _vm._v(" "), _c("div", {
      staticClass: "row text-center"
    }, [_c("div", {
      staticClass: "col-6"
    }, [_vm._v("\n                                            Teacher: " + _vm._s(leave.leave_teacher) + "\n                                        ")]), _vm._v(" "), _c("div", {
      staticClass: "col-6"
    }, [_vm._v("\n                                            Staff: " + _vm._s(leave.leave_staff) + "\n                                        ")])]), _vm._v(" "), _c("div", {
      attrs: {
        align: "right"
      }
    }, [_c("button", {
      staticClass: "btn btn-warning btn-xs",
      staticStyle: {
        "border-radius": "100%"
      },
      attrs: {
        "data-toggle": "modal",
        "data-target": "#applyLeaveModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveDetail(leave.id);
        }
      }
    }, [_c("i", {
      staticClass: "fa fa-plus",
      attrs: {
        "aria-hidden": "true"
      }
    })])])])])]);
  }), 0), _vm._v(" "), _c("div", {
    staticClass: "table-responsive"
  }, [_c("table", {
    staticClass: "table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions"
  }, [_vm._m(3), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.leaves, function (leave, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(leave.leave_name))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(leave.leave_short_name))]), _vm._v(" "), _c("td", [leave.leave_carry_over == "1" ? _c("span", [_vm._v("Yes")]) : _c("span", [_vm._v("No")])]), _c("td", [_vm._v(_vm._s(leave.leave_teacher))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(leave.leave_staff))]), _vm._v(" "), _c("td", [_c("button", {
      staticClass: "btn btn-primary btn-xs",
      attrs: {
        "data-toggle": "modal",
        "data-target": "#applyLeaveModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveDetail(leave.id);
        }
      }
    }, [_vm._v("Apply")]), _vm._v(" \n                                "), _c("a", {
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
        "data-target": "#editLeaveModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveDetail(leave.id);
        }
      }
    })]), _vm._v(" \n                                "), _vm._m(4, true)])]);
  }), 0)])])])])]), _vm._v(" "), _c("div", {
    ref: "vuemodal",
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "applyLeaveModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "applyLeaveModal",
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
      submit: _vm.assignLeave
    }
  }, [_vm._m(5), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Teacher")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.edit_leave.leave_teacher,
      expression: "edit_leave.leave_teacher"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.edit_leave.leave_teacher
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.edit_leave, "leave_teacher", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Staff")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.edit_leave.leave_staff,
      expression: "edit_leave.leave_staff"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.edit_leave.leave_staff
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.edit_leave, "leave_staff", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("From")]), _vm._v(" "), _c("datepicker", {
    attrs: {
      name: "date_from",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.from,
      callback: function callback($$v) {
        _vm.from = $$v;
      },
      expression: "from"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Till")]), _vm._v(" "), _c("datepicker", {
    attrs: {
      name: "date_till",
      format: "dd-MM-yyyy",
      required: ""
    },
    model: {
      value: _vm.till,
      callback: function callback($$v) {
        _vm.till = $$v;
      },
      expression: "till"
    }
  })], 1)])])]), _vm._v(" "), _vm._m(6)])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "newLeaveModal",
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
      submit: _vm.formSubmit
    }
  }, [_vm._m(7), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Name")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.leave.leave_name,
      expression: "leave.leave_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.leave.leave_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.leave, "leave_name", $event.target.value);
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Short Hand")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.leave.leave_short_name,
      expression: "leave.leave_short_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.leave.leave_short_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.leave, "leave_short_name", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.leave.leave_carry_over,
      expression: "leave.leave_carry_over"
    }],
    staticClass: "form-control",
    attrs: {
      type: "checkbox",
      id: "check1"
    },
    domProps: {
      checked: Array.isArray(_vm.leave.leave_carry_over) ? _vm._i(_vm.leave.leave_carry_over, null) > -1 : _vm.leave.leave_carry_over
    },
    on: {
      change: function change($event) {
        var $$a = _vm.leave.leave_carry_over,
            $$el = $event.target,
            $$c = $$el.checked ? true : false;

        if (Array.isArray($$a)) {
          var $$v = null,
              $$i = _vm._i($$a, $$v);

          if ($$el.checked) {
            $$i < 0 && _vm.$set(_vm.leave, "leave_carry_over", $$a.concat([$$v]));
          } else {
            $$i > -1 && _vm.$set(_vm.leave, "leave_carry_over", $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.$set(_vm.leave, "leave_carry_over", $$c);
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    staticClass: "text-success form-label",
    attrs: {
      "for": "check1"
    }
  }, [_vm._v("Carry Over")])]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Teacher")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.leave.leave_teacher,
      expression: "leave.leave_teacher"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.leave.leave_teacher
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.leave, "leave_teacher", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Staff")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.leave.leave_staff,
      expression: "leave.leave_staff"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.leave.leave_staff
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.leave, "leave_staff", $event.target.value);
      }
    }
  })])])])]), _vm._v(" "), _vm._m(8), _vm._v(" "), _vm.result == "error" ? _c("div", {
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
      "data-bs-dismiss": "alert"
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
      "data-bs-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v(" "), _c("ul", _vm._l(_vm.errors, function (error, index) {
    return _c("li", [_vm._v("\n                                    " + _vm._s(error) + "\n                                ")]);
  }), 0)])]) : _vm.result == "success" ? _c("div", {
    staticStyle: {
      "margin-left": "3%",
      "margin-right": "3%"
    }
  }, [_vm._m(9)]) : _vm._e()])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "editLeaveModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "editLeaveModal",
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
      submit: _vm.updateFormSubmit
    }
  }, [_vm._m(10), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Name")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.edit_leave.leave_name,
      expression: "edit_leave.leave_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.edit_leave.leave_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.edit_leave, "leave_name", $event.target.value);
      }
    }
  })]), _vm._v(" "), _c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Short Hand")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.edit_leave.leave_short_name,
      expression: "edit_leave.leave_short_name"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.edit_leave.leave_short_name
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.edit_leave, "leave_short_name", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.edit_leave.leave_carry_over,
      expression: "edit_leave.leave_carry_over"
    }],
    staticClass: "form-control",
    attrs: {
      id: "check2",
      type: "checkbox"
    },
    domProps: {
      checked: Array.isArray(_vm.edit_leave.leave_carry_over) ? _vm._i(_vm.edit_leave.leave_carry_over, null) > -1 : _vm.edit_leave.leave_carry_over
    },
    on: {
      change: function change($event) {
        var $$a = _vm.edit_leave.leave_carry_over,
            $$el = $event.target,
            $$c = $$el.checked ? true : false;

        if (Array.isArray($$a)) {
          var $$v = null,
              $$i = _vm._i($$a, $$v);

          if ($$el.checked) {
            $$i < 0 && _vm.$set(_vm.edit_leave, "leave_carry_over", $$a.concat([$$v]));
          } else {
            $$i > -1 && _vm.$set(_vm.edit_leave, "leave_carry_over", $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.$set(_vm.edit_leave, "leave_carry_over", $$c);
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    staticClass: "text-success form-label",
    attrs: {
      "for": "check2"
    }
  }, [_vm._v("Carry Over")]), _vm._v(" "), _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Teacher")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.edit_leave.leave_teacher,
      expression: "edit_leave.leave_teacher"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.edit_leave.leave_teacher
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.edit_leave, "leave_teacher", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6"
  }, [_c("div", {
    staticClass: "form-group"
  }, [_c("label", {
    staticClass: "text-success form-label"
  }, [_vm._v("Staff")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.edit_leave.leave_staff,
      expression: "edit_leave.leave_staff"
    }],
    staticClass: "form-control",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.edit_leave.leave_staff
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.edit_leave, "leave_staff", $event.target.value);
      }
    }
  })])])])]), _vm._v(" "), _vm._m(11), _vm._v(" "), _vm.result == "error" ? _c("div", {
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
  }, [_vm._m(12)]) : _vm._e()])])])])]);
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
  }, [_vm._v("Leave Type(s)")]), _vm._v(" "), _c("div", {
    attrs: {
      align: "right"
    }
  }, [_c("div", {
    staticClass: "col-md-6"
  }, [_c("input", {
    staticClass: "btn btn-primary btn-sm",
    attrs: {
      type: "button",
      value: " + New Leave Type",
      "data-bs-toggle": "modal",
      "data-bs-target": "#newLeaveModal"
    }
  })])])])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("a", {
    attrs: {
      "data-bs-toggle": "dropdown",
      href: "#"
    }
  }, [_c("i", {
    staticClass: "ti-more-alt rotate-90 text-white"
  })]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("a", {
    staticClass: "dropdown-item"
  }, [_c("i", {
    staticClass: "glyphicon glyphicon-trash",
    staticStyle: {
      color: "red"
    }
  }), _vm._v("Delete")]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("thead", {
    staticClass: "bg-secondary",
    staticStyle: {
      "text-align": "center"
    }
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
  }, [_vm._v("Short Name")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Carry Over")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Teacher")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Staff")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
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
      color: "red"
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
      id: ""
    }
  }, [_vm._v("Apply Leave")]), _vm._v(" "), _c("button", {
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
  }, [_vm._v("Apply")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary closee",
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
      id: "exampleModalLabel"
    }
  }, [_vm._v("New Leave Type")]), _vm._v(" "), _c("button", {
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
    staticClass: "btn btn-primary",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Save")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-secondary",
    attrs: {
      type: "button",
      "data-bs-dismiss": "modal"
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
      "data-bs-dismiss": "alert"
    }
  }, [_vm._v("×")]), _vm._v("\n                                Leave Saved Successful.\n                        ")]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    }
  }, [_vm._v("Edit Leave Type")]), _vm._v(" "), _c("button", {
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
  }, [_vm._v("×")]), _vm._v("\n                            Leave Saved Successful.\n                        ")]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Staff.vue?vue&type=template&id=5632c84d&scoped=true&":
/*!********************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/Staff.vue?vue&type=template&id=5632c84d&scoped=true& ***!
  \********************************************************************************************************************************************************************************************************************************************************/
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
  }, [_vm._v("Staff's")]), _vm._v(" "), _c("div", {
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
        "data-target": "#leaveHistoryModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveDetail(staff.id);
        }
      }
    })])])]);
  }), 0)])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "leaveHistoryModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content"
  }, [_vm._m(1), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("table", {
    staticClass: "table table-bordered"
  }, [_vm._m(2), _vm._v(" "), _c("tbody", {
    staticClass: "text-center"
  }, _vm._l(_vm.leaveDetail, function (single, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.leave_name) + "(" + _vm._s(single.leave_short_name) + ")")]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.leave_assigned))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.valid_from))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.valid_till))]), _vm._v(" "), _c("td", [_c("div", {
      attrs: {
        role: "tablist"
      }
    }, [_c("b-button", {
      directives: [{
        name: "b-toggle",
        rawName: "v-b-toggle",
        value: "col" + index,
        expression: "'col'+index"
      }],
      staticClass: "m-1 btn-xs",
      attrs: {
        variant: "info"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveHistory(single.id);
        }
      }
    }, [_vm._v("Detail")]), _vm._v(" "), _c("b-collapse", {
      attrs: {
        id: "col" + index,
        accordion: "my-accordion",
        role: "tabpanel"
      }
    }, [_c("b-card", [_c("b-table", {
      attrs: {
        striped: "",
        hover: "",
        fields: _vm.fields,
        items: _vm.leaveRequested
      },
      scopedSlots: _vm._u([{
        key: "cell(index)",
        fn: function fn(data) {
          return [_vm._v("\n                                                    " + _vm._s(data.index + 1) + "\n                                                ")];
        }
      }], null, true)
    })], 1)], 1)], 1)])]);
  }), 0)])]), _vm._v(" "), _c("div", {
    staticClass: "modal-footer"
  })])])])]);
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
  }, [_vm._v("Leave Management")]), _vm._v(" "), _c("button", {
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

  return _c("thead", {
    staticClass: "text-center"
  }, [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Leave Type")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Leave Assigned")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Valid From")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Valid Till")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Teacher.vue?vue&type=template&id=68e41f0f&scoped=true&":
/*!**********************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/Teacher.vue?vue&type=template&id=68e41f0f&scoped=true& ***!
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
        "data-target": "#leaveHistoryModal"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveDetail(teacher.id);
        }
      }
    })])])]);
  }), 0)])])])]), _vm._v(" "), _c("div", {
    staticClass: "modal fade",
    staticStyle: {
      "margin-top": "4%"
    },
    attrs: {
      id: "leaveHistoryModal",
      tabindex: "-1",
      role: "dialog",
      "aria-labelledby": "exampleModalLabel",
      "aria-hidden": "true"
    }
  }, [_c("div", {
    staticClass: "modal-dialog modal-lg",
    attrs: {
      role: "document"
    }
  }, [_c("div", {
    staticClass: "modal-content",
    staticStyle: {
      "border-radius": "1%"
    }
  }, [_vm._m(1), _vm._v(" "), _c("div", {
    staticClass: "modal-body"
  }, [_c("table", {
    staticClass: "table table-bordered"
  }, [_vm._m(2), _vm._v(" "), _c("tbody", _vm._l(_vm.leaveDetail, function (single, index) {
    return _c("tr", [_c("th", {
      attrs: {
        scope: "row"
      }
    }, [_vm._v(_vm._s(++index))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.leave_name) + "(" + _vm._s(single.leave_short_name) + ")")]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.leave_assigned))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.valid_from))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(single.valid_till))]), _vm._v(" "), _c("td", [_c("div", {
      attrs: {
        role: "tablist"
      }
    }, [_c("b-button", {
      directives: [{
        name: "b-toggle",
        rawName: "v-b-toggle",
        value: "col" + index,
        expression: "'col'+index"
      }],
      staticClass: "m-1 btn-xs",
      attrs: {
        variant: "info"
      },
      on: {
        click: function click($event) {
          return _vm.retrieveLeaveHistory(single.id);
        }
      }
    }, [_vm._v("Detail")]), _vm._v(" "), _c("b-collapse", {
      attrs: {
        id: "col" + index,
        accordion: "my-accordion",
        role: "tabpanel"
      }
    }, [_c("b-card", [_c("b-table", {
      attrs: {
        striped: "",
        hover: "",
        fields: _vm.fields,
        items: _vm.leaveRequested
      },
      scopedSlots: _vm._u([{
        key: "cell(index)",
        fn: function fn(data) {
          return [_vm._v("\n                                                    " + _vm._s(data.index + 1) + "\n                                                ")];
        }
      }], null, true)
    })], 1)], 1)], 1)])]);
  }), 0)])]), _vm._v(" "), _c("div", {
    staticClass: "modal-footer"
  })])])])]);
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
    staticClass: "modal-header bg-primary-light"
  }, [_c("h5", {
    staticClass: "modal-title col-12 text-center",
    staticStyle: {
      color: "black"
    },
    attrs: {
      id: "exampleModalLabel"
    }
  }, [_vm._v("Leave Management")]), _vm._v(" "), _c("button", {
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

  return _c("thead", [_c("tr", [_c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("#")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Leave Type")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Leave Assigned")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Valid From")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Valid Till")]), _vm._v(" "), _c("th", {
    attrs: {
      scope: "col"
    }
  }, [_vm._v("Action")])])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./resources/js/components/Leave/LeaveHome.vue":
/*!*****************************************************!*\
  !*** ./resources/js/components/Leave/LeaveHome.vue ***!
  \*****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _LeaveHome_vue_vue_type_template_id_8fb907ba_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true& */ "./resources/js/components/Leave/LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true&");
/* harmony import */ var _LeaveHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./LeaveHome.vue?vue&type=script&lang=js& */ "./resources/js/components/Leave/LeaveHome.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _LeaveHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _LeaveHome_vue_vue_type_template_id_8fb907ba_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _LeaveHome_vue_vue_type_template_id_8fb907ba_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "8fb907ba",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Leave/LeaveHome.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Leave/LeaveHome.vue?vue&type=script&lang=js&":
/*!******************************************************************************!*\
  !*** ./resources/js/components/Leave/LeaveHome.vue?vue&type=script&lang=js& ***!
  \******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveHome.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveHome.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveHome_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Leave/LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true&":
/*!************************************************************************************************!*\
  !*** ./resources/js/components/Leave/LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true& ***!
  \************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveHome_vue_vue_type_template_id_8fb907ba_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveHome.vue?vue&type=template&id=8fb907ba&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveHome_vue_vue_type_template_id_8fb907ba_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveHome_vue_vue_type_template_id_8fb907ba_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Leave/LeaveRequest.vue":
/*!********************************************************!*\
  !*** ./resources/js/components/Leave/LeaveRequest.vue ***!
  \********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true& */ "./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true&");
/* harmony import */ var _LeaveRequest_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./LeaveRequest.vue?vue&type=script&lang=js& */ "./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _LeaveRequest_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "525a2c0a",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Leave/LeaveRequest.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js&":
/*!*********************************************************************************!*\
  !*** ./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveRequest.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true&":
/*!***************************************************************************************************!*\
  !*** ./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true& ***!
  \***************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Leave/LeaveType.vue":
/*!*****************************************************!*\
  !*** ./resources/js/components/Leave/LeaveType.vue ***!
  \*****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./LeaveType.vue?vue&type=template&id=a6631e04& */ "./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04&");
/* harmony import */ var _LeaveType_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./LeaveType.vue?vue&type=script&lang=js& */ "./resources/js/components/Leave/LeaveType.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _LeaveType_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__["render"],
  _LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Leave/LeaveType.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Leave/LeaveType.vue?vue&type=script&lang=js&":
/*!******************************************************************************!*\
  !*** ./resources/js/components/Leave/LeaveType.vue?vue&type=script&lang=js& ***!
  \******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveType.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveType.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04&":
/*!************************************************************************************!*\
  !*** ./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04& ***!
  \************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveType.vue?vue&type=template&id=a6631e04& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Leave/Staff.vue":
/*!*************************************************!*\
  !*** ./resources/js/components/Leave/Staff.vue ***!
  \*************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Staff_vue_vue_type_template_id_5632c84d_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Staff.vue?vue&type=template&id=5632c84d&scoped=true& */ "./resources/js/components/Leave/Staff.vue?vue&type=template&id=5632c84d&scoped=true&");
/* harmony import */ var _Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Staff.vue?vue&type=script&lang=js& */ "./resources/js/components/Leave/Staff.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Staff_vue_vue_type_template_id_5632c84d_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Staff_vue_vue_type_template_id_5632c84d_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "5632c84d",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Leave/Staff.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Leave/Staff.vue?vue&type=script&lang=js&":
/*!**************************************************************************!*\
  !*** ./resources/js/components/Leave/Staff.vue?vue&type=script&lang=js& ***!
  \**************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Staff.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Staff.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Leave/Staff.vue?vue&type=template&id=5632c84d&scoped=true&":
/*!********************************************************************************************!*\
  !*** ./resources/js/components/Leave/Staff.vue?vue&type=template&id=5632c84d&scoped=true& ***!
  \********************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_template_id_5632c84d_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./Staff.vue?vue&type=template&id=5632c84d&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Staff.vue?vue&type=template&id=5632c84d&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_template_id_5632c84d_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Staff_vue_vue_type_template_id_5632c84d_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Leave/Teacher.vue":
/*!***************************************************!*\
  !*** ./resources/js/components/Leave/Teacher.vue ***!
  \***************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Teacher_vue_vue_type_template_id_68e41f0f_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Teacher.vue?vue&type=template&id=68e41f0f&scoped=true& */ "./resources/js/components/Leave/Teacher.vue?vue&type=template&id=68e41f0f&scoped=true&");
/* harmony import */ var _Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Teacher.vue?vue&type=script&lang=js& */ "./resources/js/components/Leave/Teacher.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Teacher_vue_vue_type_template_id_68e41f0f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Teacher_vue_vue_type_template_id_68e41f0f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "68e41f0f",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Leave/Teacher.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Leave/Teacher.vue?vue&type=script&lang=js&":
/*!****************************************************************************!*\
  !*** ./resources/js/components/Leave/Teacher.vue?vue&type=script&lang=js& ***!
  \****************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Teacher.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Teacher.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Leave/Teacher.vue?vue&type=template&id=68e41f0f&scoped=true&":
/*!**********************************************************************************************!*\
  !*** ./resources/js/components/Leave/Teacher.vue?vue&type=template&id=68e41f0f&scoped=true& ***!
  \**********************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_template_id_68e41f0f_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./Teacher.vue?vue&type=template&id=68e41f0f&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/Teacher.vue?vue&type=template&id=68e41f0f&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_template_id_68e41f0f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Teacher_vue_vue_type_template_id_68e41f0f_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);