@extends('admin.layout.layout')
 @section('content')
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
       الصفحه الرئيسيه

      </h1>

    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>{{countOrder()}}</h3>

              <p>الطلبات الجديده</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="{{url('/adminpanal/order')}}" class="small-box-footer">كل الطلبات <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3>{{countMainService()}}</h3>

              <p>خدماتنا الرئيسيه</p>
            </div>
            <div class="icon">
              <i class="fa fa-life-saver"></i>
            </div>
            <a href="{{url('/adminpanal/mainService')}}" class="small-box-footer">جميع خدماتنا الرئيسيه <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3>{{countSecondService()}}</h3>

              <p>خدمتنا الفرعيه</p>
            </div>
            <div class="icon">
              <i class="fa fa-random"></i>
            </div>
            <a href="{{url('/adminpanal')}}" class="small-box-footer">جميع الخدمات الفرعيه <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>{{countUser()}}<sup style="font-size: 20px"></sup></h3>

              <p>عدد العملاء</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
            <a href="{{url('/adminpanal/clients')}}" class="small-box-footer"> كل العملاء  <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->

            <div class="row">
              <div class="col-md-12">
                <div class="box">
                  <div class="box-header with-border">
                    <h3 class="box-title">  أحصائيات الطلبات فى السنه الحاليه : {{date('Y')}}</h3>

                    <div class="box-tools pull-left">
                      <button type="button" class="btn btn-box-tool"  style="right:0;"data-widget="collapse"><i class="fa fa-minus"></i>
                      </button>

                    </div>
                  </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                    <div class="row">
                      <div class="col-md-12">
                        <p class="text-center">
                          <strong>أحصائيات الطلبات فى السنه الحاليه : {{date('Y')}}</strong>
                        </p>

                        <div class="chart" >
                          <!-- Sales Chart Canvas -->
                         <canvas id="myChart" style="height:415px;"></canvas>
                        </div>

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
            <!-- /.row -->
            <div class="row">
         <div class="col-md-12">


          <!-- TABLE: LATEST ORDERS -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">أخر الطلبات</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>

              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="table-responsive">
                <table class="table no-margin">
                  <thead>
                  <tr>

  <th  style="text-align: -webkit-center;">الحاله</th>
                    <th style="text-align: -webkit-center;">التاريخ</th>
                    <th  style="text-align: -webkit-center;">نوع الخمه</th>

                     <th  style="text-align: -webkit-center;">التليفون</th>
                 <th  style="text-align: -webkit-center;">العنوان</th>
                    <th  style="text-align: -webkit-center;">أسم العميل</th>
                  </tr>
                  </thead>
                  <tbody>
                        @foreach ($allOrders as  $order)
                  <tr>
                    <td style="text-align: -webkit-center;">
                                               @if($order->status==0)
                  <span class="label label-warning">تحت التنفيذ </span>


                           @elseif($order->status==1)
                                                   <span class="label label-success"> تم التسليم </span>
                                                 @else
                                                      <span class="label label-danger">مرفوض </span>
                                               @endif
                                           </td>
                    <td style="text-align: -webkit-center;">{{$order->day}} / {{$order->month}} / {{$order->year}} </td>
                    <td style="text-align: -webkit-center;"><span class="label label-success"> {{$order->Secondservice['name']}} </span></td>

                        <td style="text-align: -webkit-center;">{{$order->mobile1}} / {{$order->mobile2}} </td>
                            <td style="text-align: -webkit-center;">{{$order->address}}  </td>
                    <td style="text-align: -webkit-center;"> <a href="{{url('/adminpanal/order/orderProfile/'.$order->id)}}">{{$order->clients['name']}}</a></td>



                  </tr>
@endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.table-responsive -->
            </div>
            <!-- /.box-body -->
            <div class="box-footer clearfix">

              <a href="{{url('/adminpanal/order')}}" class="btn btn-sm btn-info btn-flat pull-right">كل الطلبات</a>
            </div>
            <!-- /.box-footer -->
          </div>
          <!-- /.box -->
         </div>
       </div>
    </section>
    <!-- /.content -->
</div>
<script>
    var ctx = document.getElementById("myChart").getContext('2d');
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


</script>
 @endsection
