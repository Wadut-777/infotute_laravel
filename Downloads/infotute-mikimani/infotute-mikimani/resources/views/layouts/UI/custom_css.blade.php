{{--body{
    background-color:#cae2b3;
}--}}
.card-header{
    border-bottom: 1px solid #eae9e9;
}
.field-disabled {
border: none;
padding-left: 7px;
background-color: white;
}

.horizontalMenucontainer {
background-size: cover;
overflow: initial;
background-attachment: fixed;
background-position: 57% 0;
background-repeat: no-repeat;
}


{{--tags--}}
.tag {
font-size: 8px;
padding: 0px 4px;
}


{{--tooltip--}}

[class^="tooltip"] {
position: relative;
}

[class^="tooltip"]:after {
opacity: 0;
visibility: hidden;
position: absolute;
content: attr(data-tooltip);
padding: 6px 10px;
top: 1.4em;
left: 50%;
-webkit-transform: translateX(-50%) translateY(-2px);
transform: translateX(-50%) translateY(-2px);
background: grey;
color: white;
white-space: nowrap;
z-index: 2;
border-radius: 2px;
-webkit-transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), -webkit-transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), -webkit-transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), -webkit-transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
}

[class^="tooltip"]:hover:after {
display: block;
opacity: 1;
visibility: visible;
-webkit-transform: translateX(-50%) translateY(0);
transform: translateX(-50%) translateY(0);
}

.tooltip--left:after {
top: -4px;
left: 0;
-webkit-transform: translateX(-112%) translateY(0);
transform: translateX(-112%) translateY(0);
}
.tooltip--left:hover:after {
-webkit-transform: translateX(-110%) translateY(0);
transform: translateX(-110%) translateY(0);
}

.tooltip--right:after {
top: -4px;
left: 100%;
-webkit-transform: translateX(12%) translateY(0);
transform: translateX(12%) translateY(0);
}
.tooltip--right:hover:after {
-webkit-transform: translateX(10%) translateY(0);
transform: translateX(10%) translateY(0);
}

.tooltip--triangle:before {
content: '';
width: 0;
height: 0;
border-left: solid 5px transparent;
border-right: solid 5px transparent;
border-bottom: solid 5px grey;
opacity: 0;
visibility: hidden;
position: absolute;
-webkit-transform: translateX(-50%) translateY(-2px);
transform: translateX(-50%) translateY(-2px);
top: 1.1em;
left: 50%;
-webkit-transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), -webkit-transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), -webkit-transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
transition: opacity 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1), -webkit-transform 0.2s cubic-bezier(0.64, 0.09, 0.08, 1);
z-index: 3;
}

.tooltip--triangle:hover:before {
display: block;
opacity: 1;
visibility: visible;
-webkit-transform: translateX(-50%) translateY(0);
transform: translateX(-50%) translateY(0);
}


::placeholder {
    color: red;
    opacity: 1; /* Firefox */
}

:-ms-input-placeholder { /* Internet Explorer 10-11 */
    color: red;
}

::-ms-input-placeholder { /* Microsoft Edge */
    color: red;
}

.card-header{
    display:block;
}

{{--datepicker--}}

.datepicker {
z-index: 1600 !important; /* has to be larger than 1050 */
}

{{--SWEETALERT TOAST--}}

{{--.swal2-popup.swal2-toast .swal2-title {--}}
{{--flex-grow: 1;--}}
{{--justify-content: flex-start;--}}
{{--margin: 0.6em;--}}
{{--font-size: 1em;--}}
{{--color: white;--}}
{{--}--}}
{{--.swal2-popup swal2-toast swal2-icon-success swal2-show--}}
{{--{--}}
{{--background: green!important;--}}
{{--}--}}
{{--.swal2-icon-error--}}
{{--{--}}
{{--background: #D50000!important;--}}
{{--}--}}
{{--.swal2-error-fix--}}
{{--{--}}
{{--background: #D50000!important;--}}
{{--}--}}
{{--.swal2-success-circular-line-right--}}
{{--{--}}
{{--background: green!important;--}}
{{--}--}}
{{--.swal2-success-circular-line-left--}}
{{--{--}}
{{--background: green!important;--}}
{{--}--}}



.page-header {
display: -ms-flexbox;
display: flex;
-ms-flex-align: center;
align-items: center;
margin: 0.5rem 0 0.5rem;
-ms-flex-wrap: wrap;
justify-content: space-between;
padding: 0;
border-radius: 7px;
position: relative;
margin-bottom: 18px;
min-height: 50px;
{{--margin-top: 12px;--}}
}

.form-control:disabled, .form-control[readonly] {
background-color: white;
opacity: 1;
}

{{--.modal-footer{
    border-top-width: 1px;
    border-top-style: solid;
    border-bottom-color:    #000000;
}--}}
.select2 {
width:100%!important;
}

{{--.content-area{
    margin-top:3%;
}--}}
.page-main{
    margin-top:4%;
}


.horizontalMenucontainer
{
overflow:auto;
}
