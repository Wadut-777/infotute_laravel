/**
 * @license Copyright (c) 2003-2019, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see https://ckeditor.com/legal/ckeditor-oss-license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
    config.extraPlugins = 'filebrowser';
    config.extraPlugins = 'image';
    config.extraPlugins = 'image2';
    config.extraPlugins = 'imagebase';
    config.extraPlugins = 'imagebrowser';
    config.extraPlugins = 'imagepaste';
    config.extraPlugins = 'imageresize';
    config.extraPlugins = 'imageresponsive';
    config.extraPlugins = 'imageuploader';
    config.extraPlugins = 'imagebrowse';
    config.extraPlugins = 'imageload';
    filebrowserUploadUrl  =  "base64";

    //config.removePlugins = 'Print';

    /*config.extraPlugins = 'bgimage';
    config.allowedContent = 'div{*}'; // this is important*/

    config.filebrowserUploadMethod = 'form';
    config.extraPlugins = 'dropler';

    config.extraPlugins = 'dialogui';
    config.extraPlugins = 'dialog';
    config.extraPlugins = 'table';
    config.extraPlugins = 'tableresize';
    config.extraPlugins = 'tabletools';

    config.extraPlugins = 'clipboard';
    config.extraPlugins = 'notification';
    config.extraPlugins = 'toolbar';
    config.extraPlugins = 'button';

    config.extraPlugins = 'pastebase64';




    //config.removeDialogTabs = 'image:info;image:advanced;image:Link';

    config.filebrowserBrowseUrl         = '/kcfinder/browse.php?opener=ckeditor&type=files';
    config.filebrowserImageBrowseUrl    = '/kcfinder/browse.php?opener=ckeditor&type=images';
    config.filebrowserFlashBrowseUrl    = '/kcfinder/browse.php?opener=ckeditor&type=flash';
    config.filebrowserUploadUrl         = '/kcfinder/upload.php?opener=ckeditor&type=files';
    config.filebrowserImageUploadUrl    = '/kcfinder/upload.php?opener=ckeditor&type=images';
    config.filebrowserFlashUploadUrl    = '/kcfinder/upload.php?opener=ckeditor&type=flash';

};
