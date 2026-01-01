<?php

namespace Domains\QuoteRequest\Repositories\QuoteRequest;

use Domains\Core\Repositories\EloquentRepository;
use Domains\QuoteRequest\Models\QuoteRequest;

class QuoteRequestRepository extends EloquentRepository implements QuoteRequestRepositoryInterface
{
    public function getModel()
    {
        return QuoteRequest::class;
    }
}

