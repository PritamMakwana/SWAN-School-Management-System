<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email OTP</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap" rel="stylesheet">
</head>
<!-- Outer Container (Full Width) -->
<div class="outer-container"
    style="background-color: rgb(11, 22, 35); padding: 12px 2px; width: 100%; box-sizing: border-box; display: flex; justify-content: center;">

    <!-- Inner Container with Pink Border and Rounded Corners -->
    <div class="inner-container"
        style="border: 2px solid pink; padding: 12px 2px; border-radius: 15px; background-color: #001B2E; width: 100%; max-width: 600px; box-sizing: border-box;">

        <!-- Inner content goes here -->
        <header>
            <center>
                <img src="https://www.swanbharat.com/images/login/email-logo.png"
                    style="width:150px; margin:0; padding-top:3px;">
                <div
                    style="font-family: montserrat , sans-serif; font-size:18px; color: rgb(252, 231, 234); padding-top:1px;">
                    Swan</div>
            </center>
        </header>
        <br>
        <br>
        <main style="padding-left: 22px; padding-top:3px;">
            <p
                style="font-family:montserrat , sans-serif ; font-size:28px; margin:0; color:rgb(247, 231, 234); padding-left:5px">
                <strong>Hey</strong>
            </p>
            <span
                style="font-family: montserrat , sans-serif; font-weight: normal; font-size:20px ; color: rgb(253, 235, 238) ; padding-left:6px; ">
                {{ $details['name'] }} </span>
            <p></p>
            <div style="text-align: center; margin: 10px 0;">
                <p style="font-family: Montserrat ; font-size: 14px; color: white; margin: 0; padding-top:22px;"><b>Here
                        is your <strong>log in/sign up </strong> OTP :</b></p>
                <!-- OTP box styling -->
                <div
                    style="background-color: #007BFF; color: white; padding: 10px 20px; border-radius: 8px; display: inline-block; margin-top: 5px;">
                    <strong style="font-size: 20px;">{{ $details['otp'] }}</strong>
                </div>

                <p
                    style="font-family: Montserrat, sans-serif; font-size: 9px; color: rgba(255, 255, 255, 0.877); margin: 5px 0 0;">
                    ( this will expire in 5 minutes )</p>
            </div>
            <div style="text-align: center; margin: 10px 0;">
                <p
                    style="font-family: 'Montserrat', sans-serif; font-size: 9px; color: rgb(197, 191, 191); margin: 3px; padding-top:13px; ">
                    <i>If you didn’t request this email, please ignore this.</i>
                </p>
            </div>
        </main>
        <br>
        <footer style="padding: 3px; text-align: center ;  font-family: montensserat , sans-serif ; font-size: 14px;">
            <p style="text-align: center; font-size: 10px ; color: rgb(199, 225, 225);"><i>team Swan</i></p>
        </footer>
    </div>

</div>

</html>
