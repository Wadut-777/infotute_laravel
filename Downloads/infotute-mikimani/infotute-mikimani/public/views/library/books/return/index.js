    Vue.use(VAutocomplete.default);
    Vue.component('date-picker',VueBootstrapDatetimePicker);

    // Using font-awesome 5 icons
    $.extend(true, $.fn.datetimepicker.defaults, {
        icons: {
            time     : 'far fa-clock',
            date     : 'far fa-calendar',
            up       : 'fas fa-arrow-up',
            down     : 'fas fa-arrow-down',
            previous : 'fas fa-chevron-left',
            next     : 'fas fa-chevron-right',
            today    : 'fas fa-calendar-check',
            clear    : 'far fa-trash-alt',
            close    : 'far fa-times-circle'
        }
    });

    var bookSearchForReturnData = {
        a : '',
        now                               : new Date(),
        dateTimePickerOptions             : {
                                        // https://momentjs.com/docs/#/displaying/
                                        format: 'DD-MM-YYYY h:mm a',
                                        // minDate: moment().utc().local()
        },
        // returnedOnChanged           : false,
        errors                            : {
                                            bookReturnForm:{
                                                returnedOn:''
                                            }
        },
        bookItemTemplate                  : bookItemTemplate,
        librarySettings                   : JSON.parse(librarySettings),
        searchedBookList                  : [],
        selectedBookRef                   : null,
        bookRefInputAttr                  : {
            'placeholder'                 : 'Enter Book ID to search'
        },
        hasMemberInfo                     : false,
        hasBookInfo                       : false,
        bookCopy                          : [],
        memberInfo                        : null,
        bookCopyIdHashed                  : null,
        memberIdHashed                    : null,
        memberTypeCard                    : null,
        memberUniqueId                    : null,
        memberId                          : null,
        memberName                        : null,
        memberContactNumber               : null,
        memberEmail                       : null,
        memberPhotoLink                   : null,
        bookIssueHistory                  : [],
        returnedBookCondition             : 'fair',
        penaltyOnBookCondition            : null,
        penaltyPaidForBookCondition       : null,
        remarksOnBookCondition            : null,
        penaltyOnBookConditionMessage     : null,
        overallPenalty                    : 0,
        sendBookForRepairOrSetAsAvailable : 'available',
        disQty       :  0,
        disType      :  'amount',
        bookPenalty      :  null,
    };

    let bookSearchForReturnDiv =  new Vue({
        el: '#bookSearchForReturnDiv',
        data: bookSearchForReturnData,
        component: {
            'v-autocomplete': window.VAutocomplete.default,
        },
        methods: {
            //** For Book **//
            getBookRefLabel(item){
                return item.name
            },

            updateBookRefItems(text){
                console.log(text);
                bookSearchForReturnData.searchedBookList = [];
                if(text.length >= 5){
                    // console.log('Searching ...');
                    axios({
                        method: 'get',
                        url: searchBookToReturnUrl,
                        params: {
                            searchTerm : text
                        },
                        responseType: 'json'
                    }).then(function (response) {
                        if(response.data.length){
                            bookSearchForReturnData.searchedBookList = response.data;
                        }else{

                            bookSearchForReturnData.searchedBookList = [{
                                'prefix'   : '',
                                'name'     : 'No Result Found',
                                'ref'      : ''
                            }];
                        }
                    });
                }else{
                    bookSearchForReturnData.searchedBookList = [{
                        'prefix'   : '',
                        'name'     : 'No Result Found',
                        'ref'      : '',
                    }];
                }
            },

            showBookNMemberInfo(){

                let bookCopyId = this.selectedBookRef.ref;
                axios({
                    method: 'get',
                    url: fetchBookInfoForReturnUrl,
                    params: {
                        bookCopyId : bookCopyId,
                    },
                    responseType: 'json'
                }).
                then(response => {
                    let results = response.data;
                    bookSearchForReturnData.bookCopy = [];
                    // For Book Copy
                    if(results.bookCopyDetails){
                        bookSearchForReturnData.bookCopy.push({
                            bookTitle        : results.bookCopyDetails.book_title,
                            bookCopyUId      : results.bookCopyDetails.book_copy_unique_id,
                            bookISBN         : results.bookCopyDetails.book_isbn,
                            bookCategoryName : results.bookCopyDetails.book_cat_name,
                            publisherName    : results.bookCopyDetails.p_name,
                            bookDescription  : results.bookCopyDetails.book_description,
                            bookCopyStatus   : results.bookCopyDetails.book_copy_status,
                            bookIdHashed     : results.bookCopyDetails.book_id_hashed,
                            bookCopyIdHashed : results.bookCopyDetails.book_copy_id_hashed,
                            bookAuthors      : results.bookAuthors,
                            issuedOn         : results.bookCopyDetails.issued_on,
                            shouldReturnOn   : results.bookCopyDetails.should_return_on,
                            issueUniqueId    : results.bookCopyDetails.bim_unique_id,
                            issueIdHashed    : results.bookCopyDetails.bi_id_hashed,
                            bookUnitPrice    : results.bookCopyDetails.book_unit_price,
                            bookPenalty      : results.bookCopyDetails.bookPenalty,
                            /*penaltyOnBookCondition      : results.bookCopyDetails.bookPenalty,*/

                        });
                        bookSearchForReturnData.hasBookInfo = true;
                      /*  console.log(results.bookCopyDetails.bookPenalty)*/
                    }

                    // For Member Info
                    if(results.memberDetails){
                        bookSearchForReturnData.memberTypeCard      = results.memberDetails.memberType;
                        bookSearchForReturnData.memberId            = results.memberDetails.memberId;
                        bookSearchForReturnData.memberUniqueId      = results.memberDetails.memberUniqueId;
                        bookSearchForReturnData.memberIdHashed      = results.memberDetails.memberIdHashed;
                        bookSearchForReturnData.memberName          = results.memberDetails.memberName;
                        bookSearchForReturnData.memberContactNumber = results.memberDetails.memberContactNumber;
                        bookSearchForReturnData.memberEmail         = results.memberDetails.memberEmail;
                        bookSearchForReturnData.memberPhotoLink     = results.memberDetails.memberPhotoLink;
                        bookSearchForReturnData.hasMemberInfo       = true;

                        bookSearchForReturnDiv.fetchBookIssueHistoryOfMember(bookSearchForReturnDiv.memberIdHashed);

                    }
                });
            },

            calculatePenaltyCurrentReturn(){
                let returnedBookCondition         = bookSearchForReturnData.returnedBookCondition,
                    librarySettings               = bookSearchForReturnData.librarySettings.common,
                    bookCopy                      = bookSearchForReturnData.bookCopy[0],
                    penaltyOnBookCondition        = 0.00,
                    penaltyOnBookConditionMessage = '',
                    memberType                    = bookSearchForReturnData.memberTypeCard.toLowerCase();

                if('teacher' in bookSearchForReturnData.librarySettings || 'student' in bookSearchForReturnData.librarySettings){
                    librarySettings               = bookSearchForReturnData.librarySettings[memberType];
                }

                switch (returnedBookCondition) {
                    case "damaged":
                        let damageCost = bookSearchForReturnDiv.returnPenaltyPercentOrInr(
                            librarySettings.bookDamagePenalty,
                            librarySettings.bookDamagePenaltyIn,
                            bookCopy.bookUnitPrice
                        );

                        penaltyOnBookCondition        = damageCost.penaltyOnBookCondition;
                        penaltyOnBookConditionMessage = damageCost.penaltyOnBookConditionMessage;
                        break;
                    case "lost":
                        let lostCost = bookSearchForReturnDiv.returnPenaltyPercentOrInr(
                            librarySettings.bookLostPenalty,
                            librarySettings.bookLostPenaltyIn,
                            bookCopy.bookUnitPrice
                        );

                        penaltyOnBookCondition        = lostCost.penaltyOnBookCondition;
                        penaltyOnBookConditionMessage = lostCost.penaltyOnBookConditionMessage;
                        break;
                    case "stolen":
                        let stolenCost = bookSearchForReturnDiv.returnPenaltyPercentOrInr(
                            librarySettings.bookStolenPenalty,
                            librarySettings.bookStolenPenaltyIn,
                            bookCopy.bookUnitPrice
                        );

                        penaltyOnBookCondition        = stolenCost.penaltyOnBookCondition;
                        penaltyOnBookConditionMessage = stolenCost.penaltyOnBookConditionMessage;
                        break;
                    default:
                        return false;
                }
                bookSearchForReturnData.penaltyOnBookCondition        = penaltyOnBookCondition;
                bookSearchForReturnData.penaltyOnBookConditionMessage = penaltyOnBookConditionMessage;
            },

            fetchBookIssueHistoryOfMember(memberId){
                axios({
                    method: 'get',
                    url  : fetchBookIssueHistoryOfMemberUrl,
                    params  : {
                        memberId: memberId
                    }
                }).then(response => {
                    bookSearchForReturnData.bookIssueHistory = [];
                    if(response.data.status !== 'fail'){
                        for(let x in response.data.bookIssueHistory){

                            if(response.data.bookIssueHistory.hasOwnProperty(x)){
                                bookSearchForReturnData.bookIssueHistory.push({
                                    bIMUId         : response.data.bookIssueHistory[x].bim_unique_id,
                                    bookTitle      : response.data.bookIssueHistory[x].book_title,
                                    bCUId          : response.data.bookIssueHistory[x].book_copy_unique_id,
                                    issueDate      : response.data.bookIssueHistory[x].book_issued_from,
                                    returnDate     : response.data.bookIssueHistory[x].book_issued_to,
                                    bookCopyStatus : response.data.bookIssueHistory[x].book_copy_status,
                                });
                            }
                        }
                    }
                });
            },

            checkBookReturnForm(e){

                // // check condition wise penalty
                // switch (this.returnedBookCondition) {
                //     case "damaged":
                //         break;
                //     case "lost":
                //         break;
                //     case "stolen":
                //         break;
                //     default:
                //         return true;
                // }
                // e.preventDefault();
            },

            returnPenaltyPercentOrInr(penalty,penaltyIn,bookUnitPrice){
                let penaltyOnBookCondition        = 0.00,
                    penaltyOnBookConditionMessage = '';
                if(penaltyIn === 'percent'){
                    let conditionCostPercent = parseFloat(penalty/100);
                    penaltyOnBookCondition = parseFloat(bookUnitPrice)*(conditionCostPercent);
                }else{
                    penaltyOnBookCondition = parseFloat(penalty);
                }
                penaltyOnBookConditionMessage = 'Book Unit price : '+bookUnitPrice+' INR, Penalty : '+penalty+' '+penaltyIn.toUpperCase();
                return {
                    penaltyOnBookCondition,
                    penaltyOnBookConditionMessage
                };
            },

            disableTimeSync(){
                this.returnedOnChanged = true;
            },

            ToggleBookIssueReturn: function (e) {
                if(e.target.value === 'issue'){
                    window.location.href = viewBookIssueUrl;
                }
                if(e.target.value === 'return'){
                    window.location.href = viewBookReturnUrl;
                }

            },

        },
        mounted(){
            // setInterval(() => {
            //     this.now = new Date();
            // },1000);
        },
        computed:{
            returnedOn(){
                // if(!this.returnedOnChanged){
                    return this.now
                // }
            },
            computedDiscountAmount(){
                let subTotal  = 0;
                if(this.returnedBookCondition !== 'fair') {
                    if (this.disType == "amount") {
                        subTotal = (this.penaltyOnBookCondition) - (this.disQty);
                    } else if (this.disType == "percentage") {
                        if (this.disQty > 100) {
                            alert('Percentage cant be greater then 100%');
                            //this.disType = 'amount';
                        } else {
                            subTotal = (this.penaltyOnBookCondition - (this.disQty / 100) * (this.penaltyOnBookCondition));
                        }
                    }
                }
               /* else {
                    if (this.disType == "amount") {
                        subTotal = this.bookCopy.bookPenalty;
                    } else if (this.disType == "percentage") {
                        if (this.disQty > 100) {
                            alert('Percentage cant be greater then 100%');
                            //this.disType = 'amount';
                        } else {
                            subTotal = (this.bookCopy.bookPenalty - (this.disQty / 100) * (this.this.bookCopy.bookPenalty));
                        }
                    }
                }*/
                return subTotal;
            },

            latePenalty(){
                if(this.bookCopy.length){
                    let now            = moment(this.now,'DD-MM-YYYY, h:mm a'),
                        shouldReturnOn = moment(this.bookCopy[0].shouldReturnOn,'YYYY-MM-DD hh:mm:ss'),
                        lateInHr       = now.diff(shouldReturnOn,'hours'),
                        lateInDays     = Math.ceil(lateInHr/24),
                        bookUnitPrice  = this.bookCopy.bookUnitPrice,
                        libSettings    = bookSearchForReturnData.librarySettings,
                        latePenalty    = 0.00;

                    if(lateInDays>0){
                        if(libSettings.penalty_in === 'percent'){
                            latePenalty = bookUnitPrice * (libSettings.penalty_per_day/100) * lateInDays;
                        }else{
                            latePenalty = libSettings.penalty_per_day * lateInDays;
                        }
                    }
                    return latePenalty;
                }
            }
        },
        filters: {
            momentDateFormat: function (date) {
                return moment(date).utcOffset("+05:30").format('Do MMMM YYYY');
            },
            momentTimeFormat: function (date) {
                return moment(date).utcOffset("+05:30").format('h:mm a');
            },
            momentDateTimeFormat: function (date) {
                return moment(date).utc().local().format('DD-MM-YYYY, h:mm a');
                // return moment(date).format('MMMM Do YYYY, h:mm a');
            },
            addDayWithNow(days){
                return moment(bookSearchForIssueData.now).add(days ,'days').format('DD-MM-YYYY, h:mm a');
            }
        },
    });
