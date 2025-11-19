

@if( Session::has('flash_Message'))
<script>
swal(
'{{ Session::get('flash_Message') }}',
'',
'success'
)

</script>
<?php
session()->forget('flash_Message');
?>

@endif
