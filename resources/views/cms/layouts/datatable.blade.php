@extends('cms.layouts.master')

@push('libs-css')
    {{-- datatable oldlest --}}
    <link rel="stylesheet" href="{{ asset('/libs/datatables/plugins/bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/libs/datatables/plugins/buttons/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/libs/datatables/plugins/responsive/css/responsive.bootstrap5.min.css') }}">
@endpush

@push('css')
    <style>
        html, body, .page {
            scrollbar-width: none;
            -ms-overflow-style: none;
            overflow: auto;
        }

        html::-webkit-scrollbar, body::-webkit-scrollbar, .page::-webkit-scrollbar {
            display: none;
        }
    </style>
@endpush

@section('content')
    <div class="page-body">
        <div class="container-xl">
            @yield('datatable')
        </div>
    </div>
@endsection

@push('libs-js')
    {{-- datatable --}}
    <script src="{{ asset('/libs/datatables/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('/libs/datatables/plugins/bs5/js/dataTables.bootstrap5.min.js') }}"></script>

    <script src="{{ asset('/libs/datatables/plugins/buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('/libs/datatables/plugins/buttons/js/buttons.bootstrap5.min.js') }}"></script>

    <script src="{{ asset('/libs/datatables/plugins/responsive/js/responsive.dataTables.min.js') }}"></script>
    <script src="{{ asset('/libs/datatables/plugins/responsive/js/responsive.bootstrap5.min.js') }}"></script>
@endpush

@push('js')

    <script type="text/javascript" src="{{ asset('/cms/assets/js/datatable.js') }}"></script>

    {{ $dataTable->scripts() }}

    {{-- @include('cms.common.datatables.scripts.datatable-search-month-year') --}}

    @include('cms.common.datatables.scripts.toggle-column', [
        'id_table' => $dataTable->getTableAttribute('id'),
    ])

    <script>
        $(document).ready(function() {
            var tableId = '{{ $dataTable->getTableAttribute('id') }}';
            
            setTimeout(function() {
                $('#' + tableId + ' .dropdown-toggle').each(function() {
                    var $toggle = $(this);
                    $toggle.attr('data-bs-toggle', '');
                });
                
                function fixDropdownPosition($dropdownMenu, $button) {
                    if (!$dropdownMenu.length || !$button.length) {
                        return;
                    }
                    
                    var $btnGroup = $button.closest('.btn-group');
                    
                    // Đảm bảo btn-group có position relative
                    if ($btnGroup.css('position') === 'static' || !$btnGroup.css('position')) {
                        $btnGroup.css('position', 'relative');
                    }
                    
                    // Tính toán vị trí relative với btn-group (giống code mẫu)
                    var buttonOffset = $button.position();
                    var buttonHeight = $button.outerHeight();
                    var dropdownWidth = $dropdownMenu.outerWidth() || 150;
                    
                    // Right edge của menu = right edge của button (menu nằm bên trái button, căn phải)
                    var leftPos = buttonOffset.left + $button.outerWidth() - dropdownWidth;
                    
                    // Top position - ngay dưới button
                    var topPos = buttonOffset.top + buttonHeight;
                    
                    // Set style đơn giản giống code mẫu
                    $dropdownMenu.css({
                        'display': 'block',
                        'position': 'absolute',
                        'top': topPos + 'px',
                        'left': leftPos + 'px',
                        'right': 'auto'
                    });
                }
                
                $(document).on('click', '#' + tableId + ' .dropdown-toggle', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    var $button = $(this);
                    var $btnGroup = $button.closest('.btn-group');
                    var $dropdownMenu = $btnGroup.find('.dropdown-menu');
                    
                    $('.dropdown-menu').not($dropdownMenu).not('.navbar-nav .dropdown-menu').removeClass('show').hide().css({
                        'position': '',
                        'top': '',
                        'left': ''
                    });
                    
                    if ($dropdownMenu.hasClass('show')) {
                        $dropdownMenu.removeClass('show').hide().css({
                            'position': '',
                            'top': '',
                            'left': '',
                            'display': 'none',
                            'transform': '',
                            'right': '',
                            'bottom': ''
                        });
                        $button.attr('aria-expanded', 'false').removeClass('show');
                    } else {
                        // Xóa tất cả style và attributes của Bootstrap
                        $dropdownMenu.removeAttr('style');
                        $dropdownMenu.removeAttr('data-popper-placement');
                        
                        $dropdownMenu.addClass('show');
                        $button.attr('aria-expanded', 'true');
                        
                        // Fix position ngay lập tức
                        setTimeout(function() {
                            fixDropdownPosition($dropdownMenu, $button);
                        }, 10);
                    }
                });
                
                $(document).on('shown.bs.dropdown', '#' + tableId + ' .btn-group', function(e) {
                    var $button = $(e.relatedTarget);
                    var $btnGroup = $(this);
                    var $dropdownMenu = $btnGroup.find('.dropdown-menu');
                    
                    if ($dropdownMenu.length && $button.length && $dropdownMenu.hasClass('show')) {
                        setTimeout(function() {
                            if ($dropdownMenu.hasClass('show')) {
                                fixDropdownPosition($dropdownMenu, $button);
                            }
                        }, 10);
                    }
                });
                
                $(document).on('contextmenu', '#' + tableId + ' tbody tr', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    var $row = $(this);
                    var $dropdownMenu = $row.find('.dropdown-menu');
                    
                    if ($dropdownMenu.length > 0 && $dropdownMenu.find('li').length > 0) {
                        $('.dropdown-menu').not($dropdownMenu).not('.navbar-nav .dropdown-menu').removeClass('show').hide().css({
                            'position': '',
                            'top': '',
                            'left': ''
                        });
                        
                        $dropdownMenu.css({
                            'position': 'fixed',
                            'top': e.pageY + 'px',
                            'left': e.pageX + 'px',
                            'display': 'block',
                            'z-index': '9999',
                            'visibility': 'visible',
                            'opacity': '1'
                        }).addClass('show');
                    }
                });
                
                $(document).on('click', function(e) {
                    if (!$(e.target).closest('.btn-group').length && !$(e.target).closest('.dropdown-menu').length) {
                        $('.dropdown-menu').not('.navbar-nav .dropdown-menu').removeClass('show').hide().css({
                            'position': '',
                            'top': '',
                            'left': ''
                        });
                    }
                });
            }, 1000);
        });
    </script>
@endpush
