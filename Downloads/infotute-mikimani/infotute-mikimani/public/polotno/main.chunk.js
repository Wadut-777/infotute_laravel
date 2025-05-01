

(this["webpackJsonppolotno-studio"] = this["webpackJsonppolotno-studio"] || []).push([["main"], {

/***/ "./node_modules/css-loader/dist/cjs.js?!./node_modules/postcss-loader/src/index.js?!./src/index.css":
/*!**************************************************************************************************************************!*\
  !*** ./node_modules/css-loader/dist/cjs.js??ref--5-oneOf-4-1!./node_modules/postcss-loader/src??postcss!./src/index.css ***!
  \**************************************************************************************************************************/
/*! exports provided: default */
/***/ (function (module, __webpack_exports__, __webpack_require__) {

      "use strict";
      __webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../node_modules/css-loader/dist/runtime/api.js */ "./node_modules/css-loader/dist/runtime/api.js");
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__);
      // Imports

      var ___CSS_LOADER_EXPORT___ = _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default()(true);
      // Module
      ___CSS_LOADER_EXPORT___.push([module.i, "", "", { "version": 3, "sources": [], "names": [], "mappings": "", "sourceRoot": "" }]);
// Exports
/* harmony default export */ __webpack_exports__["default"] = (___CSS_LOADER_EXPORT___);


      /***/
    }),

/***/ "./src/App.js":
/*!********************!*\
  !*** ./src/App.js ***!
  \********************/
/*! exports provided: default */
/***/ (function (module, __webpack_exports__, __webpack_require__) {

      "use strict";
      __webpack_require__.r(__webpack_exports__);
/* WEBPACK VAR INJECTION */(function (__react_refresh_utils__, __react_refresh_error_overlay__) {/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "./node_modules/react/index.js");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var polotno__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! polotno */ "./node_modules/polotno/polotno-app.js");
/* harmony import */ var polotno__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(polotno__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var polotno_toolbar_toolbar__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! polotno/toolbar/toolbar */ "./node_modules/polotno/toolbar/toolbar.js");
/* harmony import */ var polotno_toolbar_toolbar__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(polotno_toolbar_toolbar__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var polotno_toolbar_zoom_buttons__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! polotno/toolbar/zoom-buttons */ "./node_modules/polotno/toolbar/zoom-buttons.js");
/* harmony import */ var polotno_toolbar_zoom_buttons__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(polotno_toolbar_zoom_buttons__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var polotno_side_panel__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! polotno/side-panel */ "./node_modules/polotno/side-panel/index.js");
/* harmony import */ var polotno_side_panel__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(polotno_side_panel__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var polotno_canvas_workspace__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! polotno/canvas/workspace */ "./node_modules/polotno/canvas/workspace.js");
/* harmony import */ var polotno_canvas_workspace__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(polotno_canvas_workspace__WEBPACK_IMPORTED_MODULE_5__);
/* harmony import */ var _topbar__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./topbar */ "./src/topbar.js");
/* harmony import */ var _file__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./file */ "./src/file.js");
/* harmony import */ var react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! react/jsx-dev-runtime */ "./node_modules/react/jsx-dev-runtime.js");
/* harmony import */ var react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8___default = /*#__PURE__*/__webpack_require__.n(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__);
        __webpack_require__.$Refresh$.runtime = __webpack_require__(/*! ./node_modules/react-refresh/runtime.js */ "./node_modules/react-refresh/runtime.js");
        __webpack_require__.$Refresh$.setup(module.i);

        var _jsxFileName = "./src/App.js",
          _s = __webpack_require__.$Refresh$.signature(),
          _s2 = __webpack_require__.$Refresh$.signature();

        const useHeight = () => {
          _s();

          const [height, setHeight] = react__WEBPACK_IMPORTED_MODULE_0___default.a.useState(window.innerHeight);
          react__WEBPACK_IMPORTED_MODULE_0___default.a.useEffect(() => {
            window.addEventListener('resize', () => {
              setHeight(window.innerHeight);
            });
          }, []);
          return height;
        };

        _s(useHeight, "xjGvIQEZfZBzw7Yszmez1eFLD0Q=");

        const App = ({
          store
        }) => {
          _s2();

          const handleDrop = ev => {
            // Prevent default behavior (Prevent file from being opened)
            ev.preventDefault();

            if (ev.dataTransfer.items) {
              // Use DataTransferItemList interface to access the file(s)
              for (let i = 0; i < ev.dataTransfer.items.length; i++) {
                // If dropped items aren't files, reject them
                if (ev.dataTransfer.items[i].kind === 'file') {
                  const file = ev.dataTransfer.items[i].getAsFile();
                  Object(_file__WEBPACK_IMPORTED_MODULE_7__["loadJSONFile"])(file, store);
                }
              }
            } else {
              // Use DataTransfer interface to access the file(s)
              for (let i = 0; i < ev.dataTransfer.files.length; i++) {
                Object(_file__WEBPACK_IMPORTED_MODULE_7__["loadJSONFile"])(ev.dataTransfer.files[i], store);
              }
            }
          };

          const height = useHeight();
          return /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("div", {
            style: {
              width: '100vw',
              height: height + 'px',
              display: 'flex',
              flexDirection: 'column'
            },
            onDrop: handleDrop,
            children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_topbar__WEBPACK_IMPORTED_MODULE_6__["default"], {
              store: store
            }, void 0, false, {
              fileName: _jsxFileName,
              lineNumber: 55,
              columnNumber: 7
            }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("div", {
              style: {
                height: 'calc(100% - 50px)'
              },
              children: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno__WEBPACK_IMPORTED_MODULE_1__["PolotnoContainer"], {
                className: "polotno-app-container",
                children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno__WEBPACK_IMPORTED_MODULE_1__["SidePanelWrap"], {
                  children: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno_side_panel__WEBPACK_IMPORTED_MODULE_4__["SidePanel"], {
                    store: store
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 59,
                    columnNumber: 13
                  }, undefined)
                }, void 0, false, {
                  fileName: _jsxFileName,
                  lineNumber: 58,
                  columnNumber: 11
                }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno__WEBPACK_IMPORTED_MODULE_1__["WorkspaceWrap"], {
                  children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno_toolbar_toolbar__WEBPACK_IMPORTED_MODULE_2__["Toolbar"], {
                    store: store
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 62,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno_canvas_workspace__WEBPACK_IMPORTED_MODULE_5__["Workspace"], {
                    store: store
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 63,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno_toolbar_zoom_buttons__WEBPACK_IMPORTED_MODULE_3__["ZoomButtons"], {
                    store: store
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 64,
                    columnNumber: 13
                  }, undefined)]
                }, void 0, true, {
                  fileName: _jsxFileName,
                  lineNumber: 61,
                  columnNumber: 11
                }, undefined)]
              }, void 0, true, {
                fileName: _jsxFileName,
                lineNumber: 57,
                columnNumber: 9
              }, undefined)
            }, void 0, false, {
              fileName: _jsxFileName,
              lineNumber: 56,
              columnNumber: 7
            }, undefined)]
          }, void 0, true, {
            fileName: _jsxFileName,
            lineNumber: 46,
            columnNumber: 5
          }, undefined);
        };

        _s2(App, "tywxoxXEtovbDkHFLWhE/DnW7E0=", false, function () {
          return [useHeight];
        });

        _c = App;
/* harmony default export */ __webpack_exports__["default"] = (App);

        var _c;

        __webpack_require__.$Refresh$.register(_c, "App");

        const currentExports = __react_refresh_utils__.getModuleExports(module.i);
        __react_refresh_utils__.registerExportsForReactRefresh(currentExports, module.i);

        if (true) {
          const isHotUpdate = !!module.hot.data;
          const prevExports = isHotUpdate ? module.hot.data.prevExports : null;

          if (__react_refresh_utils__.isReactRefreshBoundary(currentExports)) {
            module.hot.dispose(
              /**
               * A callback to performs a full refresh if React has unrecoverable errors,
               * and also caches the to-be-disposed module.
               * @param {*} data A hot module data object from Webpack HMR.
               * @returns {void}
               */
              function hotDisposeCallback(data) {
                // We have to mutate the data object to get data registered and cached
                data.prevExports = currentExports;
              }
            );
            module.hot.accept(
              /**
               * An error handler to allow self-recovering behaviours.
               * @param {Error} error An error occurred during evaluation of a module.
               * @returns {void}
               */
              function hotErrorHandler(error) {
                if (
                  typeof __react_refresh_error_overlay__ !== 'undefined' &&
                  __react_refresh_error_overlay__
                ) {
                  __react_refresh_error_overlay__.handleRuntimeError(error);
                }

                if (typeof __react_refresh_test__ !== 'undefined' && __react_refresh_test__) {
                  if (window.onHotAcceptError) {
                    window.onHotAcceptError(error.message);
                  }
                }

                __webpack_require__.c[module.i].hot.accept(hotErrorHandler);
              }
            );

            if (isHotUpdate) {
              if (
                __react_refresh_utils__.isReactRefreshBoundary(prevExports) &&
                __react_refresh_utils__.shouldInvalidateReactRefreshBoundary(prevExports, currentExports)
              ) {
                module.hot.invalidate();
              } else {
                __react_refresh_utils__.enqueueUpdate(
                  /**
                   * A function to dismiss the error overlay after performing React refresh.
                   * @returns {void}
                   */
                  function updateCallback() {
                    if (
                      typeof __react_refresh_error_overlay__ !== 'undefined' &&
                      __react_refresh_error_overlay__
                    ) {
                      __react_refresh_error_overlay__.clearRuntimeErrors();
                    }
                  }
                );
              }
            }
          } else {
            if (isHotUpdate && __react_refresh_utils__.isReactRefreshBoundary(prevExports)) {
              module.hot.invalidate();
            }
          }
        }
        /* WEBPACK VAR INJECTION */
      }.call(this, __webpack_require__(/*! ./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js */ "./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js"), __webpack_require__(/*! ./node_modules/react-dev-utils/refreshOverlayInterop.js */ "./node_modules/react-dev-utils/refreshOverlayInterop.js")))

      /***/
    }),

/***/ "./src/file.js":
/*!*********************!*\
  !*** ./src/file.js ***!
  \*********************/
/*! exports provided: loadJSONFile */
/***/ (function (module, __webpack_exports__, __webpack_require__) {

      "use strict";
      __webpack_require__.r(__webpack_exports__);
/* WEBPACK VAR INJECTION */(function (__react_refresh_utils__, __react_refresh_error_overlay__) {/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "loadJSONFile", function () { return loadJSONFile; });
        __webpack_require__.$Refresh$.runtime = __webpack_require__(/*! ./node_modules/react-refresh/runtime.js */ "./node_modules/react-refresh/runtime.js");
        __webpack_require__.$Refresh$.setup(module.i);


        // const loadJSONFile = (file, store) => {

      
          if(user_id)
          {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            $.ajax({
              type: 'GET',
              url: '/template/r_json_data',
              cache: false,
              data: { 
                json: template_json,
                user_id: user_id,
               },
              dataType: 'json',
              success: function (response) {
                //console.log(response);
    
                var reader = new FileReader();
                var text = response.json;
                let json;
    
                try {
                  console.log(text);
                  json = text;
                  //json = JSON.parse(text);                  
                } catch (e) {
                  console.log(e);
                  alert('Can not load the project.');
                }
    
                if (json) {
                  store.loadJSON(json);
                }
    
                reader.onerror = function () {
                  alert('Can not Polotno project file.');
                };
    
                //reader.readAsText(file);
    
                //alert(data);
                //console.log(response);
              },
              error: function (error) {
                console.log(error);
              },
    
            });
          }
          else if(template_json != null && user_id == null)
          {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            $.ajax({
              type: 'GET',
              url: '/template/r_json_data',
              cache: false,
              data: { json: template_json },
              dataType: 'json',
              success: function (response) {
                //console.log(response);

                var reader = new FileReader();
                var text = response.json;
                let json;

                try {
                  console.log(text);
                  json = text;
                  //json = JSON.parse(text);
                  
                } catch (e) {
                  console.log(e);
                  alert('Can not load the project.');
                }

                if (json) {
                  store.loadJSON(json);
                }

                reader.onerror = function () {
                  alert('Can not Polotno project file.');
                };

                //reader.readAsText(file);

                //alert(data);
                //console.log(response);
              },
              error: function (error) {
                console.log(error);
              },

            });

          }          
          else if(template_id != null && template_json == null && user_id == null)
          {

            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            $.ajax({
              type: 'GET',
              url: '/template/r_json_data',
              cache: false,
              data: { json: null },
              dataType: 'json',
              success: function (response) {
                //console.log(response);

                var reader = new FileReader();
                var text = response.json;
                let json;

                try {
                  console.log(text);
                  json = text;
                  //json = JSON.parse(text);
                  
                } catch (e) {
                  console.log(e);
                  alert('Can not load the project.');
                }

                if (json) {
                  store.loadJSON(json);
                }

                reader.onerror = function () {
                  alert('Can not Polotno project file.');
                };

                //reader.readAsText(file);

                //alert(data);
                //console.log(response);
              },
              error: function (error) {
                console.log(error);
              },

            });
      }

        //  };

        const loadJSONFile = (file, store) => {


          // var reader = new FileReader();

          //   reader.onloadend = function () {
          //   var text = reader.result;
          //   let json;

          //   try {
          //     json = JSON.parse(text);
          //   } catch (e) {
          //     alert('Can not load the project.');
          //   }

          //   if (json) {
          //     store.loadJSON(json);
          //   }
          // };

          // reader.onerror = function () {
          //   alert('Can not Polotno project file.');
          // };

          // reader.readAsText(file);
        };

        const currentExports = __react_refresh_utils__.getModuleExports(module.i);
        __react_refresh_utils__.registerExportsForReactRefresh(currentExports, module.i);

        if (true) {
          const isHotUpdate = !!module.hot.data;
          const prevExports = isHotUpdate ? module.hot.data.prevExports : null;

          if (__react_refresh_utils__.isReactRefreshBoundary(currentExports)) {
            module.hot.dispose(
              /**
               * A callback to performs a full refresh if React has unrecoverable errors,
               * and also caches the to-be-disposed module.
               * @param {*} data A hot module data object from Webpack HMR.
               * @returns {void}
               */
              function hotDisposeCallback(data) {
                // We have to mutate the data object to get data registered and cached
                data.prevExports = currentExports;
              }
            );
            module.hot.accept(
              /**
               * An error handler to allow self-recovering behaviours.
               * @param {Error} error An error occurred during evaluation of a module.
               * @returns {void}
               */
              function hotErrorHandler(error) {
                if (
                  typeof __react_refresh_error_overlay__ !== 'undefined' &&
                  __react_refresh_error_overlay__
                ) {
                  __react_refresh_error_overlay__.handleRuntimeError(error);
                }

                if (typeof __react_refresh_test__ !== 'undefined' && __react_refresh_test__) {
                  if (window.onHotAcceptError) {
                    window.onHotAcceptError(error.message);
                  }
                }

                __webpack_require__.c[module.i].hot.accept(hotErrorHandler);
              }
            );

            if (isHotUpdate) {
              if (
                __react_refresh_utils__.isReactRefreshBoundary(prevExports) &&
                __react_refresh_utils__.shouldInvalidateReactRefreshBoundary(prevExports, currentExports)
              ) {
                module.hot.invalidate();
              } else {
                __react_refresh_utils__.enqueueUpdate(
                  /**
                   * A function to dismiss the error overlay after performing React refresh.
                   * @returns {void}
                   */
                  function updateCallback() {
                    if (
                      typeof __react_refresh_error_overlay__ !== 'undefined' &&
                      __react_refresh_error_overlay__
                    ) {
                      __react_refresh_error_overlay__.clearRuntimeErrors();
                    }
                  }
                );
              }
            }
          } else {
            if (isHotUpdate && __react_refresh_utils__.isReactRefreshBoundary(prevExports)) {
              module.hot.invalidate();
            }
          }
        }
        /* WEBPACK VAR INJECTION */
      }.call(this, __webpack_require__(/*! ./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js */ "./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js"), __webpack_require__(/*! ./node_modules/react-dev-utils/refreshOverlayInterop.js */ "./node_modules/react-dev-utils/refreshOverlayInterop.js")))

      /***/
    }),

/***/ "./src/index.css":
/*!***********************!*\
  !*** ./src/index.css ***!
  \***********************/
/*! no static exports found */
/***/ (function (module, exports, __webpack_require__) {

      var api = __webpack_require__(/*! ../node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js */ "./node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js");
      var content = __webpack_require__(/*! !../node_modules/css-loader/dist/cjs.js??ref--5-oneOf-4-1!../node_modules/postcss-loader/src??postcss!./index.css */ "./node_modules/css-loader/dist/cjs.js?!./node_modules/postcss-loader/src/index.js?!./src/index.css");

      content = content.__esModule ? content.default : content;

      if (typeof content === 'string') {
        content = [[module.i, content, '']];
      }

      var options = {};

      options.insert = "head";
      options.singleton = false;

      var update = api(content, options);


      if (true) {
        if (!content.locals || module.hot.invalidate) {
          var isEqualLocals = function isEqualLocals(a, b, isNamedExport) {
            if (!a && b || a && !b) {
              return false;
            }

            var p;

            for (p in a) {
              if (isNamedExport && p === 'default') {
                // eslint-disable-next-line no-continue
                continue;
              }

              if (a[p] !== b[p]) {
                return false;
              }
            }

            for (p in b) {
              if (isNamedExport && p === 'default') {
                // eslint-disable-next-line no-continue
                continue;
              }

              if (!a[p]) {
                return false;
              }
            }

            return true;
          };
          var oldLocals = content.locals;

          module.hot.accept(
      /*! !../node_modules/css-loader/dist/cjs.js??ref--5-oneOf-4-1!../node_modules/postcss-loader/src??postcss!./index.css */ "./node_modules/css-loader/dist/cjs.js?!./node_modules/postcss-loader/src/index.js?!./src/index.css",
            function () {
              content = __webpack_require__(/*! !../node_modules/css-loader/dist/cjs.js??ref--5-oneOf-4-1!../node_modules/postcss-loader/src??postcss!./index.css */ "./node_modules/css-loader/dist/cjs.js?!./node_modules/postcss-loader/src/index.js?!./src/index.css");

              content = content.__esModule ? content.default : content;

              if (typeof content === 'string') {
                content = [[module.i, content, '']];
              }

              if (!isEqualLocals(oldLocals, content.locals)) {
                module.hot.invalidate();

                return;
              }

              oldLocals = content.locals;

              update(content);
            }
          )
        }

        module.hot.dispose(function () {
          update();
        });
      }

      module.exports = content.locals || {};

      /***/
    }),

/***/ "./src/index.js":
/*!**********************!*\
  !*** ./src/index.js ***!
  \**********************/
/*! no exports provided */
/***/ (function (module, __webpack_exports__, __webpack_require__) {

      "use strict";
      __webpack_require__.r(__webpack_exports__);
/* WEBPACK VAR INJECTION */(function (__react_refresh_utils__, __react_refresh_error_overlay__) {/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "./node_modules/react/index.js");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var react_dom__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! react-dom */ "./node_modules/react-dom/index.js");
/* harmony import */ var react_dom__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(react_dom__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var localforage__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! localforage */ "./node_modules/localforage/dist/localforage.js");
/* harmony import */ var localforage__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(localforage__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _index_css__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./index.css */ "./src/index.css");
/* harmony import */ var _index_css__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_index_css__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _App__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./App */ "./src/App.js");
/* harmony import */ var polotno_model_store__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! polotno/model/store */ "./node_modules/polotno/model/store.js");
/* harmony import */ var polotno_model_store__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(polotno_model_store__WEBPACK_IMPORTED_MODULE_5__);
/* harmony import */ var react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! react/jsx-dev-runtime */ "./node_modules/react/jsx-dev-runtime.js");
/* harmony import */ var react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_6___default = /*#__PURE__*/__webpack_require__.n(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_6__);
        __webpack_require__.$Refresh$.runtime = __webpack_require__(/*! ./node_modules/react-refresh/runtime.js */ "./node_modules/react-refresh/runtime.js");
        __webpack_require__.$Refresh$.setup(module.i);

        var _jsxFileName = "/Users/wadut/Desktop/ApexAspire/Infotute/UI Dev/polotno-studio/src/index.js";







        const store = Object(polotno_model_store__WEBPACK_IMPORTED_MODULE_5__["createStore"])({
          key: 'nFA5H9elEytDyPyvKL7T'
        });
        window.store = store;
        localforage__WEBPACK_IMPORTED_MODULE_2___default.a.getItem('polotno-state', function (err, json) {
          if (json) {
            store.loadJSON(json);
          }

          if (!store.pages.length) {
            store.addPage();
          }
        });
        store.on('change', () => {
          try {
            const json = store.toJSON();
            localforage__WEBPACK_IMPORTED_MODULE_2___default.a.setItem('polotno-state', json);
          } catch (e) { }
        });
        react_dom__WEBPACK_IMPORTED_MODULE_1___default.a.render( /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_6__["jsxDEV"])(react__WEBPACK_IMPORTED_MODULE_0___default.a.StrictMode, {
          children: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_6__["jsxDEV"])(_App__WEBPACK_IMPORTED_MODULE_4__["default"], {
            store: store
          }, void 0, false, {
            fileName: _jsxFileName,
            lineNumber: 30,
            columnNumber: 5
          }, undefined)
        }, void 0, false, {
          fileName: _jsxFileName,
          lineNumber: 29,
          columnNumber: 3
        }, undefined), document.getElementById('root'));

        const currentExports = __react_refresh_utils__.getModuleExports(module.i);
        __react_refresh_utils__.registerExportsForReactRefresh(currentExports, module.i);

        if (true) {
          const isHotUpdate = !!module.hot.data;
          const prevExports = isHotUpdate ? module.hot.data.prevExports : null;

          if (__react_refresh_utils__.isReactRefreshBoundary(currentExports)) {
            module.hot.dispose(
              /**
               * A callback to performs a full refresh if React has unrecoverable errors,
               * and also caches the to-be-disposed module.
               * @param {*} data A hot module data object from Webpack HMR.
               * @returns {void}
               */
              function hotDisposeCallback(data) {
                // We have to mutate the data object to get data registered and cached
                data.prevExports = currentExports;
              }
            );
            module.hot.accept(
              /**
               * An error handler to allow self-recovering behaviours.
               * @param {Error} error An error occurred during evaluation of a module.
               * @returns {void}
               */
              function hotErrorHandler(error) {
                if (
                  typeof __react_refresh_error_overlay__ !== 'undefined' &&
                  __react_refresh_error_overlay__
                ) {
                  __react_refresh_error_overlay__.handleRuntimeError(error);
                }

                if (typeof __react_refresh_test__ !== 'undefined' && __react_refresh_test__) {
                  if (window.onHotAcceptError) {
                    window.onHotAcceptError(error.message);
                  }
                }

                __webpack_require__.c[module.i].hot.accept(hotErrorHandler);
              }
            );

            if (isHotUpdate) {
              if (
                __react_refresh_utils__.isReactRefreshBoundary(prevExports) &&
                __react_refresh_utils__.shouldInvalidateReactRefreshBoundary(prevExports, currentExports)
              ) {
                module.hot.invalidate();
              } else {
                __react_refresh_utils__.enqueueUpdate(
                  /**
                   * A function to dismiss the error overlay after performing React refresh.
                   * @returns {void}
                   */
                  function updateCallback() {
                    if (
                      typeof __react_refresh_error_overlay__ !== 'undefined' &&
                      __react_refresh_error_overlay__
                    ) {
                      __react_refresh_error_overlay__.clearRuntimeErrors();
                    }
                  }
                );
              }
            }
          } else {
            if (isHotUpdate && __react_refresh_utils__.isReactRefreshBoundary(prevExports)) {
              module.hot.invalidate();
            }
          }
        }
        /* WEBPACK VAR INJECTION */
      }.call(this, __webpack_require__(/*! ./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js */ "./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js"), __webpack_require__(/*! ./node_modules/react-dev-utils/refreshOverlayInterop.js */ "./node_modules/react-dev-utils/refreshOverlayInterop.js")))

      /***/
    }),

/***/ "./src/topbar.js":
/*!***********************!*\
  !*** ./src/topbar.js ***!
  \***********************/
/*! exports provided: default */
/***/ (function (module, __webpack_exports__, __webpack_require__) {

      "use strict";
      __webpack_require__.r(__webpack_exports__);
/* WEBPACK VAR INJECTION */(function (__react_refresh_utils__, __react_refresh_error_overlay__) {/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "./node_modules/react/index.js");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var mobx_react_lite__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! mobx-react-lite */ "./node_modules/mobx-react-lite/es/index.js");
/* harmony import */ var _blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @blueprintjs/core */ "./node_modules/@blueprintjs/core/lib/esm/index.js");
/* harmony import */ var _meronex_icons_fa_FaGithub__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @meronex/icons/fa/FaGithub */ "./node_modules/@meronex/icons/fa/FaGithub.js");
/* harmony import */ var _meronex_icons_fa_FaGithub__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_meronex_icons_fa_FaGithub__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _meronex_icons_fa_FaDiscord__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! @meronex/icons/fa/FaDiscord */ "./node_modules/@meronex/icons/fa/FaDiscord.js");
/* harmony import */ var _meronex_icons_fa_FaDiscord__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_meronex_icons_fa_FaDiscord__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var polotno_toolbar_download_button__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! polotno/toolbar/download-button */ "./node_modules/polotno/toolbar/download-button.js");
/* harmony import */ var polotno_toolbar_download_button__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(polotno_toolbar_download_button__WEBPACK_IMPORTED_MODULE_5__);
/* harmony import */ var polotno_utils_download__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! polotno/utils/download */ "./node_modules/polotno/utils/download.js");
/* harmony import */ var polotno_utils_download__WEBPACK_IMPORTED_MODULE_6___default = /*#__PURE__*/__webpack_require__.n(polotno_utils_download__WEBPACK_IMPORTED_MODULE_6__);
/* harmony import */ var polotno_utils_styled__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! polotno/utils/styled */ "./node_modules/polotno/utils/styled.js");
/* harmony import */ var polotno_utils_styled__WEBPACK_IMPORTED_MODULE_7___default = /*#__PURE__*/__webpack_require__.n(polotno_utils_styled__WEBPACK_IMPORTED_MODULE_7__);
/* harmony import */ var react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! react/jsx-dev-runtime */ "./node_modules/react/jsx-dev-runtime.js");
/* harmony import */ var react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8___default = /*#__PURE__*/__webpack_require__.n(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__);
        __webpack_require__.$Refresh$.runtime = __webpack_require__(/*! ./node_modules/react-refresh/runtime.js */ "./node_modules/react-refresh/runtime.js");
        __webpack_require__.$Refresh$.setup(module.i);

        var _jsxFileName = "/Users/wadut/Desktop/ApexAspire/Infotute/UI Dev/polotno-studio/src/topbar.js",
          _s = __webpack_require__.$Refresh$.signature();










        const NavbarContainer = polotno_utils_styled__WEBPACK_IMPORTED_MODULE_7___default()('div')`
  @media screen and (max-width: 500px) {
    overflow-x: auto;
    overflow-y: hidden;
    max-width: 100vw;
  }
`;
        _c = NavbarContainer;
        const NavInner = polotno_utils_styled__WEBPACK_IMPORTED_MODULE_7___default()('div')`
  @media screen and (max-width: 500px) {
    display: flex;
  }
`;

        _c2 = NavInner;
/* harmony default export */ __webpack_exports__["default"] = (_c4 = Object(mobx_react_lite__WEBPACK_IMPORTED_MODULE_1__["observer"])(_c3 = _s(({
          store
        }) => {
          _s();

          const inputRef = react__WEBPACK_IMPORTED_MODULE_0___default.a.useRef();
          const [faqOpened, toggleFaq] = react__WEBPACK_IMPORTED_MODULE_0___default.a.useState(false);
          return /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(NavbarContainer, {
            className: "bp3-navbar",
            children: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(NavInner, {
              children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Navbar"].Group, {
                align: _blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Alignment"].LEFT,
                children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Button"], {
                  icon: "new-object",
                  minimal: true,
                  onClick: () => {
                    const ids = store.pages.map(page => page.children.map(child => child.id)).flat();
                    const hasObjects = ids === null || ids === void 0 ? void 0 : ids.length;

                    if (hasObjects) {
                      if (!window.confirm('Remove all content for a new design?')) {
                        return;
                      }
                    }

                    const pagesIds = store.pages.map(p => p.id);
                    store.deletePages(pagesIds);
                    store.addPage();
                  },
                  children: "New"
                }, void 0, false, {
                  fileName: _jsxFileName,
                  lineNumber: 42,
                  columnNumber: 11
                }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("label", {
                  htmlFor: "load-project",
                  children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Button"], {
                    icon: "folder-open",
                    minimal: true,
                    onClick: () => {
                      document.querySelector('#load-project').click();
                    },
                    children: "Open"
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 63,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("input", {
                    type: "file",
                    id: "load-project",
                    accept: ".json,.polotno",
                    ref: inputRef,
                    style: {
                      width: '180px',
                      display: 'none'
                    },
                    onChange: e => {
                      var input = e.target;

                      if (!input.files.length) {
                        return;
                      }

                      var reader = new FileReader();

                      reader.onloadend = function () {
                        var text = reader.result;
                        let json;

                        try {
                          json = JSON.parse(text);
                        } catch (e) {
                          alert('Can not load the project.');
                        }

                        if (json) {
                          store.loadJSON(json);
                        }
                      };

                      reader.onerror = function () {
                        alert('Can not load the project.');
                      };

                      reader.readAsText(input.files[0]);
                    }
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 72,
                    columnNumber: 13
                  }, undefined)]
                }, void 0, true, {
                  fileName: _jsxFileName,
                  lineNumber: 62,
                  columnNumber: 11
                }, undefined),
                /*#__PURE__*/
                Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Button"], {
                  icon: "floppy-disk",
                  minimal: true,


                  onClick: () => {
                    const json = store.toJSON();
                    const url = 'data:text/json;base64,' + window.btoa(unescape(encodeURIComponent(JSON.stringify(json))));
                    // Object(polotno_utils_download__WEBPACK_IMPORTED_MODULE_6__["downloadFile"])(url, 'polotno.json');
                    // $json_data = store.toJSON();

                    ////            custom save

                    var json_data = JSON.stringify(json);

                   // alert(user_id);

                    if(user_id){

                      $.ajaxSetup({
                        headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                      });
                      $.ajax
                        ({
                          url: '/generate/template/user_save_json',
                          type: 'post',
                          cache: false,
                          dataType: 'JSON',
                          data: {
                            json: json_data,
                            t_id: template_id,
                            user_id: user_id
                          },
                          success: function (response) {
                            alert(response.data.message);
                          },
                          error: function (error) {
                            console.log(error);
                          },
                        });

                    }
                    else if(template_id != null && template_name != null && user_id == null)
                    {

                    $.ajaxSetup({
                      headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      }
                    });
                    $.ajax
                      ({
                        url: '/template/templates_save_json',
                        type: 'post',
                        cache: false,
                        dataType: 'JSON',
                        data: {
                          json: json_data,
                          t_id: template_id,
                        },
                        success: function (response) {
                          alert(response.message);
                        },
                        error: function (error) {
                          console.log(error);
                        },
                      });
                    }
                    else if(template_id != null && template_name == null && template_json == null && user_id == null)
                    {
                      $.ajaxSetup({
                        headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                      });
                      $.ajax
                        ({
                          url: '/template/templates_save_json',
                          type: 'post',
                          cache: false,
                          dataType: 'JSON',
                          data: {
                            json: json_data,
                            t_id: template_id,
                          },
                          success: function (response) {
                            alert(response.message);
                          },
                          error: function (error) {
                            console.log(error);
                          },
                        });
                    }


                  },
                  children: "Save"
                },
                  void 0, false, {
                  fileName: _jsxFileName,
                  lineNumber: 106,
                  columnNumber: 11
                }, undefined)]
              }, void 0, true, {
                fileName: _jsxFileName,
                lineNumber: 41,
                columnNumber: 9
              }, undefined),



              /*#__PURE__*/
              Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Navbar"].Group, {
                align: _blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Alignment"].RIGHT,
                children: [/*#__PURE__*/
                  // Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["AnchorButton"], {
                  // minimal: true,
                  // href: "https://github.com/lavrton/polotno-studio",
                  // target: "_blank",
                  // icon: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_meronex_icons_fa_FaGithub__WEBPACK_IMPORTED_MODULE_3___default.a, {
                  //   className: "bp3-icon",
                  //   style: {
                  //     fontSize: '20px'
                  //   }
                  // }, void 0, false, {
                  //   fileName: _jsxFileName,
                  //   lineNumber: 137,
                  //   columnNumber: 15
                  // }, undefined),
                  // children: "Github"
                // }, void 0, false, {
                //   fileName: _jsxFileName,
                //   lineNumber: 132,
                //   columnNumber: 11
                // }, undefined),
        /*#__PURE__*/
        //Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["AnchorButton"], {
                 // minimal: true,
                  // href: "https://discord.gg/W2VeKgsr9J",
                  // target: "_blank",
                  //icon: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_meronex_icons_fa_FaDiscord__WEBPACK_IMPORTED_MODULE_4___default.a, {
                    // className: "bp3-icon",
                    // style: {
                    //   fontSize: '20px'
                    // }
                  // }, 
                  // void 0, false, {
                  //   fileName: _jsxFileName,
                  //   lineNumber: 147,
                  //   columnNumber: 15
                  // }, undefined),
                  // children: "Join Chat"
                // }, void 0, false, {
                //   fileName: _jsxFileName,
                //   lineNumber: 142,
                //   columnNumber: 11
                //}, undefined), 
                /*#__PURE__*/
                //Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Button"], {
                  // icon: "info-sign",
                  // minimal: true,
                  // onClick: () => toggleFaq(true),
                  // children: "About"
                // }, 
                // void 0, false, {
                //   fileName: _jsxFileName,
                //   lineNumber: 152,
                //   columnNumber: 11
                //}, undefined), 
                /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Divider"], {}, void 0, false, {
                  fileName: _jsxFileName,
                  lineNumber: 156,
                  columnNumber: 11
                }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(polotno_toolbar_download_button__WEBPACK_IMPORTED_MODULE_5___default.a, {
                  store: store
                }, void 0, false, {
                  fileName: _jsxFileName,
                  lineNumber: 157,
                  columnNumber: 11
                }, undefined)]
              }, void 0, true, {
                fileName: _jsxFileName,
                lineNumber: 121,
                columnNumber: 9
              }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Dialog"], {
                // icon: "info-sign",
                // onClose: () => toggleFaq(false),
                // title: "About Polotno Studio",
                // isOpen: faqOpened,
                // style: {
                //   width: '80%',
                //   maxWidth: '700px'
                // },
                children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("div", {
                  className: _blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Classes"].DIALOG_BODY,
                  children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("h2", {
                    children: "What is Polotno Studio?"
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 171,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("p", {
                    children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("strong", {
                      children: "Polotno Studio"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 173,
                      columnNumber: 15
                    }, undefined), " - is a web application to create graphical designs. You can mix image, text and illustrations to make social media posts, youtube previews, podcast covers, business cards and presentations."]
                  }, void 0, true, {
                    fileName: _jsxFileName,
                    lineNumber: 172,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("h2", {
                    children: "Is it Open Source?"
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 178,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("p", {
                    children: ["Partially. The source code is available in", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("a", {
                      href: "https://github.com/lavrton/polotno-studio",
                      target: "_blank",
                      children: "GitHub repository"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 181,
                      columnNumber: 15
                    }, undefined), ". The repository doesn't have full source.", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("strong", {
                      children: "Polotno Studio"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 188,
                      columnNumber: 15
                    }, undefined), " is powered by", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("a", {
                      href: "https://polotno.dev/",
                      target: "_blank",
                      children: "Polonto SDK project"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 189,
                      columnNumber: 15
                    }, undefined), ". All core \"canvas editor\" functionality are implemented by", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("strong", {
                      children: "polotno"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 193,
                      columnNumber: 15
                    }, undefined), " npm package (which is not open source at the time of writing this text)."]
                  }, void 0, true, {
                    fileName: _jsxFileName,
                    lineNumber: 179,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("p", {
                    children: "Polotno Studio is build on top of Polotno SDK to provide a desktop-app-like experience."
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 196,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("h2", {
                    children: "Who is making Polotno Studio?"
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 200,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("p", {
                    children: ["My name is Anton Lavrenov", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("a", {
                      href: "https://twitter.com/lavrton",
                      target: "_blank",
                      children: "@lavrton"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 203,
                      columnNumber: 15
                    }, undefined), ". I am founder of Polotno project. As the maintainer of", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("a", {
                      href: "https://konvajs.org/",
                      target: "_blank",
                      children: "Konva 2d canvas framework"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 207,
                      columnNumber: 15
                    }, undefined), ", I created several similar apps for different companies around the world. So I decided to compile all my knowledge and experience into reusable Polotno project."]
                  }, void 0, true, {
                    fileName: _jsxFileName,
                    lineNumber: 201,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("h2", {
                    children: "Why Polotno Studio has no signups and no ads? How are you going to support the project financially?"
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 214,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("p", {
                    children: ["Instead of monetizing the end-user application", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("strong", {
                      children: "Polotno Studio"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 220,
                      columnNumber: 15
                    }, undefined), " I decided to make money around developers tools with", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("a", {
                      href: "https://polotno.dev/",
                      target: "_blank",
                      children: "Polonto SDK"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 222,
                      columnNumber: 15
                    }, undefined), "."]
                  }, void 0, true, {
                    fileName: _jsxFileName,
                    lineNumber: 218,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("p", {
                    children: [/*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("strong", {
                      children: "Polotno Studio"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 228,
                      columnNumber: 15
                    }, undefined), " is a sandbox application and polished demonstration of", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("a", {
                      href: "https://polotno.dev/",
                      target: "_blank",
                      children: "Polonto SDK"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 230,
                      columnNumber: 15
                    }, undefined), ' ', "usage."]
                  }, void 0, true, {
                    fileName: _jsxFileName,
                    lineNumber: 227,
                    columnNumber: 13
                  }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("p", {
                    children: ["With", ' ', /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("a", {
                      href: "https://polotno.dev/",
                      target: "_blank",
                      children: "Polonto SDK"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 237,
                      columnNumber: 15
                    }, undefined), ' ', "you can build very different application with very different UI."]
                  }, void 0, true, {
                    fileName: _jsxFileName,
                    lineNumber: 235,
                    columnNumber: 13
                  }, undefined)]
                }, void 0, true, {
                  fileName: _jsxFileName,
                  lineNumber: 170,
                  columnNumber: 11
                }, undefined), /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("div", {
                  className: _blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Classes"].DIALOG_FOOTER,
                  children: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])("div", {
                    className: _blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Classes"].DIALOG_FOOTER_ACTIONS,
                    children: /*#__PURE__*/Object(react_jsx_dev_runtime__WEBPACK_IMPORTED_MODULE_8__["jsxDEV"])(_blueprintjs_core__WEBPACK_IMPORTED_MODULE_2__["Button"], {
                      onClick: () => toggleFaq(false),
                      children: "Close"
                    }, void 0, false, {
                      fileName: _jsxFileName,
                      lineNumber: 245,
                      columnNumber: 15
                    }, undefined)
                  }, void 0, false, {
                    fileName: _jsxFileName,
                    lineNumber: 244,
                    columnNumber: 13
                  }, undefined)
                }, void 0, false, {
                  fileName: _jsxFileName,
                  lineNumber: 243,
                  columnNumber: 11
                }, undefined)]
              }, void 0, true, {
                fileName: _jsxFileName,
                lineNumber: 160,
                columnNumber: 9
              }, undefined)]
            }, void 0, true, {
              fileName: _jsxFileName,
              lineNumber: 40,
              columnNumber: 7
            }, undefined)
          }, void 0, false, {
            fileName: _jsxFileName,
            lineNumber: 39,
            columnNumber: 5
          }, undefined);
        }, "rZH4UfxSEROCs2TGA3C07OjLsak=")));

        var _c, _c2, _c3, _c4;

        __webpack_require__.$Refresh$.register(_c, "NavbarContainer");
        __webpack_require__.$Refresh$.register(_c2, "NavInner");
        __webpack_require__.$Refresh$.register(_c3, "%default%$observer");
        __webpack_require__.$Refresh$.register(_c4, "%default%");

        const currentExports = __react_refresh_utils__.getModuleExports(module.i);
        __react_refresh_utils__.registerExportsForReactRefresh(currentExports, module.i);

        if (true) {
          const isHotUpdate = !!module.hot.data;
          const prevExports = isHotUpdate ? module.hot.data.prevExports : null;

          if (__react_refresh_utils__.isReactRefreshBoundary(currentExports)) {
            module.hot.dispose(
              /**
               * A callback to performs a full refresh if React has unrecoverable errors,
               * and also caches the to-be-disposed module.
               * @param {*} data A hot module data object from Webpack HMR.
               * @returns {void}
               */
              function hotDisposeCallback(data) {
                // We have to mutate the data object to get data registered and cached
                data.prevExports = currentExports;
              }
            );
            module.hot.accept(
              /**
               * An error handler to allow self-recovering behaviours.
               * @param {Error} error An error occurred during evaluation of a module.
               * @returns {void}
               */
              function hotErrorHandler(error) {
                if (
                  typeof __react_refresh_error_overlay__ !== 'undefined' &&
                  __react_refresh_error_overlay__
                ) {
                  __react_refresh_error_overlay__.handleRuntimeError(error);
                }

                if (typeof __react_refresh_test__ !== 'undefined' && __react_refresh_test__) {
                  if (window.onHotAcceptError) {
                    window.onHotAcceptError(error.message);
                  }
                }

                __webpack_require__.c[module.i].hot.accept(hotErrorHandler);
              }
            );

            if (isHotUpdate) {
              if (
                __react_refresh_utils__.isReactRefreshBoundary(prevExports) &&
                __react_refresh_utils__.shouldInvalidateReactRefreshBoundary(prevExports, currentExports)
              ) {
                module.hot.invalidate();
              } else {
                __react_refresh_utils__.enqueueUpdate(
                  /**
                   * A function to dismiss the error overlay after performing React refresh.
                   * @returns {void}
                   */
                  function updateCallback() {
                    if (
                      typeof __react_refresh_error_overlay__ !== 'undefined' &&
                      __react_refresh_error_overlay__
                    ) {
                      __react_refresh_error_overlay__.clearRuntimeErrors();
                    }
                  }
                );
              }
            }
          } else {
            if (isHotUpdate && __react_refresh_utils__.isReactRefreshBoundary(prevExports)) {
              module.hot.invalidate();
            }
          }
        }
        /* WEBPACK VAR INJECTION */
      }.call(this, __webpack_require__(/*! ./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js */ "./node_modules/@pmmmwh/react-refresh-webpack-plugin/lib/runtime/RefreshUtils.js"), __webpack_require__(/*! ./node_modules/react-dev-utils/refreshOverlayInterop.js */ "./node_modules/react-dev-utils/refreshOverlayInterop.js")))

      /***/
    }),

/***/ 1:
/*!**********************************************************************************************************************************************************************************************!*\
  !*** multi (webpack)/hot/dev-server.js ./node_modules/@pmmmwh/react-refresh-webpack-plugin/client/ReactRefreshEntry.js ./node_modules/react-dev-utils/webpackHotDevClient.js ./src/index.js ***!
  \**********************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function (module, exports, __webpack_require__) {

      __webpack_require__(/*! /Users/wadut/Desktop/ApexAspire/Infotute/UI Dev/polotno-studio/node_modules/webpack/hot/dev-server.js */"./node_modules/webpack/hot/dev-server.js");
      __webpack_require__(/*! /Users/wadut/Desktop/ApexAspire/Infotute/UI Dev/polotno-studio/node_modules/@pmmmwh/react-refresh-webpack-plugin/client/ReactRefreshEntry.js */"./node_modules/@pmmmwh/react-refresh-webpack-plugin/client/ReactRefreshEntry.js");
      __webpack_require__(/*! /Users/wadut/Desktop/ApexAspire/Infotute/UI Dev/polotno-studio/node_modules/react-dev-utils/webpackHotDevClient.js */"./node_modules/react-dev-utils/webpackHotDevClient.js");
      module.exports = __webpack_require__(/*! /Users/wadut/Desktop/ApexAspire/Infotute/UI Dev/polotno-studio/src/index.js */"./src/index.js");


      /***/
    })

},


[[1, "runtime-main", "vendors~main"]]]);
//# sourceMappingURL=main.chunk.js.map



//this.rr = template_name,

//var template_name = $template_name;
//alert(x);