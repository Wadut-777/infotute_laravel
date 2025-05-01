$(function() {

    $('#course').change(function () {
        let course_id = $('#course').val();
        axios({
            method  : 'get',
            url     : "retrieve-base-class",
            params  : {
                course_id  :  course_id,
            },
        })
            .then(function (response) {
                $('#special').empty();
                $('#clas').empty();
                $('#section').empty();
                $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                if (response.data.spe === 1) {
                    $('#abiSpecialDiv').prop('hidden', false);
                    $('#special').append('<option value="" hidden disabled selected>Select Specialization</option>');
                    $.each(response.data.allSpecial, function (index, speObj) {
                        $('#special').append('<option value="' + speObj.id + '">' + speObj.name + '</option>');
                    });
                } else {
                    $('#abiSpecialDiv').prop('hidden', true);
                }
                $.each(response.data.allClass, function (index, clsObj) {
                    $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                });
            })
            .catch(function (error) {

            });
    });

    $('#special').change(function () {
        let special_id = $('#special').val();
        axios({
            method  : 'get',
            url     : "retrieve-base-class",
            params  : {
                special_id  :  special_id,
            },
        })
            .then(function (response) {
                $('#clas').empty();
                $('#section').empty();
                $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                $.each(response.data.allClass, function (index, clsObj) {
                    $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                });
            })
            .catch(function (error) {
            });
    });

    $("#clas").change(function () {
        var sess_id =   window.location.pathname.split('/')[2];
        /*console.log(sess_id);
        console.log("aaa");*/
        var cid = $("#clas").val();
        var url = "/retrieve-section";
        // var url = window.location.host+"/retrieve-section";
        // console.log(url)
        // console.log(url.split('/'))
        // console.log("aa")

        $.get(url, {ClasId  :  cid,sess_id:sess_id}, function (data) {
            $('#section').empty();
            $('#subject').empty();
            $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
            $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
            $.each(data.allSection, function (index, sectionObj) {
                $('#section').append('<option value="' + sectionObj.id + '">' + sectionObj.name + '</option>')
            });
            $.each(data.classSubjects, function (index, subjectObj) {
                $('#subject').append('<option value="' + subjectObj.id + '">' + subjectObj.name + '( ' +subjectObj.subType + ' )</option>');
            });
            $('#cat_subjects').empty();
            $.each(data.clsCategories, function (index, catObj) {
                console.log(catObj.name);
                /*console.log(code);
                console.log(catObj.name);*/
                let code    =   "";
                $('#cat_subjects').append(
                    '<div class="col-md-6">' +
                    '<div class="form-group">' +
                    '<label for="discount_type" class="text-success form-label">'+catObj.name+'</label><br/>'+
                    '<div class="row">' +

                    $.each(catObj.subjects, function (index, subObj) {
                        let sel="";
                        if(subObj.mandatory==1){
                            console.log('if');
                            console.log(subObj.mandatory);
                            sel    =   "checked";
                        }
                        else {
                            console.log('else');
                            console.log(subObj.mandatory);
                        }
                        code +=
                            '<div class="col-md-6">' +
                            '<input type="checkbox" class="custom-control-input" '+sel+'  name="subjects['+catObj.cat_id+'][]" id="'+subObj.sub_id+'" value="'+subObj.sub_id+'"> ' +
                            '<label for="'+subObj.sub_id+'" class="text-success form-label">'+subObj.code+'</label>'+
                            '</div>'
                    })
                    +code+
                    '</div>' +
                    '</div>' +
                    '</div>'

                );
                // console.log(code)
            });
        })
    });

    $('#courseCheck').on('change', function () {
        if (this.checked) {
            $('#abiCourseDiv').prop('hidden', false);
        } else {
            axios({
                method  : 'get',
                url     : "retrieve-base-class",
                params  : {
                    type: "school"
                },
            })
                .then(function (response) {
                    /*console.log(response.data.allSpe);*/
                    $('#clas').empty();
                    $('#section').empty();
                    $('#clas').append('<option value="" hidden disabled selected>Select Class</option>');
                    $('#section').append('<option value="" hidden disabled selected>Select Section</option>');
                    $.each(response.data.allClass, function (index, clsObj) {
                        $('#clas').append('<option value="' + clsObj.id + '">' + clsObj.name + '</option>');
                    });
                })
                .catch(function (error) {

                });

            $('#abiCourseDiv').prop('hidden', true);
            $('#abiSpecialDiv').prop('hidden', true);
        }
    });

    $("#section").change(function () {
        // console.log('bb');
        var secid = $("#section").val();
        var url = "/retrieve-section-details";

        $.get(url, {sectionId  :  secid}, function (data) {
            $('#gradePeriod').empty();
            $('#gradePeriod').append('<option value="" selected disabled hidden>Select a Grade Period</option>');
            let myCount =   0;
            $.each(data.grade_periods, function (index, gpObj) {
                myCount++;
                $('#gradePeriod').append('<option value="' + gpObj.id + '">' + gpObj.name + '</option>')
            });
            console.log(myCount);
            if (myCount>0){
                $('#gradePeriod').attr('required',true);
            }
            else{
                $('#gradePeriod').attr('required',false);
            }
        })
    });

});
