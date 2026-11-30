<!DOCTYPE html>
<html>

<head>
    <title>{{ env('APP_NAME') }}</title>
</head>

<body style="">
<p style="">Hi, {{ ucfirst($name) }}</p>
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; background-color: #ffffff; border-radius: 8px; text-align: center;">
        <p style="font-size: 15px; margin: 8px 0 30px 0; line-height: 24px;">
            Your IVIEW account has been created, and you can login with the following credentials.
            <br>
            User Id: {{$emailId}}<br>
            Password: {{$password}}
        </p>
        <a href="https://iview.hepl.com/login" target="_blank"
                    rel="noopener noreferrer" data-auth="NotApplicable"
                    style="color:white;font-size:14px;font-weight:500;text-transform:uppercase;background-color:#007BFF;display:inline-block;border-radius:3px;margin-top:24px;padding:10px 12px;"
                    data-linkindex="0">Click here to login</a>
       
        <p style="font-size: 15px; margin: 8px 0 30px 0; line-height: 24px;">
            Note: If you have already received this email, please disregard it. There is no need to respond to this auto-generated email. If you need assistance logging in or have any questions, please get in touch with the IT-Team.
        </p>

        <p style="text-align: center;">******</p>

    </div>

</body>


</html>
