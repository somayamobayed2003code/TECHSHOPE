@extends('layoutA.layout')
@section('imageProfile')  
 <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
       <img src="" alt="profile"/>
     </a>
@endsection
@section('body')
<div class="row">
    @if (session()->has('message'))
    <div class="alert alert-success m-2 p-1 text-lg ">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
         {{session()->get('message')}}
    </div>
    @endif
  <div class="col-lg-6 col-ml-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title" style="font-size: 22px; color: black;">تعديل منتج</h4>       
        <div class="table-responsive">

          <form action="{{ url('updateProduct',$product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')


          <table class="table">
            
            <tbody>
                <tr>
                    <td style="font-size: 18px;"><b>اسم المنتج</b></td>
                    <td style="font-size: 18px;"><input type="text" required name="name" value="{{$product->name}}" style=" width: 400px;"></td>
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>وصف المنتج</b></td> 
                    <td style="font-size: 18px;">
                    <textarea name="desc" required  cols="42" rows="4">{{$product->desc}}</textarea>    
                    </td>        
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>سعر المنتج</b></td>
                    <td style="font-size: 18px;"><input type="number" required name="price" value="{{$product->price}}" style=" width: 400px;"></td>
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>لون المنتج</b></td>
                    <td style="font-size: 18px;"><input type="text" required name="color" value="{{$product->color}}" style=" width: 400px;"></td>
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>الحسم </b></td>
                    <td style="font-size: 18px;"><input type="number" required value="{{$product->discount}}" name="discount" min="0" max="100" style=" width: 400px;"></td>
                  </tr>
            
                  <tr>
                    <td style="font-size: 18px;"><b>صورة المنتج</b></td>
                    <td style="font-size: 18px;"><input type="file"  name="image" accept="image/*" ></td>
                    <img src="{{asset($product->image)}}" style="width: 160px; height: 160px; margin-right: 136px;" alt="product" /> 
                </tr>   
                  <tr>
                    <td style="font-size: 18px;"> <b> القسم </b>  </td>
                    <td>
                        <select value="" name="department_id" class="selectoption" required style="font-size: 18px; width: 400px;" >
                            @foreach ($depart as $item)
                            <option value="{{$item->id}}" name="department_id"  @if ($item->id == $product->department_id)selected @endif > {{$item->depart_name}}</option>
                            @endforeach
                     </select></td>
                </tr>
                <tr>
                    <td><b><button class="btn btn-primary btn-icon-text" type="submit">حفظ</button></b>  </td>
                </tr>
            </tbody>
            
          </table>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
