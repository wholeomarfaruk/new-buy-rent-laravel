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
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0,0,256,256">
                <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><g transform="scale(5.33333,5.33333)"><circle cx="24" cy="24" r="20" fill="#00009f"></circle><path d="M22.491,30.69c-0.576,0 -1.152,-0.22 -1.591,-0.659l-6.083,-6.084c-0.879,-0.878 -0.879,-2.303 0,-3.182c0.878,-0.879 2.304,-0.879 3.182,0l6.083,6.084c0.879,0.878 0.879,2.303 0,3.182c-0.439,0.439 -1.015,0.659 -1.591,0.659z" fill="#ffffff"></path><path d="M22.491,30.69c-0.576,0 -1.152,-0.22 -1.591,-0.659c-0.879,-0.878 -0.879,-2.303 0,-3.182l9.539,-9.539c0.878,-0.879 2.304,-0.879 3.182,0c0.879,0.878 0.879,2.303 0,3.182l-9.539,9.539c-0.439,0.439 -1.015,0.659 -1.591,0.659z" fill="#ffffff"></path></g></g>
                </svg>
          <p>Account Created</p>
        </div>
        <h1>Dear {{ $name }},</h1>
        <p>
          You have been registered as an agent by {{ $agency_name }}! Now you can start listings on our website according to the agency plan.
        </p>
        <p>Email: <mailto:span>{{ $email }}</span></p>
        <p>Password: <span>{{ $password }}</span></p>
        <a href="{{url('/login')}}">
          <button style="background-color: #00009F; color: white; padding: 10px; border: none; border-radius: 5px;">Click Here to Login</button>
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
