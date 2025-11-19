<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>إيجي سيرڨ</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Bootstrap 3.3.5 -->
    {!! Html::style('/admin/css/bootstrap.css') !!}

    <!-- Font Awesome -->

     {!! Html::style('/admin/css/font-awesome.min.css') !!}
    <!-- Ionicons -->

       {!! Html::style('/admin/css/ionicons.min.css') !!}

       {!! Html::style('/admin/css/_all-skins.min.css') !!}
    <!-- iCheck -->
     {!! Html::style('/admin/css/skins/blue.css') !!}

       {!! Html::style('/admin/css/flat-blue.css') !!}



    <!-- jvectormap -->

       {!! Html::style('/admin/css/jquery-jvectormap-1.2.2.css') !!}
    <!-- Date Picker -->
       {!! Html::style('/admin/css/datepicker3.css') !!}
    <!-- Daterange picker -->

       {!! Html::style('/admin/css/daterangepicker-bs3.css') !!}
    <!-- bootstrap wysihtml5 - text editor -->

       {!! Html::style('/admin/css/bootstrap3-wysihtml5.min.css') !!}
    <!-- Theme style -->

       {!! Html::style('/admin/css/style.css') !!}

    <!-- jQuery 2.1.4 -->

         {!! Html::style('/admin/datatables.net-bs/css/dataTables.bootstrap.min.css') !!}

         {!! Html::style('/admin/datatables.net-buttons-bs/css/buttons.bootstrap.min.css') !!}

         {!! Html::style('/admin/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css') !!}

         {!! Html::style('/admin/datatables.net-responsive-bs/css/responsive.bootstrap.min.css') !!}

         {!! Html::style('/admin/datatables.net-scroller-bs/css/scroller.bootstrap.min.css') !!}

            {!! Html::style('/admin/css/captionbox.css') !!}
     {!! Html::script('/admin/js/jQuery-2.1.4.min.js') !!}
    <!-- jQuery UI 1.11.4 -->

     {!! Html::script('/admin/js/jquery-ui.min.js') !!}
      {!! Html::style('/admin/css/sweetalert2.css') !!}
     {!! Html::style('/admin/build/css/custom.css') !!}

         {!! Html::style('/admin/css/select2.min.css') !!}
   {!! Html::script('/admin/js/sweetalert2.js') !!}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.1.4/Chart.min.js"></script>
  <link rel="shortcut icon" href="{{ Request::root()}}/admin/img/favicon.ico">
    @yield('header')
    <style media="screen">
      .select22{
        width: 820px;
      }
    </style>
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a href="{{url('/adminpanal')}}" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><b>إيجي سيرڨ</b></span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b> إيجي سيرڨ </b></span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="{{ Request::root()}}/admin/img/user2-160x160.jpg" class="user-image" alt="User Image">
                  <span class="hidden-xs"><i class="fa fa-gears"></i></span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="{{ Request::root()}}/admin/img/user2-160x160.jpg" class="img-circle" alt="User Image">
                    <p>
                  {{ Auth::user()->name }}
                      <small> عضو من {{date('Y')}}</small>
                    </p>
                  </li>
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-right">

                      <a href="{{ route('logout') }}"  onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" class="btn btn-default btn-flat"> تسجيل الخروج   <i class="fa fa-share nav_icon"></i></a>
 <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            {{ csrf_field() }}
                                        </form>
                    </div>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
      </header>



 @include('/admin/layout/nav')


         @yield('content')

           @include('/admin/layout/f_message')





 <footer class="main-footer" style="text-align: center">
        <strong>جميع الحقوق محفوظة &copy; {{date('Y')}}-{{date('Y')+1}} <a target="_blanck" href="http://haseboty.com">حاسبوتى</a>.</strong>
      </footer>

      <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <!-- Create the tabs -->
        <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
          <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
          <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
        </ul>
      </aside><!-- /.control-sidebar -->
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->


    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->

    <!-- Bootstrap 3.3.5 -->


      {!! Html::script('/admin/js/select2.min.js') !!}
       <script type="text/javascript">
   $('.select2').select2({
   dir:"rtl",


   });
       </script>
     {!! Html::script('/admin/validator/validator.js') !!}
    {!! Html::script('/admin/js/bootstrap.min.js') !!}
    <!-- Sparkline -->

    {!! Html::script('/admin/js/jquery.sparkline.min.js') !!}
    <!-- jvectormap -->

<!-- Datatables -->
 {!! Html::script('/admin/build/js/custom.min.js') !!}

   {!! Html::script('/admin/datatables.net/js/jquery.dataTables.min.js') !!}

   {!! Html::script('/admin/datatables.net-bs/js/dataTables.bootstrap.min.js') !!}

   {!! Html::script('/admin/datatables.net-buttons/js/dataTables.buttons.min.js') !!}

   {!! Html::script('/admin/datatables.net-buttons-bs/js/buttons.bootstrap.min.js') !!}

   {!! Html::script('/admin/datatables.net-buttons/js/buttons.flash.min.js') !!}

   {!! Html::script('/admin/datatables.net-buttons/js/buttons.html5.min.js') !!}

   {!! Html::script('/admin/datatables.net-buttons/js/buttons.print.min.js') !!}

   {!! Html::script('/admin/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js') !!}

   {!! Html::script('/admin/datatables.net-keytable/js/dataTables.keyTable.min.js') !!}

   {!! Html::script('/admin/datatables.net-responsive/js/dataTables.responsive.min.js') !!}

   {!! Html::script('/admin/datatables.net-responsive-bs/js/responsive.bootstrap.js') !!}

   {!! Html::script('/admin/datatables.net-scroller/js/dataTables.scroller.min.js') !!}

   {!! Html::script('/admin/jszip/dist/jszip.min.js') !!}

   {!! Html::script('/admin/pdfmake/build/pdfmake.min.js') !!}

   {!! Html::script('/admin/pdfmake/build/vfs_fonts.js') !!}

    {!! Html::script('/admin/js/jquery-jvectormap-1.2.2.min.js') !!}

    {!! Html::script('/admin/js/jquery-jvectormap-world-mill-en.js') !!}
    <!-- jQuery Knob Chart -->

    {!! Html::script('/admin/js/jquery.knob.js') !!}
    <!-- daterangepicker -->

    {!! Html::script('/admin/js/moment.min.js') !!}

    {!! Html::script('/admin/js/daterangepicker.js') !!}
    <!-- datepicker -->

    {!! Html::script('/admin/js/bootstrap-datepicker.js') !!}
    <!-- Bootstrap WYSIHTML5 -->

    {!! Html::script('/admin/js/bootstrap3-wysihtml5.all.min.js') !!}
    <!-- Slimscroll -->

    {!! Html::script('/admin/js/jquery.slimscroll.js') !!}
    <!-- FastClick -->

    {!! Html::script('/admin/js/fastclick.js') !!}
    <!-- AdminLTE App -->


 {!! Html::script('/admin/js/app.js') !!}
    <!-- AdminLTE for demo purposes -->


    {!! Html::script('/admin/js/demo.js') !!}

    <script type="text/javascript">
         $(".select2").select2({
         dir:"rtl",
         });
         //Date range picker
         $('#reservation').daterangepicker();
         //Date range picker with time picker
         $('#reservationtime').daterangepicker({timePicker: false, timePickerIncrement: 30, format: 'YYYY-MM-DD'});
       </script>
{!! Html::script('/admin/js/exif.js') !!}

       {!! Html::script('/admin/js/captionbox.js') !!}
       <script>
           $( document ).ready(function() {
               $('#captionBox').CaptionBox({
                     disableRightClick: true,
       			  alterUrlFlag: false
               });
           });
         </script>
   </body>
  </html>
