<!DOCTYPE html>
<html>

<head>
    <title>{{ env('APP_NAME') }}</title>
</head>

<body style="background-color: #00000012;">
     <table border='0' width="100%">
        <thead>
            <tr>
                <th colspan="5">
                    <center>
                        <img src="{{ asset('images/fix.svg') }}" alt="iview"
                        >
                     </center>
                </th>
            </tr>
            <tr>
                <th colspan="5"><br></th>
            </tr>
            <tr>
                <th colspan="5"> <b>{{ env('APP_NAME') }}</b> </th>
            </tr>
            <tr>
                <th colspan="5"><br></th>
            </tr>
           
            <td style="padding:40px;">
                <table align="center" width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tbody>
                        <tr>
                            <td>
                                <h1 style="color:#007BFF;font-size:32px;font-weight:400;margin:0;">
                                    Hi,{{ $assigned_by }}</h1>
                                <p style="font-size:15px;margin:8px 0 30px 0;line-height:24px;">You have received an
                                    approval request is <span style="color:red">Rejected<span> <b></b> from </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <table align="center" width="100%" border="0" cellspacing="0" cellpadding="0">
                                    <tbody>
                                        <tr
                                            style="display:block;margin-bottom:26px;padding-bottom:29px;border-bottom:1px solid #EBEBEB;">
                                            <td width="84"><a
                                                    style="text-align:center;display:block;width:64px;height:64px;"><img
                                                        data-imagetype="External"
                                                        src="https://dl.dropboxusercontent.com/s/eqvlu1ajzivz1hp/user128x128.png?dl=0"
                                                        height="50" alt="Profile Picture" style="border-radius:50%;">
                                                </a></td>
                                            <td style="vertical-align:top;">
                                                <h3
                                                    style="color:#4D4D4D;font-size:20px;font-weight:400;margin-top:0;margin-bottom:3px;line-height:30px;">
                                                    {{ ucfirst($user_name) }} </h3><span
                                                    style="color:#5C5C5C;font-size:16px;">Request for Change</span><br
                                                    aria-hidden="true">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <a href="https://iview.hepl.com/home" target="_blank"
                    rel="noopener noreferrer" data-auth="NotApplicable"
                    style="color:white;font-size:14px;font-weight:500;text-transform:uppercase;background-color:#007BFF;display:inline-block;border-radius:3px;margin-top:24px;padding:10px 12px;"
                    data-linkindex="0">Click here to verify and view the Request</a>
            </td>
        </thead>
    </table>
    <br><br> <br>
    Note : This is auto generated Mail, so no need to reply. If you have any queries or facing any difficulties to log
    in please contact Admin
    <p style="text-align: center;">******</p>
</body>

</html>
