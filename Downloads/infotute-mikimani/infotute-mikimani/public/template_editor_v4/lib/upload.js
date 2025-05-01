/**
 * Define action to upload, drag & drop images into canvas
 */
(function () {
  var upload = function (canvas) {
    const _self = this;
    this.openDragDropPanel = function () {
      console.log('open drag drop panel')
      $('body').append(`<div class="custom-modal-container">
        <div class="custom-modal-content">
          <div class="drag-drop-input">
            <div>Drag & drop files<br>or click to browse.<br>JPG, PNG or SVG only!</div>
          </div>
        </div>
      </div>`)
      $('.custom-modal-container').click(function () {
        $(this).remove()
      })

      $('.drag-drop-input').click(function () {
        console.log('click drag drop')
        $(`${_self.containerSelector} #btn-image-upload`).click();
      })

      $(".drag-drop-input").on("dragover", function (event) {
        event.preventDefault();
        event.stopPropagation();
        $(this).addClass('dragging');
      });

      $(".drag-drop-input").on("dragleave", function (event) {
        event.preventDefault();
        event.stopPropagation();
        $(this).removeClass('dragging');
      });

      $(".drag-drop-input").on("drop", function (event) {
        event.preventDefault();
        event.stopPropagation();
        $(this).removeClass('dragging');
        if (event.originalEvent.dataTransfer) {
          if (event.originalEvent.dataTransfer.files.length) {
            let files = event.originalEvent.dataTransfer.files
            processFiles(files);
            $('.custom-modal-container').remove();
          }
        }
      });
    }

    const processFiles = (files) => {
      if (files.length === 0) return;
      const allowedTypes = ['image/jpeg', 'image/png', 'image/svg+xml', 'application/json']

      for (let file of files) {
        // check type
        if (!allowedTypes.includes(file.type)) continue
        var reader = new FileReader();


        //         $('#image-editor-container .toolpanel#select-panel').addClass('visible');
        // $('#image-editor-container .toolpanel#select-panel').attr('class', 'toolpanel visible type-image')


        if (file.type === 'application/json') {
          reader.onload = function (e) {
            json = e.target.result
            //start
            console.log(json);
            var jsonObj = JSON.parse(json);
            fabric.util.enlivenObjects(jsonObj.objects,  function (json) {
              console.log(json);
              // obj.set({
              //   left: obj.left,
              //   top: obj.top,
              // })
              // canvas.add(obj)

              json.forEach(function (o) {
                canvas.add(o);
                console.log(o);
              });

              canvas.trigger('object:modified')
              canvas.renderAll()
            });
          };
          reader.readAsText(file);
          continue
        }

        // handle svg
        if (file.type === 'image/svg+xml') {
          reader.onload = (f) => {
            fabric.loadSVGFromString(f.target.result, (objects, options) => {
              let obj = fabric.util.groupSVGElements(objects, options)
              obj.set({
                left: 0,
                top: 0
              }).setCoords()
              canvas.add(obj)

              canvas.renderAll()
              canvas.trigger('object:modified')
            })
          }
          reader.readAsText(file)
          continue
        }

        // handle image, read file, add to canvas
        reader.onload = (f) => {
                            $('body').append(`Lock`)

          // console.log(f.target.result);
          fabric.Image.fromURL(f.target.result, (img) => {
            console.log(img);
            // console.log(img._element.id);

            img.set({
              left: 0,
              top: 0,
              id:''
            })
            img.scaleToHeight(300)
            img.scaleToWidth(300)
            canvas.add(img)

            canvas.trigger('object:modified')
            canvas.renderAll()
          })

          document.querySelector(`#add`).addEventListener('click', function (e) {
            for (let i = 0; i < amount.value; i++) {
              fabric.Image.fromURL(f.target.result, (img) => {
                console.log(img);
                // console.log(img._element.id);

                img.set({
                  left: 0,
                  top: 0,

                })
                img.scaleToHeight(300)
                img.scaleToWidth(300)
                canvas.add(img)

                canvas.trigger('object:modified')
                canvas.renderAll()
              })
            }
          })
        }

        reader.readAsDataURL(file)
      }
    }

    this.containerEl.append(`<input id="btn-image-upload" type="file" accept="image/*" multiple hidden>`);
    document.querySelector(`${this.containerSelector} #btn-image-upload`).addEventListener('change', function (e) {
      if (e.target.files.length === 0) return;
      processFiles(e.target.files)
    })


      console.log('aaa');
      const urlParams = new URLSearchParams(location.search);
      let url = urlParams.get('url');
      let urlGet = urlParams.get('urlGet');
      let temp_type = urlParams.get('temp_type');
      let temp_id = urlParams.get('temp_id');
      let user_id = urlParams.get('user_id');
      let widthh    =   urlParams.get('width');
      let heightt    =   urlParams.get('height');
      /*console.log(url);
      console.log(temp_type);
      console.log(temp_id);
      console.log(user_id);*/
       console.log('start');
      _self.canvas.setWidth(widthh)
      _self.canvas.originalW = widthh
      _self.canvas.setHeight(heightt)
      _self.canvas.originalH = heightt
      _self.canvas.renderAll()
      _self.canvas.trigger('object:modified')
      console.log('end');

      if (temp_type == 'new') {
          console.log(temp_type);
      }
      else if (temp_type == 'edit') {
          axios.get(urlGet, {
                  params: {
                      temp_id: temp_id,
                      temp_type: temp_type,
                  }
              },
              {
                  headers: {
                      'Access-Control-Allow-Origin': '*',
                  },
              })
              .then(function (response) {

                  if (response.data.status == "success") {
                      var reader = new FileReader();
                      responseData = response.data.data.Data;
                      console.log(responseData);

                      // var jsonObj = JSON.parse(responseData);
                      var jsonObj = responseData;
                      console.log('bb');
                      fabric.util.enlivenObjects(jsonObj.objects, function (json) {
                          console.log(json);

                          json.forEach(function (o) {
                              _self.canvas.add(o);
                              console.log(o);
                          });

                          _self.canvas.trigger('object:modified')
                          _self.canvas.renderAll()
                      });


                  } else {
                      console.log('error response');
                  }


              })
              .catch(function (error) {
                  // handle error
                  console.log(error);
              })
              .then(function () {
                  // always executed
              });
      }
      else if (temp_type == 'student' ||temp_type == 'teacher'||temp_type == 'staff') {
          // Make a request for a user with a given ID
          let completeUrl = url + 'template-get?temp_type=' + temp_type + '&temp_id=' + temp_id + '&user_id=' + user_id;
          //let originalUrl	=	'http://infotute.abi.com/api/template-get-section?temp_type=student&temp_id=5z4r6jpxRPaYknXdKqol&user_id=0dpJxXk7RG4AY5jPQ89a';
          axios.get(completeUrl, {
              headers: {
                  'Access-Control-Allow-Origin': '*',
                  // 'Access-Control-Request-Method': 'GET',
                  // 'Content-Type': 'application/json',
                  // 'Access-Control-Allow-Headers': 'Origin, Content-Type, X-Auth-Token, Authorization, Accept,charset,boundary,Content-Length',
              },
          })
              .then(function (response) {
                  // handle success
                  // console.log(response.data.data.Data);
                  console.log(temp_type);
                  if (temp_type == "section") {
                      responseData = response.data.data.data;
                      responseData.forEach(element => {
                          console.log(element.Data);
                          instance.load_json(
                              element.Data
                          );
                      });
                  } else if (temp_type == "student"||temp_type == "teacher"||temp_type == "staff") {

                      var reader = new FileReader();
                      responseData = response.data.data.Data;
                      console.log(responseData);

                      // var jsonObj = JSON.parse(responseData);
                      var jsonObj = responseData;
                      console.log('bb3');
                      fabric.util.enlivenObjects(jsonObj.objects, function (json) {
                          console.log(json);

                          json.forEach(function (o) {
                              _self.canvas.add(o);
                              console.log(o);
                          });

                          _self.canvas.trigger('object:modified')
                          _self.canvas.renderAll()

                          const imageData = _self.canvas.toDataURL().toString().replace(/^data:image\/(png|jpeg|jpg);base64,/, '');
                          const byteCharacters = atob(imageData);
                          const byteNumbers = new Array(byteCharacters.length);
                          for (let i = 0; i < byteCharacters.length; i += 1) {
                              byteNumbers[i] = byteCharacters.charCodeAt(i);
                          }
                          const byteArray = new Uint8Array(byteNumbers);
                          const file = new Blob([byteArray], {
                              type: 'image/png' + ';base64'
                          });
                          const fileURL = window.URL.createObjectURL(file);

                          // IE doesn't allow using a blob object directly as link href
                          // instead it is necessary to use msSaveOrOpenBlob
                          if (window.navigator && window.navigator.msSaveOrOpenBlob) {
                              window.navigator.msSaveOrOpenBlob(file);
                              return;
                          }
                          const link = document.createElement('a');
                          link.href = fileURL;
                          link.download = 'image.' + 'jpg';


                          link.dispatchEvent(new MouseEvent('click'));
                          var reader = new FileReader();
                          reader.readAsDataURL(file);
                          reader.onloadend = function () {
                              base64String = reader.result;
                              // console.log('Base64 String - ', base64String);
                              let url	=	urlParams.get('url');
                              url = url + "template-image-save";
                              // console.log(url);
                              axios.post(url,
                                  {
                                      temp_id: temp_id,
                                      user_id: user_id,
                                      temp_type: temp_type,
                                      myImage: base64String,
                                      overwrite   :   1,

                                  },
                                  {
                                      headers: {
                                          'Access-Control-Allow-Origin': '*',
                                      }
                                  }
                              )
                                  .then(function (response) {

                                  })
                                  .catch(function (error) {
                                      // handle error
                                      console.log(error);
                                  })
                                  .then(function () {
                                      // always executed
                                  });
                          }
                      });



                  } else {

                  }
                  // instance.load_json(
                  // 	responseData
                  // );
                  console.log('after');
              })
              .catch(function (error) {
                  // handle error
                  console.log(error);
              })
              .then(function () {
                  // always executed
              });

      }
      /*else if (temp_type == 'section') {
          // let url1=	"http://infotute.abi.com/api/section-students";
          let completeUrl = url + 'section-students?user_id=' + user_id;
          axios.get(completeUrl, {
              headers: {
                  'Access-Control-Allow-Origin': '*',
              },
          })
              .then(function (response) {
                  responseData = response.data.data;
                  responseData.forEach(element => {
                      console.log(element.id);
                      let completeUrl = url + 'template-get?temp_type=student&temp_id=' + temp_id + '&user_id=' + element.id;

                      axios.get(completeUrl, {
                          headers: {
                              'Access-Control-Allow-Origin': '*',
                          },
                      })
                          .then(function (response) {


                              responseData = response.data.data.Data;
                              instance.load_json(
                                  responseData
                              );

                          })
                          .catch(function (error) {
                              // handle error
                              console.log(error);
                          })
                          .then(function () {
                              // always executed
                          });

                  });

              });
      }*/
      else if (temp_type == 'section') {
          console.log('sections');

          let completeUrl = url + 'section-students?user_id=' + user_id;
          axios.get(completeUrl, {
              headers: {
                  'Access-Control-Allow-Origin': '*',
              },
          })
              .then(function (response) {
                  responseData = response.data.data;
                  responseData.forEach(element => {
                      console.log(element.id);
                      let completeUrl = url + 'template-get?temp_type=student&temp_id=' + temp_id + '&user_id=' + element.id;

                      axios.get(completeUrl, {
                          headers: {
                              'Access-Control-Allow-Origin': '*',
                          },
                      })
                          .then(function (response) {

                              /*console.log('1abc');
                              console.log('width'+widthh+"aaa");

                              _self.canvas.setWidth(widthh)
                              _self.canvas.originalW = widthh
                              _self.canvas.setHeight(heightt)
                              _self.canvas.originalH = heightt
                              _self.canvas.renderAll()
                              _self.canvas.trigger('object:modified')
                              console.log('1abc');*/


                              canvas.clear();
                              responseData = response.data.data.Data;
                              var jsonObj = responseData;
                              console.log('bb');
                              fabric.util.enlivenObjects(jsonObj.objects, function (json) {
                                  // console.log(json);

                                  json.forEach(function (o) {
                                      canvas.add(o);
                                      // console.log(o);
                                  });

                                  canvas.trigger('object:modified')
                                  canvas.renderAll()

                                  const imageData = _self.canvas.toDataURL().toString().replace(/^data:image\/(png|jpeg|jpg);base64,/, '');
                                  const byteCharacters = atob(imageData);
                                  const byteNumbers = new Array(byteCharacters.length);
                                  for (let i = 0; i < byteCharacters.length; i += 1) {
                                      byteNumbers[i] = byteCharacters.charCodeAt(i);
                                  }
                                  const byteArray = new Uint8Array(byteNumbers);
                                  const file = new Blob([byteArray], {
                                      type: 'image/png' + ';base64'
                                  });
                                  const fileURL = window.URL.createObjectURL(file);

                                  /*// IE doesn't allow using a blob object directly as link href
                                  // instead it is necessary to use msSaveOrOpenBlob
                                  if (window.navigator && window.navigator.msSaveOrOpenBlob) {
                                      window.navigator.msSaveOrOpenBlob(file);
                                      return;
                                  }
                                  const link = document.createElement('a');
                                  link.href = fileURL;
                                  link.download = 'image.' + 'jpg';


                                  link.dispatchEvent(new MouseEvent('click'));*/


                                  var reader = new FileReader();
                                  reader.readAsDataURL(file);
                                  reader.onloadend = function () {
                                      base64String = reader.result;
                                      // console.log('Base64 String - ', base64String);
                                      let url	=	urlParams.get('url');
                                      url = url + "template-image-save";
                                      // console.log(url);
                                      axios.post(url,
                                          {
                                              temp_id: temp_id,
                                              myImage: base64String,
                                              user_id: element.id,
                                              temp_type: "student"

                                          },
                                          {
                                              headers: {
                                                  'Access-Control-Allow-Origin': '*',
                                              }
                                          }
                                      )
                                          .then(function (response) {

                                          })
                                          .catch(function (error) {
                                              // handle error
                                              console.log(error);
                                          })
                                          .then(function () {
                                              // always executed
                                          });
                                  }


                                  /*setTimeout(() => {
                                      // for Firefox it is necessary to delay revoking the ObjectURL
                                      window.URL.revokeObjectURL(fileURL);
                                  }, 60);*/

                              });

                          })
                          .catch(function (error) {
                              // handle error
                              console.log(error);
                          })
                          .then(function () {
                              // always executed
                          });

                  });

              });




         /* let completeUrl = url + '?temp_type=' + temp_type + '&temp_id=' + temp_id + '&user_id=' + user_id;
          //let originalUrl	=	'http://infotute.abi.com/api/template-get-section?temp_type=student&temp_id=5z4r6jpxRPaYknXdKqol&user_id=0dpJxXk7RG4AY5jPQ89a';
          axios.get(completeUrl, {
              headers: {
                  'Access-Control-Allow-Origin': '*',
              },
          })
              .then(function (response) {
                  console.log(temp_type);
                  if (temp_type == "section") {
                      // console.log(response.data.section_data);
                      responseData = response.data.section_data;
                      responseData.forEach(element => {
                          console.log(element.Data);
                          instance.load_json(
                              element.Data
                          );
                      });
                  } else {

                  }
                  // instance.load_json(
                  // 	responseData
                  // );
                  console.log('after');
              })
              .catch(function (error) {
                  // handle error
                  console.log(error);
              })
              .then(function () {
                  // always executed
              });*/
      }
      else if (temp_type == 'teachers'||temp_type == 'staffs') {
          console.log(temp_type);
          let user_id   =   null;
          let type  =   "";
          if (temp_type == 'teachers'){
              type  =   "teacher";
          }
          else if (temp_type == 'staffs'){
              type  =   "staff";
          }

          let completeUrl = url + 'users?user='+temp_type+'&user_id=' + user_id;
          axios.get(completeUrl, {
              headers: {
                  'Access-Control-Allow-Origin': '*',
              },
          })
              .then(function (response) {
                  responseData = response.data.data;
                  responseData.forEach(element => {
                      console.log(element.id);
                      let completeUrl = url + 'template-get?temp_type='+type+'&temp_id=' + temp_id + '&user_id=' + element.id;

                      axios.get(completeUrl, {
                          headers: {
                              'Access-Control-Allow-Origin': '*',
                          },
                      })
                          .then(function (response) {

                              /*console.log('1abc');
                              console.log('width'+widthh+"aaa");

                              _self.canvas.setWidth(widthh)
                              _self.canvas.originalW = widthh
                              _self.canvas.setHeight(heightt)
                              _self.canvas.originalH = heightt
                              _self.canvas.renderAll()
                              _self.canvas.trigger('object:modified')
                              console.log('1abc');*/


                              canvas.clear();
                              responseData = response.data.data.Data;
                              var jsonObj = responseData;
                              console.log('bb');
                              fabric.util.enlivenObjects(jsonObj.objects, function (json) {
                                  // console.log(json);

                                  json.forEach(function (o) {
                                      canvas.add(o);
                                      // console.log(o);
                                  });

                                  canvas.trigger('object:modified')
                                  canvas.renderAll()

                                  const imageData = _self.canvas.toDataURL().toString().replace(/^data:image\/(png|jpeg|jpg);base64,/, '');
                                  const byteCharacters = atob(imageData);
                                  const byteNumbers = new Array(byteCharacters.length);
                                  for (let i = 0; i < byteCharacters.length; i += 1) {
                                      byteNumbers[i] = byteCharacters.charCodeAt(i);
                                  }
                                  const byteArray = new Uint8Array(byteNumbers);
                                  const file = new Blob([byteArray], {
                                      type: 'image/png' + ';base64'
                                  });
                                  const fileURL = window.URL.createObjectURL(file);

                                  /*// IE doesn't allow using a blob object directly as link href
                                  // instead it is necessary to use msSaveOrOpenBlob
                                  if (window.navigator && window.navigator.msSaveOrOpenBlob) {
                                      window.navigator.msSaveOrOpenBlob(file);
                                      return;
                                  }
                                  const link = document.createElement('a');
                                  link.href = fileURL;
                                  link.download = 'image.' + 'jpg';


                                  link.dispatchEvent(new MouseEvent('click'));*/


                                  var reader = new FileReader();
                                  reader.readAsDataURL(file);
                                  reader.onloadend = function () {
                                      base64String = reader.result;
                                      // console.log('Base64 String - ', base64String);
                                      let url	=	urlParams.get('url');
                                      url = url + "template-image-save";
                                      // console.log(url);
                                      axios.post(url,
                                          {
                                              temp_id: temp_id,
                                              user_id: element.id,
                                              temp_type: type,
                                              myImage: base64String

                                          },
                                          {
                                              headers: {
                                                  'Access-Control-Allow-Origin': '*',
                                              }
                                          }
                                      )
                                          .then(function (response) {

                                          })
                                          .catch(function (error) {
                                              // handle error
                                              console.log(error);
                                          })
                                          .then(function () {
                                              // always executed
                                          });
                                  }


                                  /*setTimeout(() => {
                                      // for Firefox it is necessary to delay revoking the ObjectURL
                                      window.URL.revokeObjectURL(fileURL);
                                  }, 60);*/

                              });

                          })
                          .catch(function (error) {
                              // handle error
                              console.log(error);
                          })
                          .then(function () {
                              // always executed
                          });

                  });

              });




          /* let completeUrl = url + '?temp_type=' + temp_type + '&temp_id=' + temp_id + '&user_id=' + user_id;
           //let originalUrl	=	'http://infotute.abi.com/api/template-get-section?temp_type=student&temp_id=5z4r6jpxRPaYknXdKqol&user_id=0dpJxXk7RG4AY5jPQ89a';
           axios.get(completeUrl, {
               headers: {
                   'Access-Control-Allow-Origin': '*',
               },
           })
               .then(function (response) {
                   console.log(temp_type);
                   if (temp_type == "section") {
                       // console.log(response.data.section_data);
                       responseData = response.data.section_data;
                       responseData.forEach(element => {
                           console.log(element.Data);
                           instance.load_json(
                               element.Data
                           );
                       });
                   } else {

                   }
                   // instance.load_json(
                   // 	responseData
                   // );
                   console.log('after');
               })
               .catch(function (error) {
                   // handle error
                   console.log(error);
               })
               .then(function () {
                   // always executed
               });*/
      }
      else if (temp_type == 'staffs') {
          console.log('sections');

          let completeUrl = url + 'section-students?user_id=' + user_id;
          axios.get(completeUrl, {
              headers: {
                  'Access-Control-Allow-Origin': '*',
              },
          })
              .then(function (response) {
                  responseData = response.data.data;
                  responseData.forEach(element => {
                      console.log(element.id);
                      let completeUrl = url + 'template-get?temp_type=student&temp_id=' + temp_id + '&user_id=' + element.id;

                      axios.get(completeUrl, {
                          headers: {
                              'Access-Control-Allow-Origin': '*',
                          },
                      })
                          .then(function (response) {

                              /*console.log('1abc');
                              console.log('width'+widthh+"aaa");

                              _self.canvas.setWidth(widthh)
                              _self.canvas.originalW = widthh
                              _self.canvas.setHeight(heightt)
                              _self.canvas.originalH = heightt
                              _self.canvas.renderAll()
                              _self.canvas.trigger('object:modified')
                              console.log('1abc');*/


                              canvas.clear();
                              responseData = response.data.data.Data;
                              var jsonObj = responseData;
                              console.log('bb');
                              fabric.util.enlivenObjects(jsonObj.objects, function (json) {
                                  // console.log(json);

                                  json.forEach(function (o) {
                                      canvas.add(o);
                                      // console.log(o);
                                  });

                                  canvas.trigger('object:modified')
                                  canvas.renderAll()

                                  const imageData = _self.canvas.toDataURL().toString().replace(/^data:image\/(png|jpeg|jpg);base64,/, '');
                                  const byteCharacters = atob(imageData);
                                  const byteNumbers = new Array(byteCharacters.length);
                                  for (let i = 0; i < byteCharacters.length; i += 1) {
                                      byteNumbers[i] = byteCharacters.charCodeAt(i);
                                  }
                                  const byteArray = new Uint8Array(byteNumbers);
                                  const file = new Blob([byteArray], {
                                      type: 'image/png' + ';base64'
                                  });
                                  const fileURL = window.URL.createObjectURL(file);

                                  /*// IE doesn't allow using a blob object directly as link href
                                  // instead it is necessary to use msSaveOrOpenBlob
                                  if (window.navigator && window.navigator.msSaveOrOpenBlob) {
                                      window.navigator.msSaveOrOpenBlob(file);
                                      return;
                                  }
                                  const link = document.createElement('a');
                                  link.href = fileURL;
                                  link.download = 'image.' + 'jpg';


                                  link.dispatchEvent(new MouseEvent('click'));*/


                                  var reader = new FileReader();
                                  reader.readAsDataURL(file);
                                  reader.onloadend = function () {
                                      base64String = reader.result;
                                      // console.log('Base64 String - ', base64String);
                                      let url	=	urlParams.get('url');
                                      url = url + "template-image-save";
                                      // console.log(url);
                                      axios.post(url,
                                          {
                                              temp_id: temp_id,
                                              myImage: base64String,
                                              user_id: element.id,
                                              temp_type: "student"

                                          },
                                          {
                                              headers: {
                                                  'Access-Control-Allow-Origin': '*',
                                              }
                                          }
                                      )
                                          .then(function (response) {

                                          })
                                          .catch(function (error) {
                                              // handle error
                                              console.log(error);
                                          })
                                          .then(function () {
                                              // always executed
                                          });
                                  }


                                  /*setTimeout(() => {
                                      // for Firefox it is necessary to delay revoking the ObjectURL
                                      window.URL.revokeObjectURL(fileURL);
                                  }, 60);*/

                              });

                          })
                          .catch(function (error) {
                              // handle error
                              console.log(error);
                          })
                          .then(function () {
                              // always executed
                          });

                  });

              });




          /* let completeUrl = url + '?temp_type=' + temp_type + '&temp_id=' + temp_id + '&user_id=' + user_id;
           //let originalUrl	=	'http://infotute.abi.com/api/template-get-section?temp_type=student&temp_id=5z4r6jpxRPaYknXdKqol&user_id=0dpJxXk7RG4AY5jPQ89a';
           axios.get(completeUrl, {
               headers: {
                   'Access-Control-Allow-Origin': '*',
               },
           })
               .then(function (response) {
                   console.log(temp_type);
                   if (temp_type == "section") {
                       // console.log(response.data.section_data);
                       responseData = response.data.section_data;
                       responseData.forEach(element => {
                           console.log(element.Data);
                           instance.load_json(
                               element.Data
                           );
                       });
                   } else {

                   }
                   // instance.load_json(
                   // 	responseData
                   // );
                   console.log('after');
               })
               .catch(function (error) {
                   // handle error
                   console.log(error);
               })
               .then(function () {
                   // always executed
               });*/
      }
      else {

      }


  }

  window.ImageEditor.prototype.initializeUpload = upload;
})()
