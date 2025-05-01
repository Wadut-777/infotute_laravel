(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[2],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveRequest.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuejs_datepicker__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuejs-datepicker */ "./node_modules/vuejs-datepicker/dist/vuejs-datepicker.esm.js");
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//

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

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true&":
/*!*********************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true& ***!
  \*********************************************************************************************************************************************************************************************************************************/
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
          _c("div", { staticClass: "card-header" }, [
            _vm._v("\n                Applied On\n            ")
          ]),
          _vm._v(" "),
          _c("div", { staticClass: "card-body" }, [
            _c("form", { on: { submit: _vm.formSubmit } }, [
              _c("div", { staticClass: "row" }, [
                _c("div", { staticClass: "col-md-3" }, [
                  _c(
                    "div",
                    { staticClass: "form-group" },
                    [
                      _c("label", { attrs: { for: "" } }, [_vm._v("From")]),
                      _vm._v(" "),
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
                _c("div", { staticClass: "col-md-3" }, [
                  _c(
                    "div",
                    { staticClass: "form-group" },
                    [
                      _c("label", { attrs: { for: "" } }, [_vm._v("Till")]),
                      _vm._v(" "),
                      _c("datepicker", {
                        attrs: {
                          name: "date_till",
                          format: "dd-MM-yyyy",
                          required: ""
                        },
                        model: {
                          value: _vm.to,
                          callback: function($$v) {
                            _vm.to = $$v
                          },
                          expression: "to"
                        }
                      })
                    ],
                    1
                  )
                ]),
                _vm._v(" "),
                _c("div", { staticClass: "col-md-2" }, [
                  _c("div", { staticClass: "form-group" }, [
                    _c("input", {
                      directives: [
                        {
                          name: "model",
                          rawName: "v-model",
                          value: _vm.teacher,
                          expression: "teacher"
                        }
                      ],
                      attrs: { type: "checkbox", id: "teacher" },
                      domProps: {
                        checked: Array.isArray(_vm.teacher)
                          ? _vm._i(_vm.teacher, null) > -1
                          : _vm.teacher
                      },
                      on: {
                        change: function($event) {
                          var $$a = _vm.teacher,
                            $$el = $event.target,
                            $$c = $$el.checked ? true : false
                          if (Array.isArray($$a)) {
                            var $$v = null,
                              $$i = _vm._i($$a, $$v)
                            if ($$el.checked) {
                              $$i < 0 && (_vm.teacher = $$a.concat([$$v]))
                            } else {
                              $$i > -1 &&
                                (_vm.teacher = $$a
                                  .slice(0, $$i)
                                  .concat($$a.slice($$i + 1)))
                            }
                          } else {
                            _vm.teacher = $$c
                          }
                        }
                      }
                    }),
                    _vm._v(" "),
                    _c("label", { attrs: { for: "teacher" } }, [
                      _vm._v("Teacher")
                    ])
                  ])
                ]),
                _vm._v(" "),
                _c("div", { staticClass: "col-md-2" }, [
                  _c("div", { staticClass: "form-group" }, [
                    _c("input", {
                      directives: [
                        {
                          name: "model",
                          rawName: "v-model",
                          value: _vm.staff,
                          expression: "staff"
                        }
                      ],
                      attrs: { type: "checkbox", id: "staff" },
                      domProps: {
                        checked: Array.isArray(_vm.staff)
                          ? _vm._i(_vm.staff, null) > -1
                          : _vm.staff
                      },
                      on: {
                        change: function($event) {
                          var $$a = _vm.staff,
                            $$el = $event.target,
                            $$c = $$el.checked ? true : false
                          if (Array.isArray($$a)) {
                            var $$v = null,
                              $$i = _vm._i($$a, $$v)
                            if ($$el.checked) {
                              $$i < 0 && (_vm.staff = $$a.concat([$$v]))
                            } else {
                              $$i > -1 &&
                                (_vm.staff = $$a
                                  .slice(0, $$i)
                                  .concat($$a.slice($$i + 1)))
                            }
                          } else {
                            _vm.staff = $$c
                          }
                        }
                      }
                    }),
                    _vm._v(" "),
                    _c("label", { attrs: { for: "staff" } }, [_vm._v("Staff")])
                  ])
                ]),
                _vm._v(" "),
                _vm._m(0)
              ])
            ])
          ])
        ]),
        _vm._v(" "),
        _c("div", { staticClass: "card" }, [
          _c("div", { staticClass: "card-header" }, [_vm._v("Leave Request")]),
          _vm._v(" "),
          _c("div", { staticClass: "card-body" }, [
            _c("table", { staticClass: "table" }, [
              _vm._m(1),
              _vm._v(" "),
              _c(
                "tbody",
                _vm._l(_vm.allLeaveRequest, function(single, index) {
                  return _c("tr", [
                    _c("td", [_vm._v(_vm._s(++index))]),
                    _vm._v(" "),
                    _c("td", [_vm._v(_vm._s(single.Name))]),
                    _vm._v(" "),
                    _c("td", [_vm._v(_vm._s(single.user_type))]),
                    _vm._v(" "),
                    _c("td", [_vm._v(_vm._s(single.applied_on))]),
                    _vm._v(" "),
                    _c("td", [_vm._v(_vm._s(single.date_from))]),
                    _vm._v(" "),
                    _c("td", [_vm._v(_vm._s(single.date_till))]),
                    _vm._v(" "),
                    _c("td", [_vm._v(_vm._s(single.days))]),
                    _vm._v(" "),
                    _c("td", [_vm._v(_vm._s(single.reason))]),
                    _vm._v(" "),
                    _c("td", [
                      _c(
                        "select",
                        {
                          attrs: { name: "", id: "" },
                          on: {
                            change: function($event) {
                              return _vm.updateStatus($event, single.id)
                            }
                          }
                        },
                        [
                          _c(
                            "option",
                            {
                              attrs: { value: "pending" },
                              domProps: { selected: single.status == "pending" }
                            },
                            [_vm._v("Pending")]
                          ),
                          _vm._v(" "),
                          _c(
                            "option",
                            {
                              attrs: { value: "approved" },
                              domProps: {
                                selected: single.status == "approved"
                              }
                            },
                            [_vm._v("Approved")]
                          ),
                          _vm._v(" "),
                          _c(
                            "option",
                            {
                              attrs: { value: "rejected" },
                              domProps: {
                                selected: single.status == "rejected"
                              }
                            },
                            [_vm._v("Rejected")]
                          )
                        ]
                      )
                    ])
                  ])
                }),
                0
              )
            ])
          ])
        ])
      ]),
      _vm._v(" "),
      _vm._t("loader", null, { isLoading: _vm.isLoad })
    ],
    2
  )
}
var staticRenderFns = [
  function() {
    var _vm = this
    var _h = _vm.$createElement
    var _c = _vm._self._c || _h
    return _c("div", { staticClass: "col-md-2" }, [
      _c("div", { staticClass: "form-group" }, [
        _c("input", {
          staticClass: "btn btn-primary",
          attrs: { type: "submit", value: "Search" }
        })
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
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Type")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Applied On")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("From")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Till")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Day(s)")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Reason")]),
        _vm._v(" "),
        _c("th", { attrs: { scope: "col" } }, [_vm._v("Status")])
      ])
    ])
  }
]
render._withStripped = true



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
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../node_modules/vue-loader/lib??vue-loader-options!./LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Leave/LeaveRequest.vue?vue&type=template&id=525a2c0a&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_LeaveRequest_vue_vue_type_template_id_525a2c0a_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);