@extends('layoutA.layout')
@section('imageProfile')  
 <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
       <img src="" alt="profile"/>
     </a>
@endsection
@section('body')
<div class="row">
  <div class="col-lg-6 col-ml-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title" style="font-size: 22px; color: black;">تعديل القسم</h4>       
        <div class="table-responsive">

          <form action="{{ url('updateDepart',$depart->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- @method('PUT') --}}


          <table class="table">
            
            <tbody>
              <tr>
                  <td style="font-size: 18px;"><b>اسم القسم</b></td>
                  <td style="font-size: 18px;"><input type="text" required value={{$depart->depart_name}} name="depart_name" style=" width: 400px;"></td>
                </tr>
                <tr>
                  <td style="font-size: 18px;"><b>وصف القسم</b></td> 
                  <td style="font-size: 18px;">
                  <textarea name="depart_desc" required  cols="42" rows="10">{{$depart->depart_desc}}</textarea>    
                  </td>        
                </tr>
              
                <tr>
                  <td style="font-size: 18px;"><b>صورة القسم</b></td>
                  <td style="font-size: 18px;"><input type="file"  name="depart_image" accept="image/*" ></td>
                 <img src="{{asset($depart->depart_image)}}" style="width: 160px; height: 160px; margin-right: 136px;" alt="depart" />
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
