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
        var cid = $("#clas").val();
        var url = "retrieve-section";

        $.get(url, {ClasId  :  cid}, function (data) {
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
        console.log('bb')
        var secid = $("#section").val();
        var url = "retrieve-section-details";
console.log(secid);
        $.get(url, {sectionId  :  secid}, function (data) {
            $('#gradePeriod').empty();
            $('#gradePeriod').append('<option value="" selected disabled hidden>Select a Grade Period</option>');
            $.each(data.grade_periods, function (index, gpObj) {
                $('#gradePeriod').append('<option value="' + gpObj.id + '">' + gpObj.name + '</option>')
            });
        })
    });

});
