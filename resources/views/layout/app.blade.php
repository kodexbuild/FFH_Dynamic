<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">
    <title>{{ $webName ?? 'FFH Dynamic Concepts' }} - {{ $pageTitle ?? 'Home' }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">


    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <!-- iziToast CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/iziToast.min.css') }}">


    @stack('styles')
    <script src="{{ asset('assets/js/custom.js') }}"></script>

</head>

<body class="account-page">

    <div id="global-loader">
        <div class="whirly-loader">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>


    <!-- Main Wrapper -->
    <div class="main-wrapper">
        @yield('content')
    </div>
    <!-- /Main Wrapper -->



    <!-- jQuery -->
    <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}" type=""></script>
    <!-- iziToast JS -->
    <script src="{{ asset('assets/js/iziToast.min.js') }}"></script>

    <!-- Feather Icon JS -->
    <script src="{{ asset('assets/js/feather.min.js') }}" type="56248d46ef5e2561d32f7e52-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" type="56248d46ef5e2561d32f7e52-text/javascript"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/script.js') }}" type="56248d46ef5e2561d32f7e52-text/javascript"></script>


    <script src="https://dreamspos.dreamstechnologies.com/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
        data-cf-settings="56248d46ef5e2561d32f7e52-|49" defer></script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"981f7889095d369a","version":"2025.9.1","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}'
        crossorigin="anonymous"></script>

    <!-- Initialize Feather Icons -->
    <script>
        feather.replace();
    </script>

    <!-- Handle Session Messages with iziToast -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (window.iziToastInitialized) return;
            window.iziToastInitialized = true;

            @if (session('success'))
                iziToast.success({
                    message: @json(session('success')),
                    position: 'topRight',
                    timeout: 5000,
                    pauseOnHover: true,
                    progressBar: true,
                    animateInside: true,
                    transitionIn: 'flipInX',
                    transitionOut: 'flipOutX',
                    resetOnHover: true,
                });
            @elseif (session('error'))
                iziToast.error({
                    message: @json(session('error')),
                    position: 'topRight',
                    timeout: 5000,
                    pauseOnHover: true,
                    progressBar: true,
                    animateInside: true,
                    transitionIn: 'flipInX',
                    transitionOut: 'flipOutX',
                    resetOnHover: true,
                });
            @elseif (session('info'))
                iziToast.info({
                    message: @json(session('info')),
                    position: 'topRight',
                    timeout: 5000,
                    pauseOnHover: true,
                    progressBar: true,
                    animateInside: true,
                    transitionIn: 'flipInX',
                    transitionOut: 'flipOutX',
                    resetOnHover: true,
                });
            @elseif (session('warning'))
                iziToast.warning({
                    message: @json(session('warning')),
                    position: 'topRight',
                    timeout: 5000,
                    pauseOnHover: true,
                    progressBar: true,
                    animateInside: true,
                    transitionIn: 'flipInX',
                    transitionOut: 'flipOutX',
                    resetOnHover: true,
                });
            @endif
        });
    </script>

    <script>
        // Reusable form submission handler with Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all forms with the data-submit-spinner attribute
            const forms = document.querySelectorAll('form[data-submit-spinner]');

            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;

                    if (submitButton && !submitButton.disabled) {
                        // Disable button and show spinner
                        submitButton.disabled = true;
                        submitButton.classList.add('opacity-75', 'pe-none');

                        // Get custom spinner text or use default
                        const spinnerText = this.getAttribute('data-spinner-text') ||
                            'Processing...';

                        submitButton.innerHTML = `
                    <span class="d-flex align-items-center justify-content-center">
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        ${spinnerText}
                    </span>
                `;

                        // Store original content for potential reset
                        submitButton.setAttribute('data-original-content', originalText);
                    }
                });
            });

            // Function to reset form button
            window.resetFormButton = function(formId) {
                const form = document.getElementById(formId);
                if (form) {
                    const submitButton = form.querySelector('button[type="submit"]');
                    const originalContent = submitButton.getAttribute('data-original-content');

                    if (submitButton && originalContent) {
                        submitButton.disabled = false;
                        submitButton.classList.remove('opacity-75', 'pe-none');
                        submitButton.innerHTML = originalContent;
                    }
                }
            };
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    @stack('scripts')
</body>

</html>
