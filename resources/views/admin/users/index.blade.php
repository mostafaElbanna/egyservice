
@extends('admin.layout.layout')

@section('title')

ALL Users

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
            <small>الأعضاء</small>
          </h1>

        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">جميع أعضاء الموقع</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
       <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive" style="width:100%">
        <thead >
            <tr >
                <th style="text-align: -webkit-center;">التحكم</th>
                <th style="text-align: -webkit-center;">نوع العضو</th>
                <th  style="text-align: -webkit-center;">البريد الالكترونى</th>
                <th  style="text-align: -webkit-center;">الاسم</th>

            </tr>
        </thead>

        <tbody>
        @foreach ($allusers as  $user)
<tr>




<td style="text-align: -webkit-center;">
<a href="{{url('/adminpanal/users/'.$user->id.'/delete')}}" class="btn btn-danger btn-circle"><i class="fa  fa-times"></i></a>
<a href="{{url('/adminpanal/users/'.$user->id.'/edit')}}" class="btn btn-info btn-circle"><i class="fa fa-edit"></i></a>

  </td>
  @if ($user->admin==0)
       <td style="text-align: -webkit-center;">Read</td>
     @elseif ($user->admin==1)
          <td style="text-align: -webkit-center;">Write</td>
        @else
          <td style="text-align: -webkit-center;">Edit</td>
  @endif

   <td style="text-align: -webkit-center;"><a href="mailto:{{$user->email}}">  {{$user->email}} </a></td>
   <td style="text-align: -webkit-center;">{{$user->name}}</td>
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
