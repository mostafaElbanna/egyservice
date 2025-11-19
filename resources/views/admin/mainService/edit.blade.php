@extends('admin.layout.layout')

@section('title')

تعديل خدمه رئيسيه

@endsection

@section('header')



@endsection

@section('content')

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
            <!-- left column -->
            <div class="col-md-9 col-md-offset-3">
              <!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"> تعديل  =>  {{$MainService->name}}  </h3>
                </div><!-- /.box-header -->
                <!-- form start -->

  {!! Form :: model($MainService , ['route' => ['mainService.update', $MainService->id] , 'method' => 'PATCH'  ,'files' => 'true']) !!}

                                               @include('admin.mainService.form')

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
