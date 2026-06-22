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
    .table>tbody {
		vertical-align: unset;
	}
	td.cart_delete.f{
		border: 1px solid red; 
	}
	.fs {
		border: 1px solid red;

	}
</style>
<section id="cart_items">
		<div class="container che">
			

			<div class="review-payment">
				<h2>Cảm ơn bạn đã đặt hàng ở chỗ chúng tôi, chúng tôi sẽ liên hệ với bạn sớm nhất</h2>
			</div>

            
			
		</div>
	</section> <!--/#cart_items-->
    <script src="{{asset('/public/frontend/js/jquery.js')}}"></script>
<script src="{{asset('/public/frontend/js/bootstrap.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.scrollUp.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.prettyPhoto.js')}}"></script>
<script src="{{asset('/public/frontend/js/main.js')}}"></script>	



@endsection