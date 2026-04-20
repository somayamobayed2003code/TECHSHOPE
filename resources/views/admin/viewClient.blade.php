@extends('layoutA.layout')
@section('imageProfile')  
 <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
       <img src="" alt="profile"/>
     </a>
@endsection
@section('body')
<div class="row">
  <div class="bg-body-tertiary text-center">
    <form action="{{url('searchClient')}}" method="post" class="m-3">
        @csrf
        <input type="search" name="search" style="font-size: 18px; padding: 10px;" class="text-lg rounded-sm" placeholder="بحث ">
        <button type="submit" class="text-lg btn btn-warning" style="font-size: 18px;">بحث</button>
    </form>
  </div>
  <div class="col-lg-12 col-ml-4  grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title" style="font-size: 22px; color: black;">العملاء</h4>  
        {{-- <a href={{url('addDepart')}} class="btn btn-primary">اضافة</a>      --}}
        <div class="table-responsive">

          <table class="table">
            <thead>
              <th style="font-size: 18px;"><b>المعرف</b></th>
              <th style="font-size: 18px;"><b>الاسم</b></th>
              <th style="font-size: 18px;"><b>البريد الألكتروني</b></th>

              <th style="font-size: 18px;"><b>الهاتف</b></th>
              <th style="font-size: 18px;"><b>العنوان</b></th>
              <th style="font-size: 18px;"><b>صورة الشخصية</b></th>
              <th style="font-size: 18px;"><b>التحكم</b></th>
            </thead>
            <tbody>
              @if(count($client)>0)
              @foreach ($client as $item)
                  <tr>
                    <td style="font-size: 18px;">{{$item->id}}</td>
                    <td style="font-size: 18px;">{{$item->name}}</td>
                    <td style="font-size: 18px;">{{$item->email}}</td>

                    <td style="font-size: 18px;">{{$item->phone}}</td>
                    <td style="font-size: 18px;">{{$item->address}}</td>
                    <td><img src="{{$item->selfie}}" style="width: 100px; height: 100px;;" alt="depart"></td>

                    <td>
                      <a style="font-size: 18px;" onclick="return confirm('هل أنت متأكد من حذف هذا السجل؟')" class="btn btn-danger" 
                      href="{{url('deleteClient',$item->id)}}">حذف</a>
                    </td>
                  </tr>
              @endforeach     
              @else
                  <tr><td  colspan="8"><b>لا يوجد عملاء لعرضهم     </b></td></tr>
              @endif
            </tbody>
          </table>
          
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
