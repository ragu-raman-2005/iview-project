<!DOCTYPE html>
<html>

<head>
    <title>i-view Ticketing Tool</title>
    <style>
        .styled-table {
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 0.9em;
            font-family: sans-serif;
            min-width: 400px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
        }

        .styled-table thead tr {
            background-color: #009879;
            color: #ffffff;
            text-align: left;
        }

        .styled-table th,
        .styled-table td {
            padding: 12px 15px;
        }

        .styled-table tbody tr {
            border-bottom: 1px solid #dddddd;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        .styled-table tbody tr:last-of-type {
            border-bottom: 2px solid #009879;
        }

        .styled-table tbody tr.active-row {
            font-weight: bold;
            color: #009879;
        }
    </style>
</head>

<body style="background-color: #fff;">


    Dear {{ ucfirst($name) }}, <br><br>
    <table border='0' width="100%" style="justify-content:center" >
        <thead>
            <tr>
                <th colspan="5"><img src="https://i_view.cavinkare.in/images/fix.svg" height="50" alt="iview"> </th>

            </tr>
            <tr >
                <th colspan="5"><b>Ticket Self Reminder</b><br>
                    {{ print_r($leveltable) }}
                <th colspan="5"> <br>


                </th>
            </tr>
           

        </thead>
    </table>
    <div class="row" style="text-align: center;">
        <a href="https://iview.hepl.com/home" target="_blank" rel="noopener noreferrer"
        class="click_btn"
        data-auth="NotApplicable"
        style="color:white;font-size:14px;font-weight:500;text-transform:uppercase;background-color:#3498db;text-decoration: auto;display:inline-block;border-radius:3px;margin-top:24px;padding:10px 12px;
     "
        data-linkindex="0">Click here and login your portal</a>
       </div>
    <br><br>
    <p style="text-align: center;"> Note : This is auto generated Mail, so no need to reply. If you have any queries or
        facing any difficulties to log in please contact Admin</p>
</body>

</html>
