@extends('layoutA.layout')
@section('imageProfile')  
 <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
       <img src="" alt="profile"/>
     </a>
@endsection
@section('body')
<div class="row">
  <div class="bg-body-tertiary text-center">
    <form action="{{url('searchDepart')}}" method="post" class="m-3">
        @csrf
        <input type="search" name="search" style="font-size: 18px; padding: 10px;" class="text-lg rounded-sm" placeholder="بحث ">
        <button type="submit" class="text-lg btn btn-warning" style="font-size: 18px;">بحث</button>
    </form>
  </div>
  <div class="col-lg-12 col-ml-4  grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title" style="font-size: 22px; color: black;">الأقسام</h4>  
        <a href={{url('addDepart')}} class="btn btn-primary">اضافة</a>     
        <div class="table-responsive">

          <table class="table">
            <thead>
              <th style="font-size: 18px;"><b>المعرف</b></th>
              <th style="font-size: 18px;"><b>الاسم</b></th>
              <th style="font-size: 18px;"><b>الوصف</b></th>
              <th style="font-size: 18px;"><b>صورة</b></th>
              <th style="font-size: 18px;"><b>التحكم</b></th>
            </thead>
            <tbody>
              @if(count($depart)>0)
              @foreach ($depart as $item)
                  <tr>
                    <td style="font-size: 18px;">{{$item->id}}</td>
                    <td style="font-size: 18px;">{{$item->depart_name}}</td>
                    <td style="font-size: 18px;">{{$item->depart_desc}}</td>
                    <td><img src="{{$item->depart_image}}" style="width: 100px; height: 100px;;" alt="depart"></td>

                    <td>
                      <a style="font-size: 18px;" onclick="return confirm('هل أنت متأكد من حذف هذا السجل؟')" class="btn btn-danger" 
                      href="{{url('deleteDepart',$item->id)}}">حذف</a>
                      <a style="font-size: 18px;" class="btn btn-success" 
                      href="{{url('editDepart',$item->id)}}">تعديل</a>
                    </td>
                  </tr>
              @endforeach     
              @else
                  <tr><td  colspan="8"><b>لا يوجد أقسام لعرضها     </b></td></tr>
              @endif
            </tbody>
          </table>
          
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
