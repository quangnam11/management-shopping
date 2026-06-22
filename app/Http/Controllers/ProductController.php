<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
session_start();
class ProductController extends Controller
{
    public function AuthLogin(){
        $admin_id = Session::get('admin_id');
        if($admin_id){
            return Redirect::to('dashboard');
        }else {
                return Redirect::to('admin')->send();
         }
    }
    public function add_product(){
        $this->AuthLogin();
        $cate_product= DB::table('tbl_category_product')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->orderBy('brand_id','desc')->get();
        
        return view('admin.add_product')->with('cate_product',$cate_product)->with('brand_product',$brand_product);
    }
    public function all_product(){
        $this->AuthLogin();
       $all_product= DB::table('tbl_product')
       ->join('tbl_category_product','tbl_category_product.category_id','=','tbl_product.category_id')
       ->join('tbl_brand','tbl_brand.brand_id','=','tbl_product.brand_id')->orderBy('tbl_product.product_id','desc')->get();
       $manager_product=view('admin.all_product')->with('all_product',$all_product);
        
       return view('admin_layout')->with('admin.all_product',$manager_product);
    }

    public function save_product( Request $request){
        $this->AuthLogin();
        $data = array();
       
        $data['product_name']=$request->product_name;
        $data['product_price']=$request->product_price;
        $data['product_desc']=$request->product_desc;
        $data['product_content']=$request->product_content;
        $data['category_id']=$request->product_cate;
        $data['brand_id']=$request->product_brand;
        $data['product_status']=$request->product_status;
        $data['product_hot']=$request->product_hot;
        $data['product_pricesale']=$request->product_pricesale;
        
        $get_image=$request->file('product_image');
        
        if($get_image){
            $get_name_image=$get_image->getClientOriginalName();
            $name_image=current(explode('.',$get_name_image));
            $new_image=$name_image.rand(0,99).'.'.$get_image->getClientOriginalExtension();
            $get_image->move('public/uploads/product',$new_image);
            $data['product_image']=$new_image;
            DB::table('tbl_product')->insert($data);
            Session::put('message','Thêm sản phẩm thành công!');
            return Redirect::to('all-product'); 
        }
        $data['product_image']='';
        DB::table('tbl_product')->insert($data);
        Session::put('message','Thêm sản phẩm thành công!');
        return Redirect::to('all-product');
    }

    public function unactive_product($product_id){
        $this->AuthLogin();
        DB::table('tbl_product')->where('product_id',$product_id)->update(['product_status'=>1]);
        Session::put('message','Không hiển thị sản phẩm thành công!');
        return Redirect::to('all-product');
    }
    public function active_product($product_id){
        $this->AuthLogin();
        DB::table('tbl_product')->where('product_id',$product_id)->update(['product_status'=>0]);
        Session::put('message','Hiển thị sản phẩm thành công!');
        return Redirect::to('all-product');
    }

    public function edit_product($product_id){
        $this->AuthLogin();
        $cate_product= DB::table('tbl_category_product')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->orderBy('brand_id','desc')->get();
        
        $edit_product= DB::table('tbl_product')->where('product_id',$product_id)->get();
        $manager_product=view('admin.edit_product')->with('edit_product',$edit_product)->with('cate_product',$cate_product)
        ->with('brand_product',$brand_product);
         return view('admin_layout')->with('admin.edit_product',$manager_product);
     
    }

    public function update_product(Request $request,$product_id){
        $this->AuthLogin();
        $data=array();
        $data['product_name']=$request->product_name;
        $data['product_price']=$request->product_price;
        $data['product_desc']=$request->product_desc;
        $data['product_content']=$request->product_content;
        $data['category_id']=$request->product_cate;
        $data['brand_id']=$request->product_brand;
        $data['product_status']=$request->product_status;
        $data['product_hot']=$request->product_hot;
        $data['product_pricesale']=$request->product_pricesale;

        $get_image=$request->file('product_image');
        
        if($get_image){
            $get_name_image=$get_image->getClientOriginalName();
            $name_image=current(explode('.',$get_name_image));
            $new_image=$name_image.rand(0,99).'.'.$get_image->getClientOriginalExtension();
            $get_image->move('public/uploads/product',$new_image);
            $data['product_image']=$new_image;
            DB::table('tbl_product')->where('product_id',$product_id)->update($data);
            Session::put('message','Cập Nhật sản phẩm thành công!');
            return Redirect::to('all-product'); 
        }
        $data['product_image']='';
        DB::table('tbl_product')->where('product_id',$product_id)->update($data);
        Session::put('message','Cập Nhật sản phẩm thành công!');
        return Redirect::to('all-product');

    } 
     
    public function delete_product($product_id){
        $this->AuthLogin();
        DB::table('tbl_product') ->where('product_id',$product_id) ->delete();
        Session::put('message','Xóa  sản phẩm thành công!');
        return Redirect::to('all-product');
    }

    public function show_product_az(){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();
        
        $product= DB::table('tbl_product')->join('tbl_brand','tbl_product.brand_id','=','tbl_brand.brand_id')->where('product_status','0')->orderBy('product_price','asc')->get();
       
        return view('pages.product.show_product_az')->with('category',$cate_product)->with('brand',$brand_product)->with('product',$product);
    }

    public function show_product_za(){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();
        $product= DB::table('tbl_product')->join('tbl_brand','tbl_product.brand_id','=','tbl_brand.brand_id')->where('product_status','0')->orderBy('product_price','desc')->get();
       
        return view('pages.product.show_product_za')->with('category',$cate_product)->with('brand',$brand_product)->with('product',$product);
    }

    public function index(){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();
        $product= DB::table('tbl_product')->join('tbl_brand','tbl_product.brand_id','=','tbl_brand.brand_id')->where('product_status','0')->orderBy('product_id','desc')->get();
       
        return view('pages.product.product_all')->with('category',$cate_product)->with('brand',$brand_product)->with('product',$product);
    
    }

    public function show_product_body_outstanding(){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();
        $product_outstanding= DB::table('tbl_product')->join('tbl_brand','tbl_product.brand_id','=','tbl_brand.brand_id')->where('product_status','0')->where('product_hot','1')->orderBy('product_id','desc')->get();
       
        return view('pages.product.product_outstanding')->with('category',$cate_product)->with('brand',$brand_product)->with('product_outstanding',$product_outstanding);
    
    }

    public function show_product_body_hot(){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();
        $product_hot= DB::table('tbl_product')->join('tbl_brand','tbl_product.brand_id','=','tbl_brand.brand_id')->where('product_status','0')->where('product_hot','0')->orderBy('product_id','desc')->get();
       
        return view('pages.product.product_hot')->with('category',$cate_product)->with('brand',$brand_product)->with('product_hot',$product_hot);
    
    }

    public function show_product_body_often(){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();
        $product_often= DB::table('tbl_product')->join('tbl_brand','tbl_product.brand_id','=','tbl_brand.brand_id')->where('product_status','0')->where('product_hot','2')->orderBy('product_id','desc')->get();
       
        return view('pages.product.product_often')->with('category',$cate_product)->with('brand',$brand_product)->with('product_often',$product_often);
    
    }

    public function show_product_body_sale(){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();
        $product_sale= DB::table('tbl_product')->join('tbl_brand','tbl_product.brand_id','=','tbl_brand.brand_id')->where('product_status','0')->where('product_hot','3')->orderBy('product_id','desc')->get();
       
        return view('pages.product.product_sale')->with('category',$cate_product)->with('brand',$brand_product)->with('product_sale',$product_sale);
    

        
    }


    public function details_product($product_id){
        $cate_product= DB::table('tbl_category_product')->where('category_status','0')->orderBy('category_id','desc')->get();
        $brand_product= DB::table('tbl_brand')->where('brand_status','0')->orderBy('brand_id','desc')->get();

        $details_product= DB::table('tbl_product')
        ->join('tbl_category_product','tbl_category_product.category_id','=','tbl_product.category_id')
        ->join('tbl_brand','tbl_brand.brand_id','=','tbl_product.brand_id')
        ->where('tbl_product.product_id',$product_id)->get();

        foreach($details_product as $key => $value){
        $category_id=$value->category_id;
        }

        $related_product= DB::table('tbl_product')
        ->join('tbl_category_product','tbl_category_product.category_id','=','tbl_product.category_id')
        ->join('tbl_brand','tbl_brand.brand_id','=','tbl_product.brand_id')
        ->where('tbl_product.category_id',$category_id)->get();


        return view('pages.product.show_details')->with('category',$cate_product)->with('brand',$brand_product)->with('product_details',$details_product)->with('relate',$related_product);
    }
}
