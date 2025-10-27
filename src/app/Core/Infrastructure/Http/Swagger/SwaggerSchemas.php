<?php

namespace App\Core\Infrastructure\Http\Swagger;

/**
 * @OA\Schema(
 *     schema="Sale",
 *     type="object",
 *     @OA\Property(property="id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
 *     @OA\Property(property="g_number", type="string", example="94095954156560101778"),
 *     @OA\Property(property="date", type="string", format="date", example="2025-01-14"),
 *     @OA\Property(property="last_change_date", type="string", format="date", example="2025-01-14"),
 *     @OA\Property(property="supplier_article", type="string", example="815d05309b9eac0e"),
 *     @OA\Property(property="tech_size", type="string", example="66e7dff9f98764da"),
 *     @OA\Property(property="barcode", type="integer", example=601693786),
 *     @OA\Property(property="total_price", type="string", example="1505.00"),
 *     @OA\Property(property="discount_percent", type="string", nullable=true, example="16.00"),
 *     @OA\Property(property="is_supply", type="boolean", example=false),
 *     @OA\Property(property="is_realization", type="boolean", example=true),
 *     @OA\Property(property="promo_code_discount", type="string", nullable=true, example=null),
 *     @OA\Property(property="warehouse_name", type="string", example="Коледино"),
 *     @OA\Property(property="country_name", type="string", example="Россия"),
 *     @OA\Property(property="oblast_okrug_name", type="string", example="Центральный федеральный округ"),
 *     @OA\Property(property="region_name", type="string", example="Москва"),
 *     @OA\Property(property="income_id", type="integer", example=24312257),
 *     @OA\Property(property="sale_id", type="string", example="S14937074424"),
 *     @OA\Property(property="odid", type="integer", nullable=true, example=null),
 *     @OA\Property(property="spp", type="string", example="8"),
 *     @OA\Property(property="for_pay", type="string", example="514.50"),
 *     @OA\Property(property="finished_price", type="string", example="529.00"),
 *     @OA\Property(property="price_with_disc", type="string", example="588.00"),
 *     @OA\Property(property="nm_id", type="integer", example=180450538),
 *     @OA\Property(property="subject", type="string", example="442bfd3aa4779012"),
 *     @OA\Property(property="category", type="string", example="9f463620982b6cc9"),
 *     @OA\Property(property="brand", type="string", example="e129baf5351375dd"),
 *     @OA\Property(property="is_storno", type="boolean", nullable=true, example=null)
 * )
 *
 * @OA\Schema(
 *     schema="Order",
 *     type="object",
 *     @OA\Property(property="id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
 *     @OA\Property(property="g_number", type="string", example="4726550009268115343"),
 *     @OA\Property(property="date", type="string", format="date-time", example="2025-01-19 13:21:18"),
 *     @OA\Property(property="last_change_date", type="string", format="date", example="2025-01-20"),
 *     @OA\Property(property="supplier_article", type="string", example="782fdef3685e3038"),
 *     @OA\Property(property="tech_size", type="string", example="66e7dff9f98764da"),
 *     @OA\Property(property="barcode", type="integer", example=626900206),
 *     @OA\Property(property="total_price", type="string", example="7047.70"),
 *     @OA\Property(property="discount_percent", type="integer", example=51),
 *     @OA\Property(property="warehouse_name", type="string", example="Краснодар"),
 *     @OA\Property(property="oblast", type="string", example="Москва"),
 *     @OA\Property(property="income_id", type="integer", example=23970555),
 *     @OA\Property(property="odid", type="string", example="0"),
 *     @OA\Property(property="nm_id", type="integer", example=390959431),
 *     @OA\Property(property="subject", type="string", example="716cae14263ef4b7"),
 *     @OA\Property(property="category", type="string", example="9f463620982b6cc9"),
 *     @OA\Property(property="brand", type="string", example="a66c77274e96b48c"),
 *     @OA\Property(property="is_cancel", type="boolean", example=false),
 *     @OA\Property(property="cancel_dt", type="string", format="date-time", nullable=true, example=null)
 * )
 *
 * @OA\Schema(
 *     schema="Stock",
 *     type="object",
 *     @OA\Property(property="id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
 *     @OA\Property(property="date", type="string", format="date", example="2025-10-24"),
 *     @OA\Property(property="last_change_date", type="string", format="date", example="2025-01-19"),
 *     @OA\Property(property="supplier_article", type="string", example="c88c5018511d87a8"),
 *     @OA\Property(property="tech_size", type="string", example="66e7dff9f98764da"),
 *     @OA\Property(property="barcode", type="integer", example=212416691),
 *     @OA\Property(property="quantity", type="integer", example=0),
 *     @OA\Property(property="is_supply", type="boolean", example=false),
 *     @OA\Property(property="is_realization", type="boolean", example=true),
 *     @OA\Property(property="quantity_full", type="integer", example=3),
 *     @OA\Property(property="warehouse_name", type="string", example="Коледино"),
 *     @OA\Property(property="in_way_to_client", type="integer", example=0),
 *     @OA\Property(property="in_way_from_client", type="integer", example=3),
 *     @OA\Property(property="nm_id", type="integer", example=126373749),
 *     @OA\Property(property="subject", type="string", example="bac0461335ae5efa"),
 *     @OA\Property(property="category", type="string", example="9f463620982b6cc9"),
 *     @OA\Property(property="brand", type="string", example="c88460ca41fdbb82"),
 *     @OA\Property(property="sc_code", type="integer", example=149490916),
 *     @OA\Property(property="price", type="string", example="3021.00"),
 *     @OA\Property(property="discount", type="string", example="28.00")
 * )
 *
 * @OA\Schema(
 *     schema="Income",
 *     type="object",
 *     @OA\Property(property="id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
 *     @OA\Property(property="income_id", type="integer", example=33642875),
 *     @OA\Property(property="number", type="string", example=""),
 *     @OA\Property(property="date", type="string", format="date", example="2025-10-20"),
 *     @OA\Property(property="last_change_date", type="string", format="date", example="2025-10-20"),
 *     @OA\Property(property="supplier_article", type="string", example="4a766237b2eaeca1"),
 *     @OA\Property(property="tech_size", type="string", example="66e7dff9f98764da"),
 *     @OA\Property(property="barcode", type="integer", example=121537971),
 *     @OA\Property(property="quantity", type="integer", example=1),
 *     @OA\Property(property="total_price", type="string", example="0.00"),
 *     @OA\Property(property="date_close", type="string", format="date", example="2025-10-20"),
 *     @OA\Property(property="warehouse_name", type="string", example="Екатеринбург - Перспективный 12"),
 *     @OA\Property(property="nm_id", type="integer", example=784557217)
 * )
 */
class SwaggerSchemas
{
}
