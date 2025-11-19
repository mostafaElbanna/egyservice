@extends('admin.layout.layout')

@section('title')
تعديل خدمه فرعيه ثانيه

@endsection

@section('header')



@endsection

@section('content')

  <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>

          </h1>
          <br>

          <ol class="breadcrumb" dir="rtl">
                 <li><a href="{{ url('/adminpanal/mainService')}}"><i class="fa fa-dashboard"></i>  خدمتنا الرئيسيه</a></li>
                 <li  class="active"><a href="{{ url('/adminpanal/secondService/'.$SecondService->id_main_service)}}">{{getMainById($SecondService->id_main_service)}}</a></li>

               </ol>
        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <!-- left column -->
            <div class="col-md-9 col-md-offset-3">
              <!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"> تعديل  =>  {{$SecondService->name}}  </h3>
                </div><!-- /.box-header -->
                <!-- form start -->

  {!! Form :: model($SecondService , ['route' => ['secondService.update', $SecondService->id] , 'method' => 'PATCH'  ,'files' => 'true']) !!}

                                               @include('admin.secondService.form')
                                                 <input type="hidden" name="id_main_service" value="{{$SecondService->id_main_service}}">

 <div class="box-footer" align="center">


                    <button type="submit" id="send" class="btn btn-primary">تعديل </button>
                  </div>
              </form>
						 </div><!-- /.box -->
            </div>
          </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->


@endsection

@section('footer')
<!-- DataTables -->

@endsection
