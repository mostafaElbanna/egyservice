
@extends('admin.layout.layout')

@section('title')

كل الطلبات

@endsection

@section('header')

@endsection
@section('content')
  <!-- page content -->

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            <small>الطلبات</small>
          </h1>

        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">جميع الطلبات</h3>
                    <button class="btn btn-primary btn-circle pull-left" style="margin-top: -20px; margin-left:15px;" data-toggle="modal" data-target="#Filtter"> بحث متقدم <i class="fa fa-search"></i> </button>
                      <a href="{{url('/adminpanal/order')}}"class="btn btn-info btn-circle pull-left" style="margin-top: -20px; margin-left:15px;" >جميع الطلبات <i class="fa  fa-certificate"></i> </a>
                </div><!-- /.box-header -->
                <div class="box-body">

       <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive" style="width:100%">
        <thead >
            <tr >
                @if (Auth::user()->admin ==1 )
                <th style="text-align: -webkit-center;">التحكم</th>
              @endif
                @if (Auth::user()->admin ==1 || Auth::user()->admin ==2 )
                 <th  style="text-align: -webkit-center;">تغير الحاله</th>
               @endif
                 <th  style="text-align: -webkit-center;">حاله الطلب</th>
                <th style="text-align: -webkit-center;">التاريخ</th>
                <th  style="text-align: -webkit-center;"> نوع الخدمه</th>

                 <th  style="text-align: -webkit-center;">التليفون</th>
             <th  style="text-align: -webkit-center;">العنوان</th>
                <th  style="text-align: -webkit-center;">أسم العميل</th>

            </tr>
        </thead>

        <tbody>
        @foreach ($allOrders as  $order)
<tr>



  @if (Auth::user()->admin ==1  )
<td style="text-align: -webkit-center;">
<a href="{{url('/adminpanal/order/'.$order->id.'/delete')}}" class="btn btn-danger btn-circle"><i class="fa  fa-times"></i></a>
  </td>
@endif
  @if (Auth::user()->admin ==1 || Auth::user()->admin ==2 )
  <td style="text-align: -webkit-center;">
     <a  class="btn btn-warning btn-circle" data-toggle="modal" data-target="#AddStatus"> تغير حاله الطلب  </a>
</td>
@endif
  <td style="text-align: -webkit-center;">
                             @if($order->status==0)
<span class="label label-default">تحت التنفيذ </span>


         @elseif($order->status==1)
                                 <span class="label label-success"> تم التسليم </span>
                               @else
                                    <span class="label label-danger">مرفوض </span>
                             @endif
                         </td>
  <td style="text-align: -webkit-center;">{{$order->day}} / {{$order->month}} / {{$order->year}} </td>
  <td style="text-align: -webkit-center;"><span class="label label-success"> {{$order->Secondservice['name']}} </span></td>

      <td style="text-align: -webkit-center;">{{$order->mobile1}} / {{$order->mobile2}} </td>
          <td style="text-align: -webkit-center;">{{$order->address}}  </td>
  <td style="text-align: -webkit-center;"> <a href="{{url('/adminpanal/order/orderProfile/'.$order->id)}}">{{$order->clients['name']}}</a></td>


   </tr>

   <div class="row">
<div class="col-md-4 col-md-offset-4">


<div class="modal fade bs-example-modal-lg" id="AddStatus" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
 <div class="modal-dialog modal-lg">
   <div class="modal-content" style="padding:3px;">
     <section class="content">
       <div class="row">
         <div class="col-md-12">
           <div class="box box-primary">
             <div class="box-header with-border">
               <h3 class="box-title"> تغير حاله الطلب</h3>
             </div>
            <form class="form-label-left" novalidate  role="form" method="POST" action="{{url('/adminpanal/order/'.$order->id.'/sent')}}" enctype="multipart/form-data">
               <div class="box-body" style="text-align:right">
                 <div class="item form-group">
                   <label>حاله الطلب </label>
                         {{ csrf_field() }}

                      {!!  Form::select('status',orderStatus() ,null ,['class' => 'select2 select22 form-control ','placeholder' => 'حاله الطلب','required'=>'required' ])!!}

                 </div>
               </div>

              <div class="box-footer" align="center">
                   <button type="submit" id="send" class="btn btn-primary">اضافة</button>
                 </div>

             </form>
           </div>
         </div>
       </div>
     </section>
   </div>
 </div>
</div>
</div>
</div>
@endforeach


        </tbody>
    </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->

             <div class="row">
          <div class="col-md-4 col-md-offset-4">


          <div class="modal fade bs-example-modal-lg" id="Filtter" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
           <div class="modal-dialog modal-lg">
             <div class="modal-content" style="padding:3px;">
               <section class="content">
                 <div class="row">
                   <div class="col-md-12">
                     <div class="box box-primary">
                       <div class="box-header with-border">
                         <h3 class="box-title"> بحث متقدم عن الطلبات</h3>
                       </div>
                      <form class="form-label-left" novalidate  role="form" method="POST" action="{{url('/adminpanal/order/search')}}" enctype="multipart/form-data">
                         <div class="box-body" style="text-align:right">
                           <div class="item form-group">
                             <label>خدمتنا الرئيسيه </label>


                               {!!  Form::select('main',main_service(),null ,['class' => 'select2 select22 form-control '])!!}

                           </div><!-- /.form group -->
                            @foreach (featuresWithSpinner() as  $spinner)
                              <div class="item form-group">
                                <label>{{$spinner->name}} </label>


                                   {!!  Form::select('data[]',featuresWithSpinnerDataByID($spinner->id),null ,['class' => 'select2 select22 form-control ' ])!!}

                              </div>
                            @endforeach
                            <!-- Date and time range -->
                                  <div class="form-group">
                                    <label>على حسب الفترة من - الى </label>
                                    <div class="input-group">
                                      <div class="input-group-addon">
                                        <i class="fa fa-clock-o"></i>
                                      </div>
                                      <input name="daterang" type="text" class="form-control pull-right" id="reservationtime" dir="rtl">
                                    </div><!-- /.input group -->
                                  </div><!-- /.form group -->
                                {{ csrf_field() }}

                         </div>

                        <div class="box-footer" align="center">
                             <button type="submit" id="send" class="btn btn-primary">بحث</button>
                           </div>

                       </form>
                     </div>
                   </div>
                 </div>
               </section>
             </div>
           </div>
          </div>
          </div>
          </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
@endsection
