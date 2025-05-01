/**
 * Define action to upload, drag & drop images into canvas
 */
(function () {
    var apiUpload = function (canvas) {
        const _self = this;
        this.openDragDropApiPanel = function () {
            console.log('open drag drop panel')
            $('body').append(`<div class="custom-modal-container">
          <div class="custom-modal-content">
            <div class="drag-drop-input">
              <div>Drag & drop files<br>or click to browse.<br>JSON only!</div>
            </div>
          </div>
        </div>`)
            $('.custom-modal-container').click(function () {
                $(this).remove()
            })

            $('.drag-drop-input').click(function () {
                console.log('click drag drop')
                $(`${_self.containerSelector} #btn-api-upload`).click();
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
            const allowedTypes = ['application/json']

            for (let file of files) {
                // check type
                if (!allowedTypes.includes(file.type)) continue
                var reader = new FileReader();

                if (file.type === 'application/json') {

                    $('body').append(`<input id='amount' type='number' style='position: absolute; top: 50%; right: 10%;'/> <button id='add' style='position: absolute; top: 50%; right: 6%; padding: 6px 20px;'>Add</button>`)


                    reader.onload = function (e) {
                        json = e.target.result
                        console.log(json);

                        var jsonObj = JSON.parse(json);

                        //   canvas.loadFromJSON(json, canvas.renderAll.bind(canvas), function (o, obj) {
                        fabric.util.enlivenObjects(jsonObj.objects, function (json) {
                            console.log(json);
                            // obj.set({
                            //   left: obj.left,
                            //   top: obj.top
                            // })
                            // canvas.add(obj)

                            json.forEach(function (o) {
                                canvas.add(o);
                                console.log(o);
                            });


                            canvas.trigger('object:modified')
                            canvas.renderAll()
                        });

                        document.querySelector(`#add`).addEventListener('click', function (e) {
                            var amount = document.getElementById('amount')
                            for (let i = 0; i < amount.value; i++) {
                                fabric.util.enlivenObjects(jsonObj.objects, function (json) {
                                    console.log(json);

                                    json.forEach(function (o) {
                                        canvas.add(o);
                                        console.log(o);

                                    });

                                    canvas.trigger('object:modified')
                                    canvas.renderAll()

                                });
                            }
                        })
                    }

                    reader.readAsText(file);
                    continue
                }

                reader.readAsDataURL(file)
            }
        }

        this.containerEl.append(`<input id="btn-api-upload" type="file" accept="image/*" multiple hidden>`);
        document.querySelector(`${this.containerSelector} #btn-api-upload`).addEventListener('change', function (e) {
            if (e.target.files.length === 0) return;
            processFiles(e.target.files)
        })
    }

    window.ImageEditor.prototype.initializeApiUpload = apiUpload;
})()