
 <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left info">


              <p>{{ Auth::user()->name }}</p>
            </div>
            <div class="pull-left image">
              <img src="{{ Request::root()}}/admin/img/user2-160x160.jpg" class="img-circle" alt="User Image">
            </div>

          </div>
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header">القائمة الرئيسية</li>
            <li class="treeview">
              <a href="{{url('/')}}">
               <span>لوحة التحكم</span> <i class="fa fa-dashboard"></i>
              </a>
            </li>
              <li class="header">الخدمات</li>
            <li class=" {{settingActive(['adminpanal','mainService','create'])}} treeview">
              <a href="{{url('/adminpanal/mainService')}}">
                <span>خدماتنا الرئيسيه</span>  <i class="fa fa-desktop" aria-hidden="true"></i>
              </a>

            </li>
            <li class="header">العملاء</li>
            <li class="{{settingActive(['adminpanal','clients'])}} treeview">
              <a href="{{url('/adminpanal/clients')}}">
                <span>شاشة العملاء</span>  <i class="fa fa-user-secret" aria-hidden="true"></i>
              </a>

            </li>
            <li class="{{settingActive(['adminpanal','phones'])}} treeview">
              <a href="{{url('/adminpanal/phones')}}">
                <span> شاشه الهواتف</span>  <i class="fa fa-phone" aria-hidden="true"></i>
              </a>

            </li>
            <li class="{{settingActive(['adminpanal','order'])}} treeview">
              <a href="{{url('/adminpanal/order')}}">
                <span>شاشة الطلبات</span>  <i class="fa fa-recycle" aria-hidden="true"></i>
              </a>

            </li>
            <li class="{{settingActive(['adminpanal','statistics'])}} treeview">
              <a href="{{url('/adminpanal/statistics')}}">
                <span>التقارير</span>  <i class="fa fa-bar-chart" aria-hidden="true"></i>
              </a>

            </li>
              @if (Auth::user()->admin ==1 )
              <li class="header">الأعضاء</li>
              <li class="{{settingActive(['adminpanal','users','create'])}} treeview">
                <a href="#">
                  <span>شاشة الأعضاء</span>  <i class="fa fa-users" aria-hidden="true"></i>
                </a>
                <ul class="treeview-menu">
                  <li><a href="{{url('/adminpanal/users/create')}}"> <i class="fa fa-plus" aria-hidden="true"></i> اضافة عضو</a></li>
                  <li><a href="{{url('/adminpanal/users')}}"> <i class="fa fa-th-list" aria-hidden="true"></i> عرض الأعضاء</a></li>
                </ul>
              </li>
            @endif

          </ul>
        </section>
        <!-- /.sidebar -->
   <!-- /.sidebar -->
      </aside>
