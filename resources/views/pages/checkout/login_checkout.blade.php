
<link href="{{asset('/public/frontend/css/bootstrap.min.css')}}" rel="stylesheet">
<link href="{{asset('/public/frontend/css/font-awesome.min.css')}}" rel="stylesheet">
<link href="{{asset('/public/frontend/css/prettyPhoto.css')}}" rel="stylesheet">
<link href="{{asset('/public/frontend/css/price-range.css')}}" rel="stylesheet">
<link href="{{asset('/public/frontend/css/animate.css')}}" rel="stylesheet">
<link href="{{asset('/public/frontend/css/main.css')}}" rel="stylesheet">
<link href="{{asset('/public/frontend/css/responsive.css')}}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css')}}"
	integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
	crossorigin="anonymous" referrerpolicy="no-referrer" />

<link href="{{asset('https://fonts.googleapis.com/icon?family=Material+Icons')}}" rel="stylesheet">
<style>
	html{
		background: url(http://localhost/doancoso2/public/backend/images/bg.jpg) no-repeat 0px 0px;
    	background-size: cover;
	}
	body{
		background: url(http://localhost/doancoso2/public/backend/images/bg.jpg) no-repeat 0px 0px;
    	background-size: cover;
	}
	.log{
		padding: 40px;
    	border: 2px solid #8b7f7fab;
		border-radius: 5px;

	}
	.container{
		padding: 10px;
	}
	#form{
		margin-top: -60px;
	}
</style>
<div class="row">
	<a href="{{URL::to('/trang-chu')}}"><img src="{{URL::to('public/frontend/image/logoxoaphonghoanthien.png')}}" class="img-fluid logo" alt="logo" style="width: 39%;	 margin-left: 30%;    height: 400px;">
	</a>   
</div>
<section id="form"><!--form-->
		<div class="container">
			<div class="row">
				<div class="col-sm-5 col-sm-offset-1 log">
					<div class="login-form"><!--login form-->
						<h2>Đăng Nhập</h2>
						<form action="{{URL::to('/login-customer')}}" method="POST">
							{{ csrf_field() }}
							<input type="text" name="email_account" placeholder="Tài Khoản" />
							<input type="password" name="password_account" placeholder="Mật Khẩu" />
							<span>
								<input type="checkbox" class="checkbox"> 
								Ghi Nhớ Đăng Nhập
							</span>
							<button type="submit" class="btn btn-default">Đăng Nhập</button>
						</form>
					</div><!--/login form-->
				</div>
				<div class="col-sm-2 ">
					<h2 class="or"
					style="margin-left: 60px;">Hoặc</h2>
				</div>
				<div class="col-sm-5 log">
					<div class="signup-form"><!--sign up form-->
						<h2>Đăng Ký</h2>
						<form action="{{URL::to('/add-customer')}}" method="POST">
							{{csrf_field()}}
							<input type="text" name="customer_name" placeholder="Tài Khoản"/>
							<input type="email" name="customer_email" placeholder="Email"/>
							<input type="password" name="customer_password" placeholder="Mật Khẩu"/>
							<input type="text" name="customer_phone" placeholder="Số Điện Thoại"/>
							<button type="submit" class="btn btn-default">Đăng Ký</button>
						</form>
					</div><!--/sign up form-->
				</div>
			</div>
		</div>
	</section><!--/form-->
    <script src="{{asset('/public/frontend/js/jquery.js')}}"></script>
<script src="{{asset('/public/frontend/js/bootstrap.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.scrollUp.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.prettyPhoto.js')}}"></script>
<script src="{{asset('/public/frontend/js/main.js')}}"></script>	

