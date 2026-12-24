<div class='container my-3'>

    @if (\App\HorizontCMS::isInstalled() && \Auth::check() && \Settings::get('admin_broadcast') != '')
        <div class="alert alert-info alert-dismissible" role="alert">
            <i class="fa-solid fa-circle-info me-2 fs-4"></i>
            <strong>Broadcast message: </strong> {{ \Settings::get('admin_broadcast') }}
        </div>
    @endif

    <!-- Native Laravel Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2 fs-4"></i>
            <strong>Danger!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li class="ms-3">{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session()->has('message'))
        @foreach (session()->get('message') as $key => $value)
            <div class="alert alert-{{ $key }} alert-dismissible" role="alert">

                @if ($key == 'success')
                    <i class="fa-solid fa-circle-check flex-shrink-0 me-2 fs-4"></i>
                @elseif($key == 'danger')
                    <i class="fa-solid fa-circle-exclamation flex-shrink-0 me-2 fs-4"></i>
                @elseif($key == 'warning')
                    <i class="fa-solid fa-triangle-exclamation flex-shrink-0 me-2 fs-4"></i>
                @elseif($key == 'info')
                    <i class="fa-solid fa-circle-info flex-shrink-0 me-2 fs-4"></i>
                @endif

                <strong>{{ ucfirst($key) }}!</strong> {{ $value }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endforeach
    @endif
</div>
