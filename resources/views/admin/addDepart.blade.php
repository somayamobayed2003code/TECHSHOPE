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
        <h4 class="card-title" style="font-size: 22px; color: black;">اضافة قسم</h4>       
        <div class="table-responsive">

          <form action="{{ url('storeDepart') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')


          <table class="table">
            
            <tbody>
                <tr>
                    <td style="font-size: 18px;"><b>اسم القسم</b></td>
                    <td style="font-size: 18px;"><input type="text" required name="depart_name" style=" width: 400px;"></td>
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>وصف القسم</b></td> 
                    <td style="font-size: 18px;">
                    <textarea name="depart_desc" required  cols="42" rows="10"></textarea>    
                    </td>        
                  </tr>
                
                  <tr>
                    <td style="font-size: 18px;"><b>صورة القسم</b></td>
                    <td style="font-size: 18px;"><input type="file"  name="depart_image" accept="image/*" required></td>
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
