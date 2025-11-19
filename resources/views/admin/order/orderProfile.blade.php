@extends('admin.layout.layout')

@section('title')

تفاصيل الطلب

@endsection

@section('header')

@endsection
@section('content')
<style>
    table#t01 tr:nth-child(even) {
        background-color: #eee;
    }
    table#t01 tr:nth-child(odd) {
        background-color:#fff;
    }
    table#t01 th {
        background-color: black;
        color: white;
    }

</style>
  <!-- page content -->
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
 <script src="//cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js"></script>
  <div class="content-wrapper" id="printablediv">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
        تفاصيل الطلب
        </h1>

      </section>

      <!-- Main content -->
      <section class="content">

        <div class="row">

          <!-- /.col -->
          <div class="col-md-9">
            <div class="box box-primary">

              <div class="box-body">

                <!-- /.tab-pane -->
                <div class="tab-pane" id="timeline" dir="rtl">
                  <!-- The timeline -->
                  <ul class="timeline timeline-inverse">
                    <!-- timeline time label -->
                    <li class="time-label">
                          <span class="bg-red">
                            التاريخ :
                          {{$orders->day}}/{{$orders->month}}/{{$orders->year}}
                          </span>
                    </li>
                    <!-- /.timeline-label -->
                    <!-- timeline item -->


                    <li>
                       <i class="fa fa-truck bg-blue"></i>

                       <div class="timeline-item">

<span class="time pull-left">  @if($orders->status==0)
<span class="label label-default">تحت التنفيذ </span>


@elseif($orders->status==1)
     <span class="label label-success"> تم التسليم </span>
   @else
        <span class="label label-danger">مرفوض </span>
 @endif</span>
                         <h3 class="timeline-header"> تفاصيل الخدمه</h3>

                         <div class="timeline-body">
                             <div class="table-responsive">
                                 <table  id="t01" class="table table-bordered no-margin" style="border: 1px solid #333;">
                                     <thead style="border: 1px solid #333;">
                                     <tr style="border: 1px solid #333;">
                                       @foreach ($orders->ordersData as  $orderDataall)
                                         @foreach ($orderDataall->FeatureData as  $dataDetails)
                                             @if ($dataDetails->Features['kind']!=1)
                                           <th  style="text-align: -webkit-center; border: 1px solid #333;">{{$dataDetails->Features['name']}}</th>
                                              @endif
                                         @endforeach

                                       @endforeach



                                     </tr>
                                     </thead>
                                     <tbody>
                                     <?php $total=0; ?>
                                        <tr style="border: 1px solid #333;">
                                     @foreach ($orders->ordersData as  $orderDataall)
                                       @foreach ($orderDataall->FeatureData as  $dataDetails)
                             @if ($dataDetails->Features['kind']!=1)
                       <td style="text-align: -webkit-center; border: 1px solid #333;">

                                  {{$dataDetails['data']}}

                       </td>


                                          @endif
                                   @endforeach
                                      @endforeach
                                   </tr>

                                     </tbody>
                                 </table>
                             </div>
                             <!-- /.table-responsive -->
                         </div>

                       </div>
                     </li>
                     <!-- END timeline item -->
                     <!-- timeline item -->
                     @foreach ($orders->ordersData as  $orderDataall)
                       @foreach ($orderDataall->FeatureData as  $dataDetails)
             @if ($dataDetails->Features['kind']==1)
           <li id="bana">
             <i class="fa fa-camera bg-purple"></i>

             <div class="timeline-item">


               <h3 class="timeline-header"> {{$dataDetails->Features['name']}}</h3>

               <div class="timeline-body">
                 <div class="row">
                   <div class='list-group gallery'>
                     <?php  $orderimages=explode("$",$dataDetails['data']); ?>
                            @foreach ($orderimages as  $img)

@if (!empty($img))
  <div class='col-sm-4 col-xs-6 col-md-3 col-lg-3' style="float: right;">
 <a class="thumbnail fancybox" id="no" rel="ligthbox" href="http://haseboty.com/egyserv/imagesUploadedByMobile/{{$img}}">
 <img  alt=""  src="http://haseboty.com/egyserv/imagesUploadedByMobile/{{$img}}" class="img-responsive m" style="height: 160px;
width: 160px;" />

 </a>
 </div>
@endif

                            @endforeach


</div></div>


               </div>
             </div>
           </li>

                                                     @endif
                                              @endforeach
                                                 @endforeach
           <!-- END timeline item -->
                    <!-- END timeline item -->
                    <!-- timeline item -->

                    <!-- END timeline item -->
                    <!-- timeline time label -->

                    <!-- END timeline item -->
                    <li>
                      <i class="fa fa-clock-o bg-gray"></i>
                    </li>
                  </ul>
                   <a  onclick="javascript:printDiv('printablediv')" id="mybox" class="btn btn-default pull-left"><i class="fa fa-print"></i> طباعه</a>
                </div>
                <!-- /.tab-pane -->

                <!-- /.tab-pane -->
              </div>
              <!-- /.tab-content -->
            </div>
            <!-- /.nav-tabs-custom -->
          </div>
          <!-- /.col -->
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="box box-primary">
              <div class="box-body box-profile">
                <img class="profile-user-img img-responsive img-circle" src="{{ Request::root()}}/admin/img/user2-160x160.jpg" alt="User profile picture">

                <h3 class="profile-username text-center" style="margin-top:15px;">{{$orders->name}}</h3>

                <p class="text-muted text-center">{{$orders->Secondservice['name']}}</p>

                <ul class="list-group list-group-unbordered">
                  @if (!empty($orders->ssn))
                    <li class="list-group-item">
                      <b dir="rtl">{{$orders->ssn}}</b> <a class="pull-right">  <i class="fa fa-newspaper-o"></i></a>
                    </li>
                  @endif

                  @if (!empty($orders->email))
                    <li class="list-group-item" id="mail">
                      <b dir="rtl"><a href="mailto:{{$orders->email}}">{{$orders->email}}</a></b> <a class="pull-right">  <i class="fa fa-envelope"></i></a>
                    </li>
                  @endif

                  @if (!empty($orders->mobile1))
                    <li class="list-group-item">
                      <b dir="rtl">{{$orders->mobile1}}</b> <a class="pull-right">  <i class="fa fa-phone"></i></a>
                    </li>
                  @endif

                  @if (!empty($orders->mobile2))
                    <li class="list-group-item">
                      <b dir="rtl">{{$orders->mobile2}}</b> <a class="pull-right">  <i class="fa fa-fax"></i></a>
                    </li>
                  @endif

                  @if (!empty($orders->address))
                    <li class="list-group-item">
                      <b dir="rtl">{{$orders->address}}</b> <a class="pull-right">  <i class="fa fa-home"></i></a>
                    </li>
                  @endif

                </ul>

              <!--  <a href="#" class="btn btn-primary btn-block"><b>Follow</b></a>-->
              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box -->


            <!-- /.box -->
          </div>
        </div>
        <!-- /.row -->

      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <style>@media print {
   a[href]:after {
      content: none !important;
   }
}
@media print {

  a[href]:after {
    content: " (" attr(href) ")";
  }

}
</style>
    <script>
    $(document).ready(function(){
        //FANCYBOX
        //https://github.com/fancyapps/fancyBox
        $(".fancybox").fancybox({
            openEffect: "none",
            closeEffect: "none"
        });
    });

    </script>
    <!-- /.content-wrapper -->
  <script language="javascript" type="text/javascript">
      function printDiv(divID) {
          //Get the HTML of div
          var divElements = document.getElementById(divID).innerHTML;
          //Get the HTML of whole page
          var oldPage = document.body.innerHTML;

          //Reset the page's HTML with div's HTML only
          document.body.innerHTML =
              "<html><head><title></title></head><body>" +
              divElements + "</body>";
          document.getElementById('mybox').style.display = "none";
          document.getElementById('mail').style.display = "none";
  document.getElementById('bana').style.display = "none";
          //Print Page
          window.print();

          //Restore orignal HTML
          document.body.innerHTML = oldPage;


      }
  </script>
  @endsection
