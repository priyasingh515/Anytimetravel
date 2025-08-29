<html>
<head>
    <title>Hi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
       .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            margin-top: 20px;
        }
       .logo {
            text-align: center;
            margin-bottom: 20px;
        }
       .logo img {
            height: 80px;
            width: 80px;
            border-radius: 10px;
        }
       .title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
       .order-id {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
        }
       .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
       .label {
            font-weight: bold;
            width: 20%;
        }
       .value {
            width: 80%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
        <img src="{{asset('/logo/'.@$setting->logo)}}"height="80px" width="80px" style="border-radius:10px">
        <p style="margin-top:10px">AapniCar Services Private Limited</p>
        </div>
        <h2 class="title mt-2">Settlement Detail</h2>
        <h3 class="order-id">New Order: {{$unique_no}} </h3>
        <div class="row">
            <div class="label">Name</div>
            <div class="value">{{$name}}</div>
        </div>
        <div class="row">
            <div class="label">Email</div>
            <div class="value">{{$email}}</div>
        </div>
        <div class="row">
            <div class="label">Mobile</div>
            <div class="value">{{$mobile}}</div>
        </div>
        <div class="row">
            <div class="label">Pickup Address</div>
            <div class="value">{{$startaddress}}</div>
        </div>
        <div class="row">
            <div class="label">Drop Address</div>
            <div class="value">{{$endaddress}}</div>
        </div>
        <div class="row">
            <div class="label">Pickup date</div>
            <div class="value">{{$start_date}}</div>
        </div>
        <div class="row">
            <div class="label">Drop date</div>
            <div class="value">{{$end_date}}</div>
        </div>
        <div class="row">
            <div class="label">Price</div>
            <div class="value">{{$price}}</div>
        </div>
        <div class="row">
            <div class="label">Fastag</div>
            <div class="value">{{$fasttag}}</div>
        </div>
        <div class="row">
            <div class="label">Extra_days</div>
            <div class="value">{{$extra_days}}</div>
        </div>
        <div class="row">
            <div class="label">Damage</div>
            <div class="value">{{$damage}}</div>
        </div>
    </div>
</body>
</html>