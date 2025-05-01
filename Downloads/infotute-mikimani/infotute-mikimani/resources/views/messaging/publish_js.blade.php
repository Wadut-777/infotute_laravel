<script>
    $(function () {

        $('.classSectionStudents').change(function () {
            $('#students').empty();
            let classes =   $(this).val();
            //console.log(classes);
            axios({
                method  : 'get',
                url     : '{{route("retrieve-classes-students")}}',
                params  : {
                    classes  :  classes,
                },
            })
                .then(function (response) {
                    $.each(response.data.students, function (index, obj) {
                        $('#students').append('<option value="' + obj.id + '">' + obj.first_name +' '+obj.last_name+'</option>');
                    });
                })
                .catch(function (error) {
                });
        });

        $('.checkAll').change(function () {
            let myCheckType =   $(this).val();
            console.log(myCheckType);
            if ($(this).prop('checked')) {
                if (myCheckType == "staffs") {
                    $('#staffs option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else if (myCheckType == "teachers") {
                    $('#teachers option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else if (myCheckType == "students") {
                    $('#students option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else {
                }
            }
            else{
                if (myCheckType == "staffs") {
                    $('#staffs option').each(function() {
                        $(this).prop('selected',false).trigger('change');
                    });
                } else if (myCheckType == "teachers") {
                    $('#teachers option').each(function() {
                        $(this).prop('selected', false).trigger('change');
                    });
                } else if (myCheckType == "students") {
                    $('#students option').each(function() {
                        $(this).prop('selected', false).trigger('change');
                    });
                } else {
                }
            }
        });

        let count = 0;
        $('.myPublishType').change(function () {
            let myPubType   =   $('input[type=radio][name=pub_type]:checked').val();
            console.log(myPubType);
            if (myPubType!=="all") {
                let myPubTo = $(this).val();
                if ($(this).prop('checked')) {
                    if (myPubTo == "staffs") {
                        $('#divStaff').prop('hidden', false);
                    } else if (myPubTo == "teachers") {
                        $('#divTeacher').prop('hidden', false);
                    } else if (myPubTo == "students" || myPubTo == "parents") {
                        $('#divStudent').prop('hidden', false);
                        count++;
                    } else {
                    }
                } else {
                    if (myPubTo == "staffs") {
                        $('#divStaff').prop('hidden', true);
                    } else if (myPubTo == "teachers") {
                        $('#divTeacher').prop('hidden', true);
                    } else if (myPubTo == "students" || myPubTo == "parents") {
                        count--;
                        if (count==0) {
                            $('#divStudent').prop('hidden', true);
                        }
                    } else {
                    }
                }
            }
        });

        $('.pub_type_sms').change(function() {
            $('#divDepartment').prop('hidden',true);
            $('#divSpecialization').prop('hidden',true);
            $('#divCourse').prop('hidden',true);
            $('#divClassSection').prop('hidden',true);

            $('.myPublishType').prop( "checked", false);

            if (this.value == "departments") {
                $('#divDepartment').prop('hidden',false);
                $('#Search').prop('hidden',true);
            }
            else if (this.value == "courses") {
                $('#UserType').prop('hidden', false);
                $('#custom_number').prop('hidden', false);
                $('#divCourse').prop('hidden',false);
                $('#Search').prop('hidden',true);
            }
            else if (this.value == "specializations") {
                $('#UserType').prop('hidden', false);
                $('#custom_number').prop('hidden', false);
                $('#divSpecialization').prop('hidden',false);
                $('#Search').prop('hidden',true);
            }
            else if (this.value == "class_sections") {
                $('#UserType').prop('hidden', false);
                $('#custom_number').prop('hidden', false);
                $('#divClassSection').prop('hidden',false);
                $('#Search').prop('hidden',true);
            }
            else if (this.value == "all") {
                $('#UserType').prop('hidden', false);
                $('#custom_number').prop('hidden', false);
                $('#divStaff').prop('hidden', true);
                $('#divTeacher').prop('hidden', true);
                $('#divStudent').prop('hidden', true);
                $('#Search').prop('hidden',true);
            }
            else if (this.value == "direct") {
                $('#Search').prop('hidden',false);
                $('#divStaff').prop('hidden', true);
                $('#divTeacher').prop('hidden', true);
                $('#divStudent').prop('hidden', true);
                $('#UserType').prop('hidden', true);
                $('#custom_number').prop('hidden', true);
            }
            else {
                alert("other");
            }
        });

        $('.pub_type_Class_Section').change(function() {

            if (this.value == "Class_Section_students") {
                $('#divselectStudent').prop('hidden',false);
            }
            else if (this.value == "All_students") {
                $('#divselectStudent').prop('hidden',true);
            }
            else {
                alert("other");
            }
        });

        $('.pub_type_Class_Section_email').change(function() {

            if (this.value == "Class_Section_students") {
                $('#divselectStudent_email').prop('hidden',false);
            }
            else if (this.value == "All_students") {
                $('#divselectStudent_email').prop('hidden',true);
            }
            else {
                alert("other");
            }
        });

        $('.pub_type_Class_Section_push').change(function() {

            if (this.value == "Class_Section_students") {
                $('#divselectStudentPush').prop('hidden',false);
            }
            else if (this.value == "All_students") {
                $('#divselectStudentPush').prop('hidden',true);
            }
            else {
                alert("other");
            }
        });


    })
</script>
<script>
    $(function (){
        $('.classSectionStudents_email').change(function () {
            $('#students_email').empty();
            let classes =   $(this).val();
            //console.log(classes);
            axios({
                method  : 'get',
                url     : '{{route("retrieve-classes-students")}}',
                params  : {
                    classes  :  classes,
                },
            })
                .then(function (response) {
                    $.each(response.data.students, function (index, obj) {
                        $('#students_email').append('<option value="' + obj.id + '">' + obj.first_name +' '+obj.last_name+'</option>');
                    });
                })
                .catch(function (error) {
                });
        });

        $('.checkAll_email').change(function () {
            let myCheckType =   $(this).val();
            console.log(myCheckType);
            if ($(this).prop('checked')) {
                if (myCheckType == "staffs") {
                    $('#staffs_email option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else if (myCheckType == "teachers") {
                    $('#teachers_email option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else if (myCheckType == "students") {
                    $('#students_email option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else {
                }
            }
            else{
                if (myCheckType == "staffs") {
                    $('#staffs_email option').each(function() {
                        $(this).prop('selected',false).trigger('change');
                    });
                } else if (myCheckType == "teachers") {
                    $('#teachers_email option').each(function() {
                        $(this).prop('selected', false).trigger('change');
                    });
                } else if (myCheckType == "students") {
                    $('#students_email option').each(function() {
                        $(this).prop('selected', false).trigger('change');
                    });
                } else {
                }
            }
        });

        let count = 0;
        $('.myPublishType_email').change(function () {
            let myPubType   =   $('.pub_type_email:checked').val();
            console.log(myPubType);
            if (myPubType!=="all") {
                let myPubTo = $(this).val();
                if ($(this).prop('checked')) {
                    if (myPubTo == "staffs") {
                        $('#divStaff_email').prop('hidden', false);
                    } else if (myPubTo == "teachers") {
                        $('#divTeacher_email').prop('hidden', false);
                    } else if (myPubTo == "students" || myPubTo == "parents") {
                        $('#divStudent_email').prop('hidden', false);
                        count++;
                    } else {
                    }
                } else {
                    if (myPubTo == "staffs") {
                        $('#divStaff_email').prop('hidden', true);
                    } else if (myPubTo == "teachers") {
                        $('#divTeacher_email').prop('hidden', true);
                    } else if (myPubTo == "students" || myPubTo == "parents") {
                        count--;
                        if (count==0) {
                            $('#divStudent_email').prop('hidden', true);
                        }
                    } else {
                    }
                }
            }
        });

        $('.pub_type_email').change(function() {
            $('#divDepartment_email').prop('hidden',true);
            $('#divSpecialization_email').prop('hidden',true);
            $('#divCourse_email').prop('hidden',true);
            $('#divClassSection_email').prop('hidden',true);

            $('.myPublishType_email').prop( "checked", false);

            if (this.value == "departments") {
                $('#divDepartment_email').prop('hidden',false);
                $('#UserType_email').prop('hidden', false);
                $('#custom_email').prop('hidden', false);
                $('#Search_email').prop('hidden',true);
            }
            else if (this.value == "courses") {
                $('#divCourse_email').prop('hidden',false);
                $('#UserType_email').prop('hidden', false);
                $('#custom_email').prop('hidden', false);
                $('#Search_email').prop('hidden',true);
            }
            else if (this.value == "specializations") {
                $('#divSpecialization_email').prop('hidden',false);
                $('#UserType_email').prop('hidden', false);
                $('#custom_email').prop('hidden', false);
                $('#Search_email').prop('hidden',true);
            }
            else if (this.value == "class_sections") {
                $('#divClassSection_email').prop('hidden',false);
                $('#UserType_email').prop('hidden', false);
                $('#custom_email').prop('hidden', false);
                $('#Search_email').prop('hidden',true);
            }
            else if (this.value == "all") {
                $('#UserType_email').prop('hidden', false);
                $('#custom_email').prop('hidden', false);
                $('#divStaff_email').prop('hidden', true);
                $('#divTeacher_email').prop('hidden', true);
                $('#divStudent_email').prop('hidden', true);
                $('#Search_email').prop('hidden',true);
            }
            else if (this.value == "direct_email") {
                $('#Search_email').prop('hidden',false);
                $('#divStaff_email').prop('hidden', true);
                $('#divTeacher_email').prop('hidden', true);
                $('#divStudent_email').prop('hidden', true);
                $('#UserType_email').prop('hidden', true);
                $('#custom_email').prop('hidden', true);
            }
            else {
                alert("other");
            }
        });
    })
</script>
<script>
    $(function (){
        $('.classSectionStudents_push').change(function () {
            $('#students_email').empty();
            let classes =   $(this).val();
            //console.log(classes);
            axios({
                method  : 'get',
                url     : '{{route("retrieve-classes-students")}}',
                params  : {
                    classes  :  classes,
                },
            })
                .then(function (response) {
                    $.each(response.data.students, function (index, obj) {
                        $('#students_push').append('<option value="' + obj.id + '">' + obj.first_name +' '+obj.last_name+'</option>');
                    });
                })
                .catch(function (error) {
                });
        });

        $('.checkAll_push').change(function () {
            let myCheckType =   $(this).val();
            console.log(myCheckType);
            if ($(this).prop('checked')) {
                if (myCheckType == "staffs") {
                    $('#staffs_push option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else if (myCheckType == "teachers") {
                    $('#teachers_push option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else if (myCheckType == "students") {
                    $('#students_push option').each(function() {
                        $(this).prop('selected',true).trigger('change');
                    });
                } else {
                }
            }
            else{
                if (myCheckType == "staffs") {
                    $('#staffs_push option').each(function() {
                        $(this).prop('selected',false).trigger('change');
                    });
                } else if (myCheckType == "teachers") {
                    $('#teachers_push option').each(function() {
                        $(this).prop('selected', false).trigger('change');
                    });
                } else if (myCheckType == "students") {
                    $('#students_push option').each(function() {
                        $(this).prop('selected', false).trigger('change');
                    });
                } else {
                }
            }
        });

        let count = 0;
        $('.myPublishType_push').change(function () {
            let myPubType   =   $('.pub_type_push:checked').val();
            console.log(myPubType);
            if (myPubType!=="all") {
                let myPubTo = $(this).val();
                if ($(this).prop('checked')) {
                    if (myPubTo == "staffs") {
                        $('#divStaff_push').prop('hidden', false);
                    } else if (myPubTo == "teachers") {
                        $('#divTeacher_push').prop('hidden', false);
                    } else if (myPubTo == "students" || myPubTo == "parents") {
                        $('#divStudent_push').prop('hidden', false);
                        count++;
                    } else {
                    }
                } else {
                    if (myPubTo == "staffs") {
                        $('#divStaff_push').prop('hidden', true);
                    } else if (myPubTo == "teachers") {
                        $('#divTeacher_push').prop('hidden', true);
                    } else if (myPubTo == "students" || myPubTo == "parents") {
                        count--;
                        if (count==0) {
                            $('#divStudent_push').prop('hidden', true);
                        }
                    } else {
                    }
                }
            }
        });

        $('.pub_type_push').change(function() {
            $('#divDepartment_push').prop('hidden',true);
            $('#divSpecialization_push').prop('hidden',true);
            $('#divCourse_push').prop('hidden',true);
            $('#divClassSection_push').prop('hidden',true);

            $('.myPublishType_push').prop( "checked", false);

            if (this.value == "departments") {
                $('#divDepartment_push').prop('hidden',false);
                $('#UserType_push').prop('hidden', false);
                $('#Search_push').prop('hidden',true);
            }
            else if (this.value == "courses") {
                $('#divCourse_push').prop('hidden',false);
                $('#UserType_push').prop('hidden', false);
                $('#Search_push').prop('hidden',true);
            }
            else if (this.value == "specializations") {
                $('#divSpecialization_push').prop('hidden',false);
                $('#UserType_push').prop('hidden', false);
                $('#Search_push').prop('hidden',true);
            }
            else if (this.value == "class_sections") {
                $('#divClassSection_push').prop('hidden',false);
                $('#UserType_push').prop('hidden', false);
                $('#divStaff_push').prop('hidden', true);
                $('#divTeacher_push').prop('hidden', true);
                $('#divStudent_push').prop('hidden', true);
                $('#Search_push').prop('hidden',true);
            }
            else if (this.value == "all") {
                $('#UserType_push').prop('hidden', false);
                $('#divStaff_push').prop('hidden', true);
                $('#divTeacher_push').prop('hidden', true);
                $('#divStudent_push').prop('hidden', true);
                $('#Search_push').prop('hidden',true);
            }
            else if (this.value == "direct") {
                $('#Search_push').prop('hidden',false);
                $('#divStaff_push').prop('hidden', true);
                $('#divTeacher_push').prop('hidden', true);
                $('#divStudent_push').prop('hidden', true);
                $('#UserType_push').prop('hidden', true);
            }
            else {
                alert("other");
            }
        });
    })
</script>
