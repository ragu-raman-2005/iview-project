<!DOCTYPE html>
<html>

<head>
    <title>i-view Ticketing Tool</title>
</head>

<body style="background-color: #fff;">


        Dear {{ ucfirst($name) }}, <br><br>
    <table border='0' width="100%">
        <thead>
            <tr>
                <th colspan="5"> <b>Ticket Reminder</b> </th>
            </tr>
            <tr>
                <th colspan="5"><br>
                    <th colspan="5"> <br>

                        Ticket -
                   {{ $pending_tickets }} are stayed inbox in or above 1 Days,kindly check
                </th>
            </tr>
            <tr>


                </th>
            </tr>
        </thead>
    </table>
    <br><br>
    <p style="text-align: center;"> Note : This is auto generated Mail, so no need to reply. If you have any queries or facing any difficulties to log in please contact Admin</p>
</body>

</html>
