
    let dataForAddStockModalForm = {
        bookDiscount: 0,
        bookQuantity: 0,
        bookUnitPrice: 0,
        discountAmount: 0,
        unitPriceWithDiscount: 0,
        bookDiscountInOption: 'percent',
        totalStockPrice: 0,
        bookTitle:'',
        bookVendor:'',
        bookCopyUniqueIdPrefixPH:'',
    };

    let addStockModalFormDiv = new Vue({

        el: '#addStockModalFormDiv',

        data: dataForAddStockModalForm,

        methods:{

            resetData: function(){
                this.bookDiscount = 0;
                this.bookQuantity = 0;
                this.bookUnitPrice = 0;
                this.discountAmount = 0;
                this.unitPriceWithDiscount = 0;
                this.bookDiscountInOption = 'percent';
                this.totalStockPrice = 0;

            },

            checkNChangeBookDiscount: function(event){
                if(event.target.value === 'percent' && this.bookDiscountInOption === 'percent' &&  this.bookDiscount > 100){
                    swal("Warning!", "Percentage cannot be greater than 100!", "warning");
                    this.bookDiscount = this.bookDiscount.slice(0,2);
                }
                this.calculateTotalPrice();
            },

            checkDiscountType: function (event) {
                if(this.bookDiscountInOption === 'percent' && event.target.value > 100){
                    swal("Warning!", "Percentage cannot be greater than 100!", "warning");
                    event.target.value = 0;
                    this.bookDiscount = 0;
                    this.calculateTotalPrice();
                }
            },

            changeToNumber: function(event){
                let dataValue = event.target.attributes.name.value;

                if(parseFloat(event.target.value)){
                    event.target.value = parseFloat(event.target.value);

                    if(dataValue){
                        this._data[dataValue] = parseFloat(event.target.value);
                    }
                }else{
                    if(dataValue){
                        this._data[dataValue] = 0;
                    }
                    event.target.value = 0;
                }
            },

            calculateTotalPrice: function(){
                let totalStockPrice = 0;
                if(this.bookDiscount < 100){

                    if(this.bookDiscountInOption === 'percent'){
                        this.discountAmount = parseFloat(this.bookUnitPrice) * parseFloat(this.bookDiscount)/100;
                        this.unitPriceWithDiscount = parseFloat(this.bookUnitPrice) - parseFloat(this.discountAmount);
                        totalStockPrice = parseInt(this.bookQuantity) * parseFloat(this.unitPriceWithDiscount);
                    }else if(this.bookDiscountInOption === 'inr'){
                        this.discountAmount = this.bookDiscount;
                        totalStockPrice =  parseInt(this.bookQuantity) * parseFloat(this.bookUnitPrice) - this.discountAmount;
                    }else{
                        this.discountAmount = 0;
                        totalStockPrice = parseInt(this.bookQuantity) * parseFloat(this.bookUnitPrice)
                    }
                }
                return this.totalStockPrice = totalStockPrice ? totalStockPrice.toFixed(2) : 0;
            },

            showDefaultUniqueIdPrefix: function (event) {
                let bookTitleRef = this.$refs.bookTitle,
                    bookTitle = (bookTitleRef.options[bookTitleRef.selectedIndex].value) ? bookTitleRef.options[bookTitleRef.selectedIndex].text : '',
                    bookVendorRef = this.$refs.bookVendor,
                    bookVendor = (bookVendorRef.options[bookVendorRef.selectedIndex].value) ? bookVendorRef.options[bookVendorRef.selectedIndex].text : '';
                if(bookTitle === '' || bookVendor === ''){
                    this.bookCopyUniqueIdPrefixPH = 'Default prefix: book title or vendor not selected';
                }else{
                    this.bookCopyUniqueIdPrefixPH = 'Default prefix: '+this.compressSentence(bookTitle)+'/'+this.compressSentence(bookVendor)+'/XXXXX/'+moment().format('DD/MM/YYYY');
                }
                console.log(this.bookCopyUniqueIdPrefixPH);
            },
            onBookStockModalClose: function(){
                this.$refs.currentStockCount.innerText = '';
                $(this.$refs.bookCopyUniqueIdPrefixParent).show();
            },
            checkNShowBookStockQuantity: function(event){
                let bookRef = event.target.value,
                    url = event.target.getAttribute('data-url').replace(':bookRef',bookRef);
                axios.get(url)
                    .then((response) => {
                        if(response.data.status === 'success'){
                            let bookCopyQuantity = response.data.bookCopiesCount
                            this.$refs.currentStockCount.innerText = '( current stock: '+bookCopyQuantity+')';
                        }
                    })
                    .catch(function (error) {
                        // handle error
                        console.log(error);
                    })
                    .finally(function (data) {
                        // always executed
                    });
            },
            compressSentence: function (sentence) {
                let op = '',
                    sentenceSplit = sentence.split(' ');
                for (let i in sentenceSplit){
                    if(sentenceSplit.hasOwnProperty(i))
                        op += sentenceSplit[i].charAt(0).toUpperCase();
                }
                return op;
            },

            removeWhiteSpace: function(event){
                return event.target.value = event.target.value.replace(/[\s]/g, '');
            }
        },
        mounted(){
            $(this.$refs.addBookStockModal).on("hidden.bs.modal", this.onBookStockModalClose);
            // $('.select2').select2();

        },
        filters: {

        }

    });

    function openBookStockModal(event, bsRef, totalStock){
        $('#bookCopyUniqueIdPrefixParent').hide();
        $('#bookTitle').val(bsRef);
        $('#currentStockCount').text('( current stock: '+totalStock+')');
        $('#addBookStockModal').modal('show');
    }

    // $(document).ready(function() {
    //     $('.select2').select2();
    // });
