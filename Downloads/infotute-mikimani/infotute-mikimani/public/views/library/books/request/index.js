
Vue.use(VAutocomplete.default);

let bookRequestData = {
        now                   : new Date(),
        hasBookInfo           : false,
        searchedBookList      : [],
        selectedBookRef       : null,
        bookItemTemplate      : bookItemTemplate,
        bookRefInputAttr      : {
                                    'placeholder': 'Enter Book Name, ID, category, author or publisher  to search'
                                },
        bookList              : [],
        bookCopyList          : [],
        bookCopy              : [],
        authorList            : [],
        bookAuthorList        : [],
        bookCopyAuthorList    : [],
        bookCurrentlyIssued   : [],
        bookDamageInfo        : [],
        bookWishList          : [],
        bookNeededOn          : '',
    };

let bookRequestComponent       =  {
        'v-autocomplete': window.VAutocomplete.default
    };

let bookRequestDiv = new Vue({
    el       : '#bookRequestDiv',
    data     : bookRequestData,
    component: bookRequestComponent,
    methods  : {

        //** For Book **//

        getBookRefLabel(item){
            if(item!= null)
                return item.name
        },

        updateBookRefItems(text){
            bookRequestData.searchedBookList = [];
            if(text.length >= 5){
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
                            bookRequestData.searchedBookList.push({
                                prefix : 'Book : ',
                                name : response.data.bookList[i].book_title,
                                type : 'book',
                                ref : response.data.bookList[i].book_id,
                            });
                        }
                    }
                    for(let i in response.data.bookCopyList){
                        if(response.data.bookCopyList.hasOwnProperty(i)){
                            bookRequestData.searchedBookList.push({
                                prefix : 'ID : ',
                                name : response.data.bookCopyList[i].book_copy_unique_id,
                                type : 'book_copy',
                                ref : response.data.bookCopyList[i].book_copy_unique_id,
                            });
                        }
                    }
                    for(let i in response.data.bookCategoryList){
                        if(response.data.bookCategoryList.hasOwnProperty(i)){
                            bookRequestData.searchedBookList.push({
                                prefix : 'Book Category : ',
                                name : response.data.bookCategoryList[i].book_cat_name,
                                type : 'book_category',
                                ref : response.data.bookCategoryList[i].book_cat_id,
                            });
                        }
                    }
                    for(let i in response.data.authorList){
                        if(response.data.authorList.hasOwnProperty(i)){
                            bookRequestData.searchedBookList.push({
                                prefix : 'Author : ',
                                name : response.data.authorList[i].a_name,
                                type : 'author',
                                ref : response.data.authorList[i].id,
                            });
                        }
                    }
                    for(let i in response.data.publisherList){
                        if(response.data.publisherList.hasOwnProperty(i)){
                            bookRequestData.searchedBookList.push({
                                prefix : 'Publisher : ',
                                name : response.data.publisherList[i].p_name,
                                type : 'publisher',
                                ref : response.data.publisherList[i].id,
                            });
                        }
                    }
                });
            }else{
                bookRequestData.searchedBookList = [{
                    'prefix':'',
                    'name':'No Result Found',
                    'type':'',
                    'ref':''
                }];
            }
        },

        showBookInfo(){
            let searchTerm = this.selectedBookRef.ref,
                refType = this.selectedBookRef.type;

            console.log(searchTerm,refType);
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
                bookRequestData.bookList = [];
                bookRequestData.bookAuthorList = [];
                bookRequestData.bookCopy = [];
                bookRequestData.authorList = [];
                // For Book
                if(results.bookList) {
                    for (let i in results.bookList) {
                        if (results.bookList.hasOwnProperty(i)) {
                            bookRequestData.bookList.push({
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
                                bookRequestData.bookAuthorList.push({
                                    bookId     : results.bookAuthorList[j].book_id,
                                    authorName : results.bookAuthorList[j].a_name
                                });
                            }
                        }
                    }
                    bookRequestData.hasBookInfo = true;
                }
                // For Book Copy
                if(results.bookCopyDetails){
                    bookRequestData.bookCopy.push({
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
                                bookRequestData.authorList.push({
                                    authorName: results.authorList[j].a_name
                                });
                            }
                        }
                    }
                    bookRequestData.hasBookInfo = true;
                }
            });
        },

        //** End For Book **//

        showBookActiveDamage(bookCopyId){
            axios({
                method : 'get',
                url    : fetchBookActiveDamageUrl,
                params : {
                    bookCopyId
                },
            }).then(response => {
                if(response.data.length){
                    bookRequestData.bookDamageInfo = response.data;
                }
            });
        },

        addBookToWishList(refId,refType){
            if(bookRequestData.bookNeededOn === ''){
                swal('Warning','Book needed on field is required.','warning');
                return false;
            }
            axios({
                method: 'post',
                url   : addBookToWishListUrl,
                data  : {
                            refId,
                            refType,
                            bookNeededOn : bookRequestData.bookNeededOn
                        }
            }).then(response => {
                let results = response.data;
                if(results.status === 'success'){
                    swal('Success',results.message,'success');
                    bookRequestDiv.refreshWishList();
                }else{
                    swal('Failed',results.message,'error');
                }
            });
        },

        refreshWishList(){
            axios({
                method : 'get',
                url    : fetchBookWishListUrl,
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
                            bookRequestData.bookWishList.push({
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

        removeBookFromWishList(bookId){
            console.log(bookId);
            axios({
                method : 'get',
                url    : removeBookFromWishListUrl,
                params : {
                    bookId
                }
            }).then(response => {
                let result = response.data;
                if(result.status === 'success'){
                    swal('Success',result.message,'success');
                    bookRequestDiv.refreshWishList();
                }else{
                    swal('Failed',result.message,'danger');
                }
            });
        }
    },
    created() {
        this.refreshWishList();
    },
    filters: {
        momentDateFormat: function (date) {
            return moment(date).utcOffset("+05:30").format('DD-MM-YYYY');
        },
        momentTimeFormat: function (date) {
            return moment(date).utcOffset("+05:30").format('h:mm a');
        },
        momentDateTimeFormat: function (date) {
            return moment(date).utcOffset("+05:30").format('DD-MM-YYYY, h:mm a');
            // return moment(date).format('MMMM Do YYYY, h:mm a');
        },
        addDayWithNow(days){
            return moment(bookRequestData.now).add(days ,'days').format('DD-MM-YYYY, h:mm a');
        }
    }
});
