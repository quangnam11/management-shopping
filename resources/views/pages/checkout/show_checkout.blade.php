@extends('layout')
@section('content')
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
	#cart_items{
		padding: 80px;
    	background-color: #b7b0b0;
	}
	.che{
		background-color: white;
    	padding: 10px;
	}
</style>
<section id="cart_items">
		<div class="container che">
			
			<div class="step-one">
				<h2 class="heading">Thanh Toán </h2>
			</div>
			
			<div class="register-req">
				<p>Làm ơn đăng ký hoặc đăng nhập để thanh toán giỏ hàng và xem lại lịch sử mua hàng </p>
			</div><!--/register-req-->

			<div class="shopper-informations">
				<div class="row">
					
					<div class="col-sm-12 clearfix">
						<div class="bill-to">
							<p>Điền thông tin gửi hàng</p>
							<div class="form-one">
								<form action="{{URL::to('/save-checkout-customer')}}" method="POST">
									{{csrf_field()}}
									<input type="text" name="shipping_email" placeholder="Email*">
									<input type="text"  name="shipping_name" placeholder="Họ và tên">
									<input type="text" name="shipping_address" placeholder="Địa chỉ">
									<input type="text" name="shipping_phone" placeholder="Phone">
									<textarea  name="shipping_notes" placeholder="Ghi chú đơn hàng của bạn" rows="16"></textarea>
									<input type="submit" value=" Gửi" name="send_order" class="btn btn-primary btn-sm ">
								
								</form>
							</div>
							
						</div>
					</div>
									
				</div>
			</div>
			<!-- <div class="review-payment">
				<h2>Xem lại và thanh toán đơn hàng</h2>
			</div>

			
			<div class="payment-options">
					<span>
						<label><input type="checkbox"> Direct Bank Transfer</label>
					</span>
					<span>
						<label><input type="checkbox"> Check Payment</label>
					</span>
					<span>
						<label><input type="checkbox"> Paypal</label>
					</span>
				</div> -->
		</div>
	</section> <!--/#cart_items-->
    <script src="{{asset('/public/frontend/js/jquery.js')}}"></script>
<script src="{{asset('/public/frontend/js/bootstrap.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.scrollUp.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.prettyPhoto.js')}}"></script>
<script src="{{asset('/public/frontend/js/main.js')}}"></script>	



@endsection