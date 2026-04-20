@extends('layoutA.layout')
@section('imageProfile')  
 <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
       <img src="{{$user->selfie}}" alt="profile"/>
     </a>
@endsection
@section('body')
<div class="row">
  <div class="col-lg-8 col-ml-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title" style="font-size: 22px; color: black;">ملف الشخصي</h4>       
        <div class="table-responsive">




          <form action="{{ url('saveProfile') }}" method="post" enctype="multipart/form-data">
            @csrf
            {{-- @method('PUT') --}}
      


          <table class="table">
            
            <tbody>
                <tr>
                    <td style="font-size: 18px;"><b>الاسم</b></td>
                    <td style="font-size: 18px;"><input type="text" required name="name" value="{{$user->name}}" style=" width: 400px;"></td>
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>البريد الألكتروني</b></td>    
                    <td style="font-size: 18px;"><input type="text" name="email" value="{{$user->email}}" style=" width: 400px;"></td>
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>صورة الشخصية</b></td>
                    <td style="font-size: 18px;"><input type="file"  name="selfie" accept="image/*" style=" width: 400px;" ></td>
                    <td><img src="{{$user->selfie}}" alt=""></td>
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>العنوان</b></td>
                    <td style="font-size: 18px;"><input type="text" name="address" value="{{$user->address}}" style=" width: 400px;"></td>
                 
                  </tr>
                  <tr>
                    <td style="font-size: 18px;"><b>الهاتف</b></td>
                    <td style="font-size: 18px;"><input type="number" name="phone" value="{{$user->phone}}" style=" width: 400px;"></td>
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
