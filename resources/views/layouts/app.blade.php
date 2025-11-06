<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Udharicrop') . ' | Dashboard & Web App Template')</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicons/favicon-16x16.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicons/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('assets/images/favicons/manifest.json') }}">
    <meta name="msapplication-TileImage" content="{{ asset('assets/images/favicons/mstile-150x150.png') }}">
    <meta name="theme-color" content="#ffffff">
    
    <!-- CSS -->
    @include('layouts.partials.styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @stack('styles')
    
    <!-- JS Config -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script src="{{ asset('assets/js/simplebar.min.js') }}"></script>
</head>

<body>
    <main class="main" id="top">
        <div class="container" data-layout="container">
            @include('layouts.partials.sidebar')
            
            <div class="content">
                @include('layouts.partials.navbar')
                
                @yield('content')
                
                @include('layouts.partials.footer')
            </div>
        </div>
    </main>

    <!-- @include('layouts.partials.settings-offcanvas') -->
    
    <!-- JavaScripts -->
    @include('layouts.partials.scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    @include('layouts.partials.toast')
    @stack('scripts')
    <script>
        $(function() {
            var $searchInput = $('.search-input');
            var $resultList = $('.scrollbar.list');
            var ajaxTimeout = null;

            $searchInput.on('input', function() {
                var query = $(this).val().trim();
                clearTimeout(ajaxTimeout);

                if (query.length < 2) {
                    $resultList.html('').hide();
                    return;
                }

                ajaxTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route("lead.search") }}',
                        data: { query: query },
                        dataType: 'json',
                        success: function(data) {
                            var html = '';

                            if (data.length === 0) {
                                html = `
                                    <div class="px-4 py-2 text-gray-500 italic text-sm bg-white rounded">
                                        No results found.
                                    </div>
                                `;
                            } else {
                                $.each(data, function(i, item) {
                                    // Highlight matching text
                                    var regex = new RegExp('(' + query + ')', 'gi');
                                    var nameHighlighted = item.name.replace(regex, '<mark class="bg-white text-black font-bold">$1</mark>');

                                    html += `
                                        <a href="${item.url || '#'}" class="text-decoration-none">
                                            <div class="px-4 py-3 border-b last:border-b-0 hover:bg-gray-50 cursor-pointer transition duration-200 rounded-lg flex flex-col bg-white mb-1">
                                                <span class="font-bold text-black">${nameHighlighted}</span>
                                                <span class="text-sm text-gray-600">${item.mobile || ''}${item.email ? ' | ' + item.email : ''}</span>
                                                <span class="text-xs text-gray-400 italic">${item.type || ''}</span>
                                            </div>
                                        </a>
                                    `;
                                });
                            }

                            $resultList.html(html).fadeIn();
                        },
                        error: function() {
                            $resultList.html(`
                                <div class="px-4 py-2 text-white text-sm bg-red-500 rounded">
                                    Error loading results.
                                </div>
                            `).fadeIn();
                        }
                    });
                }, 300); // debounce
            });

            // Hide dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.search-input, .scrollbar.list').length) {
                    $resultList.fadeOut();
                }
            });
        });
    </script>
</body>
</html>