
@extends('admin.layout.layout')

@section('title')

كل الخدمات الرئيسيه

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
            <small>الخدمات</small>
          </h1>

        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">جميع خدمتنا</h3>
  @if (Auth::user()->admin ==1 )
                       <a href="{{url('/adminpanal/mainService/create')}}" class="btn btn-success btn-circle pull-left" style="margin-top: -20px;"> أضافه خدمه رئيسيه <i class="fa fa-plus"></i> </a>
@endif
                </div><!-- /.box-header -->
                <div class="box-body">
       <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive" style="width:100%">
        <thead >
            <tr >
                @if (Auth::user()->admin ==1 || Auth::user()->admin ==2)
                <th style="text-align: -webkit-center;">التحكم</th>
              @endif
<th style="text-align: -webkit-center;">الخدمات الفرعيه</th>
                <th  style="text-align: -webkit-center;">الاسم</th>
                  <th  style="text-align: -webkit-center;">اللوجو</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($allService as  $MainService)
<tr>



  @if (Auth::user()->admin ==1 )
<td style="text-align: -webkit-center;">
<a href="{{url('/adminpanal/mainService/'.$MainService->id.'/delete')}}" class="btn btn-danger btn-circle"><i class="fa  fa-times"></i></a>
<a href="{{url('/adminpanal/mainService/'.$MainService->id.'/edit')}}" class="btn btn-info btn-circle"><i class="fa fa-edit"></i></a>

  </td>
@elseif (Auth::user()->admin ==2)
  <td style="text-align: -webkit-center;">

  <a href="{{url('/adminpanal/mainService/'.$MainService->id.'/edit')}}" class="btn btn-info btn-circle"><i class="fa fa-edit"></i></a>

    </td>
@endif
  <td style="text-align: -webkit-center;">
  <a href="{{url('/adminpanal/secondService/'.$MainService->id)}}" class="btn btn-success btn-circle"><i class="fa fa-random"></i></a>

    </td>
   <td style="text-align: -webkit-center;">{{$MainService->name}}</td>
    <td style="text-align: -webkit-center;">  <img src="{{Request::root().'/images/'.$MainService->logo}}" width="50" hieght="70"></td>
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
