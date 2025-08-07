<div style="height: 100%; display: table; margin:auto; background-color: #fff">
  <table style="width: 550px; min-width: 550px; max-width: 550px;" border="0" cellspacing="0" cellpadding="0">
    <thead style="background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);">
      <tr style="background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%); !important">
        <td style="text-align: left; padding: 20px;">
          <img src="{{asset('/user/images/logo.png')}}" style="height: 70px;">
        </td>
        <td style="text-align: right; color:#fff; font-family: Halvetica, sans-serif; padding: 20px;">
          <h2 style="font-size:14px;margin:0px;">Love U Travel</h2>
          <div style="font-size: 12px;">Sharjah Media City, Sharjah, UAE</div>
          <div style="font-size: 12px;">+962792198772</div>
          <div style="font-size: 12px;">
            <a href="mailto:reservation@loveutravel.com" style="color:#fff; text-decoration:none">reservation@loveutravel.com</a>
          </div>
        </td>
      </tr>
    </thead>
    <tbody style="background-color: #ffffff;">
      <tr>
        <td style="padding: 20px">
          <div style="margin-top: 20px;"></div>
          <div style="border-left: solid 6px #c7b8e9; font-size:14px; color:rgb(23,58,60); font-family: Halvetica, sans-serif; padding-left: 10px;">
            <div style="font-size: 14px;">Hello, Admin</div>
            <h2 style="font-size: 18px;font-weight:normal;margin:0px;">Following guest contact us through our website.</h2>
            <div>
              <p style="font-size: 14px; color:rgb(23,58,60); text-decoration:none">Below are the details of the user</p>
            </div>
          </div>
        </td>
        <td></td>
      </tr>
    </tbody>
  </table>
  <div style="width: 550px; min-width: 550px; max-width: 550px; display: block; margin: auto; background-color: #ffffff; padding-top: 30px; font-family: Halvetica, sans-serif; color:rgb(23,58,60);">
    <table align="center" style="width: 500px;" border="0" cellpadding="0" cellspacing="0">
      <tbody>
        <tr>
          <td style="padding: 15px; background-color: #dad7ff; text-align: center; font-size: 16px; border-bottom: 2px solid #ffffff;">NAME</td>
          <td style="font-size: 14px; padding: 15px; width: 400px; background-color: #c5c3e3; text-align: center; border-bottom: 2px solid #ffffff;">{{ @$data['name'] }}</td>
        </tr>
        <tr>
          <td style="padding: 15px; background-color: #dad7ff; text-align: center; font-size: 16px; border-bottom: 2px solid #ffffff;">EMAIL</td>
          <td style="font-size: 14px; padding: 15px; width: 400px; background-color: #c5c3e3; text-align: center; border-bottom: 2px solid #ffffff;">{{ @$data['email'] }}</td>
        </tr>
        <tr>
          <td style="padding: 15px; background-color: #dad7ff; text-align: center; font-size: 16px; border-bottom: 2px solid #ffffff;">Phone Number</td>
          <td style="font-size: 14px; padding: 15px; width: 400px; background-color: #c5c3e3; text-align: center; border-bottom: 2px solid #ffffff;">{{ @$data['phone_number'] }}</td>
        </tr>
        <tr>
          <td style="padding: 15px; background-color: #dad7ff; text-align: center; font-size: 16px; border-bottom: 2px solid #ffffff;">MESSAGE</td>
          <td style="font-size: 14px; padding: 15px; width: 400px; background-color: #c5c3e3; text-align: center; border-bottom: 2px solid #ffffff;">{{ @$data['message'] }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
