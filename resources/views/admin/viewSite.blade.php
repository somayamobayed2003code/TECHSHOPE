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
  <div class="col-lg-8  grid-margin stretch-card">
    
    <div class="card">
      <div class="card-body">
        <h4 class="card-title" style="font-size: 22px; color: black;">اعدادات الموقع</h4>       
        <div class="table-responsive">
       
          <form action="{{url('updateSite')}}" method="POST" enctype="multipart/form-data">
            @csrf
          <table class="table" >
            <tbody>
      
      <tr>
        <td style="font-size: 18px;"><b>اسم الموقع</b></td>
        <td style="font-size: 18px;"><input type="text" name="site_name" id="" value={{$site->site_name}} style=" width: 400px;" ></td>
      </tr>   
      <tr>
        <td style="font-size: 18px;"><b>وصف الموقع </b></td>
        <td style="font-size: 18px;">
          <textarea name="site_desc" id="" cols="42" rows="10">{{$site->site_desc}}</textarea>
        </td>
      </tr>  
      <tr>
        <td style="font-size: 18px;"><b> عنوان المتاجر المتعاقدة مع الموقع</b></td>
        <td style="font-size: 18px;"><input type="text" name="site_address" id="" value={{$site->site_address}} style=" width: 400px;"></td>
      </tr>  
      <tr>
        <td style="font-size: 18px;"><b> رقم التواصل</b></td>
        <td style="font-size: 18px;"><input type="text" name="site_phone" id="" value={{$site->site_phone}} style=" width: 400px;"></td>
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
