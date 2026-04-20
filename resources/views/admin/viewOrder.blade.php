@extends('layoutA.layout')
@section('imageProfile')  
 <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
       <img src="" alt="profile"/>
     </a>
@endsection
@section('body')
<div class="row">
  <div class="col-lg-12 col-ml-4  grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title" style="font-size: 22px; color: black;">الطلبات</h4>
        <a href={{url('viewOrderDone')}} class="btn btn-primary">الطلبات المنفذة</a>     

        <div class="table-responsive">

          <table class="table">
            <thead>
              <th style="font-size: 18px;"><b>المعرف</b></th>
              <th style="font-size: 18px;"><b>الاسم</b></th>
              <th style="font-size: 18px;"><b>الوصف</b></th>
              <th style="font-size: 18px;"><b>صورة</b></th>
              <th style="font-size: 18px;"><b>السعر</b></th>
              <th style="font-size: 18px;"><b>اللون</b></th>
              <th style="font-size: 18px;"><b>الحسم</b></th>
              <th style="font-size: 18px;"><b>القسم</b></th>
              <th style="font-size: 18px;"><b>العنوان</b></th>
              <th style="font-size: 18px;"><b>الكمية</b></th>
              <th style="font-size: 18px;"><b>شراء</b></th>
              <th style="font-size: 18px;"><b>التحكم</b></th>
            </thead>
            <tbody>
              @if(count($order)>0)
              @foreach ($order as $item)
                  <tr>
                    <td style="font-size: 18px;">{{$item->id}}</td>
                    <td style="font-size: 18px;">{{$item->name}}</td>
                    <td style="font-size: 18px;">{{$item->desc}}</td>
                    <td style="font-size: 18px;"><img src="{{$item->image}}" style="width: 100px; height: 100px;;" alt="depart"></td>
                    <td style="font-size: 18px;">{{$item->price}}</td>
                    <td style="font-size: 18px;">{{$item->color}}</td>
                    <td style="font-size: 18px;">{{$item->discount}}</td>
                    <td style="font-size: 18px;">{{$item->depart_name}}</td>
                    <td style="font-size: 18px;">{{$item->address}}</td>
                    <td style="font-size: 18px;">{{$item->quantity}}</td>
                    
                    <td>
                      
          <form action="{{ url('doneOrder',$item->myId) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="date" min="0" max="100" name="delivery" required style="padding: 10px; margin: 4px;" /> <br>
            <button type="submit" class="btn btn-primary">اتمام الطلب</button>
          </form>
                     
                    </td>
                    <td>
                        <a style="font-size: 18px;" onclick="return confirm('هل أنت متأكد من حذف هذا السجل؟')" class="btn btn-danger" 
                        href="{{url('deleteOrder',$item->myId)}}">حذف</a>
                    </td>
                  </tr>
              @endforeach     
              @else
                  <tr><td  colspan="8"><b>لا يوجد طلبات لعرضها     </b></td></tr>
              @endif
            </tbody>
          </table>
          
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
