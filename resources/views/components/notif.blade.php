@if (session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
    @php
        $type = '';
        $icon = '';

        if (session()->has('success')) {
            $type = 'success';
            $icon = 'check-circle';
            $message = session('success');
        } elseif (session()->has('error')) {
            $type = 'danger';
            $icon = 'times-circle';
            $message = session('error');
        } elseif (session()->has('warning')) {
            $type = 'warning';
            $icon = 'exclamation-triangle';
            $message = session('warning');
        } elseif (session()->has('info')) {
            $type = 'info';
            $icon = 'info-circle';
            $message = session('info');
        }
    @endphp

    <div class="container position-fixed top-0 start-50 translate-middle-x align-items-center  " style="z-index: 9999;">
        <div class="alert alert-{{ $type }} alert-dismissible fade show shadow-lg w-50" role="alert"
            id="alert">
            <i class="fas fa-{{ $icon }}"></i> {{ $message }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>

    <script>
        setTimeout(() => {
            const alert = document.getElementById('alert');
            if (alert) {
                $(alert).alert('close');
            }
        }, 3000);
    </script>
@endif
