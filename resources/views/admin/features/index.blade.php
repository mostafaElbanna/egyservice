
@extends('admin.layout.layout')

@section('title')

كل خصائص الخدمات الفرعيه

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

          </h1>
          <br>
          <ol class="breadcrumb" dir="rtl">
                 <li><a href="{{ url('/adminpanal/mainService')}}"><i class="fa fa-dashboard"></i> خدمتنا الرئيسيه</a></li>
                 <li ><a href="{{ url('/adminpanal/secondService/'.getIdMainByIdSecond($id_second_service))}}">{{getMainById(getIdMainByIdSecond($id_second_service))}}</a></li>
                 <li  class="active"><a href="{{ url('/adminpanal/features/'.$id_second_service)}}">{{getSecondById($id_second_service)}}</a></li>

               </ol>
        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
               <h3 class="box-title"> </h3>
                    @if (Auth::user()->admin ==1 )
                     <a href="{{url('/adminpanal/features/'.$id_second_service.'/create')}}" class="btn btn-success btn-circle pull-left" style=""> أضافه بيانات طلب الخدمه الفرعيه <i class="fa fa-plus"></i> </a>

  <button class="btn btn-default btn-circle pull-left" style=" margin-left:15px;" data-toggle="modal" data-target="#filterBank"> أضافه بيانات طلب الخدمه الفرعيه موجوده مسبقا <i class="fa fa-plus"></i> </button>
@endif
                </div><!-- /.box-header -->
                <div class="row">
          <div class="col-md-4 col-md-offset-4">


            <div class="modal fade bs-example-modal-lg" id="filterBank" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="padding:3px;">
                  <section class="content">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="box box-primary">
                          <div class="box-header with-border">
                            <h3 class="box-title"> أضافه بيانات طلب الخدمه الفرعيه موجوده مسبقا</h3>
                          </div>
                         <form class="form-label-left" novalidate  role="form" method="POST" action="{{url('/adminpanal/features/'.$id_second_service.'/createExist')}}" enctype="multipart/form-data">
                            <div class="box-body" style="text-align:right">
                              <div class="item form-group">
                                <label>أسم الخاصيه </label>
                                      {{ csrf_field() }}

                                   {!!  Form::select('id_feature',featuresAll() ,null ,['class' => 'select2 select22 form-control ','placeholder' => 'أسم الخاصيه','required'=>'required' ])!!}

                              </div>
                            </div>
                            <input type="hidden" name="id_second_service" value="{{$id_second_service}}">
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
                <div class="box-body">
       <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive" style="width:100%">
        <thead >
            <tr >
                @if (Auth::user()->admin ==1 || Auth::user()->admin ==2)
                <th style="text-align: -webkit-center;">التحكم</th>
@endif

                  <th  style="text-align: -webkit-center;">ملاحظه</th>
                    <th  style="text-align: -webkit-center;">نوعيه المحتوى </th>
                      <th  style="text-align: -webkit-center;">الاسم</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($allService as  $Features)
<tr>



  @if (Auth::user()->admin ==1 )
<td style="text-align: -webkit-center;">
<a href="{{url('/adminpanal/features/'.$Features->Featuress['id'].'/delete')}}" class="btn btn-danger btn-circle"><i class="fa  fa-times"></i></a>
<a href="{{url('/adminpanal/features/'.$Features->Featuress['id'].'/edit')}}" class="btn btn-info btn-circle"><i class="fa fa-edit"></i></a>

  </td>
@elseif ( Auth::user()->admin ==2)
  <td style="text-align: -webkit-center;">
  <a href="{{url('/adminpanal/features/'.$Features->Featuress['id'].'/edit')}}" class="btn btn-info btn-circle"><i class="fa fa-edit"></i></a>

    </td>
@endif
    <td style="text-align: -webkit-center;"> {{$Features->Featuress['hint']}}</td>



    <td style="text-align: -webkit-center;">
@if ($Features->Featuress['kind']==0)
  <a href="{{url('/adminpanal/featuresSpinnerData/'.$Features->Featuress['id'])}}" class="btn btn-warning btn-circle" >محتوى القائمه <i class="fa fa-eye"></i> </a>
@elseif ($Features->Featuress['kind']==1)
  <span class="label label-warning">زر  ضغط</span>
@else
  <span class="label label-warning">محتوى نصى</span>
@endif
    </td>
     <td style="text-align: -webkit-center;">{{$Features->Featuress['name']}}</td>
   </tr>
@endforeach


        </tbody>
    </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
@endsection
