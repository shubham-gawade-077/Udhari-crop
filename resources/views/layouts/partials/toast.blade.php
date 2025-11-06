@if(session('success'))
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            toastr.success(@json(session('success')));
        });
    </script>
@endif
@if(session('error'))
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            toastr.error(@json(session('error')));
        });
    </script>
@endif
@if($errors->any())
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            @foreach($errors->all() as $error)
                toastr.error(@json($error));
            @endforeach
        });
    </script>
@endif
