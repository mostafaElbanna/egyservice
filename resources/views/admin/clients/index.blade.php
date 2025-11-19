
@extends('admin.layout.layout')

@section('title')

كل العملاء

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
            <small>العملاء</small>
          </h1>

        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">جميع العملاء</h3>
                </div><!-- /.box-header -->
                <div class="box-body">

       <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive" style="width:100%">
        <thead >
            <tr >
              @if (Auth::user()->admin ==1 )
                <th style="text-align: -webkit-center;">التحكم</th>
              @endif


                <th style="text-align: -webkit-center;">رقم الهاتف</th>
                <th  style="text-align: -webkit-center;">العنوان</th>
                <th  style="text-align: -webkit-center;">الاسم</th>
                  <th  style="text-align: -webkit-center;">الرقم القومى</th>

            </tr>
        </thead>

        <tbody>
        @foreach ($allClients as  $user)
<tr>



  @if (Auth::user()->admin ==1 )
    <td style="text-align: -webkit-center;">
    <a href="{{url('/adminpanal/clients/'.$user->id.'/delete')}}" class="btn btn-danger btn-circle"><i class="fa  fa-times"></i></a>
      </td>
  @endif


   <td style="text-align: -webkit-center;">{{$user->phone}}</td>
   <td style="text-align: -webkit-center;" dir="rtl"> {{$user->address}}</td>
   <td style="text-align: -webkit-center;">{{$user->name}}</td>
   <td style="text-align: -webkit-center;">{{$user->ssn}}</td>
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
