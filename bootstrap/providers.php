<?php

return [
    App\Providers\AppServiceProvider::class,

    Domains\Core\Providers\CoreServiceProvider::class,
    Domains\Core\Providers\CoreComponentServiceProvider::class,
    
    Domains\Localization\Providers\LanguageServiceProvider::class,
    Domains\Admin\Providers\AdminServiceProvider::class,
    Domains\Brand\Providers\BrandServiceProvider::class,
    Domains\Customer\Providers\CustomerServiceProvider::class,
    Domains\QuoteRequest\Providers\QuoteRequestServiceProvider::class,
    Domains\PurchaseOrder\Providers\PurchaseOrderServiceProvider::class,
    Domains\PaymentMethod\Providers\PaymentMethodServiceProvider::class,
    Domains\Unit\Providers\UnitServiceProvider::class,
    Domains\Debt\Providers\DebtServiceProvider::class,

    Domains\Cms\Providers\CmsServiceProvider::class,
];
