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
                 <li ><a href="{{ url('/adminpanal/secondService/'.getIdMainByIdSecond(getIdSecondByIdFeatures($FeaturesSpinnerData->id_feature)))}}">{{getMainById(getIdMainByIdSecond(getIdSecondByIdFeatures($FeaturesSpinnerData->id_feature)))}}</a></li>
                 <li  ><a href="{{ url('/adminpanal/features/'.getIdSecondByIdFeatures($FeaturesSpinnerData->id_feature))}}">{{getSecondById(getIdSecondByIdFeatures($FeaturesSpinnerData->id_feature))}}</a></li>
                 <li  class="active"><a href="{{ url('/adminpanal/featuresSpinnerData/'.$FeaturesSpinnerData->id_feature)}}">{{getFeatureById($FeaturesSpinnerData->id_feature)}}</a></li>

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
                  <h3 class="box-title"> تعديل  =>  {{$FeaturesSpinnerData->name}}  </h3>
                </div><!-- /.box-header -->
                <!-- form start -->

  {!! Form :: model($FeaturesSpinnerData , ['route' => ['featuresSpinnerData.update', $FeaturesSpinnerData->id] , 'method' => 'PATCH'  ,'files' => 'true']) !!}

                                               @include('admin.featuresSpinnerData.form')
                                                 <input type="hidden" name="id_feature" value="{{$FeaturesSpinnerData->id_feature}}">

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
