@extends('layout')
@section('content')
    

    <section class="mycontainer ">
    @foreach($product_details as $key => $value)
    <div class="row product-details">    
        <div class="col-sm-5">
            <div class="view-product">
                <img src="{{URL::to('public/uploads/product/'.$value->product_image)}}" alt="" />
                <h3>ZOOM</h3>
            </div>
        
        </div>
        <div class="col-sm-7">
            <div class="product-information"><!--/product-information-->
                
                <h2>{{$value->product_name}}</h2>
                <p>Sản Phẩm ID: {{$value->product_id}}</p>
                
                <br>
                
                <p><b>Tình Trạng Số Lượng:</b> Luôn Luôn Có Hàng</p>
                <p><b>Tình Trạng Sản Phẩm:</b>
                    <?php
						if($value->product_hot==0){
							echo 'SP Hot(Mới 100%)';
						}else if($value->product_hot==1){
							echo 'SP Nổi Bật(Mới 100%)';
						}else if($value->product_hot==2){
							echo 'SP Thường(Mới 100%)';
						}else if($value->product_hot==3){
							echo 'SP Sale(Mới 100%)';
						}
					?>
                </p>
                <p><b>Thương Hiệu:</b>  {{$value->brand_name}}</p>
                <p><b>Danh Mục:</b>  {{$value->category_name}}</p>

                <?php
						$customer_id=Session::get('customer_id');
						if($customer_id!=NULL){	
					?>
                            <form action="{{URL::to('/save-cart')}}" method="POST">
                    {{csrf_field()}}
                    <div style="margin-top: 30px; font-size:25px;">
                            
                        <label><Strong>Size:</Strong></label>
                        <input type="radio" id="contactChoice1" name="size" value="S" />
                        <label for="contactChoice1">S</label>
                
                        <input type="radio" id="contactChoice2" name="size" value="M" />
                        <label for="contactChoice2">M</label>
                
                        <input type="radio" id="contactChoice3" name="size" value="L" />
                        <label for="contactChoice3">L</label>

                        <input type="radio" id="contactChoice3" name="size" value="XL" />
                        <label for="contactChoice3">XL</label>
                    </div>
                    
                    <span style="margin-top: 30px;">
                        
                        <label style="color: black;font-size: 25px;margin-top: 4px;">Số Lượng</label>
                        <input name="qty" type="number" min="1" max="10" value="1" />
                        <input name="productid_hidden" type="hidden"  value="{{$value->product_id}}" />
                        <span style="color: #6d6767; text-decoration-line: line-through;text-decoration-color: #f23d3d;">{{number_format($value->product_price).'VND'}}</span>
                        <span>{{number_format($value->product_price-$value->product_price*$value->product_pricesale/100).'VND'}}</span>
                        <br>
                    </span>
                    
                    <br>
                    
                    <span style="margin-top: 30px;">
                        <button type="submit" class="btn btn-fefault cart11" >
                       
                                <i class="fa fa-bag-shopping"></i>
                                Thêm Vào Giỏ Hàng
                            
                        </button>
                        <button type="button"  class="btn btn-fefault cart11" style="margin-left: 15px;">
                            <a href="">
                                <i class="fa fa-shopping-cart"></i>
                                Mua Sản Phẩm Ngay
                            </a>
                        </button>
                    </span>
                </form>
					<?php
						}else{
					?>	
						
                    
                    <div style="margin-top: 30px; font-size:25px;">
                            
                        <label><Strong>Size:</Strong></label>
                        <input type="radio" id="contactChoice1" name="size" value="S" />
                        <label for="contactChoice1">S</label>
                
                        <input type="radio" id="contactChoice2" name="size" value="M" />
                        <label for="contactChoice2">M</label>
                
                        <input type="radio" id="contactChoice3" name="size" value="L" />
                        <label for="contactChoice3">L</label>

                        <input type="radio" id="contactChoice3" name="size" value="XL" />
                        <label for="contactChoice3">XL</label>
                    </div>
                    
                    <span style="margin-top: 30px;">
                        
                        <label style="color: black;font-size: 25px;margin-top: 4px;">Số Lượng</label>
                        <input name="qty" type="number" min="1" max="10" value="1" />
                        <input name="productid_hidden" type="hidden"  value="{{$value->product_id}}" />
                        <span style="color: #6d6767; text-decoration-line: line-through;text-decoration-color: #f23d3d;">{{number_format($value->product_price).'VND'}}</span>
                        <span>{{number_format($value->product_price-$value->product_price*$value->product_pricesale/100).'VND'}}</span>
                        <br>
                    </span>
                    
                    <br>
                    
                    <span style="margin-top: 30px;">
                        <button type="submit" class="btn btn-fefault cart11" >
                       <a href="http://localhost/doancoso2/login-checkout">
                                <i class="fa fa-bag-shopping"></i>
                                Thêm Vào Giỏ Hàng
                                </a>   
                        </button>
                        <button type="button"  class="btn btn-fefault cart11" style="margin-left: 15px;">
                            <a href="">
                                <i class="fa fa-shopping-cart"></i>
                                Mua Sản Phẩm Ngay
                            </a>
                        </button>
                    </span>
                
					<?php
						}
					?>

                
            </div><!--/product-information-->
        </div>
    </div>  
    
    <div class="tab-detail">
        <div class="tab">
            <a target="1" class="tab-icon active">
              Chi Tiết</a>
            <a target="2" class="tab-icon">
              Bình Luận</a>
               
        </div>
        
        <div class="content-block">
          <div class="details link1 show-content">
            <h2><strong>Chi Tiết Sản Phẩm</strong><h2>
                <hr>
              <p style="word-break: break-word;font-size: 25px;padding: 0 50px;">{{$value->product_desc}}</p>
          </div>
          @endforeach
          <div class="details link2">
           
                <div class="col-sm-12">
      
                    <p><b>Viết Bình Luận Của Bạn </b></p>
                    
                    <form action="#">
                        <span  class="row sa">
                            <input class="row mb-4" type="text" placeholder="Tên Hiển Thị" />
                            <input  class="row" type="email" placeholder="Địa Chỉ Email"/>
                        </span>
                        <textarea  class="row sa" style="margin-left: 34.2%;" name="" placeholder="Bình Luận" ></textarea>
                        <b class="row sa" style="margin-left: 34.2%;" >Đánh Giá: </b> 
                        <div class="row sa"style="margin-left: 20%; margin-top:0;">
                            <fieldset class="rating1">
                                <input type="radio" id="star5" name="rating" value="5" /><label class = "full" for="star5" title="Awesome - 5 stars"></label>
                                <input type="radio" id="star4half" name="rating" value="4 and a half" /><label class="half" for="star4half" title="Pretty good - 4.5 stars"></label>
                                <input type="radio" id="star4" name="rating" value="4" /><label class = "full" for="star4" title="Pretty good - 4 stars"></label>
                                <input type="radio" id="star3half" name="rating" value="3 and a half" /><label class="half" for="star3half" title="Meh - 3.5 stars"></label>
                                <input type="radio" id="star3" name="rating" value="3" /><label class = "full" for="star3" title="Meh - 3 stars"></label>
                                <input type="radio" id="star2half" name="rating" value="2 and a half" /><label class="half" for="star2half" title="Kinda bad - 2.5 stars"></label>
                                <input type="radio" id="star2" name="rating" value="2" /><label class = "full" for="star2" title="Kinda bad - 2 stars"></label>
                                <input type="radio" id="star1half" name="rating" value="1 and a half" /><label class="half" for="star1half" title="Meh - 1.5 stars"></label>
                                <input type="radio" id="star1" name="rating" value="1" /><label class = "full" for="star1" title="Sucks big time - 1 star"></label>
                                <input type="radio" id="starhalf" name="rating" value="half" /><label class="half" for="starhalf" title="Sucks big time - 0.5 stars"></label>
                            </fieldset>
                        </div>    
                        <button type="button" class="btn btn-default cart11 row" style="border-radius: 3px;border: 1px solid black;margin-top: 50px; ">
                            Bình Luận
                        </button>
                    </form>
                </div>
            </div>
              
          
        </div>
    </div>

    <div class=" product-similar">
        <div>
            <h2><strong>Sản phẩm liên quan</strong></h2>
        </div>
        <div class="grid__row your-class">
            @foreach($relate as $key =>$rela)            
                <div class="grid__column-2-4  bg-light hot-category">
                    <a class="home-product-item" href="{{URL::to('/chi-tiet-san-pham/'.$rela->product_id)}}">
                        <div class="home-product-item__img" style=" background-image: url({{URL::to('public/uploads/product/'.$rela->product_image)}})"></div>
                        <h4 class="home-product-item__name">{{$rela->product_name}}</h4>
                        <div class="home-product-item__price">
                            <span class="home-product-item__price-old">{{$rela->product_price}}d</span>
                            <span class="home-product-item__price-current">{{$rela->product_price - $rela->product_price*$rela->product_pricesale/100}}</span>
                        </div>
                        <div class="home-product-item__sale-off hot-item">
                                
                            <span class="home-product-item__sale-off-label hot-off">
                                <?php
                                    if($rela->product_hot==0){
                                        echo 'Hot';
                                    }else if($rela->product_hot==1){
                                        echo 'Nổi Bật';
                                    }else if($rela->product_hot==2){
                                        echo 'Thường';
                                    }else if($rela->product_hot==3){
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
    </section>

    
    @endsection