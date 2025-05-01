<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html>
<head>
    <title>[{email-subject}]</title>
</head>
<body>
<table class="container-wrapper" style="background-color:#eaeaea; text-align:center; width:100%">
    <tbody>
    <tr>
        <td>
            <table class="container" style="background-color:white; border-bottom:2px solid #bd4046; border-top:1px solid #bd4046; color:#544d4d; font-family:helvetica; font-size:13px; margin:50px 10% 20px 10%; padding:15px 10px; text-align:left; width:calc(100% - 20%)">
                <tbody>
                <tr>
                    <td>
                        <table style="color:#d73535; font-size:25px; font-weight:500; padding:10px 0 15px; text-align:center; width:100%">
                            <tbody>
                            <tr>
                                <td><img class="inst-logo" src="http://placehold.it/55" style="height:55px; width:55px" />
                                    <table style="display:inline-table; padding-top:9px; vertical-align:top">
                                        <tbody>
                                        <tr>
                                            <td>
                                               {{$inst_name}}
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="line-height:25px; padding:5px 0">
                            <tbody>
                            <tr>
                                <td>Hi <strong>[#username]</strong>,<br />
                                    <br />
                                    <strong>[#inst-name]</strong> has invited you to login to your dedicated portal. From your dedicated portal you&#39;ll be able to manage and collaborate on all aspects of learning.<br />
                                    <br />
                                    Here is your login details.
                                    <hr /> Sign-in URL: <a href="[#inst-url]">[#inst-url]</a><br />
                                    Username: <strong>[#username]</strong><br />
                                    Password: <strong>[#password]</strong><br />
                                    <a href="[#inst_url]" style="background-color: #D55258; color: white; text-decoration: none; padding: 10px 25px; border-radius: 2px; line-height:45px;">Login</a>

                                    <hr /><br />
                                    You can change your username or password after you login and visiting <strong>Settings &gt; Edit Profile</strong>.</td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="padding:30px 0 10px">
                            <tbody>
                            <tr>
                                <td>Thanks!<br />
                                    [#inst-name] Admin</td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>
