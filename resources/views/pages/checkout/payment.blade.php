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
			
			<div class="step-one">
				<h2 class="heading">Thanh Toán </h2>
			</div>
			
			
			
			<div class="review-payment">
				<h2>Xem lại  đơn hàng</h2>
			</div>

            <div class="table-responsive cart_info" style="border: 1px solid red;margin-bottom: 50px;">
			<?php
					$content=Cart::content();
					// dd($content);
				?>
                <table class="table table-condensed">
                    <thead>
                        <tr class="cart_menu">
                            <td class="image fs"><strong>Hình Ảnh</strong></td>
                            <td class="description fs"><strong>Tên Sản Phẩm</strong></td>
                            <td class="price fs"><strong>Giá</strong> </td>
                            <td class="quantity fs"><strong>Số Lượng</strong></td>
                            <td class="pricesale fs"><strong>Phần Trăm Giảm Giá</strong></td>
                            <td class="total fs"><strong>Thành Tiền</strong></td>
                            <!-- <td>Chức Năng</td> -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($content as $v_content)
                    



                        <tr class="cart_menu"
                            style="border-top: 1px solid red;border-left: 1px solid red;background: none;">
                            <td class="cart_product fs" style="margin:0">
                                <a href="" class="f"><img
                                        src="{{URL::to('public/uploads/product/'.$v_content->options->image)}}" alt=""
                                        style="width: 120px;height: 120px;"></a>
                            </td>
                            <td class="cart_description fs">
                                <p>Web ID: {{$v_content->id}}</p>
                                <h4><a href="" style="text-decoration: none;">{{$v_content->name}}</a></h4>
                                <br>
                                <h5>Size:
                                    {{$v_content->options->size}}

                                </h5>
                            </td>
                            <td class="cart_price fs">
                                <p class="f">{{number_format($v_content->price).''.'VNĐ'}}</p>
                            </td>
                            <td class="cart_quantity fs" style="width: 135px;">
                                <div class="cart_quantity_button f"style="padding: 0 0px 0 10px;">
                                    <form action="{{URL::to('update-cart-quantity')}}" method="POST">
                                        {{csrf_field()}}
                                    

                                    <input class="cart_quantity_input" type="text" name="cart_quantity" value="{{$v_content->qty}}"  size="2">
                                    <input type="hidden" value="{{$v_content->rowId}}" name="rowId_cart" class="form-control" style="border: 1px solid;height: 24px;padding: 0 2px;">
                                    
                                    <!-- <input type="submit" value=" Cập nhật" name="update_qtp" class="s" style="height: 24px;padding: 0 2px; "> -->
                                    </form>
                                </div>
                            </td>
                            <td class="cart_total fs">
                                <p class="cart_total_pricesale f" style="font-size: 23px;    margin-left: 10px;">{{$v_content->options->pricesale}}%</p>
                            </td>
                            <td class="cart_total fs">
                                <p class="cart_total_price  f">
                                    {{number_format(($v_content->price-$v_content->price*$v_content->options->pricesale/100)*$v_content->qty).''.'VNĐ'}}
                                </p>
                            </td>
                            <!-- <td class="cart_delete f">
                                <a class="cart_quantity_delete f" href="{{URL::to('/delete-to-cart/'.$v_content->rowId)}}"style=" display: block; width: 33px;"><i class="fa fa-times"style=" margin-left: 2px;"></i></a>
                                <a class="cart_quantity_delete fl" href=""style="position: absolute; margin: 24px 17px; width: 33px;border: 1.5px solid green;"><i class="fa-solid fa-money-bill-wave"style=" color:green;"	></i></i></a>	
                            </td> -->

                        </tr>
                        
                        @endforeach

                    </tbody>
                </table>
		    </div>
			<h4 style="margin:40px 0; font-size:20px;">Chọn Hình Thức Thanh Toán</h4>
			<form action="{{URL::to('/order-place')}}" method="post">
                {{ csrf_field() }}
                <div class="payment-options">
                        <span>
                            <label><input name="payment_option" value="1" type="checkbox"> Thanh Toán Bằng Thẻ ATM</label>
                        </span>
                        <span>
                            <label><input name="payment_option" value="2" type="checkbox"> Thanh Toán Tiền Mặt</label>
                        </span>
                        <input type="submit" value="Đặt Hàng" name="send_order_place" class="btn btn-primary btn-sm ">
								
                </div>
            </form>   
		</div>
	</section> <!--/#cart_items-->
    <script src="{{asset('/public/frontend/js/jquery.js')}}"></script>
<script src="{{asset('/public/frontend/js/bootstrap.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.scrollUp.min.js')}}"></script>
<script src="{{asset('/public/frontend/js/jquery.prettyPhoto.js')}}"></script>
<script src="{{asset('/public/frontend/js/main.js')}}"></script>	



@endsection