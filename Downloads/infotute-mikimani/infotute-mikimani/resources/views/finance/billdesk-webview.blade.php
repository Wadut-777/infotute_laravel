<!DOCTYPE html>
<html lang="en">
<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<head>
    <meta charset="UTF-8">
    <title>Billdesk Webview</title>
</head>
<body>


<script type="module" src="https://pay.billdesk.com/jssdk/v1/dist/billdesksdk/billdesksdk.esm.js"></script>
<script nomodule="" src="https://pay.billdesk.com/jssdk/v1/dist/billdesksdk.js"></script>
<link href="https://pay.billdesk.com/jssdk/v1/dist/billdesksdk/billdesksdk.css" rel="stylesheet">
<script>

    var flow_config = {
        merchantId: '{{$merchantId}}',
        bdOrderId: '{{$bdorderid}}',
        authToken: '{{$authorization_token}}',
        childWindow: true,
        returnUrl: '{{$returnUrl}}',
        retryCount: 3,
        prefs: {
            "payment_categories": ["card", "emi", "nb", "upi", "wallets","qr", "gpay"],
            "allowed_bins": ["459150", "525211"]
        },
        netBanking:{
            "showPopularBanks" : "Y",
            "popularBanks": ["Kotak Bank"," AXIS Bank [Retail]"]
        }
    }
    var responseHandler = function (txn) {
        console.log("callback received status:: ",txn.status)
        console.log("callback received response:: ",txn.response)
    }
    var theme_config = {
        sdkPrimaryColor: "#69068a",
        sdkAccentColor: "#cf5df5",
        sdkBackgroundColor: "#f2caff",
        sdkBannerColor: "#982cbb"
    }
    var config = {
        responseHandler: responseHandler,
        merchantLogo: "data:image/png;base64:eqwewqesddhgjdxsc==",
        flowConfig: flow_config,
        flowType: "payments",
        themeConfig: theme_config
    }
    window.loadBillDeskSdk(config);

</script>

</body>

</html>
