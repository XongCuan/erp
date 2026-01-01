@php
    // Ưu tiên: $pageTitle từ controller > breadcrumb
    $displayTitle = $pageTitle ?? '';
    
    if (empty($displayTitle) && isset($breadcrumb) && !empty($breadcrumb->getBreadcrumb())) {
        $breadcrumbItems = $breadcrumb->getBreadcrumb();
        $displayTitle = !empty($breadcrumbItems) ? end($breadcrumbItems)['label'] : '';
    }
@endphp

@if (!empty($displayTitle))
    <div class="page-head d-print-none">
        <div class="container-fluid">
            <!-- BEGIN PAGE TITLE -->
            <div class="page-title">
                <h1>
                    <a href="#" onclick="location.reload();">
                        {{ $displayTitle }} 
                        <i class="ti ti-refresh"></i>
                    </a>
                </h1>
            </div>
            <!-- END PAGE TITLE -->
        </div>
    </div>
@endif