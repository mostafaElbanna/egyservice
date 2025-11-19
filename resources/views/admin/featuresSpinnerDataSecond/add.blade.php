@extends('admin.layout.layout')

@section('title')

أضافه خصائص للخدمات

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
                 <li ><a href="{{ url('/adminpanal/secondService/'.getIdMainByIdSecond(getIdSecondByIdFeatures(getIDFeature($id_feature_spinner_data))))}}">{{getMainById(getIdMainByIdSecond(getIdSecondByIdFeatures(getIDFeature($id_feature_spinner_data))))}}</a></li>
                 <li  ><a href="{{ url('/adminpanal/features/'.getIdSecondByIdFeatures(getIDFeature($id_feature_spinner_data)))}}">{{getSecondById(getIdSecondByIdFeatures(getIDFeature($id_feature_spinner_data)))}}</a></li>
                 <li  ><a href="{{ url('/adminpanal/featuresSpinnerData/'.getIDFeature($id_feature_spinner_data))}}">{{getFeatureById(getIDFeature($id_feature_spinner_data))}}</a></li>
                 <li  class="active"><a href="{{ url('/adminpanal/featuresSpinnerDataSecond/'.$id_feature_spinner_data)}}">{{get_FeatureSpinnerDataName($id_feature_spinner_data)}}</a></li>

               </ol>
        </section>
        <!-- second content -->
        <section class="content">
          <div class="row">
            <!-- left column -->
            <div class="col-md-9 col-md-offset-3">
              <!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"> أضافه محتوى داخلى ل {{get_FeatureSpinnerDataName($id_feature_spinner_data)}} </h3>
                </div><!-- /.box-header -->
                <!-- form start -->

   <form class="form-label-left" role="form" method="POST" action="{{ url('/adminpanal/featuresSpinnerDataSecond') }}" >


              @include('admin.featuresSpinnerDataSecond.form')
                  <input type="hidden" name="id_feature_spinner_data" value="{{$id_feature_spinner_data}}">
               <div class="box-footer" align="center">
                    <button type="submit" id="send" class="btn btn-primary">اضافة</button>

                  </div>
              </form>
						 </div><!-- /.box -->
            </div>
          </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->

      <script type="text/javascript">
       $(document).ready(function() {
       $(function () {
         $('#removeMorefeature').hide();
       });
       });
       function addMoreFeature(){
              var j = $('#table-feature table').length;
              $('#table-feature').append('<table  class="table table-bordered " style="direction: rtl"><thead><tr><th style="text-align:center">نص المحتوى</th></tr></thead><tbody><tr><td>  <input type="text" class="form-control"  id="name'+j+'" placeholder=" نص المحتوى" name="name[]"></td>    </tr></tbody></table></p>');
              $('#removeMorefeature').show();
            }

            function removeMorefeatureCar(){
              $('#table-feature table').last().remove();
              if ($('#table-feature table').length < 2) {
                $('#removeMorefeature').hide();
              }
            }
      </script>

@endsection

@section('footer')
<!-- DataTables -->

@endsection
