<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],
            'date' => $this['date'],
            'last_change_date' => $this['last_change_date'],
            'supplier_article' => $this['supplier_article'],
            'tech_size' => $this['tech_size'],
            'barcode' => $this['barcode'],
            'quantity' => $this['quantity'],
            'is_supply' => $this['is_supply'],
            'is_realization' => $this['is_realization'],
            'quantity_full' => $this['quantity_full'],
            'warehouse_name' => $this['warehouse_name'],
            'in_way_to_client' => $this['in_way_to_client'],
            'in_way_from_client' => $this['in_way_from_client'],
            'nm_id' => $this['nm_id'],
            'subject' => $this['subject'],
            'category' => $this['category'],
            'brand' => $this['brand'],
            'sc_code' => $this['sc_code'],
            'price' => $this['price'],
            'discount' => $this['discount'],
        ];
    }
}
