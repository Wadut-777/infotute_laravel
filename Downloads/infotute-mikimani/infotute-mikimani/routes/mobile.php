<?php


Route::prefix('mobile')->group(function () {

    Route::get('/', 'Mobile\MobileController@mobLogin')->name('get-login');

    Route::group(['namespace' => 'Mobile'], function () {
        Route::post('mobile-login', 'MobileController@mobileLoginPost')->name('post-mobile-login');
        Route::get('mobile-logout', 'MobileController@mobileLogout')->name('post-mobile-logout');
        Route::get('user1', 'MobileController@userProfileTab')->name('user1');
        Route::get('school-terms', 'MobileController@schoolTerms')->name('get-school-terms');

        Route::middleware(['auth'])->group(function () {

            Route::get('parent-child', 'MobileController@parentChildCard')->name('get-parent-child');
            Route::get('dashboard/{id?}', 'MobileController@getIHomePage')->name('mob-home');
            Route::get('change-password', 'MobileController@changePasswordPage')->name('get-change-password');
            Route::get('change-mob-student/{id}', 'MobileController@changeStudentParents')->name('get-change-mob-student');
            Route::get('select-mob-student/{id}', 'MobileController@selectStudentParents')->name('get-select-mob-student');
            Route::post('change-password', 'MobileController@changePassword')->name('post-change-password');
            Route::group(['namespace' => 'Student'], function () {

                Route::get('user-profile/{id}', 'StudentController@getUserProfile')->name('user-profile');
                Route::get('user-profile-attendance/{id}', 'StudentController@getUserProfileAttendance')->name('user-profile-attendance');
                Route::get('user-profile-health/{id}', 'StudentController@singleHealthRecord')->name('user-profile-health');

                Route::prefix('user-profile-attendance')->group(function () {

                    Route::get('user-single-attendance/{start}/{id}', 'StudentController@singleAttendanceDetail')->name('user-single-attendance');

                    Route::prefix('user-profile-attendance')->group(function () {

                        Route::get('attendance-list/{id}', 'StudentController@attendanceListTeacher')->name('attendance-list');
                    });
                });

                Route::get('upload-photo', 'StudentController@uploadStudentImage')->name('upload-profile');
                Route::get('search-student', 'StudentController@searchStudent')->name('search-student-get');
                Route::post('save-student-profile-mobile', 'StudentController@saveStudentProfilePicture')->name('save-student-profile-mobile-post');


            });

            Route::group(['namespace' => 'Fees'], function () {

                Route::get('all-invoice', 'FeesController@getAllInvoiceStudent')->name('mobile-all-invoice');
                Route::get('make-payment/{id}', 'FeesController@makePaymentPageMobile')->name('make-payment-get');
                Route::get('receipt/{id?}', 'FeesController@receiptPage')->name('receipt-get');

            });

            Route::group(['namespace' => 'LMS'], function () {

                Route::post('link-to-gradebook/{qid}', 'LMSController@linkToGradebook')->name("link-to-gradebook");

                Route::get('lms-dashboard', 'LMSController@getStudentLMSDashboard')->name('get-lms-dash');
                Route::post('lms-dashboard-subjects', 'LMSController@lmsMobileDashboardSubjects')->name("lms-dashboard-subjects-mobile");

                Route::get('lms-menu/{sid}/{cid}/{secId?}', 'LMSController@lmsStudentMenu')->name('get-lms-menu');
                //online class
                Route::get('lms-online-class/{sid}', 'LMSController@onlineLmsClass')->name('get-lms-online-class-mobile');
                Route::post('lms-online-class-teacher', 'LMSController@onlineLmsClassTeacher')->name('post-lms-online-class-teacher');
                Route::post('lms-online-class-student', 'LMSController@onlineLmsClassStudent')->name('post-lms-online-class-student');
                //flip class
                Route::get('lms-flip-class/{sid}/{cid}/{secId?}', 'LMSController@lmsStudentFlipClass')->name('get-lms-student-flip-class');
                Route::get('lms-flip-class-session/{sid}/{cid}/{secId?}/{fid}', 'LMSController@lmsStudentFlipClassSession')->name('get-lms-student-flip-class-session');
                Route::get('lms-player/{sid}/{type}/{type_id}/{cid}/{secId?}', 'LMSController@lmsStudentPlayer')->name('get-lms-student-player');
                Route::get('add-section/{sid}/{cid}/{secId?}', 'LMSController@addSectionFlipClassLms')->name('get-lms-add-section');
                Route::get('add-lecture/{sbsecId}/{sid}/{cid}/{secId?}', 'LMSController@addLecturesFlipClassLms')->name('get-lms-add-lecture');
                Route::post('add-lecture', 'LMSController@addLecturesFlipClassLmsPost')->name('post-lms-add-lecture');
                Route::get('edit-section/{sbsecId}/{sid}/{cid}/{secId?}', 'LMSController@editSectionFlipClassLms')->name('get-lms-edit-section');
                Route::post('edit-section', 'LMSController@editSectionFlipClassLmsPost')->name('post-lms-edit-section');
                Route::post('save-section-mobile', 'LMSController@addSectionFlipClassLmsPost')->name('get-lms-save-section-mobile');
                Route::get('add-lecture-file-mobile/{lecId}/{sbsecId}/{sid}/{cid}/{secId?}', 'LMSController@addLectureFile')->name('get-add-lecture-file-mobile');
                Route::post('save-lecture-file-mobile', 'LMSController@addLectureFilePost')->name('post-add-lecture-file-mobile');
                Route::post('delete-lecture-mobile', 'LMSController@deleteLecture')->name('post-delete-lecture-mobile');
                Route::delete('delete-lecture-file-mobile', 'LMSController@deleteLmsLectureFile')->name('post-delete-lecture-file-mobile');
                Route::get('edit-flip-session-mobile/{id}/{sid}/{class_id}/{secId}/{subSecid}', 'LMSController@editFlipClassSession')->name('get-edit-flip-session-mobile');
                Route::post('edit-flip-session-mobile', 'LMSController@editPostFlipClassSession')->name('post-edit-flip-session-mobile');
                //assignment
                Route::get('lms-assignment/{sid}/{cid}/{secId?}', 'LMSController@lmsStudentAssignment')->name('get-lms-student-assignment');
                Route::get('attempt-assignment/{id}', 'LMSController@attemptLmsAssignment')->name('get-lms-student-attempt-assignment');
                Route::post('attempt-assignment', 'LMSController@attemptLlsAssignmentPost')->name('post-lms-student-attempt-assignment');
                Route::get('add-assignment/{sid}/{cid}/{secId?}', 'LMSController@addLmsAssignment')->name('get-add-assignment');
                Route::get('assigment-thankyou', 'LMSController@assignmentThankyou')->name('assignment-done');
                Route::get('edit-assignment/{id}/{sid}/{cid}/{secId}', 'LMSController@editAssignmentPage')->name('get-edit-assignment');
                Route::post('edit-assignment', 'LMSController@editAssignmentPage')->name('get-edit-assignment');
                Route::post('edit-assignment', 'LMSController@postEditAssignment')->name('post-edit-assignment');
                //homework
                Route::get('lms-homework/{sid}/{cid}/{secId?}', 'LMSController@lmsHomeworkList')->name('get-lms-student-homework');
                Route::get('add-lms-homework/{sid}/{cid}/{secId?}', 'LMSController@addLmsHomework')->name('get-add-lms-student-homework');
                Route::post('add-lms-homework', 'LMSController@saveLmsHomework')->name('post-lms-student-homework');
                Route::get('lms-homework-submit-list/{id}', 'LMSController@HomeworkSubmittedStudentList')->name('get-lms-homework-submit-list');
                Route::get('lms-homework-evaluate/{id}/{sId}', 'LMSController@homeworkEvaluate')->name('get-lms-homework-evaluate');
                Route::get('lms-homework-edit/{id}/{sid}/{cid}/{secId}', 'LMSController@editHomeworkPage')->name('get-lms-homework-edit');
                Route::post('lms-homework-edit', 'LMSController@postEditHomework')->name('post-lms-homework-edit');
                //workshop
                Route::get('lms-workshop/{sid}/{cid}/{secId?}', 'LMSController@lmsWorkshopList')->name('get-lms-student-workshop');
                Route::get('lms-workshop-attempt/{id}', 'LMSController@attemptWorkshop')->name('get-lms-student-workshop-attempt');
                Route::post('lms-workshop-attempt', 'LMSController@attemptWorkshopPost')->name('post-lms-student-workshop-attempt');
                Route::get('add-lms-workshop/{sid}/{cid}/{secId?}', 'LMSController@addWorkshop')->name('get-add-lms-workshop');
                Route::post('add-lms-workshop', 'LMSController@addWorkshopPost')->name('post-add-lms-workshop');
                Route::get('list-student-attempt-lms-workshop/{id}', 'LMSController@workshopStudentList')->name('get-list-student-attempt-lms-workshop');
                Route::get('lms-workshop-evaluate/{id}/{sId}', 'LMSController@workshopEvaluatePage')->name('get-lms-workshop-evaluate');
                Route::get('lms-workshop-edit/{id}/{sid}/{cid}/{secId}', 'LMSController@editWorkshopPage')->name('get-lms-workshop-edit');
                Route::post('lms-workshop-edit', 'LMSController@editWorkshopPost')->name('post-lms-workshop-edit');
                //discussion
                Route::get('lms-discussion/{sid}/{cid}/{secId?}', 'LMSController@lmsDiscussionPostPage')->name('get-lms-discussion');
                Route::get('lms-discussion-comment/{id}', 'LMSController@lmsPostsComment')->name('get-lms-discussion-comment');
                Route::get('add-post/{sid}/{cid}', 'LMSController@addLmsPost')->name('get-lms-add-post');
                Route::post('add-post', 'LMSController@saveLmsPost')->name('post-lms-add-post');
                Route::post('add-comment', 'LMSController@saveCommentLmsPost')->name('post-lms-add-comment');
                //quiz
                Route::get('lms-quiz/{sid}/{cid}/{secId?}', 'LMSController@lmsQuizList')->name('get-lms-lms-quiz');
                Route::get('lms-quiz-details/{id}', 'LMSController@singleQuizDetail')->name('get-lms-lms-quiz-details');
                Route::get('lms-quiz-start/{id}', 'LMSController@attemptLmsQuiz')->name('get-lms-quiz-start');
                Route::post('lms-quiz-attempt', 'LMSController@attemptQuiz')->name('post-lms-quiz-attempt');
                Route::get('lms-quiz-attempt-view/{id}/{std}', 'LMSController@attemptedQuizView')->name('get-lms-quiz-attempt-view');
                Route::get('lms-quiz-attempt-list/{id}', 'LMSController@studentListQuiz')->name('get-lms-quiz-attempt-list');
                Route::get('lms-quiz-attempt-evaluate/{id}/{sid}', 'LMSController@evaluateQuizTeacher')->name('get-lms-quiz-attempt-evaluate');
                Route::get('lms-quiz-complete/{qId}/{std}', 'LMSController@quizCompleted')->name('get-lms-quiz-complete');
                //student list
                Route::get('lms-student-calendar/{subjId}/{sectionId}/{classId}', 'LMSController@studentListLmsCalendar')->name('get-lms-student-calendar');
                Route::prefix('lms-student-calendar/{subjId}/{sectionId}')->group(function () {
                    Route::get('lms-student-list/{start}/{subId}/{secId}/{id}', 'LMSController@studentListLmsOnline')->name('get-lms-student-list');
                });
            });

            Route::group(['namespace' => 'Notification'], function () {

//                Route::patch('readat-notifications', 'NotificationController@readatNotifications')->name("readat-notifications");
//                Route::get('retrieve-notifications', 'NotificationController@retrieveNotifications')->name("retrieve-notifications");
                Route::get('notifications', 'NotificationController@allNotifications')->name('get-notifications');

            });

        });
    });

    Route::get('otp-send', 'Mobile\MobileController@sendOTP')->name('send-otp');
    Route::get('otp-confirm', 'Mobile\MobileController@confirmOTP')->name('confirm-otp');
    //Route::get('mobile-index', 'Mobile\MobileController@getIHomePage')->name('mob-home');
    Route::get('mobile-notifications', 'Mobile\MobileController@getNotification')->name('mob-notification');
    Route::get('mobile-notifications-details/{id}', 'Mobile\MobileController@getNotificationDetails')->name('mob-notification-details');

    Route::get('mobile-notifications-sms', 'Mobile\MobileController@getNotificationSMS')->name('mob-notification-sms');
    Route::get('mobile-notifications-details-sms/{id}', 'Mobile\MobileController@getNotificationDetailsSMS')->name('mob-notification-details-sms');

    Route::get('my-events', 'Mobile\MobileController@getEvents')->name('my-events');
    Route::get('my-events-details', 'Mobile\MobileController@getEventsDetails')->name('my-events-details');

//////////////////////////////// Parents Routes ///////////////////////////////////////
    Route::get('mobile-my-payments', 'Mobile\MobileController@getMyPayments')->name('mob-payments');
    Route::get('mobile-my-invoice', 'Mobile\MobileController@getMyInvoice')->name('mob-invoice');


//////////////////////////////// Students Routes ///////////////////////////////////////


    //////////////////////////// to do  calendar  ///////////////////////////////////////////////////////
    Route::get('check-my-attd', 'Mobile\MobileController@getMyAttendance')->name('check-attendance');


    //////////////////////////// Teacher Attendance ///////////////////////////////////////
    Route::get('take-student-attendance', 'Mobile\MobileController@takeStdAttendanceByTeacher')->name('take-attendance');
    Route::get('student-attendance', 'Mobile\MobileController@studentAttendanceByTeacher')->name('std-attendance');


    /////////////////////////////////////// LMS /////////////////////////////////////////////////


    ///////////////////////////////// FlipClass ////////////////////////////////////
    Route::get('start-learning', 'Mobile\MobileController@getLMS')->name('LMS-dash');
//        Route::get('lms-menu', 'Mobile\MobileController@getLMSMenu')->name('LMS-menu');
    Route::get('lms-flipclass', 'Mobile\MobileController@getFlipClass')->name('flip-class');
    Route::get('lms-flipclass-session', 'Mobile\MobileController@getFlipClassSession')->name('flip-class-session');
    Route::get('lms-video', 'Mobile\MobileController@getmobVideo')->name('mob-video');
    Route::get('lms-audio', 'Mobile\MobileController@getmobAudio')->name('mob-audio');
    Route::get('lms-ppt', 'Mobile\MobileController@getmobPPT')->name('mob-ppt');
    Route::get('lms-document', 'Mobile\MobileController@getmobDoc')->name('mob-doc');
    Route::get('lms-text', 'Mobile\MobileController@getmobText')->name('mob-text');


    /////////////////////////////// discussionsss //////////////////////////////
    Route::get('lms-discussion', 'Mobile\MobileController@LMSDiscuss')->name('lms-discuss');
    Route::get('lms-discussion-add-post', 'Mobile\MobileController@LMSAddPost')->name('add-post');
    Route::get('lms-discussion-edit-post', 'Mobile\MobileController@LMSEditPost')->name('edit-post');
    Route::get('lms-discussion-comments', 'Mobile\MobileController@LMSComments')->name('all-comments');
    Route::get('lms-discussion-edit-comment', 'Mobile\MobileController@LMSEditComment')->name('edit-comment');


    //////////////////////////////////  QUIZZZZ  /////////////////////////////////////
    Route::get('quiz-dash', 'Mobile\MobileController@quizDash')->name('get-quiz');
    Route::get('quiz-details', 'Mobile\MobileController@quizDetails')->name('quiz-details-page');
    Route::get('start-quiz', 'Mobile\MobileController@quizStart')->name('start-quizz');
    Route::get('quiz-thankyou', 'Mobile\MobileController@quizThankyou')->name('quizz-done');
    Route::get('quiz-view-results', 'Mobile\MobileController@quizViewResults')->name('view-results');
    Route::get('quiz-completed', 'Mobile\MobileController@quizCompDetails')->name('quiz-completed');
    Route::get('quiz-incompleted', 'Mobile\MobileController@quizInCompDetails')->name('quiz-incomplete');
    Route::get('quiz-ended', 'Mobile\MobileController@quizEnded')->name('quiz-end');


    /////////////////////////////// Check Quiz Player Lists by teacher ///////////////////
    Route::get('player-list', 'Mobile\MobileController@quizPlayedBy')->name('quiz-played');


    //////////////////////////////////  Assignment ///////////////////////////////////
//        Route::get('lms-assignment', 'Mobile\MobileController@LMSAssignment')->name('assignment-list');
    Route::get('do-assignment', 'Mobile\MobileController@LMSDoAssignment')->name('do-assignment');

    Route::get('completed-assignment', 'Mobile\MobileController@LMSCompletedAssignment')->name('completed-assignment');
    Route::get('assignment-submission-list', 'Mobile\MobileController@LMSAssignmentSubmissionList')->name('assignment-submission-list');

    //////////////////////////////////  Teacher  Create Assignment ///////////////////////////////////
    Route::get('teacher-add-assignment','Mobile\MobileController@AddAssignment')->name('add-assignment');
    Route::get('teacher-link-assignment','Mobile\MobileController@LinkAssignment')->name('link-assignment');
    Route::get('teacher-edit-assignment','Mobile\MobileController@EditAssignment')->name('tea-edit-assignment');
    Route::get('teacher-view-assignment','Mobile\MobileController@ViewAssignment')->name('view-assignment');

    ////////////////////////////////////// Student Homework //////////////////////////////////////////////

    ////////////////////////////////////// Homework //////////////////////////////////////////////
    Route::get('lms-view-homework','Mobile\MobileController@LMSHomework')->name('homework-list');
    Route::get('do-homework','Mobile\MobileController@LMSDoHomework')->name('do-homework');
    Route::get('homework-thankyou','Mobile\MobileController@homeworkThankyou')->name('homework-done');
    Route::get('completed-homework','Mobile\MobileController@LMSCompletedHomework')->name('completed-homework');
    Route::get('homework-submission-list','Mobile\MobileController@LMSHomeworkSubmissionList')->name('homework-submission-list');

    //////////////////////////////////  Teacher  Create Homework ///////////////////////////////////
    Route::get('teacher-add-homework','Mobile\MobileController@AddHomework')->name('add-homework');
    Route::get('teacher-edit-homework','Mobile\MobileController@EditHomework')->name('tea-edit-homework');
    Route::get('teacher-view-homework','Mobile\MobileController@ViewHomework')->name('view-homework');

    ////////////////////////////////////// Workshop //////////////////////////////////////////////
    Route::get('lms-view-workshop','Mobile\MobileController@LMSWorkshop')->name('workshop-list');
    Route::get('do-workshop','Mobile\MobileController@LMSDoWorkshop')->name('do-workshop');
    Route::get('workshop-thankyou','Mobile\MobileController@workshopThankyou')->name('workshop-done');
    Route::get('completed-workshop','Mobile\MobileController@LMSCompletedWorkshop')->name('completed-workshop');
    Route::get('workshop-submission-list','Mobile\MobileController@LMSWorkshopSubmissionList')->name('workshop-submission-list');

    //////////////////////////////////  Teacher  Create Workshop ///////////////////////////////////
    Route::get('teacher-add-workshop','Mobile\MobileController@AddWorkshop')->name('add-workshop');
    Route::get('teacher-link-workshop','Mobile\MobileController@LinkWorkshop')->name('link-workshop');
    Route::get('teacher-edit-workshop','Mobile\MobileController@EditWorkshop')->name('tea-edit-workshop');
    Route::get('teacher-view-workshop','Mobile\MobileController@ViewWorkshop')->name('view-workshop');



});




