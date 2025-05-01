(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[3],{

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
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); if (enumerableOnly) symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; }); keys.push.apply(keys, symbols); } return keys; }

function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = arguments[i] != null ? arguments[i] : {}; if (i % 2) { ownKeys(Object(source), true).forEach(function (key) { _defineProperty(target, key, source[key]); }); } else if (Object.getOwnPropertyDescriptors) { Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)); } else { ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } } return target; }

function _defineProperty(obj, key, value) { if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }

//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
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

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04&":
/*!******************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04& ***!
  \******************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function() {
  var _vm = this
  var _h = _vm.$createElement
  var _c = _vm._self._c || _h
  return _c(
    "div",
    { staticClass: "row justify-content-center" },
    [
      _c("div", { staticClass: "col-md-12" }, [
        _c("div", { staticClass: "card" }, [
          _vm._m(0),
          _vm._v(" "),
          _c("div", { staticClass: "card-body" }, [
            _c("div", { staticClass: "table-responsive" }, [
              _c("table", { staticClass: "table" }, [
                _vm._m(1),
                _vm._v(" "),
                _c(
                  "tbody",
                  _vm._l(_vm.leaves, function(leave, index) {
                    return _c("tr", [
                      _c("th", { attrs: { scope: "row" } }, [
                        _vm._v(_vm._s(++index))
                      ]),
                      _vm._v(" "),
                      _c("td", [_vm._v(_vm._s(leave.leave_name))]),
                      _vm._v(" "),
                      _c("td", [_vm._v(_vm._s(leave.leave_short_name))]),
                      _vm._v(" "),
                      _c("td", [
                        leave.leave_carry_over == "1"
                          ? _c("span", [_vm._v("Yes")])
                          : _c("span", [_vm._v("No")])
                      ]),
                      _c("td", [_vm._v(_vm._s(leave.leave_teacher))]),
                      _vm._v(" "),
                      _c("td", [_vm._v(_vm._s(leave.leave_staff))]),
                      _vm._v(" "),
                      _c("td", [
                        _c(
                          "button",
                          {
                            staticClass: "btn btn-primary",
                            attrs: {
                              "data-toggle": "modal",
                              "data-target": "#applyLeaveModal"
                            },
                            on: {
                              click: function($event) {
                                return _vm.retrieveLeaveDetail(leave.id)
                              }
                            }
                          },
                          [_vm._v("Apply")]
                        ),
                        _vm._v(" "),
                        _c("i", {
                          staticClass: "fa fa-edit",
                          staticStyle: { color: "blue" },
                          attrs: {
                            "data-toggle": "modal",
                            "data-target": "#editLeaveModal"
                          },
                          on: {
                            click: function($event) {
                              return _vm.retrieveLeaveDetail(leave.id)
                            }
                          }
                        }),
                        _vm._v(" "),
                        _c("i", {
                          staticClass: "fa fa-trash",
                          staticStyle: { color: "red" }
                        })
                      ])
                    ])
                  }),
                  0
                )
              ])
            ])
          ])
        ])
      ]),
      _vm._v(" "),
      _vm._t("loader", null, { isLoading: _vm.isLoads }),
      _vm._v(" "),
      _c(
        "div",
        {
          ref: "vuemodal",
          staticClass: "modal fade",
          staticStyle: { "margin-top": "4%" },
          attrs: {
            id: "applyLeaveModal",
            tabindex: "-1",
            role: "dialog",
            "aria-labelledby": "applyLeaveModal",
            "aria-hidden": "true"
          }
        },
        [
          _c(
            "div",
            { staticClass: "modal-dialog", attrs: { role: "document" } },
            [
              _c("div", { staticClass: "modal-content" }, [
                _c("form", { on: { submit: _vm.assignLeave } }, [
                  _vm._m(2),
                  _vm._v(" "),
                  _c("div", { staticClass: "modal-body" }, [
                    _c("div", { staticClass: "row" }, [
                      _vm._m(3),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-3" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.edit_leave.leave_teacher,
                              expression: "edit_leave.leave_teacher"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.edit_leave.leave_teacher },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.edit_leave,
                                "leave_teacher",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ]),
                      _vm._v(" "),
                      _vm._m(4),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-3" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.edit_leave.leave_staff,
                              expression: "edit_leave.leave_staff"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.edit_leave.leave_staff },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.edit_leave,
                                "leave_staff",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(5),
                      _vm._v(" "),
                      _c(
                        "div",
                        { staticClass: "col-md-3" },
                        [
                          _c("datepicker", {
                            attrs: {
                              name: "date_from",
                              format: "dd-MM-yyyy",
                              required: ""
                            },
                            model: {
                              value: _vm.from,
                              callback: function($$v) {
                                _vm.from = $$v
                              },
                              expression: "from"
                            }
                          })
                        ],
                        1
                      )
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(6),
                      _vm._v(" "),
                      _c(
                        "div",
                        { staticClass: "col-md-3" },
                        [
                          _c("datepicker", {
                            attrs: {
                              name: "date_till",
                              format: "dd-MM-yyyy",
                              required: ""
                            },
                            model: {
                              value: _vm.till,
                              callback: function($$v) {
                                _vm.till = $$v
                              },
                              expression: "till"
                            }
                          })
                        ],
                        1
                      )
                    ])
                  ]),
                  _vm._v(" "),
                  _vm._m(7)
                ])
              ])
            ]
          )
        ]
      ),
      _vm._v(" "),
      _c(
        "div",
        {
          staticClass: "modal fade",
          staticStyle: { "margin-top": "4%" },
          attrs: {
            id: "newLeaveModal",
            tabindex: "-1",
            role: "dialog",
            "aria-labelledby": "exampleModalLabel",
            "aria-hidden": "true"
          }
        },
        [
          _c(
            "div",
            { staticClass: "modal-dialog", attrs: { role: "document" } },
            [
              _c("div", { staticClass: "modal-content" }, [
                _c("form", { on: { submit: _vm.formSubmit } }, [
                  _vm._m(8),
                  _vm._v(" "),
                  _c("div", { staticClass: "modal-body" }, [
                    _c("div", { staticClass: "row" }, [
                      _vm._m(9),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.leave.leave_name,
                              expression: "leave.leave_name"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.leave.leave_name },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.leave,
                                "leave_name",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(10),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.leave.leave_short_name,
                              expression: "leave.leave_short_name"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.leave.leave_short_name },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.leave,
                                "leave_short_name",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(11),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.leave.leave_carry_over,
                              expression: "leave.leave_carry_over"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "checkbox" },
                          domProps: {
                            checked: Array.isArray(_vm.leave.leave_carry_over)
                              ? _vm._i(_vm.leave.leave_carry_over, null) > -1
                              : _vm.leave.leave_carry_over
                          },
                          on: {
                            change: function($event) {
                              var $$a = _vm.leave.leave_carry_over,
                                $$el = $event.target,
                                $$c = $$el.checked ? true : false
                              if (Array.isArray($$a)) {
                                var $$v = null,
                                  $$i = _vm._i($$a, $$v)
                                if ($$el.checked) {
                                  $$i < 0 &&
                                    _vm.$set(
                                      _vm.leave,
                                      "leave_carry_over",
                                      $$a.concat([$$v])
                                    )
                                } else {
                                  $$i > -1 &&
                                    _vm.$set(
                                      _vm.leave,
                                      "leave_carry_over",
                                      $$a
                                        .slice(0, $$i)
                                        .concat($$a.slice($$i + 1))
                                    )
                                }
                              } else {
                                _vm.$set(_vm.leave, "leave_carry_over", $$c)
                              }
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(12),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.leave.leave_teacher,
                              expression: "leave.leave_teacher"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.leave.leave_teacher },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.leave,
                                "leave_teacher",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(13),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.leave.leave_staff,
                              expression: "leave.leave_staff"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.leave.leave_staff },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.leave,
                                "leave_staff",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ])
                  ]),
                  _vm._v(" "),
                  _vm._m(14),
                  _vm._v(" "),
                  _vm.result == "error"
                    ? _c(
                        "div",
                        {
                          staticStyle: {
                            "margin-left": "3%",
                            "margin-right": "3%"
                          }
                        },
                        [
                          _c(
                            "div",
                            {
                              staticClass:
                                "alert alert-danger alert-dismissible"
                            },
                            [
                              _c(
                                "button",
                                {
                                  staticClass: "close",
                                  attrs: {
                                    type: "button",
                                    "data-dismiss": "alert"
                                  }
                                },
                                [_vm._v("×")]
                              ),
                              _vm._v(
                                "\n                            " +
                                  _vm._s(_vm.error) +
                                  "\n                        "
                              )
                            ]
                          )
                        ]
                      )
                    : _vm.result == "errors"
                    ? _c(
                        "div",
                        {
                          staticStyle: {
                            "margin-left": "3%",
                            "margin-right": "3%"
                          }
                        },
                        [
                          _c(
                            "div",
                            {
                              staticClass:
                                "alert alert-danger alert-dismissible "
                            },
                            [
                              _c(
                                "button",
                                {
                                  staticClass: "close",
                                  attrs: {
                                    type: "button",
                                    "data-dismiss": "alert"
                                  }
                                },
                                [_vm._v("×")]
                              ),
                              _vm._v(" "),
                              _c(
                                "ul",
                                _vm._l(_vm.errors, function(error, index) {
                                  return _c("li", [
                                    _vm._v(
                                      "\n                                    " +
                                        _vm._s(error) +
                                        "\n                                "
                                    )
                                  ])
                                }),
                                0
                              )
                            ]
                          )
                        ]
                      )
                    : _vm.result == "success"
                    ? _c(
                        "div",
                        {
                          staticStyle: {
                            "margin-left": "3%",
                            "margin-right": "3%"
                          }
                        },
                        [_vm._m(15)]
                      )
                    : _vm._e()
                ])
              ])
            ]
          )
        ]
      ),
      _vm._v(" "),
      _c(
        "div",
        {
          staticClass: "modal fade",
          staticStyle: { "margin-top": "4%" },
          attrs: {
            id: "editLeaveModal",
            tabindex: "-1",
            role: "dialog",
            "aria-labelledby": "editLeaveModal",
            "aria-hidden": "true"
          }
        },
        [
          _c(
            "div",
            { staticClass: "modal-dialog", attrs: { role: "document" } },
            [
              _c("div", { staticClass: "modal-content" }, [
                _c("form", { on: { submit: _vm.updateFormSubmit } }, [
                  _vm._m(16),
                  _vm._v(" "),
                  _c("div", { staticClass: "modal-body" }, [
                    _c("div", { staticClass: "row" }, [
                      _vm._m(17),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.edit_leave.leave_name,
                              expression: "edit_leave.leave_name"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.edit_leave.leave_name },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.edit_leave,
                                "leave_name",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(18),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.edit_leave.leave_short_name,
                              expression: "edit_leave.leave_short_name"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.edit_leave.leave_short_name },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.edit_leave,
                                "leave_short_name",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(19),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.edit_leave.leave_carry_over,
                              expression: "edit_leave.leave_carry_over"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "checkbox" },
                          domProps: {
                            checked: Array.isArray(
                              _vm.edit_leave.leave_carry_over
                            )
                              ? _vm._i(_vm.edit_leave.leave_carry_over, null) >
                                -1
                              : _vm.edit_leave.leave_carry_over
                          },
                          on: {
                            change: function($event) {
                              var $$a = _vm.edit_leave.leave_carry_over,
                                $$el = $event.target,
                                $$c = $$el.checked ? true : false
                              if (Array.isArray($$a)) {
                                var $$v = null,
                                  $$i = _vm._i($$a, $$v)
                                if ($$el.checked) {
                                  $$i < 0 &&
                                    _vm.$set(
                                      _vm.edit_leave,
                                      "leave_carry_over",
                                      $$a.concat([$$v])
                                    )
                                } else {
                                  $$i > -1 &&
                                    _vm.$set(
                                      _vm.edit_leave,
                                      "leave_carry_over",
                                      $$a
                                        .slice(0, $$i)
                                        .concat($$a.slice($$i + 1))
                                    )
                                }
                              } else {
                                _vm.$set(
                                  _vm.edit_leave,
                                  "leave_carry_over",
                                  $$c
                                )
                              }
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(20),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.edit_leave.leave_teacher,
                              expression: "edit_leave.leave_teacher"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.edit_leave.leave_teacher },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.edit_leave,
                                "leave_teacher",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ]),
                    _vm._v(" "),
                    _c("div", { staticClass: "row" }, [
                      _vm._m(21),
                      _vm._v(" "),
                      _c("div", { staticClass: "col-md-6" }, [
                        _c("input", {
                          directives: [
                            {
                              name: "model",
                              rawName: "v-model",
                              value: _vm.edit_leave.leave_staff,
                              expression: "edit_leave.leave_staff"
                            }
                          ],
                          staticClass: "form-control",
                          attrs: { type: "text" },
                          domProps: { value: _vm.edit_leave.leave_staff },
                          on: {
                            input: function($event) {
                              if ($event.target.composing) {
                                return
                              }
                              _vm.$set(
                                _vm.edit_leave,
                                "leave_staff",
                                $event.target.value
                              )
                            }
                          }
                        })
                      ])
                    ])
                  ]),
                  _vm._v(" "),
                  _vm._m(22),
                  _vm._v(" "),
                  _vm.result == "error"
                    ? _c(
                        "div",
                        {
                          staticStyle: {
                            "margin-left": "3%",
                            "margin-right": "3%"
                          }
                        },
                        [
                          _c(
                            "div",
                            {
                              staticClass:
                                "alert alert-danger alert-dismissible"
                            },
                            [
                              _c(
                                "button",
                                {
                                  staticClass: "close",
                                  attrs: {
                                    type: "button",
                                    "data-dismiss": "alert"
                                  }
                                },
                                [_vm._v("×")]
                              ),
                              _vm._v(
                                "\n                            " +
                                  _vm._s(_vm.error) +
                                  "\n                        "
                              )
                            ]
                          )
                        ]
                      )
                    : _vm.result == "errors"
                    ? _c(
                        "div",
                        {
                          staticStyle: {
                            "margin-left": "3%",
                            "margin-right": "3%"
                          }
                        },
                        [
                          _c(
                            "div",
                            {
                              staticClass:
                                "alert alert-danger alert-dismissible "
                            },
                            [
                              _c(
                                "button",
                                {
                                  staticClass: "close",
                                  attrs: {
                                    type: "button",
                                    "data-dismiss": "alert"
                                  }
                                },
                                [_vm._v("×")]
                              ),
                              _vm._v(" "),
                              _c(
                                "ul",
                                _vm._l(_vm.errors, function(error, index) {
                                  return _c("li", [
                                    _vm._v(
                                      "\n                                    " +
                                        _vm._s(error) +
                                        "\n                                "
                                    )
                                  ])
                                }),
                                0
                              )
                            ]
                          )
                        ]
                      )
                    : _vm.result == "success"
                    ? _c(
                        "div",
                        {
                          staticStyle: {
                            "margin-left": "3%",
                            "margin-right": "3%"
                          }
                        },
                        [_vm._m(23)]
                      )
                    : _vm._e()
                ])
              ])
            ]
          )
        ]
      )
    ],
    2
  )
}
var staticRenderFns = [
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "card-header" }, [
      _c("div", { staticClass: "row" }, [
        _c("div", { staticClass: "col-md-6" }, [_vm._v("Leave Type(s)")]),
        _vm._v(" "),
        _c("div", { staticClass: "col-md-6", attrs: { align: "right" } }, [
          _c("input", {
            staticClass: "btn btn-primary",
            attrs: {
              type: "button",
              value: " + New Leave Type",
              "data-toggle": "modal",
              "data-target": "#newLeaveModal"
            }
          })
        ])
      ])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("thead", [
      _c("tr", [
        _c("th", { attrs: { scope: "col" } }, [_vm._v("#")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Name")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Short Name")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Carry Over")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Teacher")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Staff")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Action")])
      ])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "modal-header" }, [
      _c("h5", { staticClass: "modal-title", attrs: { id: "" } }, [
        _vm._v("Apply Leave")
      ]),
      _vm._v(" "),
      _c(
        "button",
        {
          staticClass: "close",
          attrs: {
            type: "button",
            "data-dismiss": "modal",
            "aria-label": "Close"
          }
        },
        [_c("span", { attrs: { "aria-hidden": "true" } }, [_vm._v("×")])]
      )
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Teacher")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Staff")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("From")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Till")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "modal-footer" }, [
      _c(
        "button",
        { staticClass: "btn btn-primary", attrs: { type: "submit" } },
        [_vm._v("Apply")]
      ),
      _vm._v(" "),
      _c(
        "button",
        {
          staticClass: "btn btn-secondary closee",
          attrs: { type: "button", "data-dismiss": "modal" }
        },
        [_vm._v("Close")]
      )
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "modal-header" }, [
      _c(
        "h5",
        { staticClass: "modal-title", attrs: { id: "exampleModalLabel" } },
        [_vm._v("New Leave Type")]
      ),
      _vm._v(" "),
      _c(
        "button",
        {
          staticClass: "close",
          attrs: {
            type: "button",
            "data-dismiss": "modal",
            "aria-label": "Close"
          }
        },
        [_c("span", { attrs: { "aria-hidden": "true" } }, [_vm._v("×")])]
      )
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Name")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Short Hand")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Carry Over")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Teacher")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Staff")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "modal-footer" }, [
      _c(
        "button",
        { staticClass: "btn btn-primary", attrs: { type: "submit" } },
        [_vm._v("Save")]
      ),
      _vm._v(" "),
      _c(
        "button",
        {
          staticClass: "btn btn-secondary",
          attrs: { type: "button", "data-dismiss": "modal" }
        },
        [_vm._v("Close")]
      )
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "alert alert-success alert-dismissible" }, [
      _c(
        "button",
        {
          staticClass: "close",
          attrs: { type: "button", "data-dismiss": "alert" }
        },
        [_vm._v("×")]
      ),
      _vm._v(
        "\n                                Leave Saved Successful.\n                        "
      )
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "modal-header" }, [
      _c("h5", { staticClass: "modal-title" }, [_vm._v("Edit Leave Type")]),
      _vm._v(" "),
      _c(
        "button",
        {
          staticClass: "close",
          attrs: {
            type: "button",
            "data-dismiss": "modal",
            "aria-label": "Close"
          }
        },
        [_c("span", { attrs: { "aria-hidden": "true" } }, [_vm._v("×")])]
      )
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Name")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Short Hand")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Carry Over")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Teacher")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-3" }, [
      _c("span", [_vm._v("Staff")])
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "modal-footer" }, [
      _c(
        "button",
        { staticClass: "btn btn-primary", attrs: { type: "submit" } },
        [_vm._v("Update")]
      ),
      _vm._v(" "),
      _c(
        "button",
        {
          staticClass: "btn btn-secondary",
          attrs: { type: "button", "data-dismiss": "modal" }
        },
        [_vm._v("Close")]
      )
    ])
  },
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "alert alert-success alert-dismissible" }, [
      _c(
        "button",
        {
          staticClass: "close",
          attrs: { type: "button", "data-dismiss": "alert" }
        },
        [_vm._v("×")]
      ),
      _vm._v(
        "\n                            Leave Saved Successful.\n                        "
      )
    ])
  }
]
render._withStripped = true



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
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveType.vue?vue&type=template&id=a6631e04& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveType.vue?vue&type=template&id=a6631e04&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveType_vue_vue_type_template_id_a6631e04___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);