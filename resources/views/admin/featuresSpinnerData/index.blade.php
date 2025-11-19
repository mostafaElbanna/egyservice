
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
                 <li><a href="{{ url('/adminpanal/mainService')}}"><i class="fa fa-dashboard"></i>  خدمتنا الرئيسيه</a></li>
                 <li ><a href="{{ url('/adminpanal/secondService/'.getIdMainByIdSecond(getIdSecondByIdFeatures($id_feature)))}}">{{getMainById(getIdMainByIdSecond(getIdSecondByIdFeatures($id_feature)))}}</a></li>
                 <li  ><a href="{{ url('/adminpanal/features/'.getIdSecondByIdFeatures($id_feature))}}">{{getSecondById(getIdSecondByIdFeatures($id_feature))}}</a></li>
                 <li  class="active"><a href="{{ url('/adminpanal/featuresSpinnerData/'.$id_feature)}}">{{getFeatureById($id_feature)}}</a></li>

               </ol>
        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title"></h3>
                    @if (Auth::user()->admin ==1 )
                     <a href="{{url('/adminpanal/featuresSpinnerData/'.$id_feature.'/create')}}" class="btn btn-success btn-circle pull-left" style="">أضافه محتوى القائمه  <i class="fa fa-plus"></i> </a>
                   @endif
                </div><!-- /.box-header -->
                <div class="box-body">
       <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive" style="width:100%">
        <thead >
            <tr >
                @if (Auth::user()->admin ==1 ||Auth::user()->admin==2 )
                <th style="text-align: -webkit-center;">التحكم</th>
@endif


                    <th  style="text-align: -webkit-center;">بيانات داخليه</th>
                      <th  style="text-align: -webkit-center;">الاسم</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($allService as  $FeaturesSpinnerData)
<tr>



  @if (Auth::user()->admin ==1 )
<td style="text-align: -webkit-center;">
<a href="{{url('/adminpanal/featuresSpinnerData/'.$FeaturesSpinnerData->id.'/delete')}}" class="btn btn-danger btn-circle"><i class="fa  fa-times"></i></a>
<a href="{{url('/adminpanal/featuresSpinnerData/'.$FeaturesSpinnerData->id.'/edit')}}" class="btn btn-info btn-circle"><i class="fa fa-edit"></i></a>

  </td>
@elseif (Auth::user()->admin ==2)
  <td style="text-align: -webkit-center;">

  <a href="{{url('/adminpanal/featuresSpinnerData/'.$FeaturesSpinnerData->id.'/edit')}}" class="btn btn-info btn-circle"><i class="fa fa-edit"></i></a>

    </td>
@endif
    <td style="text-align: -webkit-center;">
      <a href="{{url('/adminpanal/featuresSpinnerDataSecond/'.$FeaturesSpinnerData->id)}}" class="btn btn-warning btn-circle" > محتوى القائمه الداخليه <i class="fa fa-eye"></i> </a>

    </td>
     <td style="text-align: -webkit-center;">{{$FeaturesSpinnerData->name}}</td>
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
