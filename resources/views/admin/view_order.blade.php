@extends('admin_layout')
@section('admin_content')
<div class="table-agile-info">
  <div class="panel panel-default">
    <div class="panel-heading">
      Thông Tin Người Mua
    </div>
    
    <div class="table-responsive">
        <?php
          $message = Session::get('message');
          if($message){
              echo '<span class="text-alert" style="color: red; font-size: 17px;width: 100%;text-align: center;font-weight: bold;">'. $message.'</span>';
              Session::put('message',null);
          }
        ?>
      <table class="table table-striped b-t b-light">
        <thead>
          <tr>
            <th>Tên Người Mua</th>
            <th>Số Điện Thoại</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>{{ $order_by_id->customer_name }}</td>
            <td>{{ $order_by_id->customer_phone }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<br><br>
<div class="table-agile-info">
  <div class="panel panel-default">
    <div class="panel-heading">
      Thông Tin Vận Chuyển
    </div>
    
    <div class="table-responsive">
      <?php
        $message = Session::get('message');
        if($message){
            echo '<span class="text-alert" style="color: red; font-size: 17px;width: 100%;text-align: center;font-weight: bold;">'. $message.'</span>';
            Session::put('message',null);
        }
      ?>
      <table class="table table-striped b-t b-light">
        <thead>
          <tr>
            <th>Tên người vận chuyển</th>
            <th>Địa Chỉ</th>
            <th>Số Điện Thoại</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>{{ $order_by_id->shipping_name }}</td>
            <td>{{ $order_by_id->shipping_address }}</td>
            <td>{{ $order_by_id->shipping_phone }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<br><br>
<div class="table-agile-info">
  <div class="panel panel-default">
    <div class="panel-heading">
      Liệt Kê Chi Tiết Đơn Hàng
    </div>
    <div class="table-responsive">
      <?php
        $message = Session::get('message');
        if($message){
            echo '<span class="text-alert" style="color: red; font-size: 17px;width: 100%;text-align: center;font-weight: bold;">'. $message.'</span>';
            Session::put('message',null);
        }
      ?>
      <table class="table table-striped b-t b-light">
        <thead>
          <tr>
            <th style="width:20px;">
              <label class="i-checks m-b-none">
                <input type="checkbox"><i></i>
              </label>
            </th>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá</th>
            <th>Tổng Tiền</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><label class="i-checks m-b-none"><input type="checkbox" name="post[]"><i></i></label></td>
            <td>{{ $order_by_id->product_name }}</td>
            <td>{{ $order_by_id->product_sales_quantity }}</td>
            <td>{{ $order_by_id->product_price }}</td>
            <td>{{ $order_by_id->product_price * $order_by_id->product_sales_quantity }}</td>  
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
