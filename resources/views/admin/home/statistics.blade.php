@extends('admin.layout.layout')

 @section('content')


     <!-- Content Wrapper. Contains page content -->
     <div class="content-wrapper">
       <!-- Content Header (Page header) -->


       <!-- Main content -->
       <section class="content">

         <div class="row">

           <div class="col-md-12">
             <!-- Widget: user widget style 1 -->
             <div class="box box-widget widget-user">
               <!-- Add the bg color to the header using any of the bg-* classes -->
               <div class="widget-user-header bg-aqua-active">
                 <h3 class="widget-user-username text-center">إيجي سيرڨ</h3>

               </div>
               <div class="widget-user-image">
                 <img class="img-circle" src="{{ Request::root()}}/admin/img/user2-160x160.jpg" alt="User Avatar">
               </div>
               <div class="box-footer">
                 <div class="row">
                   <div class="col-sm-4 border-right">
                     <div class="description-block">
                       <h5 class="description-header">{{countOrder()}}</h5>
                       <h4 class="description-text">طلب</h4>
                     </div>
                     <!-- /.description-block -->
                   </div>
                   <!-- /.col -->
                   <div class="col-sm-4 border-right">
                     <div class="description-block">
                       <h5 class="description-header">{{countUser()}}</h5>
                       <h4 class="description-text">عملاء</h4>
                     </div>
                     <!-- /.description-block -->
                   </div>
                   <!-- /.col -->
                   <div class="col-sm-4">
                     <div class="description-block">
                       <h5 class="description-header">{{countMainService()}}</h5>
                       <h4 class="description-text">خدمة</h4>
                     </div>
                     <!-- /.description-block -->
                   </div>
                   <!-- /.col -->
                 </div>
                 <!-- /.row -->
               </div>
             </div>
             <!-- /.widget-user -->
           </div>
           <!-- /.col -->

           <!-- /.col -->
         </div>
         <!-- /.row -->

         <div class="row">

           <!-- /.col -->
           <div class="col-md-4 col-sm-6 col-xs-12">
             <div class="info-box">
               <span class="info-box-icon bg-green"><i class="fa fa-thumbs-o-up"></i></span>

               <div class="info-box-content" dir="rtl">
                 <h4 class="info-box-text" >طلبات  تم تسلمها</h4>
                 <span class="info-box-number">{{countAllsent()}}</span>
               </div>
               <!-- /.info-box-content -->
             </div>
             <!-- /.info-box -->
           </div>
           <!-- /.col -->
           <div class="col-md-4 col-sm-6 col-xs-12">
             <div class="info-box">
               <span class="info-box-icon bg-yellow"><i class="fa fa-eye-slash"></i></span>

               <div class="info-box-content" dir="rtl">
                 <h4 class="info-box-text">طلبات فى قيد الانتظار</h4>
                 <span class="info-box-number">{{countAlluntill()}}</span>
               </div>
               <!-- /.info-box-content -->
             </div>
             <!-- /.info-box -->
           </div>
           <!-- /.col -->
           <div class="col-md-4 col-sm-6 col-xs-12">
             <div class="info-box">
               <span class="info-box-icon bg-red"><i class="fa fa-frown-o"></i></span>

               <div class="info-box-content" dir="rtl">
                 <h4 class="info-box-text">طلبات مرفوضه</h4>
                 <span class="info-box-number">{{countAllnotsent()}}</span>
               </div>
               <!-- /.info-box-content -->
             </div>
             <!-- /.info-box -->
           </div>
           <!-- /.col -->
         </div>
         <!-- /.row -->

         <!-- =========================================================== -->
         <div class="row">
            <div class="col-md-12">

              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">احصائيات  الطلبات
                  فى سنه
                  {{$year}}

                     <form class="form-label-left" novalidate  role="form" method="POST" action="{{url('/adminpanal/buYear/statics')}}" enctype="multipart/form-data">
 {{ csrf_field() }}
                  <select class="select2" style="width:100px;" name="year">

                    @for($i=2017 ; $i<= 2100 ; $i++ )
                  <option value="{{$i}}">{{$i}}</option>
                    @endfor
                  </select>
                   <button type="submit" id="send" class="btn btn-info">أظهار الاحصائيات</button>

              {!! Form::close()!!}
                </h3>

                  <div class="box-tools pull-left">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                    </button>


                  </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-12">
                      <p class="text-center">
                        <strong>احصائيات الطلبات
                        فى سنه
                        {{$year}}<strong>
                      </p>

                      <div class="chart" >
                        <!-- Sales Chart Canvas -->
                       <canvas id="salesChart" style="height:415px;"></canvas>
                      </div>
                      <!-- /.chart-responsive -->
                    </div>
                    <!-- /.col -->

                    <!-- /.col -->
                  </div>
                  <!-- /.row -->
                </div>
                <!-- ./box-body -->

                <!-- /.box-footer -->
              </div>
              <!-- /.box -->
            </div>
            <!-- /.col -->
           </div>
       </section>
       <!-- /.content -->
     </div>
     <!-- /.content-wrapper -->
     <script type="text/javascript">
     var ctx = document.getElementById("salesChart").getContext('2d');
     var myChart = new Chart(ctx, {
         type: 'bar',
         data: {
            labels: ["يناير" ,"فبراير ","مارس"," أبريل"," مايو","يونيو","يوليو"," أغسطس","سبتمبر","أكتوبر","نوفمبر","ديسمبر"],
             datasets: [{
                 label: 'الطلبات',
                 data: [
           @foreach($new as $chart)
           @if(is_array($chart))
           {{$chart['counting']}},
           @else
             {{$chart}},
           @endif
           @endforeach

         ],
                 backgroundColor: "rgb(78, 204, 241)"
             }]
         }
     });





     //-----------------
     </script>
 @endsection
