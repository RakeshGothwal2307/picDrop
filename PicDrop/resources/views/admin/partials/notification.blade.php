{{-- Toaster Notification --}}
@if (Session::has('success'))
<p class="admin-toastr" onclick="success('{{ session('success') }}')"></p>
@endif
@if (Session::has('error'))
<p class="admin-toastr" onclick="danger('{{ session('error') }}')"></p>
@endif
@if (Session::has('info'))
<p class="admin-toastr" onclick="info('{{ session('info') }}')"></p>
@endif
@if (Session::has('warning'))
<p class="admin-toastr" onclick="warning('{{ session('warning') }}')"></p>
@endif
@if (Session::has('welcome'))
<p class="admin-toastr" onclick="welcome('{{ session('welcome') }}')"></p>
@endif
{{-- End Toaster Notification --}}
