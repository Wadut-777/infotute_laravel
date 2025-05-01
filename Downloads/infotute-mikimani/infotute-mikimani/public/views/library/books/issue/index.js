
Vue.use(VAutocomplete.default);

let bookSearchForIssueData = {
    now                   : new Date(),
    hasMemberInfo         : false,
    hasBookInfo           : false,
    loadingBookCopy       : true,
    memberIdToSearch      : null,
    searchedMemberIdList  : [],
    selectedMemberId      : null,
    librarySettings       : JSON.parse(librarySettings),
    memberIdItemTemplate  : memberIdItemTemplate,
    memberIdInputAttr     : {
        'placeholder': 'Enter Member ID to search'
    },
    memberTypeCard        : null,
    memberId              : null,
    memberUniqueId        : null,
    memberIdHashed        : null,
    memberName            : null,
    memberContactNumber   : null,
    memberEmail           : null,
    memberPhotoLink       : null,
    searchedBookList      : [],
    selectedBookRef       : null,
    bookItemTemplate      : bookItemTemplate,
    bookRefInputAttr      : {
        'placeholder': 'Enter Book Name, ID, category, author or publisher  to search'
    },
    bookList              : [],
    bookCopyList          : [],
    bookCopyListPaginated : [],
    bookCopyListPage      : 0,
    bookCopy              : [],
    authorList            : [],
    bookAuthorList        : [],
    bookCopyAuthorList    : [],
    bookIssueCart         : [],
    bookIssueRemark       : null,
    bookIssueHistory      : [],
    bookCurrentlyIssued   : [],
    bookDamageInfo        : [],
    bookWishList          : [],
};

let bookSearchForIssueDiv = new Vue({
    el: '#bookSearchForIssueDiv',
    data: bookSearchForIssueData,
    component: {
        'v-autocomplete': window.VAutocomplete.default
    },
    methods: {

        //** For Member **//

        getLabel (item) {
            if(item!= null)
                return item.memberId;
        },

        updateItems (text) {
            if(text.length >= 3 || /^\d{5}$/.test(text)){
                // console.log('Updating ...');
                axios({
                    method: 'get',
                    url: searchLibraryMemberUrl,
                    params: {
                        memberId : text
                    },
                    responseType: 'json'
                }).then(function (response) {
                    bookSearchForIssueData.searchedMemberIdList = response.data.memberIdList;
                });
            }else{
                bookSearchForIssueData.searchedMemberIdList = [{'memberId' : 'No Result Found !!!'}];
            }
        },

        showMemberInfo: function() {
            let memberId = this.selectedMemberId.memberId;
            axios({
                method      : 'get',
                url         : fetchMemberInfoUrl,
                responseType: 'json',
                params      : {
                    memberId: memberId
                }
            })
                .then(response => {

                    let results             = response.data,
                        bookWishList        = results.bookWishList,
                        bookIdWiseAuthorCSV = results.bookIdWiseAuthorCSV,
                        details             = results.details;

                    bookSearchForIssueData.memberTypeCard      = details.memberType;
                    bookSearchForIssueData.memberId            = details.memberId;
                    bookSearchForIssueData.memberIdHashed      = details.memberIdHashed;
                    bookSearchForIssueData.memberName          = details.memberName;
                    bookSearchForIssueData.memberContactNumber = details.memberContactNumber;
                    bookSearchForIssueData.memberEmail         = details.memberEmail;
                    bookSearchForIssueData.memberPhotoLink     = details.memberPhotoLink.length ? details.memberPhotoLink : details.memberDummyPhotoLink;
                    bookSearchForIssueData.memberUniqueId      = details.memberUniqueId;
                    bookSearchForIssueData.hasMemberInfo       = true;
                    console.log(bookSearchForIssueData.hasMemberInfo);

                    bookSearchForIssueDiv.refreshBookIssueCart(bookSearchForIssueData.memberIdHashed);
                    bookSearchForIssueDiv.fetchBookIssueHistoryOfMember(bookSearchForIssueData.memberIdHashed);

                    if(bookWishList.length){
                        bookSearchForIssueData.bookWishList = [];
                        for(let i in bookWishList){
                            if(bookWishList.hasOwnProperty(i)){
                                let authors = '';
                                if(bookIdWiseAuthorCSV.length){
                                    for(let j in bookIdWiseAuthorCSV) {
                                        if(bookIdWiseAuthorCSV.hasOwnProperty(j)){
                                            if(bookWishList[i].book_id_hashed === bookIdWiseAuthorCSV[j].bookIdHashed){
                                                authors = bookIdWiseAuthorCSV[j].authors;
                                            }
                                        }
                                    }
                                }
                                bookSearchForIssueData.bookWishList.push({
                                    'bookTitle'       : bookWishList[i].book_title,
                                    'publisherName'   : bookWishList[i].publisher_name,
                                    'bookAuthors'     : authors,
                                    'bookId'          : bookWishList[i].book_id,
                                    'bookCopyId'      : bookWishList[i].book_copy_id,
                                    'bookRequestedOn' : bookWishList[i].book_requested_on,
                                    'bookNeededOn'    : bookWishList[i].book_needed_on,
                                });
                            }
                        }
                    }
                });
        },

        //** Ends Member **//

        //** For Book **//

        getBookRefLabel(item){
            if(item!= null)
                return item.name
        },

        updateBookRefItems(text){
            console.log(text);
            bookSearchForIssueData.searchedBookList = [];
            if(text.length >= 3){
                // console.log('Searching ...');
                axios({
                    method: 'get',
                    url: searchBookToIssueUrl,
                    params: {
                        searchTerm : text
                    },
                    responseType: 'json'
                }).then(function (response) {
                    for(let i in response.data.bookList){
                        if(response.data.bookList.hasOwnProperty(i)){
                            bookSearchForIssueData.searchedBookList.push({
                                prefix : 'Book : ',
                                name : response.data.bookList[i].book_title,
                                type : 'book',
                                ref : response.data.bookList[i].book_id,
                            });
                        }
                    }
                    for(let i in response.data.bookCopyList){
                        if(response.data.bookCopyList.hasOwnProperty(i)){
                            bookSearchForIssueData.searchedBookList.push({
                                prefix : 'ID : ',
                                name : response.data.bookCopyList[i].book_copy_unique_id,
                                type : 'book_copy',
                                ref : response.data.bookCopyList[i].book_copy_unique_id,
                            });
                        }
                    }
                    for(let i in response.data.bookCategoryList){
                        if(response.data.bookCategoryList.hasOwnProperty(i)){
                            bookSearchForIssueData.searchedBookList.push({
                                prefix : 'Book Category : ',
                                name : response.data.bookCategoryList[i].book_cat_name,
                                type : 'book_category',
                                ref : response.data.bookCategoryList[i].book_cat_id,
                            });
                        }
                    }
                    for(let i in response.data.authorList){
                        if(response.data.authorList.hasOwnProperty(i)){
                            bookSearchForIssueData.searchedBookList.push({
                                prefix : 'Author : ',
                                name : response.data.authorList[i].a_name,
                                type : 'author',
                                ref : response.data.authorList[i].id,
                            });
                        }
                    }
                    for(let i in response.data.publisherList){
                        if(response.data.publisherList.hasOwnProperty(i)){
                            bookSearchForIssueData.searchedBookList.push({
                                prefix : 'Publisher : ',
                                name : response.data.publisherList[i].p_name,
                                type : 'publisher',
                                ref : response.data.publisherList[i].id,
                            });
                        }
                    }
                });
            }else{
                bookSearchForIssueData.searchedBookList = [{
                    'prefix':'',
                    'name':'No Result Found',
                    'type':'',
                    'ref':''
                }];
            }
        },

        showBookInfo(ss = null){
            console.log(ss);
             if(ss != null){
                 console.log('see');
                 searchTerm = ss;
                 refType = 'book';
             }
             else{
                 console.log('dont see me');
                 console.log(this.selectedBookRef.ref);
                 searchTerm = this.selectedBookRef.ref;
                 refType = this.selectedBookRef.type;
             }
            axios({
                method: 'get',
                url: fetchBookInfoUrl,
                params: {
                    searchTerm : searchTerm,
                    searchTermType: refType,
                },
                responseType: 'json'
            }).
            then(response => {
                let results = response.data;
                bookSearchForIssueData.bookList = [];
                bookSearchForIssueData.bookAuthorList = [];
                bookSearchForIssueData.bookCopy = [];
                bookSearchForIssueData.authorList = [];
                // For Book
                if(results.bookList) {
                    for (let i in results.bookList) {
                        if (results.bookList.hasOwnProperty(i)) {
                            bookSearchForIssueData.bookList.push({
                                bookId             : results.bookList[i].book_id,
                                bookTitle          : results.bookList[i].book_title,
                                bookCategory       : results.bookList[i].book_cat_name,
                                bookPublisher      : results.bookList[i].publisher_name,
                                bookIsbn           : results.bookList[i].book_isbn,
                                bookDescription    : results.bookList[i].book_description,
                                availableBookCount : results.bookList[i].available_book_count,
                                activeDamageCount  : results.bookList[i].active_damage_count,
                            });
                        }
                    }
                    if (results.bookAuthorList) {
                        for (let j in results.bookAuthorList) {
                            if (results.bookAuthorList.hasOwnProperty(j)) {
                                bookSearchForIssueData.bookAuthorList.push({
                                    bookId     : results.bookAuthorList[j].book_id,
                                    authorName : results.bookAuthorList[j].a_name
                                });
                            }
                        }
                    }
                    bookSearchForIssueData.hasBookInfo = true;
                }
                // For Book Copy
                if(results.bookCopyDetails){
                    bookSearchForIssueData.bookCopy.push({
                        bookTitle         : results.bookCopyDetails.book_title,
                        bookCopyUId       : results.bookCopyDetails.book_copy_unique_id,
                        bookISBN          : results.bookCopyDetails.book_isbn,
                        bookCategoryName  : results.bookCopyDetails.book_cat_name,
                        publisherName     : results.bookCopyDetails.p_name,
                        bookDescription   : results.bookCopyDetails.book_description,
                        bookCopyStatus    : results.bookCopyDetails.book_copy_status,
                        bookIdHashed      : results.bookCopyDetails.book_id,
                        bookCopyIdHashed  : results.bookCopyDetails.book_copy_id,
                        activeDamageCount : results.bookCopyDetails.active_damage_count,
                    });

                    if (results.authorList) {
                        for (let j in results.authorList) {
                            if (results.authorList.hasOwnProperty(j)) {
                                bookSearchForIssueData.authorList.push({
                                    authorName: results.authorList[j].a_name
                                });
                            }
                        }
                    }
                    bookSearchForIssueData.hasBookInfo = true;
                }
            });
        },



        loadBookCopyList(bookId){
            console.log('fefef');
            console.log(bookId);
            bookSearchForIssueData.loadingBookCopy = true;
            bookSearchForIssueData.bookCopyList = [];
            bookSearchForIssueData.bookCopyListPaginated = [];
            axios({
                method: 'get',
                url: fetchBookCopyListUrl,
                params:{
                    bookId:bookId
                },
                responseType: 'json'
            })
                .then(response => {
                    // bookSearchForIssueData.bookCopyListPrev = 0;
                    // bookSearchForIssueData.bookCopyListNext = 10;
                    bookSearchForIssueData.bookCopyListPage = 0;
                    let bookCopyList = response.data;
                    if(bookCopyList.length){
                        for(let a in bookCopyList){
                            if(bookCopyList.hasOwnProperty(a)){
                                bookSearchForIssueData.bookCopyList.push({
                                    bookCopyStatus    : bookCopyList[a].book_copy_status,
                                    bookCopyUId       : bookCopyList[a].book_copy_unique_id,
                                    bookCopyIdHashed  : bookCopyList[a].book_copy_id,
                                    activeDamageCount : bookCopyList[a].active_damage_count,
                                    bookCopyCondition : bookCopyList[a].book_copy_condition,
                                });
                            }
                        }
                        bookSearchForIssueData.bookCopyListPaginated = bookSearchForIssueData.bookCopyList.slice(0,10);
                        bookSearchForIssueData.loadingBookCopy = false;
                    }
                });
        },

        showPreviouslyPaginatedBookList(){
            if(bookSearchForIssueData.bookCopyListPage > 0){
                bookSearchForIssueData.bookCopyListPage--;
                let start = bookSearchForIssueData.bookCopyListPage*10;
                let end = start + 10;

                // if(start > 0){
                bookSearchForIssueData.bookCopyListPaginated = bookSearchForIssueData.bookCopyList.slice(start,end);
// console.log(start,end);
                bookSearchForIssueData.loadingBookCopy = false;
                // }
            }
        },

        showNextPaginatedBookList(){
            if(bookSearchForIssueData.bookCopyList.length > (bookSearchForIssueData.bookCopyListPage+1)*10){
                bookSearchForIssueData.bookCopyListPage++;
                let start = bookSearchForIssueData.bookCopyListPage*10;
                let end = start + 10;
                // console.log(start,end);
                if(start < bookSearchForIssueData.bookCopyList.length){
                    if(end < bookSearchForIssueData.bookCopyList.length){

                        bookSearchForIssueData.bookCopyListPaginated = bookSearchForIssueData.bookCopyList.slice(start,end);
                    }else{

                        bookSearchForIssueData.bookCopyListPaginated = bookSearchForIssueData.bookCopyList.slice(start);
                    }
                    // console.log(bookSearchForIssueData.bookCopyList);
                    // console.log(bookSearchForIssueData.bookCopyListPaginated);
                    bookSearchForIssueData.loadingBookCopy = false;
                }
            }
        },

        viewBookCopyInfo(){
            console.log('Updating ...');
        },

        //** End Book **//

        //** Cart **//

        addToCartCheck(bookCopyId){
            console.log(bookCopyId,bookSearchForIssueData.memberIdHashed,bookSearchForIssueData.memberTypeCard);
            if(this.selectedMemberId){
                axios({
                    method: 'get',
                    url: checkBookCopyMoreThanOne,
                    params: {
                        bookCopyId : bookCopyId,
                        memberId   : bookSearchForIssueData.memberIdHashed,
                        memberType : bookSearchForIssueData.memberTypeCard,
                    },
                })
                    .then(response => {
                        if(response.data.status === 'success'){
                            console.log(response.data.need);
                                this.addToCart(bookCopyId);
                        }else{

                            var chck = confirm('Someone else is interested in the book with higher priority. Do you want to overwrite it?');
                            if(chck === true)
                            {
                                this.addToCart(bookCopyId);
                            }
                            else
                            {
                                // swal('Failed' ,response.data.message, 'error');
                                alert(response.data.message);
                            }
                            // swal('Failed' ,response.data.message, 'error');
                        }
                    });
            }else{
                // swal('Warning','No member selected!!!','error');
                alert('No member selected');
            }
        },





        addToCart(bookCopyId){
            if(this.selectedMemberId){
                axios({
                    method: 'get',
                    url: addBookCopyToIssueCartUrl,
                    params: {
                        bookCopyId : bookCopyId,
                        memberId   : bookSearchForIssueData.memberIdHashed,
                        memberType : bookSearchForIssueData.memberTypeCard,
                    },
                })
                    .then(response => {
                        if(response.data.status === 'success'){
                            bookSearchForIssueDiv.refreshBookIssueCart(bookSearchForIssueData.memberIdHashed);
                            swal({
                                title: "Success",
                                text: response.data.message,
                                type: "success",
                                timer: 1000,
                                showConfirmButton: false
                            });
                        }else{
                            alert(response.data.message);
                            // swal('Failed' ,response.data.message, 'error');
                        }
                    });
            }else{
                alert('No member selected!!!');
                // swal('Warning','No member selected!!!','error');
            }
        },

        refreshBookIssueCart(memberIdHashed){
            if(memberIdHashed){
                axios({
                    method: 'get',
                    url: refreshBookIssueCartUrl,
                    params: {
                        memberId   : memberIdHashed,
                        memberType : bookSearchForIssueData.memberTypeCard,
                    },
                })
                    .then(response => {
                        if(response.data.bookIssueCart){
                            bookSearchForIssueData.bookIssueCart = response.data.bookIssueCart;
                        }
                    });
            }
        },

        issueBooksFromBookCart(){
            if(this.bookIssueCart.length){
                axios({
                    method: 'post',
                    url: issueBooksFromBookCartUrl,
                    params: {
                        _token : CSRFToken,
                        bookIssueCart   : bookSearchForIssueData.bookIssueCart,
                        bookIssueRemark : bookSearchForIssueData.bookIssueRemark,
                        memberId        : bookSearchForIssueData.memberIdHashed,
                        memberType      : bookSearchForIssueData.memberTypeCard,
                    },
                }).then(response => {
                    let errors = response.data.errors ? JSON.parse(response.data.errors):null,
                        errorsToShow = [],
                        errorsToShow1 = [],
                        errorsToShow2 = [],
                        errorsToShow3 = [],
                        errorsToShow4 = [],
                        errorsToShow5 = [];
                    if(errors){
                        if(errors.book_copy_id){
                            errorsToShow1 = bookSearchForIssueDiv.getErrorList(errors.book_copy_id);
                        }
                        if(errors.bic_id){
                            errorsToShow2 = bookSearchForIssueDiv.getErrorList(errors.bic_id);
                        }
                        if(errors.book_copy_unique_id){
                            errorsToShow3 = bookSearchForIssueDiv.getErrorList(errors.book_copy_unique_id);
                        }
                        if(errors.returnDate){
                            errorsToShow4 = bookSearchForIssueDiv.getErrorList(errors.returnDate);
                        }

                        errorsToShow = errorsToShow.concat(
                            errorsToShow1,
                            errorsToShow2,
                            errorsToShow3,
                            errorsToShow4
                        );

                        swal({
                            title: "Errors!",
                            text: errorsToShow.join('\n'),
                            type: "warning",
                        });
                    }
                    if(response.data.status === 'success'){
                        bookSearchForIssueDiv.refreshBookIssueCart(bookSearchForIssueData.memberIdHashed);
                        bookSearchForIssueDiv.fetchBookIssueHistoryOfMember(bookSearchForIssueData.memberIdHashed);

                        swal({
                            title: "Success",
                            text: response.data.message,
                            type: "success",
                        });
                    }else{
                        swal({
                            title: "Failed!",
                            text: response.data.message,
                            type: "error",
                        });
                    }
                });
            }
        },

        fetchBookIssueHistoryOfMember(memberId){
            axios({
                method: 'get',
                url  : fetchBookIssueHistoryOfMemberUrl,
                params  : {
                    memberId: bookSearchForIssueData.memberIdHashed
                }
            }).then(response => {
                bookSearchForIssueData.bookIssueHistory = [];
                if(response.data.status !== 'fail'){
                    for(let x in response.data.bookIssueHistory){

                        if(response.data.bookIssueHistory.hasOwnProperty(x)){
                            bookSearchForIssueData.bookIssueHistory.push({
                                bIMUId     : response.data.bookIssueHistory[x].bim_unique_id,
                                bookTitle  : response.data.bookIssueHistory[x].book_title,
                                bCUId      : response.data.bookIssueHistory[x].book_copy_unique_id,
                                issueDate  : response.data.bookIssueHistory[x].book_issued_from,
                                returnDate : response.data.bookIssueHistory[x].book_issued_to,
                                bookCopyStatus : response.data.bookIssueHistory[x].book_copy_status,
                            });
                        }
                    }
                }
            });
        },

        showBookActiveDamage(bookCopyId){
            axios({
                method : 'get',
                url    : fetchBookActiveDamageUrl,
                params : {
                    bookCopyId
                },
            }).then(response => {
                if(response.data.length){
                    bookSearchForIssueData.bookDamageInfo = response.data;
                }
            });
        },

        getErrorList(errors){
            let x = [];
            for(let i=0; i<errors.length;i++){
                x.push(errors[i]);
            }
            return x;
        },

        removeBookCopyFromCart(bicId){
            if(bicId){
                axios({
                    method: 'get',
                    url: removeBookFromCartUrl,
                    params: {
                        bicId
                    },
                })
                    .then(response => {
                        bookSearchForIssueDiv.refreshBookIssueCart(bookSearchForIssueData.memberIdHashed);
                    });
            }
        },

        //** Cart **//

        ToggleBookIssueReturn: function (e) {
            if(e.target.value === 'issue'){
                window.location.href = viewBookIssueUrl;
            }
            if(e.target.value === 'return'){
                window.location.href = viewBookReturnUrl;
            }

        },

        searchMemberIdList: function () {
            //console.log($(bookSearchForIssueDiv.$refs.memberIdToSearch));
            //if(bookSearchForIssueData.memberIdToSearch.length >= 3 || /\d{3}/.test(bookSearchForIssueData.memberIdToSearch)){
            if(bookSearchForIssueData.memberIdToSearch.length >= 3 ){
                axios({
                    method: 'get',
                    url: searchLibraryMemberUrl,
                    params: {
                        memberId: bookSearchForIssueData.memberIdToSearch
                    }
                })
                    .then(response => {
                        bookSearchForIssueData.searchedMemberIdList = response.data.memberIdList;

                    })
            }else{
                bookSearchForIssueData.searchedMemberIdList = ['No Result Found !!!'];
            }
        },

        fillToInputResult: function(){
            console.log('ok filled');
        },

        showSearchedMemberContent: function () {

        },

        //** wishlist **//

        refreshWishList(){
            console.log('see');
            axios({
                method : 'get',
                url    : fetchBookWishListUrl,
                params : {
                    memberUniqueId : bookSearchForIssueData.memberUniqueId,
                }
            }).then(response => {
                let results             = response.data,
                    bookWishList        = results.bookWishList,
                    bookIdWiseAuthorCSV = results.bookIdWiseAuthorCSV;

                if(bookWishList.length){
                    bookRequestData.bookWishList = [];
                    for(let i in bookWishList){
                        if(bookWishList.hasOwnProperty(i)){
                            let authors = '';
                            if(bookIdWiseAuthorCSV.length){
                                for(let j in bookIdWiseAuthorCSV) {
                                    if(bookIdWiseAuthorCSV.hasOwnProperty(j)){
                                        if(bookWishList[i].book_id_hashed === bookIdWiseAuthorCSV[j].bookIdHashed){
                                            authors = bookIdWiseAuthorCSV[j].authors;
                                        }
                                    }
                                }
                            }
                            bookSearchForIssueData.bookWishList.push({
                                'bookTitle'       : bookWishList[i].book_title,
                                'publisherName'   : bookWishList[i].publisher_name,
                                'bookAuthors'     : authors,
                                'bookId'          : bookWishList[i].book_id_hashed,
                                'bookCopyId'      : bookWishList[i].book_copy_id_hashed,
                                'bookRequestedOn' : bookWishList[i].book_requested_on,
                                'bookNeededOn'    : bookWishList[i].book_needed_on,
                            });
                        }
                    }
                }
            });
        },

    },
    filters: {
        momentDateFormat: function (date) {
            return moment(date).utcOffset("+05:30").format('Do MMMM YYYY');
        },
        momentTimeFormat: function (date) {
            return moment(date).utcOffset("+05:30").format('h:mm a');
        },
        momentDateTimeFormat: function (date) {
            return moment(date).utcOffset("+05:30").format('DD-MM-YYYY, h:mm a');
            // return moment(date).format('MMMM Do YYYY, h:mm a');
        },
        addDayWithNow(days){
            return moment(bookSearchForIssueData.now).add(days ,'days').format('DD-MM-YYYY, h:mm a');
        }
    }
});
