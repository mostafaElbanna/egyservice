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
                 <li ><a href="{{ url('/adminpanal/secondService/'.getIdMainByIdSecond(getIdSecondByIdFeatures(getIDFeature($FeaturesSpinnerData->id_feature_spinner_data))))}}">{{getMainById(getIdMainByIdSecond(getIdSecondByIdFeatures(getIDFeature($FeaturesSpinnerData->id_feature_spinner_data))))}}</a></li>
                 <li  ><a href="{{ url('/adminpanal/features/'.getIdSecondByIdFeatures(getIDFeature($FeaturesSpinnerData->id_feature_spinner_data)))}}">{{getSecondById(getIdSecondByIdFeatures(getIDFeature($FeaturesSpinnerData->id_feature_spinner_data)))}}</a></li>
                 <li  ><a href="{{ url('/adminpanal/featuresSpinnerData/'.getIDFeature($FeaturesSpinnerData->id_feature_spinner_data))}}">{{getFeatureById(getIDFeature($FeaturesSpinnerData->id_feature_spinner_data))}}</a></li>
                 <li  class="active"><a href="{{ url('/adminpanal/featuresSpinnerDataSecond/'.$FeaturesSpinnerData->id_feature_spinner_data)}}">{{get_FeatureSpinnerDataName($FeaturesSpinnerData->id_feature_spinner_data)}}</a></li>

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

  {!! Form :: model($FeaturesSpinnerData , ['route' => ['featuresSpinnerDataSecond.update', $FeaturesSpinnerData->id] , 'method' => 'PATCH'  ,'files' => 'true']) !!}

                                               @include('admin.featuresSpinnerDataSecond.form')
                                                       <input type="hidden" name="id_feature_spinner_data" value="{{$FeaturesSpinnerData->id_feature_spinner_data}}">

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
