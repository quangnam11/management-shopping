@extends('layout')
@section('content')
<style>



logoflash   {
  text-align:center;
	padding-top:3em;
}



.clock {
	position:relative;
	font-family:monaco,consolas,"courier new",monospace;
	font-size:3.5rem;
	line-height:1.375;
}

.clock:before,
.clock:after {
	position:absolute;
	top:0;
	bottom:0;
	content:':';
	z-index:2;
	line-height:1.15;
	color:#333;
}

.clock:before {
	left:2.325em;
}

.clock:after {
	right:24rem;
}

.clock span {
	position:relative;
	display:inline-block;
	padding:0 .25em;
	margin:0 .06125em;
	z-index:1;

	-webkit-transform:perspective(750);
	-moz-transform:perspective(750);
	-ms-transform:perspective(750);
	transform:perspective(750);

	-webkit-transform-style:preserve-3d;
	-moz-transform-style:preserve-3d;
	-ms-transform-style:preserve-3d;
	transform-style:preserve-3d;
}

.clock span:first-child {
	margin-left:0;
}

.clock span:last-child {
	margin-right:0;
}

.clock span:nth-child(2),
.clock span:nth-child(4) {
	margin-right:.3em;
}

.clock span:nth-child(3),
.clock span:nth-child(5) {
	margin-left:.3em;
}

.clock span:before,
.clock span:after {
	position:absolute;
	left:0;
	top:0;
	right:0;
	bottom:0;
	color:#eee;
	text-shadow:0 1px 0 #fff;
	background:#333;
	border-radius:.125em;
	outline:1px solid transparent; /* fix jagged edges in ff */

	-webkit-backface-visibility:hidden;
	-moz-backface-visibility:hidden;
	-ms-backface-visibility:hidden;
	backface-visibility:hidden;

	-webkit-transition:-webkit-transform .75s, opacity .75s;
	-moz-transition:-moz-transform .75s, opacity .75s;
	-ms-transition:-ms-transform .75s, opacity .75s;
	transition:transform .75s, opacity .75s;
}

.clock span:before {
	text-align: center;
	opacity:1;
	z-index:1;
	content:attr(data-old);

	-webkit-transform-origin:0 0;
	-moz-transform-origin:0 0;
	-ms-transform-origin:0 0;
	transform-origin:0 0;

	-webkit-transform:translate3d(0,0,0) rotateX(0);
	-moz-transform:translate3d(0,0,0) rotateX(0);
	-ms-transform:translate3d(0,0,0) rotateX(0);
	transform:translate3d(0,0,0) rotateX(0);
}

.clock span:after {
	opacity:0;
	z-index:2;
	content:attr(data-now);

	-webkit-transform-origin:0 100%;
	-moz-transform-origin:0 100%;
	-ms-transform-origin:0 100%;
	transform-origin:0 100%;

	-webkit-transform:translate3d(0,-102.5%,0) rotateX(90deg);
	-moz-transform:translate3d(0,-102.5%,0) rotateX(90deg);
	-ms-transform:translate3d(0,-102.5%,0) rotateX(90deg);
	transform:translate3d(0,-102.5%,0) rotateX(90deg);
}

.clock .flip:before {
	opacity:0;
	-webkit-transform:translate3d(0,102.5%,0) rotateX(-90deg);
	-moz-transform:translate3d(0,102.5%,0) rotateX(-90deg);
	-ms-transform:translate3d(0,102.5%,0) rotateX(-90deg);
	transform:translate3d(0,102.5%,0) rotateX(-90deg);
}

.clock .flip:after {
	text-align: center;
	opacity:1;
	-webkit-transform:translate3d(0,0,0) rotateX(0);
	-moz-transform:translate3d(0,0,0) rotateX(0);
	-ms-transform:translate3d(0,0,0) rotateX(0);
	transform:translate3d(0,0,0) rotateX(0);
}

</style>

<section class="mymaincontent my-3">
		<div class="container">
			<div class="row mb-3">
				<div class="col-md-7">
					<div class="slider">
						<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
							<div class="carousel-inner">
								@foreach($slide as $key =>$value)
							  <div class="carousel-item active" data-bs-interval="5000">
								<img src="{{URL::to('public/uploads/slide/'.$value->slide_image)}}" class="d-block w-100" alt="...">
							  </div>
							  @endforeach
							  
							</div>
							<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev" style="margin-left: 30px;">
							  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
							  <span class="visually-hidden">Previous</span>
							</button>
							<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
							  <span class="carousel-control-next-icon" aria-hidden="true"></span>
							  <span class="visually-hidden">Next</span>
							</button>
						  </div>
					</div>
				</div>
				<div class="col-md-5">
					@foreach($button1 as $key => $but)
					<a  href="ss" class=" safe1">
						<div class="card img-fluid" style="background-image: url({{URL::to('public/uploads/slide/'.$but->slide_image)}}); background-size: 400px 100px; background-repeat: no-repeat;">
							Tới Ngay
						  </div>
					</a>
					@endforeach
					</div>
				
			</div>
			<!-- end slider -->
			<div class="cate-list my-3 mb-3">
				<div class="row">
					<div class="grid__row cate-listitem">
							@foreach($category as $key =>$value)
								<div class="">
									<a class="category-icon" href="{{URL::to('/danh-muc-san-pham/'.$value->category_id)}}">
										<img src="{{URL::to('public/uploads/category/'.$value->category_image)}}" alt="" srcset="" style="border-radius: 50% ; border: 1.5px solid black  ;    width: 82px;height: 82px;" >
										<strong>{{$value->category_name}}</strong>
									</a>	
								</div>
						  	@endforeach  
					
					</div>	
			  
				  
				</div>
			</div>
			<!-- end cate-list -->
			<div class="promotion-list mb-3 ">
				<div class="row  promotion">
					<a class="col " href="">	
						<img src="{{URL::to('public/frontend/image/logokhuyenmai1.png')}}" alt="" class="promo">
						<h6><strong>Khung giờ săn sale</strong></h6>
					</a>
					<a class="col " href="">
						<img src="{{URL::to('public/frontend/image/logokhuyenmai2.png')}}" alt="" class="promo">
						<h6><strong>Mã giảm giá </strong></h6>
					</a>
					<a class="col " href="">
						<img src="{{URL::to('public/frontend/image/logokhuyenmai3.png')}}" alt="" class="promo">
						<h6><strong>Freeship</strong></h6>
					</a>
					<a class="col " href="">
						<img src="{{URL::to('public/frontend/image/logokhuyenmai4.png')}}" alt="" class="promo">
						<h6><strong>Hàng hiệu giảm sốc</strong></h6>
					</a>
					<a class="col " href="">
						<img src="{{URL::to('public/frontend/image/logokhuyenmai5.png')}}" alt="" class="promo">
						<h6><strong>Mã giảm giá sốc</strong></h6>
					</a>
					<a class="col " href="">
						<img src="{{URL::to('public/frontend/image/logokhuyenmai6.png')}}" alt="" class="promo">
						<h6><strong>Bắt trend-Giá sốc</strong></h6>
					</a>
					<a class="col " href="">
						<img src="{{URL::to('public/frontend/image/logokhuyenmai7.png')}}" alt="" class="promo">
						<h6><strong>Siêu rẻ</strong></h6>
					</a>
				</div>
			</div>
			<!-- end promotion-list -->
			<div class="flashsale">
				<div class="row logoflash">
					<div class="T1a1K4" aria-label="title Flash Sales" tabindex="0" style="background-image: url({{('public/frontend/image/logoflashsale.png')}});"></div>
					<span class="clock clock1" style="width: 50%;margin-bottom: 10px;"></span>
				</div>
				<div class="row categorysale">
					<div class="container">
						<div class="owl-carousel clo">
						@foreach($all_product_sale as $key =>$sale)	
						  <div class="grid__column-21">
								<a class="home-product-item" href="{{URL::to('/chi-tiet-san-pham/'.$sale->product_id)}}">
									<div class="home-product-item__img"style=" background-image: url({{URL::to('public/uploads/product/'.$sale->product_image)}})" ></div>
									<h4 class="home-product-item__name">{{$sale->product_name}}</h4>
									<div class="home-product-item__price">
										<span class="home-product-item__price-old">{{$sale->product_price}}d</span>
										<span class="home-product-item__price-current">{{$sale->product_price-$sale->product_price*$sale->product_pricesale/100}}d</span>
									</div>
									<div class="home-product-item__action">
										<span class="home-product-item__like">
											<label class="like">
												<input type="checkbox">
												<span class="material-icons heart">favorite</span>
												<div class="ripple"></div>
												</label>
											<!-- <i class="fa-solid fa-heart"></i> -->
										</span>
										<div class="home-product-item__rating">
											


											<section class='o-container'>
											
												<!-- Rating Stars Box -->
												<ul id='js-rating-star' class="c-rating-star u-text-center" data-name="test">
												<li class='c-rating-star__item' title='Poor' data-value='1'>
													<i class='fa fa-star fa-fw c-rating-star__icon'></i>
												</li>
												<li class='c-rating-star__item' title='Fair' data-value='2'>
													<i class='fa fa-star fa-fw c-rating-star__icon'></i>
												</li>
												<li class='c-rating-star__item' title='Good' data-value='3'>
													<i class='fa fa-star fa-fw c-rating-star__icon'></i>
												</li>
												<li class='c-rating-star__item' title='Excellent' data-value='4'>
													<i class='fa fa-star fa-fw c-rating-star__icon'></i>
												</li>
												<li class='c-rating-star__item' title='WOW!!!' data-value='5'>
													<i class='fa fa-star fa-fw c-rating-star__icon'></i>
												</li>
												</ul>
												
											
												
												
												
											</section>
										</div>

									</div>
									<div class="home-product-item__origin">
										<div class="home-product-item__brand">{{$sale->brand_name}}</div>
										<div class="home-product-item__origin-name">han quoc</div>
									</div>
									<div class="home-product-item__favourite favou">
										<i class="fa-solid fa-check"></i>
										<span>
											<?php
												if($sale->product_hot==0){
													echo 'Hot';
												}else if($sale->product_hot==1){
													echo 'Nổi Bật';
												}else if($sale->product_hot==2){
													echo 'Thường';
												}else if($sale->product_hot==3){
													echo 'Sale';
												}
											?>
										</span>
									</div>
									<div class="home-product-item__sale-off ">
										<span class="home-product-item__sale-off-percent">{{$sale->product_pricesale}}%</span>
										<span class="home-product-item__sale-off-label">GIAM</span>
									</div>
								</a>
						  </div>
						  
						@endforeach 
						</div>
					</div>	
				</div>
			</div>
			<!-- end flashsale -->
			<div class="sale-event mb-3 mt-10" >
				<div class="row">
					@foreach($button as $key => $but)
					<div class="col-md-4">
						<a  href="ss" class=" safe1">
							<div class="card img-fluid" style="background-image: url({{URL::to('public/uploads/slide/'.$but->slide_image)}}); background-size: 400px 100px; background-repeat: no-repeat;">
								Tới Ngay
							  </div>
						</a>
					</div>
					@endforeach
					
				</div>
			</div>
			<!-- endsaleevent -->
		</div>
			<div class="hot">
				<h2>HOT TRENDING</h2>
				<div class="space"></div>
				
				<div class="grid__column-10 eae">
					<div class="grid__row">
					@foreach($all_product_hot as $key =>$hot)
						<div class="grid__column-2-4  bg-light hot-category">
							<a class="home-product-item" href="{{URL::to('/chi-tiet-san-pham/'.$hot->product_id)}}">
								<div class="home-product-item__img" style=" background-image: url({{URL::to('public/uploads/product/'.$hot->product_image)}})"></div>
								<h4 class="home-product-item__name">{{$hot->product_name}}</h4>
								<div class="home-product-item__price">
									<span class="home-product-item__price-old">{{$hot->product_price}}d</span>
									<span class="home-product-item__price-current">{{$hot->product_price-$hot->product_price*$hot->product_pricesale/100}}d</span>
								</div>
								<div class="home-product-item__sale-off hot-item">
									
									<span class="home-product-item__sale-off-label hot-off">
											<?php
												if($hot->product_hot==0){
													echo 'Hot';
												}else if($hot->product_hot==1){
													echo 'Nổi Bật';
												}else if($hot->product_hot==2){
													echo 'Thường';
												}else if($hot->product_hot==3){
													echo 'Sale';
												}
											?>
									</span>
								</div>
								
								
							</a>
						</div>
						
					@endforeach	
					</div>
					<div class="grid__row">
					@foreach($all_product_hot1 as $key =>$hot1)
						<div class="grid__column-2-4  bg-light hot-category">
							<a class="home-product-item" href="{{URL::to('/chi-tiet-san-pham/'.$hot1->product_id)}}">
								<div class="home-product-item__img" style=" background-image: url({{URL::to('public/uploads/product/'.$hot1->product_image)}})"></div>
								<h4 class="home-product-item__name">{{$hot1->product_name}}</h4>
								<div class="home-product-item__price">
									<span class="home-product-item__price-old">{{$hot1->product_price}}d</span>
									<span class="home-product-item__price-current">{{$hot1->product_price-$hot1->product_price*$hot1->product_pricesale/100}}d</span>
								</div>
								<div class="home-product-item__sale-off hot-item">
									
									<span class="home-product-item__sale-off-label hot-off">
											<?php
												if($hot1->product_hot==0){
													echo 'Hot';
												}else if($hot1->product_hot==1){
													echo 'Nổi Bật';
												}else if($hot1->product_hot==2){
													echo 'Thường';
												}else if($hot1->product_hot==3){
													echo 'Sale';
												}
											?>
									</span>
								</div>
								
								
							</a>
						</div>
						
					@endforeach	
					</div>
				</div>
			</div>
	</section>
			<script>
				$(document).ready(function(){
					$('.cate-listitem').slick({
						slidesToShow: 8,
						slidesToScroll: 3,
						isfinite:false,
						arrows:false,
						draggable:true,
						
					});
				}); 
			</script>	
			<script>
				
var Clock = (function(){

var exports = function(element) {
	this._element = element;
	var html = '';
	for (var i=0;i<6;i++) {
		html += '<span>&nbsp;</span>';
	}
	this._element.innerHTML = html;
	this._slots = this._element.getElementsByTagName('span');
	this._tick();
};

exports.prototype = {

	_tick:function() {
		var time = new Date();
		this._update(this._pad(time.getHours()) + this._pad(time.getMinutes()) + this._pad(time.getSeconds()));
		var self = this;
		setTimeout(function(){
			self._tick();
		},1000);
	},

	_pad:function(value) {
		return ('0' + value).slice(-2);
	},

	_update:function(timeString) {

		var i=0,l=this._slots.length,value,slot,now;
		for (;i<l;i++) {

			value = timeString.charAt(i);
			slot = this._slots[i];
			now = slot.dataset.now;

			if (!now) {
				slot.dataset.now = value;
				slot.dataset.old = value;
				continue;
			}

			if (now !== value) {
				this._flip(slot,value);
			}
		}
	},

	_flip:function(slot,value) {

		// setup new state
		slot.classList.remove('flip');
		slot.dataset.old = slot.dataset.now;
		slot.dataset.now = value;

		// force dom reflow
		slot.offsetLeft;

		// start flippin
		slot.classList.add('flip');

	}

};

return exports;
}());

var i=0,clocks = document.querySelectorAll('.clock'),l=clocks.length;
for (;i<l;i++) {
new Clock(clocks[i]);
}

			</script>							
											
@endsection
