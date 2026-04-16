<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Account Verification</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 70px;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
      }
      .container {
        max-width: 600px;
        width: 100%;
        background-color: #f5f5f5;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
      }
      .header {
        margin-bottom: 20px;
      }
      .header img {
        max-width: 150px;
      }
      .content {
        margin-bottom: 20px;
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        text-align: left;
      }
      .content img {
        max-width: 100px;
      }
      .content h1 {
        font-size: 18px;
        color: #333333;
      }
      .content p {
        font-size: 16px;
        color: #666666;
        line-height: 1.5;
      }
      .content a {
        font-weight: 500;
        color: #00009F;
        text-decoration: none;
      }
      .footer {
        margin-top: 20px;
        font-size: 14px;
        color: #999999;
      }
      .footer a {
        color: #00009F;
        font-weight: 500;
        text-decoration: none;
      }
      .image-center {
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 100%;
      }
      .image-center p{
        font-size: 30px;
        color: #666666;
        line-height: 1.5;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="header">
        <img src="https://sombar.go-globe.dev/uploads/main-logo.png" alt="Logo">
      </div>
      <div class="content">
        <div class="image-center">
           
          <p>Account Approval</p>
        </div>
        <h1>Dear Agency,</h1>
        <p>
          Thanks for choosing us for your listing. Please find the below
          credentials to get access to your dashboard and start listing your
          properties with us!
        </p>
        <p>Email: <a href="mailto:{{ $email }}">{{ $email }}</a></p> 
        <p>Password: <span>{{ $password }}</span></p>
        <a href="{{url('/login')}}">
          <button style="background-color: #00009F; color: white; padding: 10px; border: none; border-radius: 5px;">Click Here & Login</button>
        </a>
        <p>You can change the password as per your need.</p>
        <p>
          If you have any questions or need assistance, don't hesitate to reach
          out to our support info@sombuyandrent.com.
        </p>
        <p>Welcome aboard!</p>
        <p>Best regards,<br />Sombuyandrent Property Finder</p>
      </div>
      <div class="footer">
        <p>
          <a href="#">Privacy Policy</a> | <a href="#">Terms & Conditions</a>
        </p>
      </div>
    </div>


  </body>
</html>
