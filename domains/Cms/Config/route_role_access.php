<?php

use Domains\Core\Enums\AdminRole;

return [
    'cms.brand.index' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
    ],
    'cms.brand.create' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.brand.store' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.brand.edit' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.brand.update' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.brand.get-list' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.brand.get-inters' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.customer.index' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.customer.create' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.customer.store' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.customer.show' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.customer.edit' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.customer.update' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.customer.get-list' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.customer.get-contacts' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.index' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.create' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.store' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.show' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.update-inter-details' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.mark-inter-input-price' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.mark-inter-has-price' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
    ],
    'cms.quote_request.update-leader-details' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.assign-inter' => [
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.select-inter-quote' => [
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.request-requote' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
    ],
    'cms.quote_request.request-confirm' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
    ],
    'cms.quote_request.confirm-request' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.inter-confirm-received' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
    ],
    'cms.quote_request.mark-cannot-quote' => [
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.mark-quoted-to-sale' => [
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.mark-quoted-to-customer' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
    ],
    'cms.quote_request.mark-po-received' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
    ],
    'cms.quote_request.delete' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.statistics' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.quote_request.get-statistics-data' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.index' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
    ],
    'cms.purchase_order.create' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.store' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.show' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
    ],
    'cms.purchase_order.update' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.delete' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.get-quote-requests' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.get-quote-request-details' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.place-order' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.sale-confirm-order' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.leader-approve' => [
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.leader-reject' => [
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.admin-approve' => [
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.accountant-approve' => [
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.purchase_order.inter-save' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.inter-confirm' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.inter-stock' => [
        AdminRole::INTER,
        AdminRole::LEADER_INTER,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.sale-request-invoice' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
    ],
    'cms.purchase_order.mark-completed' => [
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.purchase_order.create-debt' => [
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.purchase_order.statistics' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.purchase_order.get-statistics-data' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.index' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.create' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.store' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.show' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.update' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.delete' => [
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.get-purchase-order-details' => [
        AdminRole::SALE,
        AdminRole::LEADER_SALE,
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
    'cms.debt.add-payment' => [
        AdminRole::ADMIN,
        AdminRole::ACCOUNTANT,
    ],
];

