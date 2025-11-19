@extends('admin.layout.layout')

@section('title')

Change Password

@endsection

@section('header')



@endsection

@section('content')

<!--/profile-->
	<div class="outter-wp">
										<h3 class="sub-tittle pro">Profile</h3>
									       <div class="profile-widget">
														<img src="{{ Request::root()}}/admin/images/admin1.jpg" alt=" "  height="100" width="100"/>
														<h2>{{Auth::user()->name}}</h2>
														<p>Admin</p>
													</div>
<div class="set-1">
																			<div class="graph-2 general">
																				<h3 class=" two text-center"> Change Password</h3>
																					<div class="grid-1">
																							<div class="form-body">


                     {!! Form :: open( ['url' => '/adminpanal/users/changepassword', 'method' => 'POST'  ,'class' => ' form-horizontal']) !!}
              @include('admin.users.editpasswordform')
 <button type="submit" class="btn btn-default"  >Change Password</button>
            {!!  Form :: close() !!}


        </div>

        </div>
        </div>
        </div>
      </div>
@endsection

@section('footer')
<!-- DataTables -->

@endsection
